"""Phase 1 Task 2: MBA hub + top-MBA + USMS upgrades from official 2026 data.

- The data file only carries rows with an official https source.
- The hub gains three H2 sections after its original last H2.
- top-mba-colleges-ipu.php is on the unified shell: one H1, one form, hero call button.
- The first 200 words of each page are unchanged vs BASE (the commit before this task).
"""
import html as _html
import json
import re
import socket
import subprocess

import owner_edits_20261128
import time
import urllib.error
import urllib.request
from pathlib import Path

import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
BASE = "2bbe1c4"  # HEAD at the start of Task 2 (after the wave-1 year switch)
DATA = WEB / "include" / "data" / "mba-2026-official.php"
PAGES = ["mba-admission-ip-university.php", "top-mba-colleges-ipu.php", "usms-admission.php"]
NEW_HUB_H2 = ["IPU MBA 2027-28 timeline (tentative)", "College-wise MBA fees", "Which IPU MBA colleges actually fill"]
VACANCY_NOTICE = "https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/09/202609131605798467.pdf"
SFRC_NOTICE = "https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/01/20260102850241896.pdf"


def _data():
    out = subprocess.run(["php", "-r", f"echo json_encode(include '{DATA}');"], capture_output=True, text=True, check=True).stdout
    return json.loads(out)


def _base(name):
    src = subprocess.run(["git", "show", f"{BASE}:website_download/{name}"], cwd=ROOT,
                         capture_output=True, text=True, check=True).stdout
    return owner_edits_20261128.apply(name, src)   # owner-approved fixes 2026-11-28


def _words(src, n=200):
    body = src.split("</head>", 1)[-1]
    body = re.sub(r"<\?(?:php|=).*?\?>", " ", body, flags=re.S)
    body = re.sub(r"<(script|style)\b.*?</\1>", " ", body, flags=re.S)
    body = re.sub(r"<!--.*?-->", " ", body, flags=re.S)
    body = re.sub(r"<[^>]+>", " ", body)
    return _html.unescape(body).split()[:n]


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


def _get(server, page):
    with urllib.request.urlopen(f"{server}/{page}", timeout=20) as r:
        assert r.status == 200
        return r.read().decode("utf-8", "replace")


# ---------- data file ----------

def test_data_every_row_has_https_source():
    d = _data()
    assert set(d) >= {"fees", "vacancy_2026_09_12", "rounds_2026", "timeline_2027", "source_urls"}
    rows = list(d["fees"].values()) + d["vacancy_2026_09_12"] + d["rounds_2026"] + d["timeline_2027"]
    assert rows
    for r in rows:
        assert str(r.get("source", "")).startswith("https://"), r
    for u in d["source_urls"].values():
        assert u.startswith("https://"), u


def test_data_vacancy_matches_official_notice():
    d = _data()
    vac = d["vacancy_2026_09_12"]
    assert len(vac) == 24 and sum(r["vacant"] for r in vac) == 632      # official list, 12.09.2026
    assert all(r["source"] == VACANCY_NOTICE for r in vac)
    usms = [r["vacant"] for r in vac if r["institute"].startswith("University School of Management Studies")]
    assert usms == [1, 0, 0]


def test_data_fees_only_sourced_usms_with_batch_label():
    d = _data()
    assert list(d["fees"]) == ["University School of Management Studies (USMS), Dwarka"]
    usms = d["fees"]["University School of Management Studies (USMS), Dwarka"]
    assert usms["tuition_yr1"] == 193600 and usms["batch"] == "2026-27"
    assert d["source_urls"]["sfrc_2025"] == SFRC_NOTICE


def test_timeline_rows_are_labelled_tentative():
    for r in _data()["timeline_2027"]:
        assert r["basis"] and ("2025" in r["basis"] or "2026" in r["basis"]), r


# ---------- hub ----------

def test_hub_new_sections_follow_original_last_h2(server):
    html = _get(server, "mba-admission-ip-university.php")
    h2 = [re.sub(r"<[^>]+>", "", m).strip() for m in re.findall(r"<h2[^>]*>(.*?)</h2>", html, re.S)]
    orig_last = "Need Help with MBA Admission?"
    i = h2.index(orig_last)
    assert h2[i + 1:i + 4] == NEW_HUB_H2, h2[i:]
    rest = html[html.index('<div class="ipu-body__rest">'):html.index('<div class="ipu-related')] if '<div class="ipu-related' in html else html
    for t in NEW_HUB_H2:
        assert t in rest
    assert "tentative, based on the 2025 and 2026 cycles" in html
    assert VACANCY_NOTICE in html and SFRC_NOTICE in html
    assert "2026-27 batch" in html and "193,600" not in html and "1,93,600" in html
    assert "632" in html


def test_new_fee_figure_sits_next_to_2026_27(server):
    html = _get(server, "mba-admission-ip-university.php")
    sec = html[html.index("College-wise MBA fees"):]
    sec = sec[:sec.index("Which IPU MBA colleges actually fill")]
    rows = [r for r in re.findall(r"<tr\b.*?</tr>", sec, re.S) if "1,93,600" in r]
    assert rows
    for r in rows:                      # the official figure's row names its real batch, never 2027-28
        assert "2026-27" in r and "2027-28" not in r, r


# ---------- one form, no forbidden copy ----------

@pytest.mark.parametrize("page", PAGES)
def test_one_form_and_cta_wording(server, page):
    html = _get(server, page)
    assert len(re.findall(r'<form\b[^>]*action="[^"]*sendemail\.php"', html)) == 1
    assert len(re.findall(r"<form\b", html)) == 1
    assert len(re.findall(r"<h1[\s>]", html.split("</head>")[-1])) == 1


def test_components_have_no_counsellor_wording():
    for f in (WEB / "include/components/mba-tables.php", DATA):
        t = f.read_text(encoding="utf-8").lower()
        assert "counsellor" not in t and "counselor" not in t and "9899991342" not in t


# ---------- top-MBA on the unified shell ----------

def test_top_mba_unified_shell(server):
    html = _get(server, "top-mba-colleges-ipu.php")
    body = html.split("</head>")[-1]
    assert 'class="ipu-body"' in body and "ipu-page-hero" in body
    assert "components/hero-banner.php';" not in (WEB / "top-mba-colleges-ipu.php").read_text(encoding="utf-8")
    assert re.search(r'<a href="tel:\+919899991342"[^>]*data-cta-src="hero"', body)
    h1 = [re.sub(r"<[^>]+>", "", m).strip() for m in re.findall(r"<h1[^>]*>(.*?)</h1>", body, re.S)]
    assert h1 == ["Top 10 MBA Colleges in IPU 2027 – Ranking &amp; Fees"] or h1 == ["Top 10 MBA Colleges in IPU 2027 – Ranking & Fees"]
    assert re.search(r"<h2[^>]*>Top 10 MBA Colleges in IPU 2027</h2>", body)      # demoted body H1


# ---------- USMS ----------

def test_usms_mba_section_and_link_block(server):
    html = _get(server, "usms-admission.php")
    rest = html[html.index('<div class="ipu-body__rest">'):]
    assert "USMS MBA seats in 2025 and 2026" in rest
    for href in ("/mba-admission-ip-university.php", "/top-mba-colleges-ipu.php", "/ipu-mba-cutoff-2025.php", "/mba-management-quota-ipu.php"):
        assert f'href="{href}"' in rest, href
    assert VACANCY_NOTICE in rest


# ---------- first 200 words ----------

@pytest.mark.parametrize("page", PAGES)
def test_first_200_words_unchanged(page):
    cur = (WEB / page).read_text(encoding="utf-8")
    assert _words(cur) == _words(_base(page))


TASK3_TOP_MBA_RELATED = "  ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2025 MBA closing ranks and 2026 vacant seats, college by college'],\n"


FIX_TOP_MBA_META = ("CAT/CMAT cutoffs, 2026-27 fees and placements compared.",
                    "CAT/CMAT cutoff, fees Rs.1.3L, placements 6-12 LPA.")


def test_top_mba_is_exactly_the_codemod_output_of_base():
    """The shell conversion is the banner codemod (with --demote-h1) applied to BASE, nothing hand-edited."""
    import importlib.util
    spec = importlib.util.spec_from_file_location("unify_banner_page", ROOT / "scripts" / "unify_banner_page.py")
    m = importlib.util.module_from_spec(spec); spec.loader.exec_module(m)
    m.DEMOTE = True
    try:
        cur = (WEB / "top-mba-colleges-ipu.php").read_text(encoding="utf-8")
        cur = cur.replace(TASK3_TOP_MBA_RELATED, "", 1)       # Task 3's one added related-pages entry
        cur = cur.replace(*FIX_TOP_MBA_META, 1)               # final-review fix: meta no longer quotes unsourced figures
        assert m.convert(_base("top-mba-colleges-ipu.php")) == cur
    finally:
        m.DEMOTE = False


# ---------- Task 3: internal links, cutoff 2026 section, quota body ----------

CUTOFF = "ipu-mba-cutoff-2025.php"
QUOTA = "mba-management-quota-ipu.php"
VACANCY_H2 = "2026: vacancies (no closing-rank list located)"


def _inbound(target):
    pat = re.compile(rf"""href="/{re.escape(target)}"|'url' => '/{re.escape(target)}'""")
    return {p.name: len(pat.findall(p.read_text(encoding="utf-8", errors="replace")))
            for p in WEB.glob("*.php") if p.name != target and pat.search(p.read_text(encoding="utf-8", errors="replace"))}


@pytest.mark.parametrize("target", [CUTOFF, QUOTA])
def test_mba_cutoff_and_quota_have_at_least_4_inbound_links(target):
    links = _inbound(target)
    assert sum(links.values()) >= 4, links
    for src in ("mba-admission-ip-university.php", "top-mba-colleges-ipu.php", "usms-admission.php",
                "mait-admission.php"):
        assert links.get(src), (target, src)
    # MSIT is in neither official MBA list (2025, 2026): no new MSIT -> MBA cards until the owner rules
    assert not links.get("msit-admission.php"), target


def test_cutoff_and_quota_link_each_other():
    assert _inbound(CUTOFF).get(QUOTA)
    assert _inbound(QUOTA).get(CUTOFF)
    assert "'url' => '/bba-management-quota-ipu.php'" not in (WEB / CUTOFF).read_text(encoding="utf-8")   # was mislabelled "MBA Management Quota"


def test_cutoff_page_2026_vacancy_section(server):
    html = _get(server, CUTOFF)
    h2 = [re.sub(r"<[^>]+>", "", m).strip() for m in re.findall(r"<h2[^>]*>(.*?)</h2>", html, re.S)]
    assert VACANCY_H2 in h2
    assert h2.index(VACANCY_H2) > h2.index("Important Notes")          # below the existing content
    rest = html[html.index('<div class="ipu-body__rest">'):]
    sec = rest[rest.index(VACANCY_H2):]
    sec = sec[:sec.index("</div>\n\n</div>")] if "</div>\n\n</div>" in sec else sec
    assert VACANCY_NOTICE in sec and "632" in sec and "12.09.2026" in sec
    assert len(re.findall(r"<tr\b", sec)) == 1 + 24 + 1               # header + 24 official rows + total
    for bad in ("JIMS", "MAIMS", "counsellor", "9899991342", "2027-28 cutoff"):
        assert bad not in sec, bad


def test_cutoff_page_jsonld_unchanged():
    pat = r'<script type="application/ld\+json">(.*?)</script>'
    cur = re.findall(pat, (WEB / CUTOFF).read_text(encoding="utf-8"), re.S)
    old = re.findall(pat, _base(CUTOFF), re.S)
    assert cur == old


def test_quota_body_usms_has_no_mq_after_first_200_words():
    src = (WEB / QUOTA).read_text(encoding="utf-8")
    assert _words(src) == _words(_base(QUOTA))
    words = " ".join(_words(src, 5000))
    i = words.index("USMS still appears on this page")
    assert len(words[:i].split()) > 200
    para = words[i:i + 900]
    assert "no management quota" in para and "unaided affiliated" in para
    assert "https://www.ipu.ac.in/adm2026/adm2026br/br280126pgprg/ch12.pdf" in src
    for tag in ("title", "h1", "h2", "h3"):
        pat = rf"<{tag}\b[^>]*>(.*?)</{tag}>"
        assert re.findall(pat, src, re.S) == re.findall(pat, _base(QUOTA), re.S), tag
    assert re.search(r'<meta name="description" content="(.*?)"', src)[1] == re.search(r'<meta name="description" content="(.*?)"', _base(QUOTA))[1]


# ---------- Task 4: MABS PGDM page on the unified shell ----------

MABS = "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"
MABS_BASE = "5193239"  # HEAD at the start of Task 4
MABS_TRUST_LINE = "$show_trust_bar = false; // PGDM is not a GGSIPU programme: no IPU trust bar on this page\n"


def _mabs_base():
    return subprocess.run(["git", "show", f"{MABS_BASE}:website_download/{MABS}"], cwd=ROOT,
                          capture_output=True, text=True, check=True).stdout


def test_mabs_unified_shell_one_h1_one_form_no_trust_bar(server):
    html = _get(server, MABS)
    body = html.split("</head>")[-1]
    assert 'class="ipu-body"' in body and "ipu-page-hero" in body
    assert len(re.findall(r"<h1\b", body)) == 1
    assert "Maharaja Agrasen Business School (MABS): One of the Best PGDM Colleges in Delhi" in body
    assert len(re.findall(r'<form\b[^>]*action="[^"]*sendemail\.php"', html)) == 1
    assert len(re.findall(r"<form\b", html)) == 1
    assert "Students Graduated" not in body and "trust-bar" not in body      # trust-bar.php markup absent


def test_mabs_pgdm_statement_below_first_200_words(server):
    html = _get(server, MABS)
    rest = html[html.index('<div class="ipu-body__rest">'):]
    assert "What a PGDM is (and how it differs from IPU MBA)" in rest
    assert "AICTE-approved" in rest and "not a GGSIPU programme" in rest
    assert 'href="/mba-vs-pgdm.php"' in rest
    for src in ("https://www.careers360.com/mba/articles/mabs-pgdm-admission-2027-open",
                "https://gim.ac.in/blog/pgdm-vs-mba-in-india-differences-salary-recognition-career-scope/"):
        assert src in rest


def test_mabs_no_unsourced_fee_and_no_counsellor():
    t = (WEB / MABS).read_text(encoding="utf-8")
    # owner 2026-11-28: the official fee appears once, with its mabs.ac.in source; no unofficial figure
    assert t.count("8,90,000") == 1 and owner_edits_20261128.MABS_FEE_NEW in t
    for fee in ("8.9 lakh", "12.98", "12,98,000", "1.2 Crore", "22 LPA", "Google"):
        assert fee not in t
    assert "counsellor" not in t.lower() and "counselor" not in t.lower()


def test_mabs_head_and_first_200_words_unchanged():
    cur, base = (WEB / MABS).read_text(encoding="utf-8"), _mabs_base()
    assert cur.split("</head>")[0] == base.split("</head>")[0]          # title, meta, canonical byte-identical
    assert _words(cur) == _words(base)


def test_mabs_is_the_codemod_output_plus_two_additions():
    """Shell conversion = unify_legacy_page.convert(base); the only hand edits are the trust-bar opt-out and the PGDM section."""
    import importlib.util
    spec = importlib.util.spec_from_file_location("unify_legacy_page", ROOT / "scripts" / "unify_legacy_page.py")
    m = importlib.util.module_from_spec(spec); spec.loader.exec_module(m)
    cur = (WEB / MABS).read_text(encoding="utf-8").replace(MABS_TRUST_LINE, "", 1)
    cur = owner_edits_20261128.revert(MABS, cur)   # owner claim fixes 2026-11-28 are hand edits by approval
    # MABS consolidation Option C (owner 2026-11-28): the FAQ/BreadcrumbList block after .ipu-body is a third addition
    # (the merged sections sit inside the PGDM-section span stripped below)
    m0 = cur.index("<!-- MABS merge (Option C): FAQ"); m1 = cur.index("<!-- /MABS merge -->\n\n", m0) + len("<!-- /MABS merge -->\n\n")
    cur = cur[:m0] + cur[m1:]
    start = cur.index("\n\n<h2>What a PGDM is")
    end = cur.index("\n  </div>\n\n</div>", start)
    assert m.convert(_mabs_base()) == cur[:start] + cur[end:]


def test_no_new_page_claims_ggsipu_has_not_published_2026_closing_ranks():
    """Research says 'none located', not 'not published': the wording must match the evidence."""
    for f in ("ipu-mba-cutoff-2025.php", "usms-vs-mait-vs-msi-mba.php"):
        t = (WEB / f).read_text(encoding="utf-8")
        assert "has not published MBA closing ranks" not in t and "closing ranks not published" not in t, f
        assert "2026 closing ranks have been published" not in t and "not published for any IPU MBA college" not in t, f
        assert "could not locate published" in t, f


def test_mba_vs_pgdm_has_no_stale_pgdm_last_date_and_round2_is_one_window():
    t = (WEB / "mba-vs-pgdm.php").read_text(encoding="utf-8")
    assert "19 Dec 2026" not in t and "PGDM deadlines typically fall between December and March" in t
    assert "$src['imi_c360']" in t
    r = (WEB / "ipu-mba-counselling-rounds-explained.php").read_text(encoding="utf-8")
    assert "20.07.2026" not in r and "brought forward" not in r
    assert "Round 2 fresh registration and choice filling ran 21-22.07.2026" in r and "Notification 125/2026" in r
