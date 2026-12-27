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
