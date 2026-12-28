"""MAIT/MSIT cutoff pages use the official 2026 ranks; the CUET page lists only current GGSIPU colleges."""
import re

import pytest
from test_cutoff_pages import _get, server  # noqa: F401  (shared fixture)


@pytest.mark.parametrize("page,ranks,old", [
    # CSE round 1 and round 3 (Delhi, outside Delhi), CSE second shift round 3: GGSIPU cutoff lists 2026
    ("mait-cutoff.php", ["71,153", "97,331", "44,869", "58,737", "1,04,496"], ["85,429", "91,234"]),
    ("msit-cutoff.php", ["97,863", "1,30,100", "56,389", "69,493", "1,37,864"], []),
])
def test_official_2026_ranks(server, page, ranks, old):  # noqa: F811
    _, html = _get(f"{server}/{page}")
    assert "Branch-wise closing ranks, 2026" in html
    assert "2025 B.Tech counselling" not in html
    for r in ranks:
        assert r in html, r
    for r in old:
        assert r not in html, r
    assert html.count("202607032114506505.pdf") >= 1      # links to the official list
    faq = re.search(r'"What is the \w+ cutoff for CSE\?".*?"text": "([^"]+)"', html, re.S).group(1)
    assert ranks[0] in faq and ranks[1] in faq and ranks[4] in faq


def test_cuet_page_lists_current_colleges(server):  # noqa: F811
    _, html = _get(f"{server}/ipu-btech-via-cuet.php")
    assert "Ambedkar Institute" not in html
    assert "Dr. Akhilesh Das Gupta Institute of Professional Studies" in html
    assert not re.search(r"Northern India Engineering College \(NIEC\)", html)


@pytest.mark.parametrize("page,college,branches", [
    # Branches as named in the GGSIPU B.Tech cutoff lists 2026
    ("ipu-btech-via-cuet.php", "(BPIT)", "CSE, ECE, IT"),
    ("ipu-btech-via-cuet.php", "HMR Institute", "CSE, IT, ME"),
    ("ipu-btech-via-jee-main.php", "Maharaja Surajmal", "CSE, ECE, IT"),
    ("ipu-btech-via-jee-main.php", "Bharati Vidyapeeth", "CSE, ECE, IT"),
    ("ipu-btech-via-jee-main.php", "(Vivekananda", "CSE, AI &amp; ML, VLSI Design"),
])
def test_college_branches_match_2026_lists(server, page, college, branches):  # noqa: F811
    _, html = _get(f"{server}/{page}")
    row = next(r for r in re.findall(r"<tr>.*?</tr>", html, re.S) if college in r)
    assert f"<td>{branches}</td>" in row
