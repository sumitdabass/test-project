import re, subprocess, json
from pathlib import Path

WEB = Path(__file__).resolve().parents[1] / "website_download"
PAGE = WEB / "ipu-fees-structure.php"


def official():
    code = f"<?php echo json_encode(include '{WEB}/include/data/college-official-2026.php');"
    return json.loads(subprocess.run(["php"], input=code, text=True, capture_output=True).stdout)


def text():
    return PAGE.read_text()


def test_college_2026_27_notices_are_listed():
    t = text()
    assert "B.Tech Rs. 1,65,770, BBA Rs. 1,24,520, MBA Rs. 2,03,720" in t
    assert "rising to Rs. 2,20,640 in year 4 (about Rs. 7.69 lakh in all)" in t
    assert "1,55,700" not in t and "1,41,750" not in t      # range is not in the fee order


def test_four_year_total_matches_the_published_schedule():
    # BVCOE 2026-27 batch academic fees: years 1-4
    assert 165770 + 182347 + 200582 + 220640 == 769339   # about Rs. 7.69 lakh


def test_affiliated_ranges_come_from_the_fee_order_and_quoted_ranges_match():
    # owner OK 2026-12-27: official ranges replace the old BBA/BCA/B.Com/BJMC ones
    t, rng = text(), {}
    for c in official()["colleges"].values():
        if not c.get("uss"):
            for k, v in c.get("fee", {}).items():
                rng.setdefault(k, []).append(v)
    want = {"btech": (123600, 153500), "bba": (69400, 115300), "bca": (67300, 113200), "llb": (92000, 117200), "mba": (137500, 188700)}
    for k, v in want.items():
        assert (min(rng[k]), max(rng[k])) == v, k
    assert "off_data()['colleges']" in t
    for old in ("1,20,000", "80,000 - 1,50,000", "40,000 - 1,50,000", "90,000 - 1,50,000"):
        assert old not in t, old


def test_sources_are_stated():
    t = text()
    src = t[t.index("<h2>Source of Data</h2>"):]
    assert "BPIT" in src and "BVCOE" in src and "23.07.2025" in src


def test_title_unchanged_and_meta_is_the_approved_one():
    t = text()
    assert "<title>IPU Fee Structure 2026 – B.Tech, BBA, Law, MBA, BCA, B.Com Fees</title>" in t
    assert "B.Tech from Rs. 1,23,600, BBA Rs. 69,400, BCA Rs. 67,300, MBA Rs. 1,37,500, BA LLB Rs. 92,000" in t   # owner OK 2026-12-27


def test_bvcoe_dataset_matches_published_last_admission_ranks():
    # Cross-check: Round 3 Delhi Max Rank in btech-cutoffs-2025.php == BVCOE AICTE disclosure 2025-26 last rank.
    code = f"""<?php $d = include '{WEB}/include/data/btech-cutoffs-2025.php'; $k = 'Bharati Vidyapeeths College of Engineering';
      $o = []; foreach ($d[$k] as $b => $r) {{ $o[$b] = $r['round_3']['delhi']['max']; }} echo json_encode($o);"""
    got = json.loads(subprocess.run(["php"], input=code, text=True, capture_output=True).stdout)
    expected = {"Computer Science & Engineering": 159959, "Electronics & Communication Engineering": 257480,
                "Information Technology": 188921, "Electrical & Electronics Engineering": 325165}
    for branch, rank in expected.items():
        assert got[branch] == rank, branch
    ice = [v for k, v in got.items() if k.startswith("Instrumentation")][0]
    assert ice == 377275          # disclosure prints 377275 for ICE
    facts = json.loads((WEB / "include/data/college-facts-2026.json").read_text())
    assert "159,959 (2025-26)" in facts["bvp"]["last_rank_cse"]["v"]


def test_usms_mba_fee_matches_pg_brochure():
    t = text()
    assert 193600 + 212960 == 406560
    assert "'Rs. 1,93,600', 'Rs. 2,29,100', 'Rs. 4,06,560'" in t


def test_mca_mtech_llb_llm_fees_match_brochure_chapter_14():
    t = text()
    assert 145200 + 159720 == 304920 and 145200 + 159720 + 175692 == 480612
    assert "MCA, M.Tech (Regular), 2 years', 'Rs. 1,45,200', 'Rs. 1,80,700', 'Rs. 3,04,920'" in t
    assert "LLB, 3 years', 'Rs. 1,45,200', 'Rs. 1,80,700', 'Rs. 4,80,612'" in t
    assert "LLM, 1 year', 'Rs. 1,45,200', 'Rs. 1,80,700'" in t


def test_ug_programme_durations_are_four_years_per_nep():
    t = text()
    for name in ("BBA", "BCA", "B.Com (Hons)", "BJMC"):
        assert f"['{name}', 4]" in t, name


def test_law_admission_page_has_no_unsourced_llm_fee():
    t = open("website_download/IPU-Law-Admission.php", encoding="utf-8").read()
    assert "Rs. 1,30,000 &ndash; Rs. 1,50,000 per year" not in t
    assert "/llm-admission-ipu.php" in t


def test_barch_and_btech_totals_match_the_sourced_schedules():
    t = text()
    assert 169400 + 186340 + 204974 + 225471 == 786185 and 786185 + 248019 == 1034204
    assert "'Rs. 10,34,204'" in t and "'Rs. 7,86,185'" in t


def test_mbbs_row_has_no_unsourced_lakh_range():
    t = open("website_download/ipu-fees-structure.php", encoding="utf-8").read()
    assert "Rs. 15 - 30 L" not in t and "Rs. 15-30 lakh" not in t and "75 L - 1.5 Cr" not in t
    assert "Rs. 25,000 university charges per year" in t


def test_mbbs_matches_the_sfrc_gazette():
    t = text()
    assert "Army College of Medical Sciences charges Rs. 5,55,700" in t and "service bond" in t


def test_refund_section_prints_no_unsourced_percentages():
    t = text()
    sec = t[t.index("IPU Fee Refund Policy"): t.index("<h2>Source of Data</h2>")]
    assert "90%" not in sec and "80%" not in sec and "ch16.pdf" in sec