"""Wave-1 year switch (owner-approved) on 6 MBA/PGDM pages.

Session labels move to 2027 / 2027-28; official figures (fees, brochure
exam years, cutoffs) keep their real year. URLs, canonicals and JSON-LD are
pinned against BASE, the commit before the switch.
"""
import re
import subprocess

import owner_edits_20261128
import owner_edits_20261226
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
BASE = "de87a83"  # last commit before the wave-1 switch
SWITCH_DATE = "2026-11-27"

FILES = [
    "mba-admission-ip-university.php",
    "mba-management-quota-ipu.php",
    "top-mba-colleges-ipu.php",
    "usms-admission.php",
    "ipu-mba-cutoff-2025.php",
    "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php",
]

# The only JSON-LD differences allowed vs BASE: year token in name/headline
# (to match the visible title/H1) and dateModified moved to the switch date.
ALLOWED_JSONLD_DIFFS = {
    "usms-admission.php": [
        ('"headline": "USMS IPU Admission 2026 – MBA Programme & Placements"',
         '"headline": "USMS IPU Admission 2027 – MBA Programme & Placements"'),
        ('"dateModified": "2026-03-24"', f'"dateModified": "{SWITCH_DATE}"'),
    ],
    "top-mba-colleges-ipu.php": [
        ('"headline": "Top 10 MBA Colleges in IPU 2026 – Ranking, Fees & Placements"',
         '"headline": "Top 10 MBA Colleges in IPU 2027 – Ranking, Fees & Placements"'),
        ('"dateModified": "2026-04-07"', f'"dateModified": "{SWITCH_DATE}"'),
        ('"name": "Top 10 MBA Colleges in IPU 2026"', '"name": "Top 10 MBA Colleges in IPU 2027"'),
    ],
    "ipu-mba-cutoff-2025.php": [
        ('"dateModified": "2026-03-25"', f'"dateModified": "{SWITCH_DATE}"'),
    ],
}

# Pages whose content changed and which carry a visible $last_updated.
LAST_UPDATED_PAGES = ["mba-admission-ip-university.php", "top-mba-colleges-ipu.php", "usms-admission.php"]

SOURCED_FIGURES = ["1,93,600", "96,000", "2,29,100"]


def cur(name):
    return (WEB / name).read_text(encoding="utf-8")


def base(name):
    return subprocess.run(["git", "show", f"{BASE}:website_download/{name}"], cwd=ROOT,
                          capture_output=True, text=True, check=True).stdout


def approved_base(name):
    """The page as the owner last approved it: 2026-12-26 for the rewritten MBA pages, else BASE + the 2026-11-28 fixes."""
    if name in owner_edits_20261226.PINNED:
        return owner_edits_20261226.approved(name)
    return owner_edits_20261128.apply(name, base(name))


def titles(t):
    return re.findall(r"<title>(.*?)</title>", t, re.S)


def h1s(t):
    out = re.findall(r"<h1[^>]*>(.*?)</h1>", t, re.S)
    out += re.findall(r"\$hero_(?:h1|title)\s*=\s*(['\"])(.*?)\1;", t)
    return [x if isinstance(x, str) else x[1] for x in out]


def jsonld(t):
    return re.findall(r'<script type="application/ld\+json">.*?</script>', t, re.S)


# Pages later moved to the unified shell with their body H1 demoted to an H2 (owner-approved, Phase 1 Task 2):
# the demoted heading keeps its text and is compared in the H1 slot it used to occupy.
DEMOTED_H1 = {"top-mba-colleges-ipu.php"}


def h1s_with_demoted(t):
    out = re.findall(r'<h2 style="color:#0d1b6e;font-size:32px;margin-bottom:16px">(.*?)</h2>', t, re.S)
    return out + [x[1] for x in re.findall(r"\$hero_(?:h1|title)\s*=\s*(['\"])(.*?)\1;", t)]


def test_wave1_titles_say_2027():
    for f in FILES:
        b, c = base(f), cur(f)
        for getter in (titles, h1s):
            old, new = getter(b), getter(c)
            if getter is h1s and f in DEMOTED_H1:
                assert not re.findall(r"<h1[^>]*>", c), f
                new = h1s_with_demoted(c)
            assert len(old) == len(new), (f, getter.__name__)
            for o, n in zip(old, new):
                if "2026" in o:
                    assert "2027" in n and "2026" not in n.replace("(2026-27)", ""), (f, n)  # dated fee label allowed
                else:
                    assert o == n, (f, o, n)   # e.g. the 2025 cutoff title stays honest
    assert "IPU MBA Cutoff 2025" in titles(cur("ipu-mba-cutoff-2025.php"))[0]
    # owner 2026-11-28: the official MBA list has MSI, not MSIT
    assert "USMS, MAIT, MSI MBA Guide" in titles(cur("mba-management-quota-ipu.php"))[0]


def test_wave1_sourced_figures_keep_year():
    """A 2026-27 official fee must never drift to a 2027-28 label."""
    for f in FILES:
        b, c = approved_base(f), cur(f)   # owner-approved fee fixes 2026-11-28
        for fig in SOURCED_FIGURES:
            def near(t, label):
                # "2027-28 [fee] to be notified" is the honest caveat, not a relabel
                win = lambda m: re.sub(r"2027-28 (?:fee )?to be notified", "", t[max(0, m.start() - 120): m.end() + 120])
                return sum(1 for m in re.finditer(re.escape(fig), t) if label in win(m))
            assert c.count(fig) == b.count(fig), (f, fig)
            assert near(c, "2026-27") >= near(b, "2026-27"), (f, fig)
            assert near(c, "2027-28") <= near(b, "2027-28"), (f, fig)
    hub = cur("mba-admission-ip-university.php")
    assert any("2026-27" in hub[max(0, m.start() - 120): m.end() + 120]
               for m in re.finditer("1,93,600", hub))


def test_wave1_brochure_exam_years_kept_and_flagged():
    for f in ("mba-admission-ip-university.php", "top-mba-colleges-ipu.php", "usms-admission.php"):
        c = cur(f)
        assert "CMAT 2026" in c, f                 # brochure 2026-27 exam year is a fact, not a label
        assert "2027-28 to be notified" in c, f


def test_wave1_urls_unchanged():
    for f in FILES:
        assert (WEB / f).exists(), f
        canon = lambda t: re.findall(r'<link rel="canonical"[^>]*>', t)
        assert canon(cur(f)) == canon(base(f)) and canon(cur(f)), f


def test_wave1_jsonld_unchanged():
    for f in FILES:
        expected = approved_base(f)
        for old, new in [] if f in owner_edits_20261226.PINNED else ALLOWED_JSONLD_DIFFS.get(f, []):
            assert old in expected, (f, old)
            expected = expected.replace(old, new)
        assert jsonld(cur(f)) == jsonld(expected), f
    # FAQ arrays feed generated FAQPage JSON-LD: byte-identical
    faq = lambda t: re.search(r"\$faqs = \[.*?\n\];", t, re.S).group(0)
    assert faq(cur("top-mba-colleges-ipu.php")) == faq(approved_base("top-mba-colleges-ipu.php"))


def test_wave1_last_updated_is_switch_date():
    for f in LAST_UPDATED_PAGES:
        date = owner_edits_20261226.UPDATED if f in owner_edits_20261226.PINNED else SWITCH_DATE
        assert f"$last_updated = '{date}'" in cur(f), f


DATED_FIGURES = ["1,93,600", "1.93L", "CMAT 2026", "CAT 2025"]


def meta_descriptions(t):
    return re.findall(r'<meta (?:name|property)="(?:description|og:description|twitter:description)" content="(.*?)"', t, re.S)


def test_wave1_meta_figures_carry_their_real_year():
    """Under a 2027 label, a 2026-27 fee or a 2026-cycle exam year in a snippet must say which year it is."""
    for f in FILES:
        for desc in meta_descriptions(cur(f)):
            for fig in DATED_FIGURES:
                for m in re.finditer(re.escape(fig), desc):
                    before = desc[max(0, m.start() - 40): m.start()]
                    assert "2026-27" in before or "2026 cycle" in before, (f, fig, desc)
    hub = meta_descriptions(cur("mba-admission-ip-university.php"))[0]
    assert len(hub) <= 160 and "2026-27 tuition Rs 1,93,600" in hub and "2026 cycle accepted CAT 2025" in hub
    # owner 2026-11-28: the 2026-27 fee in the 2027 title carries its year
    assert titles(cur("mba-admission-ip-university.php"))[0] == \
        "IPU MBA Admission 2027 | Programme Code 101, CAT/CMAT/CET, USMS Fee Rs.1.93L (2026-27)"
    top = meta_descriptions(cur("top-mba-colleges-ipu.php"))[0]
    assert "Rs.1.3L" not in top and "6-12 LPA" not in top and len(top) <= 160


def test_usms_process_step_labels_exam_years_as_the_2026_cycle():
    c = cur("usms-admission.php")
    assert "Appear for CAT or CMAT 2026</strong>" not in c
    assert "The 2026 cycle accepted CAT 2025 and CMAT 2026" in c


def test_usms_page_states_the_official_fee_and_no_gd_pi():
    c = cur("usms-admission.php")
    assert "1.5-2 lakh" not in c and "GD/PI" not in c
    assert c.count("1,93,600") >= 3
