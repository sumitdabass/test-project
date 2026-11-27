"""Phase 1 Task 5 (5a + 5b): PGDM cluster pages.

- mba-vs-pgdm.php and low-cat-score-mba-options-delhi.php render on the unified shell:
  200 OK, one H1, exactly one form (posting to sendemail.php), no trust bar.
- Article + FAQPage JSON-LD; FAQ answers never carry the phone number; visible FAQ = schema FAQ.
- Evergreen: no year in slug or <title>; self-canonical; meta description <= 160 chars.
- Every visible paragraph / list item / cell that states a fee or a dated exam/counselling step links a source.
- Both pages are listed in blog.php ($blogs, category MBA) and link the required cluster pages.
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
PAGES = ["mba-vs-pgdm.php", "low-cat-score-mba-options-delhi.php"]
PHONE = "9899991342"

REQUIRED_LINKS = {
    "mba-vs-pgdm.php": [
        "/mba-admission-ip-university.php",
        "/top-mba-colleges-ipu.php",
        "/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php",
        "/mba-management-quota-ipu.php",
        "/low-cat-score-mba-options-delhi.php",
    ],
    "low-cat-score-mba-options-delhi.php": [
        "/mba-admission-ip-university.php",
        "/top-mba-colleges-ipu.php",
        "/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php",
        "/mba-management-quota-ipu.php",
        "/mba-vs-pgdm.php",
    ],
}

MONTHS = r"(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\.?"
# A fee (Rs + digits) or a dated step (dd.mm.yyyy, dd-dd.mm.yyyy, "9 May 2026", "May 2026").
FACT_RE = re.compile(rf"Rs\.?\s?\d|\b\d{{1,2}}\.\d{{2}}\.20\d\d\b|\b{MONTHS}\s+20\d\d\b")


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


def _get(server, page):
    with urllib.request.urlopen(f"{server}/{page}", timeout=20) as r:
        assert r.status == 200
        return r.read().decode("utf-8", "replace")


def _jsonld(html):
    out = []
    for m in re.findall(r'<script type="application/ld\+json">(.*?)</script>', html, re.S):
        out.append(json.loads(m))
    return out


def _main(html):
    """Page body from the hero to the related-guides block (excludes nav, footer, sidebar form)."""
    body = html.rsplit("</head>", 1)[1]
    start = body.index('class="ipu-body"')
    end = body.index("Related Guides")
    main = body[start:end]
    main = re.sub(r"<script\b.*?</script>", " ", main, flags=re.S)
    aside = re.search(r'<div class="ipu-body__aside">.*?<div class="ipu-body__rest">', main, re.S)
    if aside:
        main = main.replace(aside.group(0), " ")
    return main


@pytest.mark.parametrize("page", PAGES)
def test_renders_on_unified_shell(server, page):
    html = _get(server, page)
    body = html.rsplit("</head>", 1)[1]
    assert "ipu-page-hero" in body and 'class="ipu-body"' in body
    assert len(re.findall(r"<h1[\s>]", body)) == 1
    assert len(re.findall(r'<form\b[^>]*action="[^"]*sendemail\.php"', html)) == 1
    assert len(re.findall(r"<form\b", html)) == 1
    assert "Students Graduated" not in body          # trust-bar.php markup absent
    assert "$show_trust_bar = false;" in (WEB / page).read_text(encoding="utf-8")


@pytest.mark.parametrize("page", PAGES)
def test_head_is_evergreen_and_self_canonical(server, page):
    html = _get(server, page)
    head = html.rsplit("</head>", 1)[0]
    title = re.search(r"<title>(.*?)</title>", head, re.S).group(1)
    assert not re.search(r"20\d\d", title), title
    assert not re.search(r"20\d\d", page)
    assert f'<link rel="canonical" href="https://ipu.co.in/{page}">' in head
    desc = _html.unescape(re.search(r'<meta name="description" content="([^"]*)"', head).group(1))
    assert 50 <= len(desc) <= 160, (len(desc), desc)


@pytest.mark.parametrize("page", PAGES)
def test_article_and_faq_schema(server, page):
    html = _get(server, page)
    blocks = _jsonld(html)
    types = [b.get("@type") for b in blocks]
    assert "Article" in types and "FAQPage" in types
    art = next(b for b in blocks if b.get("@type") == "Article")
    assert art["mainEntityOfPage"] == f"https://ipu.co.in/{page}"
    assert not re.search(r"20\d\d", art["headline"])
    faq = next(b for b in blocks if b.get("@type") == "FAQPage")
    assert len(faq["mainEntity"]) >= 5
    for q in faq["mainEntity"]:
        a = q["acceptedAnswer"]["text"]
        assert PHONE not in a and "98999" not in a, q["name"]
        assert "<" not in a, q["name"]
    # the visible FAQ shows the same questions
    body = _html.unescape(html.rsplit("</head>", 1)[1])
    for q in faq["mainEntity"]:
        assert q["name"] in body, q["name"]
    assert sum(t == "FAQPage" for t in types) == 1


@pytest.mark.parametrize("page", PAGES)
def test_every_fee_and_date_has_a_source_link(server, page):
    main = _main(_get(server, page))
    blocks = re.findall(r"<(p|li|td)\b[^>]*>(.*?)</\1>", main, re.S)
    checked = 0
    for _, inner in blocks:
        text = _html.unescape(re.sub(r"<[^>]+>", " ", inner))
        if FACT_RE.search(text):
            checked += 1
            assert re.search(r'href="https://', inner), text.strip()[:200]
    assert checked >= 3, checked


@pytest.mark.parametrize("page", PAGES)
def test_copy_rules(server, page):
    html = _get(server, page)
    low = _html.unescape(re.sub(r"<[^>]+>", " ", _main(html))).lower()   # visible text only
    assert "counsellor" not in low and "counselor" not in low
    assert "guarantee" not in low and "assured" not in low and "100%" not in low
    src = (WEB / page).read_text(encoding="utf-8").lower()
    assert "counsellor" not in src and "counselor" not in src
    # PGDM is an AICTE-approved diploma, never a GGSIPU programme
    assert "aicte" in low and "diploma" in low


@pytest.mark.parametrize("page", PAGES)
def test_required_internal_links(server, page):
    html = _get(server, page)
    for url in REQUIRED_LINKS[page]:
        assert f'href="{url}"' in html, url


def test_low_cat_reuses_official_vacancy_data(server):
    html = _get(server, "low-cat-score-mba-options-delhi.php")
    total = subprocess.run(
        ["php", "-r", "$d = include 'include/data/mba-2026-official.php'; echo array_sum(array_column($d['vacancy_2026_09_12'], 'vacant'));"],
        cwd=WEB, capture_output=True, text=True, check=True).stdout.strip()
    assert total.isdigit()
    main = _main(html)
    assert f"<strong>{total}</strong>" in main        # table total row from mba_vacancy_table()
    assert "202609131605798467.pdf" in main           # official vacancy notice
    # 2026 accepted exams from Round 1, with the Round 1 notice linked
    assert "CAT 2025" in main and "CMAT 2026" in main and "CET 2026" in main
    assert "202607011911227585.pdf" in main
    src = (WEB / "low-cat-score-mba-options-delhi.php").read_text(encoding="utf-8")
    assert "mba_vacancy_table(" in src


def test_mba_vs_pgdm_covers_aiu_and_calendars(server):
    main = _main(_get(server, "mba-vs-pgdm.php"))
    assert "https://www.aiu.ac.in/" in main
    assert "AICTE" in main and "GGSIPU" in main
    assert "202607011911227585.pdf" in main           # CAT/CMAT/CET 2026 Round 1 notice


def test_listed_in_blog_php():
    src = (WEB / "blog.php").read_text(encoding="utf-8")
    m = re.search(r"\$blogs = \[(.*?)\n\];", src, re.S)
    assert m
    for page in PAGES:
        row = re.search(rf'\[[^\n]*"url"=>"{re.escape(page)}"[^\n]*\]', m.group(1))
        assert row, page
        assert '"category"=>"MBA"' in row.group(0)
        assert not re.search(r"20\d\d", re.search(r'"title"=>"([^"]*)"', row.group(0)).group(1))

