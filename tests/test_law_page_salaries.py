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
