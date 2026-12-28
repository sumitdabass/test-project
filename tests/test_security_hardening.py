"""Security work 2026-12-28: bots cannot send unlimited enquiries, real ones still arrive, private files stay private.
Runs the real handlers on a local PHP server with a stand-in Sheet and mail log. Never touches the live form."""
import json
import os
import shutil
import subprocess
import sys
import time
import urllib.error
import urllib.parse
import urllib.request
from concurrent.futures import ThreadPoolExecutor

import pytest

from test_tracking_capture import ROOT, WEB, _free_port, _php, _sheet_config, sheet_capture  # noqa: F401

sys.path.insert(0, str(ROOT))
PATHS = ["/sendemail.php", "/page.php"]          # page.php stands for the 118 pages that include form-handler.php


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a):
        return None


@pytest.fixture(params=PATHS)
def form(request, tmp_path, sheet_capture):  # noqa: F811
    url, rows = sheet_capture
    rows.clear()
    box = tmp_path / "site"; (box / "include").mkdir(parents=True); (box / "sess").mkdir()
    shutil.copy(WEB / "sendemail.php", box)
    shutil.copy(WEB / "include/form-handler.php", box / "include")
    shutil.copy(WEB / "include/image-helper.php", box / "include")
    shutil.copytree(WEB / "include/helpers", box / "include/helpers")
    (box / "page.php").write_text("<?php include 'include/form-handler.php'; echo 'ERR:' . $form_error;")
    (box / "ip.php").write_text("<?php $_SERVER['REMOTE_ADDR'] = $_SERVER['HTTP_X_TEST_IP'] ?? '198.51.100.1';")
    _sheet_config(box, url)
    mail = box / "mail.log"
    port = _free_port()
    proc = subprocess.Popen(["php", "-d", f"auto_prepend_file={box}/ip.php", "-d", f"sendmail_path=cat >> {mail}",
                             "-d", f"session.save_path={box}/sess", "-d", "display_errors=1", "-S", f"127.0.0.1:{port}", "-t", str(box)],
                            env={**os.environ, "PHP_CLI_SERVER_WORKERS": "6"}, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL,
                            start_new_session=True)
    opener = urllib.request.build_opener(NoRedirect)
    for _ in range(50):
        try:
            opener.open(f"http://127.0.0.1:{port}/page.php", timeout=1); break
        except Exception:
            time.sleep(0.1)

    class F:
        path = request.param

        def post(self, phone="9876500000", ip="198.51.100.1", _jar=None, **extra):
            data = {"name": "Asha Rao", "phone": phone, "course": "MBA", "page_url": "/x.php", **extra}
            req = urllib.request.Request(f"http://127.0.0.1:{port}{self.path}", headers={"X-Test-IP": ip},
                                         data=urllib.parse.urlencode(data).encode())
            if _jar:
                req.add_header("Cookie", "PHPSESSID=" + _jar["id"])
            try:
                with opener.open(req, timeout=20) as r:
                    return r.status, "", r.read().decode()
            except urllib.error.HTTPError as e:
                sid = [c.split("=")[1].split(";")[0] for c in e.headers.get_all("Set-Cookie") or [] if c.startswith("PHPSESSID=")]
                if _jar is not None and sid:
                    _jar["id"] = sid[-1]
                return e.code, e.headers.get("Location", ""), e.read().decode()

        mails = staticmethod(lambda: mail.read_text() if mail.exists() else "")
        held = staticmethod(lambda: [json.loads(x) for x in f.read_text().splitlines()] if (f := box / "include/.private/leads-fallback.jsonl").exists() else [])
    F.rows, F.box = rows, box
    yield F()
    os.killpg(proc.pid, 15); proc.wait()


def _seed(form, name, count, age=60):
    f = form.box / "include/.private" / name
    f.write_text(",".join([str(int(time.time()) - age)] * count))


def test_one_bot_address_gets_twenty_through_and_the_rest_are_held(form):
    out = [form.post(f"98765{n:05d}") for n in range(1, 46)]
    assert sum("src=submit" in loc for _, loc, _ in out) == 20
    assert len(form.rows) == 20 and form.mails().count("Subject: New Enquiry") == 20
    assert len(form.held()) == 25 and {h["_reason"] for h in form.held()} == {"rate_limit"}      # nothing lost
    assert form.mails().count("Subject: [CHECK: rate-limit]") == 20                              # and the inbox is not flooded


def test_parallel_requests_cannot_slip_past_the_limit(form):
    with ThreadPoolExecutor(12) as ex:
        list(ex.map(lambda n: form.post(f"98764{n:05d}"), range(1, 41)))
    assert len(form.rows) == 20


def test_one_address_is_capped_for_the_day(form):
    import hashlib
    _seed(form, f"rate-{hashlib.sha256(b'198.51.100.1').hexdigest()}-day.txt", 149, 7200)
    form.post("9876100001"); form.post("9876100002")
    assert len(form.rows) == 1 and [h["phone"] for h in form.held()] == ["9876100002"]


def test_a_busy_peak_hour_is_fully_delivered(form):
    """Owner 2026-12-28: about 1,000 enquiries a day in peak months. 150 land in one burst, ten students per address."""
    _seed(form, "site-day.txt", 1500, 7200); _seed(form, "site-hour.txt", 200)
    with ThreadPoolExecutor(6) as ex:
        out = list(ex.map(lambda n: form.post(f"98768{n:05d}", ip=f"203.0.113.{n // 10}"), range(150)))
    assert all("src=submit" in loc for _, loc, _ in out) and len(form.rows) == 150 and form.held() == []


@pytest.mark.parametrize("name,limit,age", [("site-hour.txt", 400, 60), ("site-day.txt", 3000, 7200)])
def test_a_bot_with_many_addresses_stops_at_the_site_ceiling(form, name, limit, age):
    _seed(form, name, limit - 5, age)
    for n in range(1, 11):
        form.post(f"98763{n:05d}", ip=f"203.0.113.{n}")
    assert len(form.rows) == 5 and len(form.held()) == 5 and form.held()[0]["phone"] == "9876300006"
    assert form.mails().count("Subject: [CHECK: site-limit]") == 5


def test_a_second_student_on_the_same_phone_or_computer_is_kept(form):
    jar = {}
    form.post("9876500201", _jar=jar); form.post("9876500201", _jar=jar); form.post("9876500202", _jar=jar)
    assert len(form.rows) == 1 and [h["phone"] for h in form.held()] == ["9876500202"]       # the double click is ignored


@pytest.mark.parametrize("phone", ["9876500101", "+91 98765 00101", "09876500101", "9999999998"])
def test_a_real_student_gets_through(form, phone):
    _, loc, _ = form.post(phone, email="asha@example.com", gclid="abc")
    assert "src=submit" in loc and len(form.rows) == 1 and form.held() == []
    assert json.loads(form.rows[0])["gclid"] == "abc"


@pytest.mark.parametrize("phone", ["9999999999", "+91 7777777777", "9876543210", "12345", "5876500101"])
def test_fake_numbers_get_the_correct_it_message(form, phone):
    _, loc, body = form.post(phone)
    assert "form_error=phone" in loc or "valid 10-digit mobile" in body
    assert form.rows == [] and "Subject:" not in form.mails()
    assert "src=submit" in form.post("9876500102")[1]            # corrected and accepted


def test_odd_or_huge_input_neither_crashes_nor_leaks_a_path(form):
    code, _, body = form.post(**{"name[]": "x", "course[]": "x", "page_url[]": "x", "phone": "9876500103"})
    assert code in (200, 302) and "Fatal" not in body and "Warning" not in body
    form.post("9876500104", name="N" * 100_000, ip="198.51.100.9")
    assert max((len(json.loads(r)["name"]) for r in form.rows), default=0) <= 100


def test_ipv6_line_counts_as_one_visitor(form):
    for n in range(1, 25):
        form.post(f"98762{n:05d}", ip=f"2001:db8:1:2::{n:x}")
    assert len(form.rows) == 20


def test_held_leads_cannot_fill_the_disk_but_failed_deliveries_are_always_kept(tmp_path):
    shutil.copytree(WEB / "include/helpers", tmp_path / "helpers"); (tmp_path / ".private").mkdir()
    log = tmp_path / ".private/leads-fallback.jsonl"
    log.write_text("x" * (5 * 1048576 + 1))
    save = lambda why: _php(f"require '{tmp_path}/helpers/lead-fallback.php'; lead_fallback_save(['phone'=>'1'], '{why}');")
    size = log.stat().st_size
    save("rate_limit"); assert log.stat().st_size == size
    save("delivery_failure"); assert log.stat().st_size > size


@pytest.mark.skipif(not os.path.exists("/usr/sbin/httpd"), reason="needs the Mac's Apache")
def test_server_rules_block_private_files_and_keep_pages(tmp_path):
    root = tmp_path / "www"
    blocked = ["db.sql", "x/backup.ZIP", ".env", ".git/HEAD", "error_log", "AI_AGENT_README.md", "include/a.php",
               "include/.private/leads.log", "news/dump.sql.gz", "a.php.bak", "deploy.py", "htaccess"]
    allowed = ["index.html", "robots.txt", "llms.txt", "sitemap.xml", ".well-known/ai.json", ".well-known/acme-challenge/tok",
               "assets/a.webp", "assets/js/app.js", "mait-admission.html"]
    for p in blocked + allowed:
        (root / p).parent.mkdir(parents=True, exist_ok=True); (root / p).write_text("ok")
    src = os.environ.get("HTACCESS_UNDER_TEST") or WEB / ".htaccess"
    (root / ".htaccess").write_text(open(src).read().replace("RewriteCond %{HTTPS} !on", "RewriteCond %{HTTPS} =never"))
    port = _free_port(); mods = "/usr/libexec/apache2"
    want = "mpm_prefork authz_core authz_host access_compat unixd mime dir autoindex rewrite headers expires deflate filter".split()
    conf = tmp_path / "h.conf"
    conf.write_text("\n".join(f"LoadModule {m}_module {mods}/mod_{m}.so" for m in want) + f"""
ServerName localhost
Listen 127.0.0.1:{port}
PidFile {tmp_path}/pid
ErrorLog {tmp_path}/err
DocumentRoot {root}
<Directory {root}>
 AllowOverride All
 Require all granted
</Directory>""")
    proc = subprocess.Popen(["/usr/sbin/httpd", "-X", "-f", str(conf)])

    def code(p):
        try:
            return urllib.request.urlopen(f"http://127.0.0.1:{port}/{p}", timeout=5).status
        except urllib.error.HTTPError as e:
            return e.code
    try:
        for _ in range(50):
            try: code("robots.txt"); break
            except OSError: time.sleep(0.1)
        assert {p: code(p) for p in blocked} == {p: 403 for p in blocked}
        assert {p: code(p) for p in allowed} == {p: 200 for p in allowed}
    finally:
        proc.terminate(); proc.wait()


def test_uploads_are_encrypted_and_never_fall_back():
    for name in ("deploy.py", "upload_news.py"):
        t = (ROOT / name).read_text(); compile(t, name, "exec")
        assert "import ssl" in t or ", ssl" in t
        assert "ftplib.FTP_TLS(" in t and "ftplib.FTP(" not in t and "prot_p()" in t and "create_default_context()" in t


def test_watch_flags_outage_exposed_file_and_strange_code():
    from scripts.site_watch import PAGES, PRIVATE, check_site, unexpected
    ok = lambda p: (403, "") if p in PRIVATE else (200, "call 9899991342")
    assert check_site(ok, 1) == []
    assert len(check_site(lambda p: (500, ""), 1)) == len(PAGES)
    assert any("publicly" in x for x in check_site(lambda p: (200, "9899991342"), 1))
    extra, changed = unexpected({"a.php": 5, "news/p.php": 9, "shell.php": 1, "b.php": 2, "i.webp": 1},
                                {"a.php": 5, "b.php": 3}, {"news/p.php"})
    assert extra == ["shell.php"] and changed == ["b.php"]
