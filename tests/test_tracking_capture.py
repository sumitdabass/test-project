"""Phase 1 Task 7b: gclid/UTM capture on leads + E.164 phone for enhanced conversions (spec C6/G6).

Pins: every enquiry form carries hidden gclid + utm_source/medium/campaign/term inputs (server-rendered
empty, filled by app.js); sendemail.php / form-handler.php sanitise them (control chars stripped, <= 200
chars, HTML-escaped) and add GCLID:/UTM: mail lines only when non-empty plus Sheet payload keys; thank-you
hashes the phone as +91XXXXXXXXXX. No test sends real mail or calls the real Apps Script URL.
"""
import hashlib
import json
import os
import re
import shutil
import socket
import subprocess
import time
import urllib.request
from pathlib import Path

import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
TRACK_FIELDS = ["gclid", "utm_source", "utm_medium", "utm_campaign", "utm_term"]
SHEET_URL = "https://script.google.com/macros/s/AKfycbz_8geQQfgTGW5FT6kVahb7KeVGh0EGyIBzKvwcISjqA0ZN7GhALp9jXqTGN0iqiQaQvw/exec"


def _php(code, *args):
    return subprocess.run(["php", "-r", code, "--", *args], cwd=WEB,
                          capture_output=True, text=True, check=True).stdout


# ── forms carry the hidden inputs ──────────────────────────────────────────────

def _free_port():
    s = socket.socket(); s.bind(("127.0.0.1", 0)); p = s.getsockname()[1]; s.close(); return p


@pytest.fixture(scope="module")
def srv():
    port = _free_port()
    env = dict(os.environ); env["IPU_LP_NOW"] = "2026-11-30T10:00"
    proc = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", str(WEB)], env=env, cwd=WEB,
                            stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    base = f"http://127.0.0.1:{port}"
    for _ in range(50):
        try:
            urllib.request.urlopen(base + "/robots.txt", timeout=1); break
        except Exception:
            time.sleep(0.1)
    yield base
    proc.terminate(); proc.wait()


def _get(base, path):
    with urllib.request.urlopen(base + "/" + path, timeout=15) as r:
        return r.read().decode("utf-8", "replace")


def _forms(html):
    return re.findall(r'<form\b[^>]*\benquiry-form\b[^>]*>.*?</form>', html, re.S)


def _assert_tracking_inputs(form, where):
    for name in TRACK_FIELDS:
        tags = re.findall(rf'<input\b[^>]*\bname="{name}"[^>]*>', form)
        assert len(tags) == 1, f"{where}: {len(tags)} x {name}"
        assert 'type="hidden"' in tags[0] and 'value=""' in tags[0], f"{where}: {tags[0]}"


@pytest.mark.parametrize("path,count", [
    ("BPIT.php", 1),                                  # sidebar-enquiry.php
    ("course/index.php", 1),
    ("b-tech-colleges-under-IP-university.php", 1),
    ("lp/mba-admission.php", 2),                      # #enquiry-form + #enquiry-form-footer
    ("lp/pgdm-admission.php", 2),
    ("lp/management-quota.php", 2),
])
def test_rendered_forms_carry_tracking_inputs(srv, path, count):
    forms = _forms(_get(srv, path))
    assert len(forms) == count, path
    for f in forms:
        _assert_tracking_inputs(f, path)


def test_sidebar_cta_carries_tracking_inputs():
    html = _php("$_SERVER['REQUEST_URI'] = '/x.php'; include 'include/sidebar-cta.php';")
    forms = _forms(html)
    assert len(forms) == 1
    _assert_tracking_inputs(forms[0], "sidebar-cta")


def test_tracking_inputs_ignore_query_string():
    """Server renders them empty (pages are edge-cached); a ?gclid= is never echoed into HTML."""
    html = _php("$_GET = ['gclid' => '\"><script>x</script>']; $_SERVER['REQUEST_URI'] = '/x.php';"
                "include 'include/components/sidebar-enquiry.php';")
    assert "<script>x" not in html
    _assert_tracking_inputs(_forms(html)[0], "sidebar-enquiry")


# ── app.js fills them ──────────────────────────────────────────────────────────

def _js():
    return (WEB / "assets/js/app.js").read_text(encoding="utf-8")


def test_app_js_fills_tracking_fields():
    js = _js()
    for name in TRACK_FIELDS:
        assert f"'{name}'" in js, name
    assert "_gcl_aw" in js
    assert "sessionStorage" in js
    # storage access is guarded (Safari private mode / blocked storage throws)
    calls = [l for l in js.splitlines() if "sessionStorage." in l]
    assert calls and all("try {" in l and "catch" in l for l in calls), calls
    # index.php's hero form is not edited this phase: app.js adds any missing input
    assert "createElement('input')" in js


def test_app_js_reference_bumped():
    refs = []
    for p in WEB.rglob("*.php"):
        if "/.private/" in str(p):
            continue
        refs += re.findall(r'src="[^"]*assets/js/app\.js[^"]*"', p.read_text(encoding="utf-8", errors="ignore"))
    assert len(refs) == 2, refs   # base-footer.php + paid-lander.php
    assert all("app.js?v=20261128" in r for r in refs), refs


def _run_app_js_fill(url, cookie="", stored=None):
    """Execute app.js's tracking block in node with a minimal DOM stub; returns filled values."""
    if not shutil.which("node"):
        pytest.skip("node not installed")
    js = _js()
    start = js.index("// ===== Lead attribution")
    end = js.index("// ===== end lead attribution")
    harness = r"""
const fields = {};
function mkInput(name){ const el = {name, value:'', type:'hidden', setAttribute(k,v){ this[k]=v; }}; fields[name]=el; return el; }
const form = {
  _inputs: {},
  querySelector(sel){ const m = sel.match(/name="([^"]+)"/); return m ? (this._inputs[m[1]] || null) : null; },
  appendChild(el){ this._inputs[el.name] = el; fields[el.name] = el; },
};
const store = Object.assign({}, STORED);
global.window = { location: { search: new URL(URL_).search } };
global.sessionStorage = { getItem(k){ return k in store ? store[k] : null; }, setItem(k,v){ store[k]=String(v); } };
global.document = {
  cookie: COOKIE,
  querySelectorAll(sel){ return [form]; },
  createElement(tag){ return mkInput(''); },
};
global.URLSearchParams = URLSearchParams;
BODY
const out = {}; for (const k in fields) out[k] = fields[k].value; out.__store = store;
console.log(JSON.stringify(out));
"""
    harness = (harness.replace("BODY", js[start:end])
               .replace("URL_", json.dumps(url)).replace("COOKIE", json.dumps(cookie))
               .replace("STORED", json.dumps(stored or {})))
    # createElement returns a nameless input; app.js sets .name before appendChild
    out = subprocess.run(["node", "-e", harness], capture_output=True, text=True, check=True).stdout
    return json.loads(out)


def test_app_js_fill_from_query():
    v = _run_app_js_fill("https://ipu.co.in/lp/mba-admission.php?gclid=ABC123&utm_source=google&utm_term=ipu+mba")
    assert v["gclid"] == "ABC123"
    assert v["utm_source"] == "google"
    assert v["utm_term"] == "ipu mba"
    assert v["utm_medium"] == ""


def test_app_js_fill_from_gcl_aw_cookie():
    v = _run_app_js_fill("https://ipu.co.in/BPIT.php", cookie="x=1; _gcl_aw=GCL.1732700000.CjwKCAiA-xyz_1; y=2")
    assert v["gclid"] == "CjwKCAiA-xyz_1"


def test_app_js_first_touch_persists_across_pages():
    first = _run_app_js_fill("https://ipu.co.in/lp/mba-admission.php?gclid=FIRST&utm_source=google")
    second = _run_app_js_fill("https://ipu.co.in/BPIT.php", stored=first["__store"])
    assert second["gclid"] == "FIRST" and second["utm_source"] == "google"
    # first touch wins over a later different click
    third = _run_app_js_fill("https://ipu.co.in/x.php?gclid=SECOND", stored=first["__store"])
    assert third["gclid"] == "FIRST"


# ── server-side sanitising ─────────────────────────────────────────────────────

def _fields(post, fallback_url=""):
    return json.loads(_php("require 'include/helpers/tracking.php';"
                           "echo json_encode(ipu_tracking_fields(json_decode($argv[1], true), $argv[2]));",
                           json.dumps(post), fallback_url))


def test_tracking_fields_strip_crlf_and_control_chars():
    f = _fields({"gclid": "abc\r\nBcc: evil@x.com", "utm_source": "goo\x00gle\t"})
    assert f["gclid"] == "abcBcc: evil@x.com"
    assert "\r" not in f["gclid"] and "\n" not in f["gclid"]
    assert f["utm_source"] == "google"


def test_tracking_fields_cap_200_and_escape():
    f = _fields({"gclid": "a" * 500, "utm_campaign": "<b>x</b>", "utm_term": ["array"]})
    assert f["gclid"] == "a" * 200
    assert f["utm_campaign"] == "&lt;b&gt;x&lt;/b&gt;"
    assert f["utm_term"] == ""          # non-scalar ignored


def test_tracking_fields_fall_back_to_page_url_query():
    f = _fields({"gclid": ""}, "/lp/mba-admission.php?gclid=FROMURL&utm_medium=cpc")
    assert f["gclid"] == "FROMURL" and f["utm_medium"] == "cpc"
    f = _fields({"gclid": "POSTED"}, "/x.php?gclid=FROMURL")
    assert f["gclid"] == "POSTED"


# ── sendemail.php end to end (mail to a file, Sheet URL pointed at a closed port) ──

def _sandbox(tmp_path):
    box = tmp_path / "site"
    (box / "include").mkdir(parents=True)
    src = (WEB / "sendemail.php").read_text(encoding="utf-8")
    assert SHEET_URL in src, "Sheet URL changed: update the test so it never calls the real script"
    (box / "sendemail.php").write_text(src.replace(SHEET_URL, "http://127.0.0.1:9/exec"), encoding="utf-8")
    shutil.copytree(WEB / "include/helpers", box / "include/helpers")
    return box


def _post(box, post):
    mail_log = box / "mail.log"
    sess = box / "sess"; sess.mkdir(exist_ok=True)
    code = (
        "ini_set('session.save_path', $argv[1]); ini_set('session.use_cookies', '0');"
        "session_start(); $_SESSION['form_loaded_at'] = time() - 60;"
        "$_SERVER['REQUEST_METHOD'] = 'POST'; $_SERVER['REMOTE_ADDR'] = '203.0.113.9';"
        "$_POST = json_decode($argv[2], true); include 'sendemail.php';"
    )
    subprocess.run(["php", "-d", f"sendmail_path=cat >> {mail_log}", "-r", code, "--",
                    str(sess), json.dumps(post)], cwd=box, capture_output=True, text=True, check=True)
    fb = box / "include/.private/leads-fallback.jsonl"
    lines = [json.loads(l) for l in fb.read_text().splitlines()] if fb.exists() else []
    return (mail_log.read_text() if mail_log.exists() else ""), lines


LEAD = {"name": "Track Lead", "phone": "9876500011", "course": "MBA", "page_url": "/lp/mba-admission.php"}


def test_sendemail_mail_has_gclid_and_utm_lines(tmp_path):
    box = _sandbox(tmp_path)
    mail, fb = _post(box, dict(LEAD, gclid="Cj0KCQ\r\nBcc: x@evil.com", utm_source="google",
                               utm_medium="cpc", utm_campaign="mba-2027", utm_term="x" * 300))
    assert "Subject: New Enquiry: Track Lead - MBA" in mail
    assert "GCLID: Cj0KCQBcc: x@evil.com\r\n" in mail or "GCLID: Cj0KCQBcc: x@evil.com\n" in mail
    assert "\nBcc:" not in mail
    m = re.search(r"UTM: ([^\r\n]*)", mail)
    assert m and "source=google" in m.group(1) and "medium=cpc" in m.group(1) and "campaign=mba-2027" in m.group(1)
    assert "term=" + "x" * 200 in m.group(1) and "x" * 201 not in m.group(1)
    # Sheet is unreachable here, so the lead is in the fallback file with the tracking keys
    rec = [l for l in fb if l["_reason"] == "delivery_failure"][0]
    assert rec["gclid"] == "Cj0KCQBcc: x@evil.com" and rec["utm_campaign"] == "mba-2027"


def test_sendemail_mail_omits_empty_tracking_lines(tmp_path):
    box = _sandbox(tmp_path)
    mail, _ = _post(box, dict(LEAD, phone="9876500012", gclid="", utm_source=""))
    assert "Subject: New Enquiry" in mail
    assert "GCLID:" not in mail and "UTM:" not in mail


def test_sheet_payload_and_form_handler_wiring():
    send = (WEB / "sendemail.php").read_text(encoding="utf-8")
    fh = (WEB / "include/form-handler.php").read_text(encoding="utf-8")
    for src, rel in ((send, "sendemail.php"), (fh, "form-handler.php")):
        assert "ipu_tracking_fields(" in src, rel
        assert "ipu_tracking_mail_lines(" in src, rel
        payload = src[src.index("json_encode(["): src.index("]);", src.index("json_encode(["))]
        assert "$tracking" in payload, rel       # + spread of gclid/utm_* keys
    # form-handler no longer reads raw, unstripped utm_* values
    assert "$_POST['utm_source']" not in fh


def test_form_handler_mail_has_gclid(tmp_path):
    box = tmp_path / "site"; (box / "include").mkdir(parents=True)
    src = (WEB / "include/form-handler.php").read_text(encoding="utf-8")
    assert SHEET_URL in src
    (box / "include/form-handler.php").write_text(src.replace(SHEET_URL, "http://127.0.0.1:9/exec"))
    shutil.copytree(WEB / "include/helpers", box / "include/helpers")
    shutil.copy(WEB / "include/image-helper.php", box / "include/image-helper.php")
    mail_log = box / "mail.log"; sess = box / "sess"; sess.mkdir()
    code = (
        "ini_set('session.save_path', $argv[1]); ini_set('session.use_cookies', '0');"
        "session_start(); $_SESSION['form_loaded_at'] = time() - 60;"
        "$_SERVER['REQUEST_METHOD'] = 'POST'; $_SERVER['REMOTE_ADDR'] = '203.0.113.9';"
        "$_SERVER['REQUEST_URI'] = '/b-tech-colleges-under-IP-university.php';"
        "$_POST = json_decode($argv[2], true); include 'include/form-handler.php';"
    )
    subprocess.run(["php", "-d", f"sendmail_path=cat >> {mail_log}", "-r", code, "--", str(sess),
                    json.dumps(dict(LEAD, phone="9876500013", gclid="GC\nL", utm_source="google"))],
                   cwd=box, capture_output=True, text=True, check=True)
    mail = mail_log.read_text()
    assert "GCLID: GCL" in mail
    assert "UTM: source=google" in mail


# ── thank-you: E.164 phone, hashed ─────────────────────────────────────────────

def _thank_you(tmp_path, phone, email="", lead_ok=True):
    code = (
        "ini_set('session.save_path', $argv[1]); ini_set('session.use_cookies', '0');"
        "ob_start(); session_start(); if ($argv[2] === '1') { $_SESSION['lead_ok'] = 1; }"
        "$_SESSION['enh_email'] = $argv[3]; $_SESSION['enh_phone'] = $argv[4];"
        "ob_start(); include 'thank-you.php'; $o = ob_get_clean();"
        "while (ob_get_level()) { ob_end_clean(); } echo $o;"
    )
    return subprocess.run(["php", "-r", code, "--", str(tmp_path), "1" if lead_ok else "0", email, phone],
                          cwd=WEB, capture_output=True, text=True, check=True).stdout


def _sha(s):
    return hashlib.sha256(s.encode()).hexdigest()


def test_thank_you_phone_is_e164_before_hashing(tmp_path):
    html = _thank_you(tmp_path, "9876543210", "A@B.co")
    assert _sha("+919876543210") in html
    assert _sha("9876543210") not in html
    assert _sha("a@b.co") in html
    # no plaintext PII in the page source
    assert "9876543210" not in html and "A@B.co" not in html
    # user data is on the form_submission push, so the Ads tag firing on that event can read it
    push = re.search(r"dataLayer\.push\((\{[^;]*'event': 'form_submission'[^;]*)\);", html)
    assert push and _sha("+919876543210") in push.group(1)
    assert html.count("'event': 'enhanced_conversion'") == 1


def test_thank_you_invalid_phone_dropped(tmp_path):
    html = _thank_you(tmp_path, "12345", "")
    assert "sha256_phone_number" not in html
    assert "'event': 'enhanced_conversion'" not in html


def test_thank_you_no_user_data_without_lead(tmp_path):
    html = _thank_you(tmp_path, "9876543210", "a@b.co", lead_ok=False)
    assert _sha("+919876543210") not in html
    assert "enhanced_conversion" not in html


def test_e164_helper():
    out = _php("require 'include/helpers/tracking.php';"
               "echo json_encode(array_map('ipu_e164_phone', ['9876543210', '+91 98765 43210', '12345', '']));")
    assert json.loads(out) == ["+919876543210", "+919876543210", "", ""]
