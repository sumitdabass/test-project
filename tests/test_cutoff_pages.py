import subprocess, sys, time, urllib.request, urllib.error, socket
from pathlib import Path
import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
sys.path.insert(0, str(ROOT / "scripts"))
from seo_verify import check_html


def _free_port():
    s = socket.socket(); s.bind(("127.0.0.1", 0)); p = s.getsockname()[1]; s.close(); return p


@pytest.fixture(scope="module")
def server():
    port = _free_port()
    proc = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", str(WEB)],
                            stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, cwd=WEB)
    base = f"http://127.0.0.1:{port}"
    for _ in range(50):
        try:
            urllib.request.urlopen(base + "/robots.txt", timeout=1); break
        except urllib.error.HTTPError:
            break
        except Exception:
            time.sleep(0.1)
    yield base
    proc.terminate(); proc.wait()


def _get(url):
    try:
        with urllib.request.urlopen(url, timeout=20) as r:
            return r.status, r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode("utf-8", "replace")


@pytest.mark.parametrize("page,short,inst", [
    ("mait-cutoff.php", "MAIT", "Maharaja Agrasen Institute of Technology"),
    ("msit-cutoff.php", "MSIT", "Maharaja Surajmal Institute Technology"),
])
def test_cutoff_page_renders_clean(server, page, short, inst):
    status, html = _get(f"{server}/{page}")
    assert status == 200
    assert check_html(html, strict_faq_phone=True) == []
    assert f"https://ipu.co.in/{page}" in html            # self-canonical
    assert f"What is the {short} cutoff for CSE?" in html   # data-driven FAQ rendered
    assert "Computer Science" in html                       # branch table rendered
    assert "Fatal error" not in html and "Warning:" not in html


def test_unknown_institute_fails_loudly(server):
    src = (WEB / "mait-cutoff.php").read_text().replace(
        "Maharaja Agrasen Institute of Technology", "Nonexistent Institute")
    probe = WEB / "_probe-cutoff.php"
    probe.write_text(src)
    try:
        status, _ = _get(f"{server}/_probe-cutoff.php")
    finally:
        probe.unlink()
    assert status == 500


def test_admission_pages_link_to_cutoff_pages():
    for adm, cut in (("mait-admission.php", "/mait-cutoff.php"), ("msit-admission.php", "/msit-cutoff.php")):
        assert cut in (WEB / adm).read_text()


def test_mbs_and_dwarka_pages(server):
    for page in ("mbs-college-admission.php", "ipu-colleges-in-dwarka.php"):
        status, html = _get(f"{server}/{page}")
        assert status == 200, page
        assert check_html(html, strict_faq_phone=True) == [], page
        assert f"https://ipu.co.in/{page}" in html
    _, mbs = _get(f"{server}/mbs-college-admission.php")
    for phrase in ("MBS College Dwarka", "Courses Offered", "How to Reach", "Admission Process",
                   "Sector 9", "COA", "AICTE"):
        assert phrase in mbs, phrase
    _, hub = _get(f"{server}/ipu-colleges-in-dwarka.php")
    assert "/mbs-college-admission.php" in hub and "/usict-admission.php" in hub


def test_dwarka_hub_does_not_claim_usar_is_in_dwarka(server):
    # ipu.ac.in and usar-admission.php both place USAR on the East Campus (Surajmal Vihar).
    _, hub = _get(f"{server}/ipu-colleges-in-dwarka.php")
    assert "USICT, USAR, USMS" not in hub
    assert "Surajmal Vihar" in hub            # hub clarifies where USAR actually is


def test_sourced_facts_render_on_college_pages(server):
    expect = {
        "msit-admission.php": ["8-acre campus", "NAAC A grade"],
        "maims-admission.php": ["A++"],
        "msi-admission.php": ["Rs. 88,400", "does not run BA Economics or BA English"],
        "BPIT.php": ["about 6 acres", "53.35 lakh", "7.7 lakh"],
        "BVP.php": ["NIRF 2024 engineering band 201-300"],
    }
    for page, phrases in expect.items():
        status, html = _get(f"{server}/{page}")
        assert status == 200, page
        for ph in phrases:
            assert ph in html, (page, ph)
        assert html.count('"@type":"FAQPage"') + html.count('"@type": "FAQPage"') == 1, page


def test_ba_llb_cutoff_leads_with_official_2026_ranks():
    import pathlib
    import re
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    t = (site / "ipu-ba-llb-cutoff.php").read_text()
    data = (site / "include/data/cutoffs-2026.php").read_text()
    assert t.index("off_cut()['llb']") < t.index("<!-- Round 1 -->")
    assert "latest complete set" not in t and "Age limit" not in t and "Top 5 Law Cutoffs" not in t
    for r in ("4,267", "5,091", "17,957", "22,934", "31,327", "33,240", "52,251", "2,194", "4,346", "7,508", "6,420"):
        assert r in t and re.search(r"\b%s\b" % r.replace(",", ""), data), r


def test_mba_pages_show_official_2026_ranks():
    import pathlib
    import re
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    data = (site / "include/data/cutoffs-2026.php").read_text()
    cut = (site / "ipu-mba-cutoff-2025.php").read_text()
    top = (site / "top-mba-colleges-ipu.php").read_text()
    for route in ("mbacat", "mbacet", "mbacmat"):
        assert "mba_closing_ranks_2026('%s')" % route in cut
    assert "mba_closing_ranks_2026_short(" in top
    assert "could not locate" not in cut and "no closing-rank list" not in cut
    for t in (cut, top):
        assert "not all-India CAT ranks" in t
    for r in ("304", "188", "515", "517", "520", "522", "357", "359"):
        assert re.search(r",\s*%s\]" % r, data), r


def test_mba_seats_and_comparison_pages_match_official_2026_data():
    import pathlib
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    top = (site / "top-mba-colleges-ipu.php").read_text()
    usms = top[top.index('id="usms"'):top.index('id="mait"')]
    assert "International Business" not in usms
    for s in ("MBA 180, of which 18", "MBA 180 (120 in the first shift", "MBA 60 (40 in the first shift", "MBA 90 + MBA (Financial Management) 30"):
        assert s in top, s
    vs = (site / "usms-vs-mait-vs-msi-mba.php").read_text()
    assert "could not locate" not in vs and "not reproduced" not in vs and "not transcribed" not in vs
    cat = (site / "is-cat-compulsory-for-ipu-mba.php").read_text()
    for t in (vs, cat):
        assert "304" in t and "not all-India CAT ranks" in t


def test_mba_page_dates_come_from_official_notices():
    import pathlib
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    t = (site / "mba-admission-ip-university.php").read_text()
    assert "mba_dates_2026()" in t and "11 April 2026" in t
    for old in ("Registration Starts", "June 2026 (tentative)", "Classes Commence"):
        assert old not in t
    d = (site / "include/data/mba-2026-official.php").read_text()
    assert "before_rounds_2026" in d and "202604101558809269.pdf" in d


def test_cet_dates_match_official_2026_notices():
    import pathlib
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    names = ("ipu-cet-admit-card-exam-date-examination-schedule-and-admit-card.php", "mca-admission-ipu.php", "med-admission-ipu.php")
    for n in names:
        t = (site / n).read_text()
        assert "11 April" in t and "202604101558809269.pdf" in t, n
        for old in ("</strong> June 2026", "April&ndash;May 2026", "April 2026 (tentative)", "Classes commence", "Classes Commence", "Expected Timeline"):
            assert old not in t, (n, old)
    assert "6 June 2026" in (site / names[1]).read_text()
    assert "18 June 2026" in (site / names[2]).read_text()


def test_cet_page_entrance_exams_match_brochure_order():
    import pathlib, re
    t = (pathlib.Path(__file__).resolve().parents[1] / "website_download" / "ipu-cet-admit-card-exam-date-examination-schedule-and-admit-card.php").read_text()
    rows = dict(re.findall(r"<td[^>]*>(\d{3})</td><td[^>]*>([^<]*)</td></tr>", t))
    assert len(rows) == 19
    for code in ("114", "125", "126", "146", "184", "197"):
        assert rows[code] == "1. CET, 2. CUET", code
    assert rows["131"].startswith("1. JEE Main") and "CUET" in rows["131"]
    assert rows["121"].startswith("1. CLAT") and "CUET" in rows["121"]
    assert rows["101"].endswith("4. CUET PG") and "CET," not in rows["112"] and rows["100"] == "NATA"


def test_no_page_offers_law_through_ipu_cet():
    import pathlib, re
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    for p in site.glob("*.php"):
        t = p.read_text(errors="ignore")
        for bad in ("CLAT or IPU CET", "IPU CET (Law)", "IPU CET (LLM)", "IPU CET / CLAT + 10+2", "CLAT/IPU CET for", "CUET percentile"):
            assert bad not in t, (p.name, bad)
    assert not re.search(r'(BBA|BJMC)\s*<span class="ty-exam">via CUET', (site / "thank-you.php").read_text())


def test_college_pages_have_no_percentile_cutoffs():
    import pathlib, re
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    for p in site.glob("*.php"):
        t = p.read_text(errors="ignore")
        assert not re.search(r"\d+ ?(-|–|&ndash;|to) ?\d+(th)? percentile", t), p.name
        assert "'round1' =>" not in t and "top 5 BBA colleges" not in t, p.name


def test_btech_counselling_dates_are_the_official_2026_ones():
    import pathlib
    t = (pathlib.Path(__file__).resolve().parents[1] / "website_download" / "GGSIPU-counselling-for-B-Tech-admission.php").read_text()
    for old in ("8 June", "likely to begin", "To be notified", "yet to be", "2026-06-08", "6-8 weeks"):
        assert old not in t, old
    for new in ("10 to 29 June", "2 July", "17 July", "14 September", "2027-28 dates yet"):
        assert new in t, new


def test_main_counselling_pages_use_official_2026_dates():
    import pathlib, re
    site = pathlib.Path(__file__).resolve().parents[1] / "website_download"
    for n in ("ipu-counselling.php", "ipu-choice-filling-strategy.php"):
        t = (site / n).read_text()
        assert not re.search(r"(?<!\d)8 June|25 June|2026-06-08|GMAT", t), n
        assert "30 June" in t and "2 July" in t and "29 June" in t, n


def test_counselling_page_separates_the_law_exams():
    import pathlib
    t = (pathlib.Path(__file__).resolve().parents[1] / "website_download" / "ipu-counselling.php").read_text()
    assert "CLAT-UG / IPU CET" not in t and "CLAT / IPU CET based" not in t
    assert "BA LLB and BBA LLB seats go by CLAT UG rank first" in t
