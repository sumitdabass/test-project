import json, re
from pathlib import Path

WEB = Path(__file__).resolve().parents[1] / "website_download"


def read(name):
    return (WEB / name).read_text()


def test_bpit_campus_sentence_has_no_doubled_word():
    facts = json.loads(read("include/data/college-facts-2026.json"))
    assert facts["bpit"]["campus_area_acres"]["v"] == 6
    import subprocess, textwrap
    code = textwrap.dedent(f"""\
      <?php $faqs = []; $facts_key = 'bpit'; include '{WEB}/include/components/college-facts-faq.php';
      echo json_encode($faqs);""")
    out = json.loads(subprocess.run(["php"], input=code, text=True, capture_output=True).stdout)
    answers = " ".join(o["answer"] for o in out)
    assert "BPIT's campus covers about 6 acres." in answers
    assert "about about" not in answers


def test_fee_answers_carry_the_table_scope_qualifier():
    # ipu-fees-structure.php Type column: law + LLM rows are USLLS (university school); affiliated colleges differ.
    pattern = re.compile(r"At USLLS[^<]{0,200}?Rs\. 1,(?:45,200|30,000).{0,700}?[Aa]ffiliated", re.S)
    for page in ("IPU-Law-Admission.php", "top-law-colleges-ipu.php", "law-3-year-admission-ipu.php",
                 "comprehensive-guide-to-bballb-admission-in-ip-university.php"):
        assert pattern.search(read(page)), page
    # LLM: no tuition figure is sourced on the site, so only the scope + affiliated qualifier is required
    assert re.search(r"At USLLS[^<]{0,600}?[Aa]ffiliated", read("llm-admission-ipu.php"), re.S)
    assert "Rs. 1,30,000 in tuition" not in read("llm-admission-ipu.php")


def test_mba_mq_page_does_not_present_usms_fee_as_quota_fee():
    t = read("mba-management-quota-ipu.php")
    sec = t[t.index("<h2>MBA Fees at IPU</h2>"): t.index("<h2>Need Help with MBA Admission?</h2>")]
    assert "USMS" in sec and "affiliated" in sec.lower()


def test_conflicting_fee_faqs_not_added_to_bba_and_bcom_pages():
    assert "What are IPU BBA fees?" not in read("comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php")
    assert "What are IPU B.Com Hons fees?" not in read("bcom-admission-ipu.php")


def test_bba_guide_has_single_faqpage_block():
    t = read("comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php")
    assert t.count('"@type": "FAQPage"') + t.count('"@type":"FAQPage"') == 0   # only the component emits it now


def test_usar_is_not_labelled_dwarka_anywhere_public():
    for page in ("ipu-btech-cutoff-2025.php", "best-btech-colleges-ipu.php", "ipu-colleges-list.php"):
        t = read(page)
        assert "USAR Dwarka" not in t and "USAR, Dwarka" not in t, page
    lst = read("ipu-colleges-list.php")
    m = re.search(r'usar-admission\.php[^\n]*</a></td>\s*<td[^>]*>([^<]*)</td>', lst)
    assert m and "Dwarka" not in m.group(1), m and m.group(1)


def test_dwarka_hub_lists_tips():
    assert "/tips-admission.php" in read("ipu-colleges-in-dwarka.php")


def test_mbs_title_and_h1_do_not_promise_fees_or_seats():
    t = read("mbs-college-admission.php")
    title = re.search(r"<title>([^<]*)</title>", t).group(1)
    h1 = re.search(r'\$hero_(?:title|h1) = "([^"]*)"', t).group(1)
    facts = json.loads(read("include/data/college-facts-2026.json"))
    has_fees = bool(facts.get("mbs", {}).get("fees"))
    if not has_fees:
        assert "Fees" not in title and "Seats" not in title
        assert "Fees" not in h1 and "Seats" not in h1


def test_cutoff_template_does_not_duplicate_admission_page_table():
    t = read("include/components/college-cutoff-page.php")
    assert "btech-cutoff-rounds-table.php" not in t
    assert "Round 1 to Round 3" in t


def test_adgitm_page_uses_current_name_and_sourced_facts():
    facts = json.loads(read("include/data/college-facts-2026.json"))
    a = facts["adgitm"]
    assert "ADGIPS" in a["short"] and "formerly ADGITM" in a["short"]
    assert a["campus_area_acres"]["v"] == 8.08
    assert {f["course"] for f in a["fees"]} >= {"B.Tech", "BBA", "BA LLB / BBA LLB", "MBA"}
    assert "facts_key = 'adgitm'" in read("adgitm-admission.php")


def test_mait_and_msit_intake_rows_are_sourced():
    facts = json.loads(read("include/data/college-facts-2026.json"))
    mait = facts["mait"]["intake"]; msit = facts["msit"]["intake"]
    assert mait["source"].startswith("https://mait.ac.in/") and msit["source"].startswith("https://msit.in/")
    assert {"programme": "B.Tech Information Technology", "seats": "300"} in mait["v"]
    assert {"programme": "B.Tech Computer Science & Engineering", "seats": "300"} in msit["v"]
    assert "facts_key = 'mait'" in read("mait-admission.php")


def test_mbs_page_states_eligibility_from_college_admission_page():
    t = read("mbs-college-admission.php")
    for phrase in ("NATA", "45% aggregate", "JEE / CUET", "GGSIPU CET / CUET", "50% aggregate"):
        assert phrase in t, phrase
    assert "mbscollege.org/web/mbsclg/admission-v8.html" in t


def test_adgips_tier_c_title_test_applied_exactly_as_approved():
    t = read("adgitm-admission.php")
    assert "<title>ADGIPS Delhi (formerly ADGITM) Admission 2026 – Fees, Cutoff & Courses</title>" in t
    meta = re.search(r'<meta name="description" content="([^"]*)"', t).group(1)
    assert meta.startswith("ADGIPS Delhi (formerly ADGITM) under IPU:") and len(meta) <= 160
    assert "MCA" not in meta                      # MCA is not offered per adgips.ac.in
    # everything else in the head stays as it was: canonical, hero heading
    assert 'rel="canonical" href="https://ipu.co.in/adgitm-admission.php"' in t
    assert '$hero_title = "ADGITM Admission 2026 &ndash; Courses, Fees &amp; Placements";' in t


def test_pdf_pass_rows_are_sourced_to_the_pdfs():
    facts = json.loads(read("include/data/college-facts-2026.json"))
    bp = {f["course"]: f for f in facts["bpit"]["fees"]}
    assert bp["B.Tech"]["per_year_inr"] == 202270 and bp["BBA"]["per_year_inr"] == 161020 and bp["MBA"]["per_year_inr"] == 240220
    assert all(f["source"].endswith("Annual-fee-for-first-year-2026-27_compressed.pdf") for f in bp.values())
    bv = facts["bvp"]
    assert bv["fees"][0]["per_year_inr"] == 212270 and "1,65,770" in bv["fees"][0]["note"]
    assert {"programme": "B.Tech Computer Science & Engineering", "seats": "240"} in bv["intake"]["v"]
    assert "30.06.2028" in bv["accreditation"]["v"]
    assert "159,959 (2025-26)" in bv["last_rank_cse"]["v"]
    assert all(v["source"].startswith("https://bvcoend.ac.in/") for v in (bv["intake"], bv["last_rank_cse"], bv["accreditation"]))
    mbs = facts["mbs"]["intake"]
    assert {"programme": "B.Arch", "seats": "120"} in mbs["v"] and {"programme": "BCA", "seats": "60"} in mbs["v"]
    mait = facts["mait"]["highest_package_lpa"]
    assert mait["v"] == 130 and "1,375 offers" in mait["note"] and mait["source"].endswith("/images/placement/2021-25.pdf")


def test_pdf_pass_facts_render_on_pages():
    import subprocess, textwrap
    def faqs(key):
        code = f"<?php $faqs = []; $facts_key = '{key}'; include '{WEB}/include/components/college-facts-faq.php'; echo json_encode($faqs);"
        return " ".join(o["answer"] for o in json.loads(subprocess.run(["php"], input=code, text=True, capture_output=True).stdout))
    assert "Rs. 2,02,270" in faqs("bpit") and "Rs. 2,40,220" in faqs("bpit")
    assert "Rs. 2,12,270" in faqs("bvp") and "B.Tech Computer Science & Engineering 240" in faqs("bvp")
    assert "B.Arch 120" in faqs("mbs") and "130 LPA" in faqs("mait")
