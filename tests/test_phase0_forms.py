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
