"""Course hubs and college pages link to the matching cutoff pages in the page body."""
import re

import pytest
from test_cutoff_pages import _get, server  # noqa: F401  (shared fixture)


def _body(html):
    return html.split('class="ipu-page-hero"', 1)[-1].split("FOOTER", 1)[0]


def test_mba_hub_links_top_colleges(server):  # noqa: F811
    _, html = _get(f"{server}/mba-admission-ip-university.php")
    assert "/top-mba-colleges-ipu.php" in _body(html)


@pytest.mark.parametrize("page,expected,absent", [
    ("dtc-admission.php", ["/ipu-btech-cutoff-2025.php"], ["/ipu-ba-llb-cutoff.php"]),
    ("usls-admission.php", ["/ipu-ba-llb-cutoff.php"], ["/ipu-bba-cutoff.php"]),
    ("vips-admission.php", ["/ipu-ba-llb-cutoff.php", "/ipu-bba-cutoff.php"], []),
    ("jims-admission.php", ["/ipu-bba-cutoff.php"], ["/ipu-btech-cutoff-2025.php"]),
    ("sirifort-admission.php", ["/ipu-bba-cutoff.php"], []),
])
def test_college_cutoff_section_links(server, page, expected, absent):  # noqa: F811
    _, html = _get(f"{server}/{page}")
    m = re.search(r'<p class="ipu-compare">(.*?)</p>', html, re.S)
    assert m, "no compare line in the cutoff section"
    for url in expected:
        assert f'href="{url}"' in m.group(1)
    for url in absent:
        assert url not in m.group(1)


def test_trinity_law_links_law_cutoff(server):  # noqa: F811
    _, html = _get(f"{server}/trinity-law-admission.php")
    assert "/ipu-ba-llb-cutoff.php" in _body(html)
