from pathlib import Path
"""Courses page (Dec 2026) and the top menu that links to it."""
import re

import pytest
from test_cutoff_pages import WEB, _get, server  # noqa: F401  (shared fixture)

MAIN = ["MBA", "BBA", "B.Com (Hons)", "BJMC", "BA LLB", "BBA LLB", "B.Tech", "BA English", "BA Economics"]


def _main(html):
    return html.split('<section class="ipu-page-hero"', 1)[1].split("<footer", 1)[0]


def test_courses_page_cards_in_owner_order(server):  # noqa: F811
    status, html = _get(f"{server}/ipu-courses.php")
    cards = re.findall(r'<div class="ipu-course">.*?</ul></div>', html, re.S)
    assert status == 200 and len(cards) == 9
    assert [re.search(r"<h3><a[^>]*>(.*?)</a>", c).group(1) for c in cards] == MAIN
    assert all(c.count("<li><a href=") == 4 for c in cards)
    assert len(re.findall(r"<h1[\s>]", html)) == 1 and html.count('id="enquiry-form"') == 1
    assert html.count('"@type": "FAQPage"') == 1
    assert not re.search(r"counsellor", _main(html), re.I)
    title = re.search(r"<title>(.*?)</title>", html).group(1).replace("&amp;", "&")
    desc = re.search(r'name="description" content="([^"]*)"', html).group(1)
    assert len(title) <= 60 and 120 <= len(desc) <= 155


def test_courses_page_links_work(server):  # noqa: F811
    _, html = _get(f"{server}/ipu-courses.php")
    for href in sorted(set(re.findall(r'href="(/[^"]*\.php[^"]*)"', _main(html)))):
        path, _, anchor = href.partition("#")
        status, page = _get(server + path)
        assert status == 200, href
        if anchor:
            assert f'id="{anchor}"' in page, href


def test_courses_page_is_discoverable():
    assert "https://ipu.co.in/ipu-courses.php" in (WEB / "sitemap.xml").read_text()
    assert "https://ipu.co.in/ipu-courses.php" in (WEB / "llms.txt").read_text()
    assert "ipu-courses.php" in (WEB / "ipu-admission-guide.php").read_text()


@pytest.mark.parametrize("page,active", [("index.php", None), ("ipu-courses.php", "Courses"),
                                         ("ipu-cutoff-analysis.php", "Cutoffs"), ("mait-cutoff.php", "Cutoffs")])
def test_menu(server, page, active):  # noqa: F811
    _, html = _get(f"{server}/{page}")
    nav = html.split('id="mainNav"', 1)[1].split("</ul>", 1)[0]
    links = re.findall(r'<a class="nav-link ([^"]*)"\s*href="([^"]+)">([^<]+)</a>', nav)
    assert [t for _, _, t in links] == ["Admissions", "Courses", "Colleges", "Cutoffs", "Management Quota",
                                        "Counselling", "News", "Blog"]
    assert dict((t, h) for _, h, t in links)["Courses"] == "/ipu-courses.php"
    assert [t for a, _, t in links if "active" in a] == ([active] if active else [])
    for left_menu in ("/ipu-helpline-contact-number.php", 'href="/"'):   # still in the footer
        assert left_menu in html.split("<footer", 1)[1]


def test_courses_page_lists_only_the_courses_we_target():
    t = (Path(__file__).resolve().parents[1] / "website_download/ipu-courses.php").read_text()
    for x in ("BCA", "MCA", "LLM", "B.Arch", "M.Tech", "M.Ed", "3-year LLB", "bca-", "mca-", "barch-"):
        assert x not in t, x


def test_adgips_page_lists_official_target_courses_only():
    t = (Path(__file__).resolve().parents[1] / "website_download/adgitm-admission.php").read_text()
    assert "MCA" not in t and "EEE" not in t and "six branches" not in t
    assert "off_seats('adgips')" in t and "Rs. 1,74,000" in t
