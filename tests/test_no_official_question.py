"""Owner, 2026-12-28: no "is this the official website/helpline" question anywhere; the disclosure sits only in the
footer (and the privacy policy), marked data-nosnippet, and not in the files written for AI tools."""
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"


def test_no_official_site_question():
    pat = re.compile(r"\bis (?:this|it|ipu\.co\.in)\b[^?<\"]{0,60}\bofficial\b[^?<\"]{0,60}\?", re.I)
    for p in list(WEB.rglob("*.php")) + list((ROOT / "content").rglob("*.md")) + [WEB / "llms.txt"]:
        assert not pat.search(p.read_text(errors="replace")), p


def test_disclosure_is_footer_only():
    foot = (WEB / "include/base-footer.php").read_text()
    assert foot.count("Not affiliated with GGSIPU") == 1 and "<div data-nosnippet><p" in foot
    for f in ("llms.txt", "api/agent-data.php"):
        t = (WEB / f).read_text().lower()
        assert "not affiliated" not in t and "admission guidance service" in t and "official admission guid" not in t
