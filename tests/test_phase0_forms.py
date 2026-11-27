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
            assert m and int(m.group(1)) >= 16, f"{rel}: maxlength < 16 in {tag}"
            assert 'pattern="[6-9][0-9]{9}"' not in tag, f"{rel}: 10-digit pattern still present"
            assert 'inputmode="tel"' in tag, f"{rel}: inputmode=tel missing"


def test_app_js_no_ten_digit_truncation():
    js = (WEB / "assets/js/app.js").read_text(encoding="utf-8")
    assert ".slice(0, 10)" not in js
    assert "window.ipuNormalizePhone" in js
