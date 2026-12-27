"""Salary figures need an official dated source. Owner OK 2026-12-27."""
import json
import pathlib
import re

import pytest

SITE = pathlib.Path(__file__).resolve().parents[1] / "website_download"
CLEARED = ["barch-admission-ipu", "bca-admission-ipu", "top-mba-colleges-ipu"] + [f"{c}-admission" for c in (
    "bcips cpj dias don-bosco dtc echelon fairfield gnit gtb4cec ideal jemtec jims-kalkaji jims-vasant-kunj "
    "kasturi-ram kcc lingayas meri ndim rdias sgtbimit sirifort tecnia tips").split()]


@pytest.mark.parametrize("page", CLEARED)
def test_no_unsourced_salary_or_placement_rate(page):
    t = (SITE / f"{page}.php").read_text()
    assert not re.search(r"\d ?LPA", t)
    assert "Placement Rate" not in t and "Highest Package" not in t
    assert not re.search(r"\d+-\d+% placement", t)
    assert "do not quote one" in t


def test_dme_and_mabs_use_the_college_figures():
    dme = (SITE / "dme-admission.php").read_text()
    assert "Rs. 3.5 lakh a year in 2025-26" in dme and "LPA" not in dme and "dme.ac.in" in dme
    mabs = (SITE / "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php").read_text()
    assert "8.05 lakh" in mabs and "7.1 lakh" in mabs and "13.96 lakh" in mabs and "mabs.ac.in/placements" in mabs
    assert "LPA" not in mabs and "22 " not in mabs.split("PGDM 2024")[1][:900]


def test_dme_figures_have_a_source_in_the_displayed_facts():
    f = json.loads((SITE / "include/data/college-facts-2026.json").read_text())["dme"]
    assert f["avg_package_lpa"]["v"] == 3.5 and f["highest_package_lpa"]["v"] == 10
    assert all(f[k]["source"].startswith("https://dme.ac.in/") for k in ("avg_package_lpa", "highest_package_lpa"))


def test_usar_uses_the_university_placement_report():
    t = (SITE / "usar-admission.php").read_text()
    assert "USARPlacrep2526.pdf" in t and t.count("252 USAR students") == 2
    assert not re.search(r"\d ?LPA|Siemens|Honeywell", t)


def test_usar_cutoffs_are_official_ranks():
    t = (SITE / "usar-admission.php").read_text()
    data = (SITE / "include/data/cutoffs-2026.php").read_text()
    assert "off_cut()['btech']['usar']" in t and "85-90" not in t and "72-90" not in t
    for rank in ("1,45,022", "1,53,574", "2,29,858", "2,31,186", "77,234", "82,167", "1,02,273", "99,699"):
        assert rank in t and rank.replace(",", "") in data, rank


def test_no_unproven_student_counts():
    bad = re.compile(r"(placed|guided|helped) (hundreds|thousands|[\d,]+\+)", re.I)
    assert [p.name for p in SITE.glob("*.php") if bad.search(p.read_text())] == []


def test_trust_strip_has_no_unsourced_student_count():
    t = (SITE / "include/components/trust-bar.php").read_text()
    assert "100,000" not in t and "Graduated" not in t
    assert "NAAC A++" in t and "60+" in t and "15+" in t


def test_homepage_does_not_say_2026_admission_is_open():
    t = (SITE / "index.php").read_text()
    assert "Admission 2026 open" not in t and "Limited seats" not in t
    assert "counselling 2026 has been announced" not in t
    assert "Has IPU counselling 2027 started?" in t
