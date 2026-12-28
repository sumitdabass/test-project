"""Pages moved onto the shared banner + two-column body in Dec 2026 keep the same frame."""
import re

import pytest
from test_cutoff_pages import _get, server  # noqa: F401  (shared fixture)

FRAMED = [
    "b-tech-colleges-under-IP-university.php", "ipu-btech-via-cuet.php", "ipu-btech-via-jee-main.php",
    "mait-cutoff.php", "msit-cutoff.php", "ipu-bba-cutoff.php", "ipu-ba-llb-cutoff.php",
    "ipu-admission-guide.php", "top-law-colleges-ipu.php",
    # converted 28 Dec 2026
    "usar-admission.php", "adgitm-admission.php",
    "ipu-helpline-contact-number.php", "top-ipu-colleges.php",
    "GGSIPU-counselling-for-B-Tech-admission.php", "ipu-counselling.php",
]
OLD_COLOURS = ["#1a3a6b", "#1a3d6b", "#e87722", "#f7b731", "#f5a623", "#16213e", "#0f3460", "#25d366", "#fed7aa"]


def _body(html):
    return html.split("</head>", 1)[1].split("<footer", 1)[0]


@pytest.mark.parametrize("page", FRAMED)
def test_shared_frame(server, page):  # noqa: F811
    status, html = _get(f"{server}/{page}")
    body = _body(html)
    assert status == 200
    assert body.count('<section class="ipu-page-hero"') == 1
    assert len(re.findall(r'<div class="ipu-body[ "]', body)) == 1
    assert body.count('class="ipu-body__aside"') == 1
    assert html.count('id="enquiry-form"') == 1
    assert 'data-cta-src="hero"' in body and 'class="ipu-page-hero__enquire"' in body
    assert len(re.findall(r"<h1[\s>]", body)) == 1
    assert set(re.findall(r'href="(tel:[^"]+)"', body)) == {"tel:+919899991342"}
    assert not re.search(r"counsellor", body, re.I)
    assert not re.search(r"(Warning|Notice|Deprecated|Fatal error)(</b>)?: ", html)


@pytest.mark.parametrize("page", FRAMED + ["blog.php", "privacy-policy.php",
                         "IP-University-management-quota-admission-eligibility-criteria.php"])
def test_no_old_colours(server, page):  # noqa: F811
    _, home = _get(f"{server}/index.php")
    _, html = _get(f"{server}/{page}")
    for colour in OLD_COLOURS:   # the shared header/footer may carry one; the page itself must not
        shared = min(home.lower().count(colour), 4)
        assert html.lower().count(colour) <= shared, colour


@pytest.mark.parametrize("page", ["blog.php", "privacy-policy.php"])
def test_shared_banner_and_one_h1(server, page):  # noqa: F811
    _, html = _get(f"{server}/{page}")
    assert _body(html).count('<section class="ipu-page-hero"') == 1
    assert len(re.findall(r"<h1[\s>]", _body(html))) == 1
