"""Course ad pages under /lp/ (Google Ads, built 2026-12-28)."""
import html
import re
import subprocess
from pathlib import Path

import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
CASES = [
    ("law-admission", "", "BA LLB"), ("law-admission", "bballb", "BBA LLB"),
    ("btech-admission", "", "B.Tech"), ("bba-admission", "", "BBA"), ("bcom-admission", "", "B.Com"),
    ("bjmc-ba-admission", "", "BJMC"), ("bjmc-ba-admission", "eco", "BA Economics"), ("bjmc-ba-admission", "eng", "BA English"),
]


def render(slug, course=""):
    code = ("$_SERVER['REQUEST_METHOD']='GET'; $_SERVER['REQUEST_URI']='/lp/%s.php'; "
            "if ($argv[1] !== '') $_GET['course']=$argv[1]; include 'lp/%s.php';" % (slug, slug))
    r = subprocess.run(["php", "-d", "display_errors=1", "-r", code, "--", course], cwd=WEB, capture_output=True, text=True, timeout=30)
    assert r.returncode == 0, r.stderr
    return r.stdout


def assert_owner_wording(h):
    """Owner, 2026-12-28: disclosure in the footer only and kept out of search snippets; positive wording; no vacant seats."""
    body, footer = h.split('<footer class="lp-footer">')
    assert "Not affiliated" not in body and "official GGSIPU office" not in body
    assert '<div data-nosnippet><p>Independent admission guidance by' in footer and "Not affiliated with GGSIPU" in footer
    text = re.sub(r"<[^>]+>", " ", re.sub(r"<(script|style).*?</\1>", " ", body, flags=re.S))
    steps = re.findall(r"<li><strong>(.*?)</strong>", body)
    assert len(steps) == 4 and steps[0] == "Fill the form" and steps[-1] == "Report to the college"
    assert "Confused at any step?" in body and 'data-cta-src="lp-process"' in body
    assert "60+" not in text and "15+" not in text
    for bad in ("vacant", "guarantee", "touts", "not out yet", " No. "):
        assert bad.lower() not in text.lower(), bad


@pytest.mark.parametrize("slug,course", [("mba-admission", ""), ("pgdm-admission", ""), ("pgdm-admission", "mba"),
                                         ("management-quota", ""), ("management-quota", "mba"), ("management-quota", "btech"),
                                         ("management-quota", "bba"), ("management-quota", "law")])
def test_older_landers_follow_owner_wording(slug, course):
    h = render(slug, course)
    assert not re.search(r"(Warning|Notice|Deprecated|Fatal error):", h)
    assert_owner_wording(h)


def test_mba_table_is_round_three_2026():
    t = html.unescape(re.sub(r"</?a[^>]*>", "", re.search(r"<tbody>(.*?)</tbody>", render("mba-admission"), re.S).group(1))).replace("\u00a0", " ")
    rows = [re.findall(r"<td[^>]*>(.*?)</td>", r) for r in re.findall(r"<tr.*?</tr>", t, re.S)]
    assert rows[0][0].startswith("USMS") and rows[0][1:3] == ["CAT 304", "CAT 188"]
    assert rows[1][0].startswith("MAIT") and rows[1][1:3] == ["357", "CAT 514"]
    ranks = [int(r[1].replace(",", "")) for r in rows[1:]]
    assert ranks == sorted(ranks) and len(rows) == 13


@pytest.mark.parametrize("slug,course,name", CASES)
def test_lander_rules(slug, course, name):
    h = render(slug, course)
    assert not re.search(r"(Warning|Notice|Deprecated|Fatal error):", h)
    assert "noindex, follow" in h and "application/ld+json" not in h
    assert h.count("<h1") == 1 and h.count('action="/sendemail.php"') == 1
    assert f'name="course" value="{name}"' in h
    assert re.search(r"<title>" + re.escape(name) + r" Admission in IP University 2027", h)
    first_call, form = h.index('data-cta-src="lp-hero"'), h.index("<form")
    assert first_call < form
    assert set(re.findall(r'href="tel:([^"]+)"', h)) == {"+919899991342"}
    assert 'name="gclid"' in h and "GTM-5GXCN7Z" in h
    text = html.unescape(re.sub(r"<[^>]+>", " ", re.sub(r"<(script|style).*?</\1>", " ", h, flags=re.S)))
    assert "counsellor" not in text.lower()
    assert_owner_wording(h)
    # links to our own site: one guide, privacy, and the college names in the lists (owner, 2026-12-28); no site navigation
    own = {u for u in re.findall(r'<a [^>]*href="(/[^"#]*)"', h)}
    colleges = set(re.findall(r'<a class="lp-college" href="([^"]*)"', h))
    assert colleges and len(own - colleges - {"/privacy-policy.php"}) == 1
    assert 'class="lp-college" target' not in h     # same tab: sessionStorage keeps the gclid
    assert all((WEB / u.lstrip("/")).exists() for u in own)
    # GGSIPU states two seat fees "as applicable"; never print only one of them
    assert "Rs. 96,000 or Rs. 60,000" in text


@pytest.mark.parametrize("slug,course,name", CASES)
def test_unknown_course_is_ignored(slug, course, name):
    h = render(slug, "zz<b>x")
    assert "zz<b>" not in h and "zz&lt;b" not in h


def test_ranks_come_from_official_data_in_order():
    for slug, course, _ in CASES:
        body = re.search(r"<tbody>(.*?)</tbody>", render(slug, course), re.S).group(1)
        rows = [re.findall(r"<td[^>]*>(.*?)</td>", r) for r in re.findall(r"<tr.*?</tr>", body, re.S)]
        ranks = [int(r[1].replace(",", "")) for r in rows]
        assert len(rows) >= 4 and ranks == sorted(ranks)
    assert "97,331" in render("btech-admission") and "17,957" in render("law-admission")


def test_not_in_sitemap_or_linked_from_site():
    slugs = {c[0] for c in CASES}
    pages = [p for p in WEB.glob("*.php")] + [WEB / "sitemap.xml", WEB / "llms.txt"]
    for p in pages:
        t = p.read_text(errors="replace")
        assert not any(f"/lp/{s}" in t for s in slugs), p


@pytest.mark.parametrize("slug,course", [(c[0], c[1]) for c in CASES] + [("mba-admission", ""), ("pgdm-admission", ""), ("pgdm-admission", "mba")]
                         + [("management-quota", c) for c in ("", "mba", "btech", "bba", "law")])
def test_every_lander_has_the_same_structure(slug, course):
    """Owner, 2026-12-28: one architecture for all ad pages."""
    h = render(slug, course)
    marks = ["Planning for IPU Admission 2027? Call for free guidance on courses, colleges and dates.", 'data-cta-src="lp-hero"', 'action="/sendemail.php"', 'class="lp-stats"', "<h2>Top ", 'data-cta-src="lp-mid"', "<h2>Key facts</h2>",
             "<h2>Admission process, step by step</h2>", "<h2>Questions</h2>", 'data-cta-src="lp-footer"', "data-nosnippet"]
    if slug == "pgdm-admission" and not course:
        marks[4] = "<h2>PGDM colleges in Delhi</h2>"
    else:
        marks.insert(7, "One of Delhi&#039;s top universities" if "Delhi&#039;s top" in h else "One of Delhi's top universities")
    at = [h.index(m) for m in marks]
    assert at == sorted(at)
    hero = h[h.index("<h1"):h.index('data-cta-src="lp-hero"')]
    assert hero.count("<p") == 2 and "<ul" not in hero       # heading, guidance line, one short line, then the call button
    assert h.count("Planning for IPU Admission 2027?") == 1
    for line in ("Get free help and guidance", "Need help choosing a college?", "Get help with your admission today"):
        assert line in h


def test_quota_lists_leave_out_university_schools():
    for course in ("", "mba", "btech", "bba", "law"):
        body = " ".join(re.findall(r"<tbody>(.*?)</tbody>", render("management-quota", course), re.S))
        assert body and not re.search(r"USMS|USICT|USLLS|USAR", body)


def test_college_names_link_to_the_right_page():
    h = render("mba-admission")
    for page, name in (("/usms-admission.php", "USMS"), ("/mait-admission.php", "MAIT"), ("/BPIT.php", "BPIT"), ("/gibs-admission.php", "GIBS")):
        assert re.search(r'<a class="lp-college" href="%s">%s' % (re.escape(page), name), h), name
    assert '<a class="lp-college" href="/mabs-admission.php">MABS</a>' in render("pgdm-admission")
