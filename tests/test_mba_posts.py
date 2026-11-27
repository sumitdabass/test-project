"""Phase 1 Task 6: evergreen IPU MBA posts.

Each post renders on the unified shell (200 OK, one H1, exactly one form posting to
sendemail.php), keeps the IPU trust bar (these are IPU MBA posts, not PGDM pages),
carries Article + FAQPage JSON-LD built from the visible FAQ (no phone number in answers),
links a source for every fee or dated step, never links to the paid landers (/lp/),
is listed in blog.php under MBA, and links back to the MBA hub.
"""
import html as _html
import json
import re
import socket
import subprocess
import time
import urllib.error
import urllib.request
from pathlib import Path

import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
PHONE = "9899991342"
HUB = "/mba-admission-ip-university.php"

PAGES = [
    "is-cat-compulsory-for-ipu-mba.php",
    "ipu-mba-through-cuet-pg.php",
    "ipu-mba-counselling-rounds-explained.php",
    "ipu-mba-application-form-guide.php",
    "usms-vs-mait-vs-msi-mba.php",
]

MONTHS = r"(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\.?"
FACT_RE = re.compile(rf"Rs\.?\s?\d|\b\d{{1,2}}\.\d{{2}}\.20\d\d\b|\b{MONTHS}\s+20\d\d\b")

# official PDFs (include/data/mba-2026-official.php source_urls)
ROUND1 = "202607011911227585.pdf"
ROUND1_RESULT = "202607101223656253.pdf"
ROUND2 = "202607221516002588.pdf"
SPOT = "20260813832858778.pdf"
CUET_MERIT = "202608251372057596.pdf"
FINAL_OFFLINE = "202609131169792341.pdf"
VACANCY = "202609131605798467.pdf"
CUTOFF_2025 = "202509011281367694.pdf"
BROCHURE_CH14 = "br280126pgprg/ch14.pdf"


def _free_port():
    s = socket.socket(); s.bind(("127.0.0.1", 0)); p = s.getsockname()[1]; s.close(); return p


@pytest.fixture(scope="module")
def server():
    port = _free_port()
    proc = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", str(WEB)],
                            stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, cwd=WEB)
    base = f"http://127.0.0.1:{port}"
    for _ in range(50):
        try:
            urllib.request.urlopen(base + "/robots.txt", timeout=1); break
        except urllib.error.HTTPError:
            break
        except Exception:
            time.sleep(0.1)
    yield base
    proc.terminate(); proc.wait()


_cache = {}


def _get(server, page):
    if page not in _cache:
        with urllib.request.urlopen(f"{server}/{page}", timeout=20) as r:
            assert r.status == 200
            _cache[page] = r.read().decode("utf-8", "replace")
    return _cache[page]


def _jsonld(html):
    return [json.loads(m) for m in re.findall(r'<script type="application/ld\+json">(.*?)</script>', html, re.S)]


def _main(html):
    """Page body from the body grid to the related-guides block, without scripts or the sidebar form."""
    body = html.rsplit("</head>", 1)[1]
    main = body[body.index('class="ipu-body"'):body.index("Related Guides")]
    main = re.sub(r"<script\b.*?</script>", " ", main, flags=re.S)
    aside = re.search(r'<div class="ipu-body__aside">.*?<div class="ipu-body__rest">', main, re.S)
    if aside:
        main = main.replace(aside.group(0), " ")
    return main


def _text(fragment):
    return _html.unescape(re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", fragment)))


@pytest.mark.parametrize("page", PAGES)
def test_renders_on_unified_shell_with_one_form(server, page):
    html = _get(server, page)
    body = html.rsplit("</head>", 1)[1]
    assert "ipu-page-hero" in body and 'class="ipu-body"' in body
    assert len(re.findall(r"<h1[\s>]", body)) == 1
    assert len(re.findall(r'<form\b[^>]*action="[^"]*sendemail\.php"', html)) == 1
    assert len(re.findall(r"<form\b", html)) == 1
    assert not re.search(r"\n(Warning|Notice|Deprecated|Fatal error): ", html)


@pytest.mark.parametrize("page", PAGES)
def test_ipu_post_keeps_trust_bar(server, page):
    body = _get(server, page).rsplit("</head>", 1)[1]
    assert "Students Graduated" in body                  # trust-bar.php markup (default on IPU pages)
    assert "$show_trust_bar = false" not in (WEB / page).read_text(encoding="utf-8")


@pytest.mark.parametrize("page", PAGES)
def test_head_is_evergreen_and_self_canonical(server, page):
    head = _get(server, page).rsplit("</head>", 1)[0]
    title = re.search(r"<title>(.*?)</title>", head, re.S).group(1)
    assert not re.search(r"20\d\d", title), title
    assert not re.search(r"20\d\d", page)
    assert 20 <= len(_html.unescape(title)) <= 70, title
    assert f'<link rel="canonical" href="https://ipu.co.in/{page}">' in head
    assert '<meta name="robots" content="index, follow">' in head
    desc = _html.unescape(re.search(r'<meta name="description" content="([^"]*)"', head).group(1))
    assert 50 <= len(desc) <= 160, (len(desc), desc)
    assert PHONE not in desc


@pytest.mark.parametrize("page", PAGES)
def test_article_and_faq_schema_match_visible_faq(server, page):
    html = _get(server, page)
    blocks = _jsonld(html)
    types = [b.get("@type") for b in blocks]
    assert types.count("Article") == 1 and types.count("FAQPage") == 1
    art = next(b for b in blocks if b.get("@type") == "Article")
    assert art["mainEntityOfPage"] == f"https://ipu.co.in/{page}"
    assert not re.search(r"20\d\d", art["headline"])
    faq = next(b for b in blocks if b.get("@type") == "FAQPage")
    assert len(faq["mainEntity"]) >= 5
    body = _html.unescape(html.rsplit("</head>", 1)[1])
    for q in faq["mainEntity"]:
        a = q["acceptedAnswer"]["text"]
        assert PHONE not in a and "98999" not in a, q["name"]
        assert "<" not in a, q["name"]
        assert q["name"] in body, q["name"]


@pytest.mark.parametrize("page", PAGES)
def test_every_fee_and_date_has_a_source_link(server, page):
    main = _main(_get(server, page))
    checked = 0
    for _, inner in re.findall(r"<(p|li)\b[^>]*>(.*?)</\1>", main, re.S):   # table rows: see _rows_ok
        text = _text(inner)
        if FACT_RE.search(text):
            checked += 1
            row_ok = re.search(r'href="https://', inner)
            assert row_ok, text.strip()[:200]
    assert checked >= 3, checked


def _rows_ok(main):
    """Table rows: a row stating a fee/date carries a link, or its table is followed by a source line."""
    for table, after in re.findall(r"(<table\b.*?</table>)(.{0,600})", main, re.S):
        for row in re.findall(r"<tr\b.*?</tr>", table, re.S):
            if FACT_RE.search(_text(row)) and 'href="https://' not in row:
                assert 'href="https://' in after, _text(row)[:200]


@pytest.mark.parametrize("page", PAGES)
def test_table_rows_with_facts_are_sourced(server, page):
    _rows_ok(_main(_get(server, page)))


@pytest.mark.parametrize("page", PAGES)
def test_official_figures_keep_their_year(server, page):
    """Never relabel a 2026-27 fee as 2027-28: each block stating one also names 2026."""
    main = _main(_get(server, page))
    for _, inner in re.findall(r"<(p|li|td|tr)\b[^>]*>(.*?)</\1>", main, re.S):
        text = _text(inner)
        for fig in ("96,000", "2,500", "1,93,600", "2,29,100"):
            if fig in text and "<tr" not in inner:
                assert "2026" in text, (fig, text[:200])


@pytest.mark.parametrize("page", PAGES)
def test_copy_rules_and_no_lander_links(server, page):
    html = _get(server, page)
    low = _text(_main(html)).lower()
    assert "counsellor" not in low and "counselor" not in low
    assert "guarantee" not in low and "assured" not in low and "100%" not in low
    src = (WEB / page).read_text(encoding="utf-8")
    assert "counsellor" not in src.lower() and "counselor" not in src.lower()
    assert not re.search(r'href="[^"]*/lp/', html)
    assert "'url' => '/lp/" not in src
    assert "msit" not in low, "MSIT is not on GGSIPU's MBA list; use MSI"


@pytest.mark.parametrize("page", PAGES)
def test_links_hub_and_cluster(server, page):
    html = _get(server, page)
    assert f'href="{HUB}"' in html
    assert 'href="/ipu-mba-cutoff-2025.php"' in html


@pytest.mark.parametrize("page", PAGES)
def test_listed_in_blog_php(page):
    src = (WEB / "blog.php").read_text(encoding="utf-8")
    m = re.search(r"\$blogs = \[(.*?)\n\];", src, re.S)
    row = re.search(rf'\[[^\n]*"url"=>"{re.escape(page)}"[^\n]*\]', m.group(1))
    assert row, page
    assert '"category"=>"MBA"' in row.group(0)
    assert not re.search(r"20\d\d", re.search(r'"title"=>"([^"]*)"', row.group(0)).group(1))
    assert PHONE not in row.group(0)


# ---------------------------------------------------------------- page-specific facts

def _need(page):
    if page not in PAGES:
        pytest.skip("not built yet")


def test_cat_post_routes(server):
    page = "is-cat-compulsory-for-ipu-mba.php"; _need(page)
    main = _main(_get(server, page))
    t = _text(main)
    for s in ("CAT 2025", "CMAT 2026", "CET 2026", "CUET PG"):
        assert s in t, s
    assert ROUND1 in main and FINAL_OFFLINE in main and CUTOFF_2025 in main
    assert "371" in t and "18,019" in t                    # 2025 USMS CAT / MAIT CMAT closing ranks from the data file
    assert "mba_closing_ranks_2025(" in (WEB / page).read_text(encoding="utf-8")


def test_cuet_post_uses_official_final_round_and_vacancies(server):
    page = "ipu-mba-through-cuet-pg.php"; _need(page)
    main = _main(_get(server, page))
    t = _text(main)
    assert FINAL_OFFLINE in main and CUET_MERIT in main and VACANCY in main
    total = subprocess.run(
        ["php", "-r", "$d = include 'include/data/mba-2026-official.php'; echo array_sum(array_column($d['vacancy_2026_09_12'], 'vacant'));"],
        cwd=WEB, capture_output=True, text=True, check=True).stdout.strip()
    assert f"<strong>{total}</strong>" in main
    assert "14.09.2026" in t and "25.08.2026" in t
    assert "mba_vacancy_table(" in (WEB / page).read_text(encoding="utf-8")


def test_counselling_post_rounds_and_tentative_2027(server):
    page = "ipu-mba-counselling-rounds-explained.php"; _need(page)
    main = _main(_get(server, page))
    t = _text(main)
    for s in ("10.07.2026", "23.07.2026", "31.07.2026", "13-17.08.2026", "14.09.2026"):
        assert s in t, s
    assert "tentative, based on the 2025 and 2026 cycles" in t
    assert ROUND1_RESULT in main and ROUND2 in main and SPOT in main
    src = (WEB / page).read_text(encoding="utf-8")
    assert "mba_timeline_2027(" in src and "['rounds_2026']" in src
    assert re.search(r"2[45]\s*(?:to|-|–)\s*(?:30|48)\s*hours", t)


def test_application_guide_fee_and_steps(server):
    page = "ipu-mba-application-form-guide.php"; _need(page)
    main = _main(_get(server, page))
    t = _text(main)
    assert "2,500" in t and ROUND2 in main
    assert "ipu.admissions.nic.in" in main
    assert len(re.findall(r"<li\b", re.search(r"<ol\b.*?</ol>", main, re.S).group(0))) >= 5


def test_comparison_post_uses_only_sourced_facts(server):
    page = "usms-vs-mait-vs-msi-mba.php"; _need(page)
    main = _main(_get(server, page))
    t = _text(main)
    assert "Maharaja Surajmal Institute" in t
    assert "1,93,600" in t and BROCHURE_CH14 in main
    assert "371" in t and "18,019" in t and CUTOFF_2025 in main
    assert VACANCY in main
    assert "not published" in t.lower()
    src = (WEB / page).read_text(encoding="utf-8")
    assert "mba_vacancy_table(" in src or "vacancy_2026_09_12" in src
    for link in ("/usms-admission.php", "/mait-admission.php", "/msi-admission.php"):
        assert f'href="{link}"' in _get(server, page), link



def test_hub_links_new_posts(server):
    src = (WEB / "mba-admission-ip-university.php").read_text(encoding="utf-8")
    rp = re.search(r"\$related_pages = \[(.*?)\];", src, re.S).group(1)
    for url in ["/mba-vs-pgdm.php", "/low-cat-score-mba-options-delhi.php"] + [f"/{p}" for p in PAGES]:
        assert f"'url' => '{url}'" in rp, url
