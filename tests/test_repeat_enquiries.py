"""Owner 2026-12-26: a phone that enquires again reaches the mail and Sheet marked REPEAT, with no second conversion."""
import json
import re
import shutil
import subprocess
import time

import pytest

from test_tracking_capture import WEB, _sheet_config, sheet_capture  # noqa: F401

HANDLERS = {"sendemail.php": "sendemail.php", "form-handler": "include/form-handler.php"}


@pytest.fixture(params=sorted(HANDLERS))
def site(request, tmp_path, sheet_capture):  # noqa: F811
    url, bodies = sheet_capture
    box = tmp_path / "site"; (box / "include").mkdir(parents=True); (box / "sess").mkdir()
    rel = HANDLERS[request.param]
    src = (WEB / rel).read_text(encoding="utf-8")     # the php CLI drops headers: record the redirect instead
    src, n = re.subn(r'header\(("Location: [^"]*")\);', r"$GLOBALS['loc'][] = \1;", src)
    assert n >= 4
    (box / rel).write_text(src, encoding="utf-8")
    shutil.copytree(WEB / "include/helpers", box / "include/helpers")
    shutil.copy(WEB / "include/image-helper.php", box / "include/image-helper.php")
    _sheet_config(box, url)

    def post(phone, cookie=None, submitted=()):
        """Each call is a fresh session, like a new visit. Returns the session and headers the visitor ends with."""
        code = (
            "ini_set('session.save_path', $argv[1]); ini_set('session.use_cookies', '0');"
            "session_start(); $_SESSION['form_loaded_at'] = time() - 60; $_SESSION['submitted_phones'] = json_decode($argv[3], true);"
            "$_SERVER['REQUEST_METHOD'] = 'POST'; $_SERVER['REMOTE_ADDR'] = '203.0.113.9'; $_SERVER['REQUEST_URI'] = '/x.php';"
            "$_COOKIE = json_decode($argv[4], true); $_POST = json_decode($argv[2], true);"
            "register_shutdown_function(function () { file_put_contents('out.json', json_encode(['s' => $_SESSION, 'h' => $GLOBALS['loc'] ?? []])); });"
            f"include '{rel}';"
        )
        lead = {"name": "Asha Rao", "phone": phone, "course": "MBA", "page_url": "/x.php"}
        subprocess.run(["php", "-d", f"sendmail_path=cat >> {box}/mail.log", "-r", code, "--", str(box / "sess"),
                        json.dumps(lead), json.dumps(list(submitted)), json.dumps(cookie or {})],
                       cwd=box, capture_output=True, text=True, check=True)
        out = json.loads((box / "out.json").read_text())
        return out["s"], out["h"]

    def age(seconds):
        """Move every logged phone back in time."""
        for log in (box / "include/.private").glob("*"):
            if "phone" in log.name:
                log.write_text(re.sub(r"\b1\d{9}\b", str(int(time.time()) - seconds), log.read_text()))

    mails = lambda: (box / "mail.log").read_text() if (box / "mail.log").exists() else ""
    return box, post, age, mails, bodies


def test_new_enquiry_is_a_conversion_and_a_double_click_is_ignored(site):
    _, post, _, mails, bodies = site
    s, loc = post("9876500101")
    assert s.get("lead_ok") and loc and "src=submit" in loc[0]
    s, loc = post("9876500101")                       # seconds later, new session
    assert not s.get("lead_ok") and loc and "src=submit" not in loc[0]
    assert len(bodies) == 1 and mails().count("Subject:") == 1


@pytest.mark.parametrize("days", [0.01, 3])
def test_later_repeat_is_delivered_marked_and_not_a_conversion(site, days):
    _, post, age, mails, bodies = site
    post("9876500102"); age(int(days * 86400))
    s, loc = post("9876500102")
    assert len(bodies) == 2 and json.loads(bodies[1])["name"] == "[REPEAT] Asha Rao"
    assert json.loads(bodies[0])["name"] == "Asha Rao"
    assert "Subject: REPEAT Enquiry: Asha Rao - MBA" in mails()
    assert not s.get("lead_ok") and "src=submit" not in loc[0]
    post("9876500102")                                # double click on the repeat
    assert len(bodies) == 2


def test_after_seven_days_it_is_a_new_enquiry(site):
    _, post, age, mails, bodies = site
    post("9876500103"); age(8 * 86400)
    s, _ = post("9876500103")
    assert s.get("lead_ok") and json.loads(bodies[1])["name"] == "Asha Rao" and "REPEAT" not in mails()


def test_same_browser_session_is_also_a_repeat(site):
    _, post, _, _, bodies = site
    s, _ = post("9876500104", submitted=["9876500104"])
    assert json.loads(bodies[0])["name"].startswith("[REPEAT] ") and not s.get("lead_ok")


def test_repeat_is_kept_on_the_server_when_the_sheet_fails(site):
    box, post, age, _, _ = site
    post("9876500105"); age(3600); (box / "include/.private/lead-sheet.json").unlink()
    post("9876500105")
    rows = [json.loads(l) for l in (box / "include/.private/leads-fallback.jsonl").read_text().splitlines()]
    assert [r["phone"] for r in rows if r["_reason"] == "delivery_failure"] == ["9876500105"]
