from pathlib import Path

PAGE = Path(__file__).resolve().parents[1] / "website_download/top-law-colleges-ipu.php"


def test_no_unsourced_salary_figures():
    # owner OK 2026-12-27: no official law salary source found; add one with its source before quoting a figure
    t = PAGE.read_text()
    assert "LPA" not in t and "Avg Placement" not in t


def test_comparison_table_columns_line_up():
    t = PAGE.read_text()
    table = t[t.index('<table class="law-table">'):]
    table = table[:table.index("</table>")]
    rows = [r for r in table.split("<tr>") if "<td>" in r]
    assert table.count("<th>") == 5 and len(rows) == 10 and all(r.count("<td>") == 5 for r in rows)


def test_fees_and_closing_ranks_match_official_data():
    # owner OK 2026-12-27: fee order + GGSIPU round 3 lists replace the old fees and "CLAT top 15%" claims
    import json, re, subprocess
    data = PAGE.parent / "include/data"
    code = f"<?php echo json_encode([include '{data}/college-official-2026.php', include '{data}/cutoffs-2026.php']);"
    official, cut = json.loads(subprocess.run(["php"], input=code, text=True, capture_output=True).stdout)
    num = lambda x: int(re.sub(r"\D", "", x))
    t = PAGE.read_text()
    rows = re.findall(r'<a href="#([a-z]+)"[^\n]*?</td><td>[^<]*</td><td>(Rs [\d,]+)</td><td>([\d,]+)</td></tr>', t)
    assert len(rows) == 10
    for key, fee, rank in rows:
        assert num(fee) == official["colleges"][key]["fee"]["llb"], key
        assert num(rank) == cut["llb"][key]["BA LLB"]["d"][2][1], key
    assert not re.search(r"[Tt]op \d+%", t)
    for old in ("1,70,000", "1.70 lakh", "Luthra", "Khaitan"):
        assert old not in t, old


def test_law_faqs_follow_brochure_and_seat_notice():
    # UG brochure table 1.1 (code 121: CLAT UG, then CUET); PG table 1.1 (code 112: CLAT-PG, then CUET);
    # GGSIPU notification 67 of 25.06.2026 (code 238): GIBS 60, CPJ 60, USLLS 60, VIPS 30
    t = PAGE.read_text()
    assert "CLAT is mandatory" not in t and "3 colleges" not in t and "around 180" not in t
    assert 60 + 60 + 60 + 30 == 210 and "210 seats" in t


def test_three_year_llb_colleges_and_llm_entrance_on_other_law_pages():
    # GGSIPU notification 67 of 25.06.2026; PG brochure table 1.1 (code 112). Owner OK 2026-12-27
    web = PAGE.parent
    three = (web / "law-3-year-admission-ipu.php").read_text()
    section = three[three.index("Top Colleges Offering Law (3-Year)"): three.index("Management Quota Through CET")]
    assert "gibs-admission.php" in section and "210 seats" in section
    for wrong in ("MAIMS", "BCIPS", "Fairfield", "DME", "BVP"):
        assert wrong not in section, wrong
    law = (web / "IPU-Law-Admission.php").read_text()
    assert "GIBS Rohini (60)" in law and "IPU CET (LLM)" not in law
    llm = (web / "llm-admission-ipu.php").read_text()
    assert "score is mandatory" not in llm and "2026 (mandatory" not in llm


def test_law_fee_range_seat_total_and_llb_tuition():
    # fee order 14.07.2025, seat notice 25.06.2026, PG brochure 14.1(F). Owner OK 2026-12-27
    import json, subprocess
    web = PAGE.parent
    code = f"<?php echo json_encode(include '{web}/include/data/college-official-2026.php');"
    cols = json.loads(subprocess.run(["php"], input=code, text=True, capture_output=True).stdout)["colleges"]
    seat = lambda k: sum(int((c.get("seats") or {}).get(k, [0])[0] or 0) for c in cols.values() if isinstance(c.get("seats"), dict))
    fees = [c["fee"]["llb"] for c in cols.values() if not c.get("uss") and "llb" in (c.get("fee") or {})]
    assert (seat("ballb"), seat("bballb")) == (1640, 1110) and (min(fees), max(fees)) == (92000, 117200)
    law = (web / "IPU-Law-Admission.php").read_text()
    assert "2,750" in law and "1,55,000" not in law and "2,400+" not in law
    assert 145200 + 159720 + 175692 == 480612 and 180700 + 193220 + 209192 == 583112
    for page in ("IPU-Law-Admission.php", "law-3-year-admission-ipu.php", "top-law-colleges-ipu.php"):
        t = (web / page).read_text()
        assert "rising to Rs. 2,09,192" not in t and "Rs. 1,75,692 in year 3" in t, page


def test_law_admission_has_no_unsourced_age_limit_and_names_adgips():
    # UG brochure 2026-27 ch 2, code 121: no age limit printed. Owner OK 2026-12-27
    law = (PAGE.parent / "IPU-Law-Admission.php").read_text()
    assert "Amity" not in law and "Dr. Akhilesh Das Gupta" in law
    assert "aximum age" not in law and "max age" not in law


def test_llm_needs_55_percent():
    # PG brochure 2026-27 ch 2, code 112 (page 36). Owner OK 2026-12-27
    law = (PAGE.parent / "IPU-Law-Admission.php").read_text()
    assert "LL.B. degree with at least 55% marks" in law and "LL.B. degree with 50%" not in law
