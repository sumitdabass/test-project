"""Owner 2026-12-26: MAIT offers the MBA (not MAIMS); JIMS offers PGDM only; no unsourced MBA percentiles."""
import json
import re
import subprocess

import pytest

from test_season_wave1 import WEB, cur

MBA_PAGES = ["top-mba-colleges-ipu.php", "ipu-mba-cutoff-2025.php", "mba-admission-ip-university.php", "mba-management-quota-ipu.php"]


@pytest.mark.parametrize("page", MBA_PAGES)
def test_no_maims_or_jims_in_mba_lists_and_no_percentile_figures(page):
    t = cur(page)
    t = re.sub(r"\['question' => 'Do MAIMS and JIMS offer an IPU MBA\?'.*?\],\n", "", t)   # the one place that explains it
    assert not re.search(r"\b(MAIMS|JIMS|Jagannath)\b", t.replace("exploring-MAIT-and-MAIMS.php", ""))
    assert not re.search(r"\d+\s*(?:-\s*\d+)?\+?\s*(?:%ile|percentile)", t, re.I)


def test_profile_pages_say_no_mba():
    assert "JIMS does not offer an IPU MBA" in cur("jims-admission.php")
    assert "MAIMS does not offer an MBA" in cur("maims-admission.php")
    for f in ("jims-admission.php", "maims-admission.php"):
        assert "<td>MBA" not in cur(f) and 'padding:10px">MBA<' not in cur(f), f
    assert "MAIMS &rarr;" not in cur("top-ipu-colleges.php").split("Best for MBA")[1][:80]


def test_top_mba_vacancies_match_the_official_list():
    data = json.loads(subprocess.run(["php", "-r", "require 'include/components/mba-tables.php'; echo json_encode(mba_official());"],
                                     cwd=WEB, capture_output=True, text=True, check=True).stdout)["vacancy_2026_09_12"]
    total = lambda name: sum(r["vacant"] for r in data if r["institute"].startswith(name))
    names = {"usms": "University School of Management", "mait": "Maharaja Agrasen Institute of Tech", "rdias": "Rukmini Devi",
             "msi": "Maharaja Surajmal", "gibs": "Gitarattan", "tecnia": "Tecnia", "bpit": "Bhagwan Parshuram",
             "dias": "Delhi Institute of Advanced", "donbosco": "Don Bosco"}
    t = cur("top-mba-colleges-ipu.php")
    rows = re.findall(r'<tr><td><strong>(\d+)</strong></td><td><a href="#(\w+)".*?</tr>', t)
    cells = {m[1]: re.findall(r"<td>(.*?)</td>", m[0])[4] for m in re.finditer(r'<tr><td><strong>\d+</strong></td><td><a href="#(\w+)".*?</tr>', t)}
    assert [int(n) for n, _ in rows] == list(range(1, 11))
    assert not any(r["institute"].startswith("HMR") for r in data) and cells.pop("hmr") == "Not on the list"
    assert cells == {k: str(total(v)) for k, v in names.items()}
    order = [i for _, i in rows]
    assert re.findall(r'<div class="college-block" id="(\w+)">', t) == order                       # table, blocks and schema agree
    assert re.findall(r'"url": "https://ipu.co.in/top-mba-colleges-ipu.php#(\w+)"', t) == order
