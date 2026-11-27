"""Phase 0 lead-capture fixes: phone normalisation (client + server)."""
import json, re, subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"

PHONE_FILES = [
    "index.php",
    "b-tech-colleges-under-IP-university.php",
    "course/index.php",
    "include/sidebar-cta.php",
    "include/components/sidebar-enquiry.php",
]


def _normalize(values):
    code = ("require 'include/helpers/phone.php'; "
            "echo json_encode(array_map('ipu_normalize_phone', json_decode($argv[1], true)));")
    out = subprocess.run(["php", "-r", code, json.dumps(values)], cwd=WEB,
                         capture_output=True, text=True, check=True).stdout
    return json.loads(out)


def test_normalize_phone_accepts_prefixed_forms():
    good = ["+91 98999 91342", "+91-9899991342", "919899991342",
            "09899991342", "98999 91342", "9899991342"]
    assert _normalize(good) == ["9899991342"] * len(good)


def test_normalize_phone_rejects_bad():
    bad = ["12345", "5899991342", "+1 415 555 0100", "98999913421", ""]
    assert _normalize(bad) == [None] * len(bad)


def _phone_inputs(src):
    return re.findall(r'<input\b[^>]*\bname="phone"[^>]*>', src, re.S)


def test_phone_inputs_allow_prefix():
    for rel in PHONE_FILES:
        src = (WEB / rel).read_text(encoding="utf-8")
        inputs = _phone_inputs(src)
        assert inputs, f"no phone input found in {rel}"
        for tag in inputs:
            m = re.search(r'maxlength="(\d+)"', tag)
            # 20 fits "+91 - 98999 91342" (17 chars) with room for stray spaces
            assert m and int(m.group(1)) >= 20, f"{rel}: maxlength < 20 in {tag}"
            assert 'pattern="[6-9][0-9]{9}"' not in tag, f"{rel}: 10-digit pattern still present"
            assert 'inputmode="tel"' in tag, f"{rel}: inputmode=tel missing"


def test_app_js_no_ten_digit_truncation():
    js = (WEB / "assets/js/app.js").read_text(encoding="utf-8")
    assert ".slice(0, 10)" not in js
    assert "window.ipuNormalizePhone" in js


# ── Task 2: time gate tolerates clock skew ────────────────────────────────────

def _loaded_at(posted_off, session_off):
    """Offsets relative to a fixed `now`; None means 0 (absent)."""
    code = ("require 'include/helpers/form-gates.php'; $now = 1800000000; "
            "$p = $argv[1] === 'x' ? 0 : $now + (int)$argv[1]; "
            "$s = $argv[2] === 'x' ? 0 : $now + (int)$argv[2]; "
            "$r = ipu_effective_loaded_at($p, $s, $now); "
            "echo $r === 0 ? 'x' : (string)($r - $now);")
    args = ["x" if v is None else str(v) for v in (posted_off, session_off)]
    out = subprocess.run(["php", "-r", code, "--", *args], cwd=WEB,
                         capture_output=True, text=True, check=True).stdout
    return None if out == "x" else int(out)


def test_loaded_at_future_falls_back_to_session():
    assert _loaded_at(120, -60) == -60


def test_loaded_at_future_no_session_skips_gate():
    assert _loaded_at(120, None) is None


def test_loaded_at_normal():
    assert _loaded_at(-10, None) == -10


def test_loaded_at_ancient_ignored():
    assert _loaded_at(-200000, None) is None


def test_time_gate_uses_helper_and_logs_fallback():
    for rel in ("sendemail.php", "include/form-handler.php"):
        src = (WEB / rel).read_text(encoding="utf-8")
        assert "ipu_effective_loaded_at(" in src, f"{rel}: helper not used"
        assert "'time_gate'" in src, f"{rel}: gated submit not logged to fallback"


# ── Task 3: validation errors return to the submitting page ───────────────────

PHONE_MSG = "Please enter a valid 10-digit mobile number."


def _php(code, *args):
    return subprocess.run(["php", "-r", code, "--", *args], cwd=WEB,
                          capture_output=True, text=True, check=True).stdout


def _safe_path(value):
    return _php("require 'include/helpers/form-gates.php'; "
                "echo ipu_safe_return_path($argv[1]);", value)


def test_safe_return_path():
    assert _safe_path("/BPIT.php") == "/BPIT.php"
    assert _safe_path("/BPIT.php?utm_source=g") == "/BPIT.php?utm_source=g"
    assert _safe_path("//evil.com") == "/"
    assert _safe_path("/\\evil.com") == "/"
    assert _safe_path("https://evil.com") == "/"
    assert _safe_path("/a\r\nLocation: x") == "/"
    assert _safe_path("") == "/"


def _redirect(page_url, code):
    return _php("require 'include/helpers/form-gates.php'; "
                "echo ipu_form_error_redirect($argv[1], $argv[2]);", page_url, code)


def test_form_error_redirect_target():
    assert _redirect("/BPIT.php", "phone") == "/BPIT.php?form_error=phone#enquiry-form"
    # existing form_error is replaced, not stacked; other params survive
    assert (_redirect("/x.php?utm_source=g&form_error=fields#top", "phone")
            == "/x.php?utm_source=g&form_error=phone#enquiry-form")
    assert _redirect("//evil.com", "fields") == "/?form_error=fields#enquiry-form"
    # unknown code never reaches the URL
    assert _redirect("/x.php", "<script>") == "/x.php?form_error=fields#enquiry-form"


def _message(value):
    return _php("require 'include/helpers/form-gates.php'; "
                "echo ipu_form_error_message($argv[1] === 'NULL' ? null : $argv[1]);", value)


def test_form_error_whitelist():
    assert _message("fields") == "Please fill in Name, Phone and Course."
    assert _message("phone") == PHONE_MSG
    assert _message("email") == "Please enter a valid email address."
    assert _message("<script>") == ""
    assert _message("NULL") == ""


def _render_with_query(rel, query):
    code = ("parse_str($argv[2], $_GET); $_SERVER['REQUEST_URI'] = '/BPIT.php'; "
            "include $argv[1];")
    return _php(code, rel, query)


def test_sidebar_renders_error_from_query():
    html = _render_with_query("include/components/sidebar-enquiry.php", "form_error=phone")
    assert html.count(PHONE_MSG) == 1
    assert 'role="alert"' in html
    assert html.index(PHONE_MSG) < html.index('type="submit"')
    bad = _render_with_query("include/components/sidebar-enquiry.php",
                             "form_error=%3Cscript%3Ealert(1)%3C%2Fscript%3E")
    assert "<script>alert(1)" not in bad
    assert 'role="alert"' not in bad
    arr = _render_with_query("include/components/sidebar-enquiry.php", "form_error[]=phone")
    assert PHONE_MSG not in arr


def test_sidebar_cta_renders_error_from_query():
    html = _render_with_query("include/sidebar-cta.php", "form_error=fields")
    assert html.count("Please fill in Name, Phone and Course.") == 1
    assert 'role="alert"' in html


def test_sendemail_redirects_back_not_home():
    src = (WEB / "sendemail.php").read_text(encoding="utf-8")
    assert "/?error=" not in src
    assert "ipu_form_error_redirect(" in src


def test_all_forms_have_error_slot_and_anchor():
    for rel in ("index.php", "b-tech-colleges-under-IP-university.php", "course/index.php",
                "include/sidebar-cta.php", "include/components/sidebar-enquiry.php"):
        src = (WEB / rel).read_text(encoding="utf-8")
        assert 'id="enquiry-form"' in src, f"{rel}: no #enquiry-form anchor"
        assert "ipu_form_error_message(" in src or "ipu_page_form_error(" in src, f"{rel}: no error slot"
        assert 'role="alert"' in src, f"{rel}: error slot lacks role=alert"
    btech = (WEB / "b-tech-colleges-under-IP-university.php").read_text(encoding="utf-8")
    assert len(re.findall(r"<form\b", btech)) == 1
    assert re.search(r'<form\b[^>]*class="[^"]*\benquiry-form\b', btech)


def test_app_js_blocks_invalid_phone_submit():
    js = (WEB / "assets/js/app.js").read_text(encoding="utf-8")
    assert "preventDefault()" in js
    assert PHONE_MSG in js


# --- Task 4: thank-you guard + honest copy -------------------------------------------

FORM_SUB = "'event': 'form_submission'"


def _render_thank_you(tmp_path, query, lead_ok, renders=1):
    """Render thank-you.php `renders` times in one session; returns (outputs, lead_ok_after)."""
    code = (
        "ini_set('session.save_path', $argv[1]); ini_set('session.use_cookies', '0');"
        "ob_start(); session_start(); if ($argv[3] === '1') { $_SESSION['lead_ok'] = 1; }"
        "$_SESSION['enh_email'] = 'a@b.co'; $_SESSION['enh_phone'] = '9876543210';"
        "$outs = [];"
        "for ($i = 0; $i < (int)$argv[4]; $i++) {"
        "  $_GET = []; parse_str($argv[2], $_GET);"
        "  ob_start(); include 'thank-you.php'; $outs[] = ob_get_clean();"
        "}"
        "$res = json_encode(['outs' => $outs, 'lead_ok' => isset($_SESSION['lead_ok'])]);"
        "while (ob_get_level()) { ob_end_clean(); } echo $res;"
    )
    out = subprocess.run(["php", "-r", code, "--", str(tmp_path), query,
                          "1" if lead_ok else "0", str(renders)],
                         cwd=WEB, capture_output=True, text=True, check=True).stdout
    data = json.loads(out)
    return data["outs"], data["lead_ok"]


def test_thank_you_no_push_without_session_flag(tmp_path):
    (html,), _ = _render_thank_you(tmp_path, "", lead_ok=False)
    assert FORM_SUB not in html
    assert "enhanced_conversion" not in html
    # src=submit alone (bookmark / shared link) is not enough
    (html,), _ = _render_thank_you(tmp_path, "src=submit", lead_ok=False)
    assert FORM_SUB not in html
    assert "enhanced_conversion" not in html


def test_thank_you_flag_without_src_still_fires_once(tmp_path):
    """Final-review I5: a double-tapped submit lands on the plain /thank-you.php redirect of the
    second POST; the one-shot flag from the first POST must still count the lead, once."""
    (first, second), lead_ok_after = _render_thank_you(tmp_path, "", lead_ok=True, renders=2)
    assert first.count(FORM_SUB) == 1
    assert lead_ok_after is False
    assert FORM_SUB not in second


def test_thank_you_call_links_tagged(tmp_path):
    (html,), _ = _render_thank_you(tmp_path, "", lead_ok=False)
    tags = _tel_tags(html)
    assert sum('data-cta-src="thankyou"' in t for t in tags) == 2
    assert all("data-cta-src=" in t for t in tags), [t for t in tags if "data-cta-src=" not in t]


def test_app_js_blocks_double_submit_and_reenables_on_pageshow():
    js = (WEB / "assets/js/app.js").read_text(encoding="utf-8")
    assert "data-ipu-submitting" in js
    assert "btn.disabled = true" in js and "btn.disabled = false" in js
    assert "addEventListener('pageshow'" in js
    # the disable must not run in the capture phase before sidebar-cta's own btn.disabled check
    i = js.index("form.setAttribute('data-ipu-submitting', '1')")
    assert "e.defaultPrevented" in js[js.rindex("document.addEventListener('submit'", 0, i):i]


def test_thank_you_pushes_once_per_real_lead(tmp_path):
    (first, second), lead_ok_after = _render_thank_you(tmp_path, "src=submit", lead_ok=True, renders=2)
    assert first.count(FORM_SUB) == 1
    assert first.count("'event': 'enhanced_conversion'") == 1
    assert lead_ok_after is False
    # reload of the same URL: flag consumed, nothing fires
    assert FORM_SUB not in second
    assert "enhanced_conversion" not in second


def test_thank_you_honest_copy(tmp_path):
    (html,), _ = _render_thank_you(tmp_path, "src=submit", lead_ok=True)
    low = html.lower()
    for bad in ("within 2 hours", "within minutes", "seat secured", "counsellor"):
        assert bad not in low, bad
    assert "Mon–Sat, 9 AM–7 PM" in html
    assert "Our team will call you back during office hours (Mon–Sat, 9 AM–7 PM)." in html
    assert "Your enquiry goes to an admission expert who knows your course." in html
    assert "Clear next steps" in html
    assert 'href="tel:+919899991342"' in html


def test_thank_you_single_document(tmp_path):
    (html,), _ = _render_thank_you(tmp_path, "", lead_ok=False)
    assert len(re.findall(r"<html\b", html, re.I)) == 1
    assert len(re.findall(r"<!doctype", html, re.I)) == 1
    assert len(re.findall(r"<head\b", html, re.I)) == 1


def test_success_paths_set_lead_ok():
    for rel in ("sendemail.php", "include/form-handler.php"):
        src = (WEB / rel).read_text(encoding="utf-8")
        i = src.index('header("Location: /thank-you.php?src=submit");')
        assert "$_SESSION['lead_ok'] = 1;" in src[max(0, i - 300):i], rel
        assert src.count("$_SESSION['lead_ok']") == 1, rel


# --- Task 5: CTA attribution completeness ---

def _tel_tags(html):
    return re.findall(r'<a\b[^>]*href="tel:[^"]*"[^>]*>', html)


def test_cta_strip_tagged_strip_not_hero():
    for card in ("false", "true"):
        html = _php("$cta_card = " + card + "; include 'include/components/cta-strip.php';")
        tags = _tel_tags(html)
        assert tags and all('data-cta-src="strip"' in t for t in tags)
        assert 'data-cta-src="hero"' not in html


def test_sidebar_enquiry_tel_tagged_sidebar():
    html = _render_with_query("include/components/sidebar-enquiry.php", "")
    tags = _tel_tags(html)
    assert tags and all('data-cta-src="sidebar"' in t for t in tags)


def test_sidebar_cta_tel_tagged_sidebar():
    html = _render_with_query("include/sidebar-cta.php", "")
    tags = _tel_tags(html)
    assert tags and all('data-cta-src="sidebar"' in t for t in tags)


def test_footer_tel_tagged_footer():
    html = _php("include 'include/base-footer.php';")
    tags = _tel_tags(html)
    assert tags and all('data-cta-src="footer"' in t for t in tags)
    assert "+91-9899991342" in html  # visible text unchanged


def _cta_listener_src():
    src = (WEB / "include/base-nav.php").read_text()
    # Phase 1 Task 7 moved the listener into a partial (output unchanged); inline it back.
    src = src.replace("<?php include __DIR__ . '/components/cta-listener.php'; ?>",
                      (WEB / "include/components/cta-listener.php").read_text())
    m = re.search(r"<script>\s*\(function\(\)\{\s*document\.addEventListener\('click'.*?</script>",
                  src, re.S)
    assert m, "delegated CTA listener not found"
    return m.group(0)


def test_listener_reports_untagged_tel_taps():
    js = _cta_listener_src()
    assert "closest('[data-cta-src]')" in js
    assert "closest('a[href^=\"tel:\"]')" in js
    assert "'untagged'" in js
    # one push per click, straight to dataLayer (GTM reads dataLayer; no gtag double-count)
    assert js.count("dataLayer.push(") == 1
    assert "gtag(" not in js


# --- Task 7: PGDM course option + homepage BPIT card --------------------------------

def test_every_course_select_offers_pgdm_after_mba():
    selects_seen = 0
    for rel in PHONE_FILES:
        src = (WEB / rel).read_text(encoding="utf-8")
        for sel in re.findall(r'<select\b[^>]*\bname="course"[^>]*>(.*?)</select>', src, re.S):
            selects_seen += 1
            labels = re.findall(r'<option\b[^>]*>\s*([^<]*?)\s*</option>', sel)
            assert "PGDM" in labels, f"{rel}: course select lacks PGDM"
            assert labels.index("PGDM") == labels.index("MBA") + 1, f"{rel}: PGDM not right after MBA"
    assert selects_seen == 4          # course/index.php uses a free-text course input


def test_homepage_bpit_card_has_no_stock_photo():
    src = (WEB / "index.php").read_text(encoding="utf-8")
    row = re.search(r"\['name' => 'BPIT'.*?\],\n", src).group(0)
    assert "breadcrumbs.jpg" not in row
    html = subprocess.run(["php", "index.php"], cwd=WEB, capture_output=True, text=True).stdout
    card = html[html.index('href="/BPIT.php"'):]
    card = card[:card.index("</a>")]
    assert "<img" not in card and "<picture" not in card
    assert "Bhagwan Parshuram Institute of Technology" in card


# --- Final-review C1: index.php must not fatal before Phase 0 is live ---------------

def test_index_renders_without_form_gates_loaded(tmp_path):
    """Live form-handler.php (pre-Phase-0) does not load form-gates.php. A shim earlier on the
    include_path stands in for it, so index.php's include_once("include/form-handler.php") gets the
    stub and ipu_page_form_error() is never defined."""
    shim = tmp_path / "include"; shim.mkdir()
    (shim / "form-handler.php").write_text(
        "<?php require_once " + repr(str(WEB / "include/image-helper.php")) + ";\n"
        "if (session_status() === PHP_SESSION_NONE) { @session_start(); }\n"
        "$form_error = ''; $form_success = '';\n")
    r = subprocess.run(["php", "-d", f"include_path={tmp_path}:.", "-d", "display_errors=1",
                        "-d", f"session.save_path={tmp_path}",
                        "-r", "$_GET = ['form_error' => 'phone']; include 'index.php'; "
                              "echo function_exists('ipu_page_form_error') ? 'GATES-LOADED' : 'GATES-ABSENT';"],
                       cwd=WEB, capture_output=True, text=True)
    out = r.stdout + r.stderr
    assert "GATES-ABSENT" in out, "shim did not replace form-handler.php"
    assert "Fatal error" not in out and "Uncaught" not in out, out[-2000:]
    assert r.returncode == 0
    assert 'id="enquiry-form"' in out and "</html>" in out
    assert PHONE_MSG not in out          # no message without the helper


# --- Final-review I6: gated submits are never silently dropped ----------------------

import shutil


def _sendemail_sandbox(tmp_path):
    """Copy sendemail.php + helpers into tmp so fallback/rate files never touch the repo."""
    box = tmp_path / "site"
    (box / "include").mkdir(parents=True)
    shutil.copy(WEB / "sendemail.php", box / "sendemail.php")
    shutil.copytree(WEB / "include/helpers", box / "include/helpers")
    return box


def _post_sendemail(box, post, session=None, remote_addr="203.0.113.7"):
    mail_log = box / "mail.log"
    sessdir = box / "sess"; sessdir.mkdir(exist_ok=True)
    code = (
        "ini_set('session.save_path', $argv[1]); ini_set('session.use_cookies', '0');"
        "session_start(); foreach (json_decode($argv[3], true) as $k => $v) { $_SESSION[$k] = $v; }"
        "$_SERVER['REQUEST_METHOD'] = 'POST'; $_SERVER['REMOTE_ADDR'] = $argv[4];"
        "$_POST = json_decode($argv[2], true);"
        "include 'sendemail.php';"
    )
    subprocess.run(["php", "-d", f"sendmail_path=cat >> {mail_log}", "-r", code, "--",
                    str(sessdir), json.dumps(post), json.dumps(session or {}),
                    remote_addr], cwd=box, capture_output=True, text=True, check=True)
    fb = box / "include/.private/leads-fallback.jsonl"
    lines = [json.loads(l) for l in fb.read_text().splitlines()] if fb.exists() else []
    return lines, (mail_log.read_text() if mail_log.exists() else "")


LEAD = {"name": "Test Lead", "phone": "+91 98765 43210", "course": "MBA", "page_url": "/BPIT.php"}


def test_time_gate_saves_and_mails_check_copy(tmp_path):
    import time
    box = _sendemail_sandbox(tmp_path)
    lines, mail = _post_sendemail(box, LEAD, session={"form_loaded_at": int(time.time())})
    assert [l["_reason"] for l in lines] == ["time_gate"]
    assert lines[0]["phone"] == "+91 98765 43210"
    assert "Subject: [CHECK: time-gate] New Enquiry: Test Lead - MBA" in mail
    assert "Phone: 9876543210" in mail
    assert mail.count("Subject:") == 1          # no normal lead mail on this path


def test_time_gate_prefers_session_over_client_clock(tmp_path):
    import time
    box = _sendemail_sandbox(tmp_path)
    # client clock 1 s "old" would gate; the session (server) says the page loaded 60 s ago
    post = dict(LEAD, form_loaded_at=str(int(time.time()) - 1), phone="")
    lines, _ = _post_sendemail(box, post, session={"form_loaded_at": int(time.time()) - 60})
    assert all(l["_reason"] != "time_gate" for l in lines)


def test_time_gate_without_phone_does_not_mail(tmp_path):
    import time
    box = _sendemail_sandbox(tmp_path)
    lines, mail = _post_sendemail(box, dict(LEAD, phone=""), session={"form_loaded_at": int(time.time())})
    assert [l["_reason"] for l in lines] == ["time_gate"]
    assert mail == ""


def _prime_rate_limit(box, ip):
    import hashlib, time
    d = box / "include/.private"; d.mkdir(parents=True, exist_ok=True)
    now = int(time.time())
    (d / f"rate-{hashlib.sha256(ip.encode()).hexdigest()}.txt").write_text(",".join(str(now - i) for i in range(5)))


def test_rate_limited_submit_with_phone_is_saved(tmp_path):
    box = _sendemail_sandbox(tmp_path)
    _prime_rate_limit(box, "203.0.113.7")
    lines, mail = _post_sendemail(box, LEAD)
    assert [l["_reason"] for l in lines] == ["rate_limit"]
    assert lines[0]["name"] == "Test Lead" and lines[0]["source"] == "/BPIT.php"
    assert mail == ""


def test_rate_limited_submit_without_phone_is_not_saved(tmp_path):
    box = _sendemail_sandbox(tmp_path)
    _prime_rate_limit(box, "203.0.113.7")
    lines, _ = _post_sendemail(box, dict(LEAD, phone=""))
    assert lines == []


def test_loaded_at_session_wins_over_posted():
    assert _loaded_at(-1, -60) == -60


# --- Final-review I3: app.js is cached 30 days; its URL must carry a version -------

def test_app_js_reference_is_cache_busted():
    refs = []
    for p in WEB.rglob("*.php"):
        if "/.private/" in str(p):
            continue
        refs += [(p.relative_to(WEB).as_posix(), m) for m in
                 re.findall(r'src="[^"]*assets/js/app\.js[^"]*"', p.read_text(encoding="utf-8", errors="ignore"))]
    assert refs, "no app.js reference found"
    for rel, m in refs:
        assert "app.js?v=20261129" in m, (rel, m)


# --- Final-review minor 13: lead Source has no leftover form_error ------------------

def test_strip_form_error_from_source():
    f = lambda u: _php("require 'include/helpers/form-gates.php'; echo ipu_strip_form_error($argv[1]);", u)
    assert f("/BPIT.php?form_error=phone") == "/BPIT.php"
    assert f("/BPIT.php?form_error=phone#enquiry-form") == "/BPIT.php"
    assert f("/x.php?utm_source=g&form_error=fields&gclid=1") == "/x.php?utm_source=g&gclid=1"
    assert f("/x.php?utm_source=g") == "/x.php?utm_source=g"
    assert f("/x.php") == "/x.php"
    for rel in ("sendemail.php", "include/form-handler.php"):
        assert "ipu_strip_form_error(" in (WEB / rel).read_text(encoding="utf-8"), rel



# --- Re-review N1/N6: the [CHECK] mail cannot be used as a mail cannon ---------------

def _gated(box, post, ip):
    import time
    return _post_sendemail(box, post, session={"form_loaded_at": int(time.time())}, remote_addr=ip)


def test_junk_phone_gated_posts_send_no_mail(tmp_path):
    box = _sendemail_sandbox(tmp_path)
    for i in range(12):
        lines, mail = _gated(box, dict(LEAD, phone=f"junk{i}"), f"198.51.100.{i}")
    assert mail.count("Subject:") == 0
    assert len(lines) == 12 and all(l["_reason"] == "time_gate" for l in lines)


def test_valid_phone_gated_posts_capped_per_ip(tmp_path):
    box = _sendemail_sandbox(tmp_path)
    for i in range(8):
        _, mail = _gated(box, dict(LEAD, phone=f"98765432{i:02d}"), "203.0.113.50")
    assert mail.count("Subject: [CHECK: time-gate]") == 5
    # the gated submits used up this IP's limit: a normal submit now is rate-limited (saved, not mailed)
    lines, mail2 = _post_sendemail(box, dict(LEAD, phone="9876500000"), remote_addr="203.0.113.50")
    assert lines[-1]["_reason"] == "rate_limit" and mail2.count("Subject:") == 5


def test_check_mails_capped_site_wide_per_hour(tmp_path):
    box = _sendemail_sandbox(tmp_path)
    for i in range(23):
        _, mail = _gated(box, dict(LEAD, phone=f"98765432{i:02d}"), f"192.0.2.{i}")
    assert mail.count("Subject: [CHECK: time-gate]") == 20


def test_gated_fallback_fields_capped_at_200(tmp_path):
    box = _sendemail_sandbox(tmp_path)
    _prime_rate_limit(box, "203.0.113.7")
    lines, _ = _post_sendemail(box, dict(LEAD, name="x" * 5000, page_url="/" + "y" * 5000))
    assert lines[-1]["_reason"] == "rate_limit"
    assert len(lines[-1]["name"]) == 200 and len(lines[-1]["source"]) == 200



def test_app_js_lock_times_out_and_restores_own_label():
    js = (WEB / "assets/js/app.js").read_text(encoding="utf-8")
    assert "15000" in js and "unlockForm(form); }, 15000)" in js
    assert "data-ipu-label" in js
    assert "Request a Callback" not in js      # no hard-coded label
