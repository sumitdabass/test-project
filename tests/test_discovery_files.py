import re
import xml.etree.ElementTree as ET
from pathlib import Path

WEB = Path(__file__).resolve().parents[1] / "website_download"
NEW = ["mait-cutoff.php", "msit-cutoff.php", "mbs-college-admission.php", "ipu-colleges-in-dwarka.php"]


def test_sitemap_is_well_formed_unique_and_has_new_pages():
    tree = ET.parse(WEB / "sitemap.xml")
    locs = [e.text.strip() for e in tree.iter() if e.tag.endswith("loc")]
    assert len(locs) == len(set(locs)), "duplicate sitemap URLs"
    for p in NEW:
        assert f"https://ipu.co.in/{p}" in locs, p
    for loc in locs:
        assert loc.startswith("https://ipu.co.in/"), loc


def test_llms_txt_lists_new_pages():
    text = (WEB / "llms.txt").read_text()
    for p in NEW:
        assert f"https://ipu.co.in/{p}" in text or f"/{p}" in text, p


def test_llms_txt_does_not_place_usar_in_dwarka():
    text = (WEB / "llms.txt").read_text()
    m = re.search(r"### [^\n]*\(USAR\)\nURL:[^\n]*\nLocation: ([^\n]*)", text)
    assert m and "Surajmal Vihar" in m.group(1), m and m.group(1)
    assert "Dwarka" not in m.group(1)


def test_every_new_page_has_at_least_three_inbound_links():
    import re as _re
    pages = list(WEB.glob("*.php"))
    for p in NEW:
        hits = [q.name for q in pages if q.name != p and _re.search(rf"""(href=["']|'url' => ')/?{_re.escape(p)}""", q.read_text())]
        assert len(hits) >= 3, (p, hits)


def test_every_indexable_page_is_in_the_sitemap_with_a_date():
    import re
    t = (WEB / "sitemap.xml").read_text()
    entries = re.findall(r"<url>.*?</url>", t, re.S)
    assert all(re.search(r"<lastmod>\d{4}-\d\d-\d\d</lastmod>", e) for e in entries)
    locs = set(re.findall(r"<loc>https://ipu\.co\.in/([^<]*)</loc>", t))
    assert not any(u.startswith("lp/") for u in locs)       # ad pages are noindex
    for p in WEB.glob("*.php"):
        s = p.read_text(errors="replace")
        can = re.search(r'rel="canonical" href="https://ipu\.co\.in/([^"]*)"', s)
        if not can or can.group(1) != p.name or re.search(r"noindex", s):
            continue
        if re.search(r"R301|Redirect(Match|Permanent)?\b[^\n]*" + re.escape(p.name), (WEB / ".htaccess").read_text(errors="replace")) and p.name not in locs:
            continue
        assert p.name in locs, p.name
