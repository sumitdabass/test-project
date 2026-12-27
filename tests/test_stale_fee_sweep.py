import re
from pathlib import Path

WEB = Path(__file__).resolve().parents[1] / "website_download"
PAGES = """BPIT BVP IPU-B-Tech-admission-2026 adgitm-admission btech-management-quota-ipu cuet-btech-admission-ipu
gtbit-admission ipu-btech-via-cuet mait-admission mait-delhi-fees-courses-placements msit-admission top-ipu-colleges
top-mba-colleges-ipu vips-admission b-tech-colleges-under-IP-university ipu-fees-structure""".split()


def read(n):
    return (WEB / f"{n}.php").read_text(encoding="utf-8")


def test_old_figure_only_appears_as_an_attributed_2025_gazette_range():
    for n in PAGES:
        t = read(n)
        for m in re.finditer(r"1,55,700", t):
            ctx = t[max(0, m.start() - 220): m.end() + 120]
            assert "14.07.2025" in ctx or "ppendix 13" in ctx, (n, ctx[-200:])


def test_college_fee_tables_use_2026_27_figures():
    for n, cell in (("BPIT", "Rs. 1,65,770 for B.Tech"), ("BVP", "Rs. 1,65,770"), ("adgitm-admission", "Rs. 1,60,100 (year 1)"),
                    # MAIT and MSIT publish no 2026-27 notice: their pages use their own row in the 2025-26 fee order
                    ("msit-admission", "Rs. 1,23,600 a year"),
                    ("gtbit-admission", "college_auto_pf('gtbit-admission'")):   # official fee-order row, rendered by the shared builder
        t = read(n)
        assert cell in t, n
        assert "Rs. 1,55,700" not in t, n


def test_top_pages_no_longer_show_btech_fee_as_mba_fee_or_stale_fee():
    mba = read("top-mba-colleges-ipu")
    assert "Rs 1,55,700" not in mba and "1.74-2.04" not in mba  # B.Tech figure was wrongly used for MAIT's MBA
    top = read("top-ipu-colleges")
    assert "Rs 1,55,700" not in top and "Rs 1,65,770 (2026-27)" in top and "1.60-1.66" not in top
    assert "~₹1.55L/yr" not in read("b-tech-colleges-under-IP-university")


def test_range_sentences_cite_the_colleges_notices():
    for n in ("IPU-B-Tech-admission-2026", "cuet-btech-admission-ipu", "ipu-btech-via-cuet"):
        t = read(n)
        assert "1,60,100" in t and "1,65,770" in t, n
    mq = read("btech-management-quota-ipu")   # college by college, each figure with its year
    assert "Rs. 1,65,770 for 2026-27" in mq and "2025-26 government fee order" in mq
    assert "Rs. 1,53,500 a year in the 2025-26" in read("mait-delhi-fees-courses-placements")   # MAIT's own row in the fee order
    assert "7.17 lakh" not in read("mait-delhi-fees-courses-placements")   # derived from the old figure


def test_fee_page_meta_updated_with_approval_and_nothing_else_in_head():
    t = read("ipu-fees-structure")
    assert "yearly tuition: B.Tech from Rs. 1,23,600" in t   # owner OK 2026-12-27
    assert "<title>IPU Fee Structure 2026 – B.Tech, BBA, Law, MBA, BCA, B.Com Fees</title>" in t
    assert "Appendix 13(i)" in t and "23.07.2025" in t          # explains the brochure-vs-notice difference


def test_three_page_metas_carry_official_fees():
    # owner OK 2026-12-27: titles and descriptions moved to 2027, old 1.6-1.66L range replaced by the fee order
    for p in ("mait-admission", "mait-delhi-fees-courses-placements", "IPU-B-Tech-admission-2026"):
        head = read(p).split("</head>")[0]
        assert "1.6-1.66L" not in head and "1.55L" not in head and "2027" in head
    assert "tuition Rs. 1,53,500" in read("mait-delhi-fees-courses-placements")
    assert "tuition Rs. 1,23,600 to 1,53,500" in read("IPU-B-Tech-admission-2026")


def test_top_mba_fees_match_the_official_order():
    import re
    mba = read("top-mba-colleges-ipu")
    data = (WEB / "include/data/college-official-2026.php").read_text()
    for anchor, key in dict(mait="mait", rdias="rdias", msi="msi", gibs="gibs", tecnia="tecnia", bpit="bpit", dias="dias", donbosco="donbosco").items():
        rec = re.search(r"^    '%s' .*" % key, data, re.M).group(0)
        n = re.search(r"'mba' => (\d{6})", rec).group(1)
        shown = f"Rs {n[0]},{n[1:3]},{n[3:]}"
        row = re.search(r'<tr>.*?href="#%s".*?</tr>' % anchor, mba).group(0)
        assert shown in row, (anchor, shown)
    assert "lowest fees" not in mba and "1.10 lakh" not in mba and "10-20 lakh" not in mba


def test_top_mba_lists_only_colleges_with_an_official_mba():
    # PG brochure 2026-27 ch 13 lists HMR for B.Tech only. Owner OK 2026-12-27
    mba = read("top-mba-colleges-ipu")
    assert "HMR" not in mba and 'id="iitm"' in mba and "not an official ranking" in mba
    assert "based on placements" not in mba


def test_top_ipu_colleges_uses_published_figures():
    import re
    top = read("top-ipu-colleges")
    assert not re.search(r"\d ?LPA", top) and "lowest fees" not in top and "percentile" not in top
    for x in ("6.69 lakh", "usictPlaceReport202425.pdf", "7.1 lakh", "60,416", "Rs 1,23,600", "not an official ranking"):
        assert x in top, x
