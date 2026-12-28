"""Owner, 2026-12-28: no visible "Last Updated ... By IPU Admission Team" line on the site."""
import subprocess
from pathlib import Path

WEB = Path(__file__).resolve().parents[1] / "website_download"


def test_shared_line_prints_nothing():
    r = subprocess.run(["php", "-r", "$last_updated='2026-12-27'; include 'include/components/last-updated.php';"], cwd=WEB, capture_output=True, text=True)
    assert r.returncode == 0 and r.stdout.strip() == ""


def test_no_page_prints_its_own_copy():
    for p in WEB.rglob("*.php"):
        if p.name in ("last-updated.php", "privacy-policy.php"):    # the policy keeps its own date
            continue
        assert "Last Updated:" not in p.read_text(errors="replace"), p
