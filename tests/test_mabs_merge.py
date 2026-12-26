"""MABS consolidation, Option C (owner-approved 2026-11-28; docs/seo/decisions/2026-12-mabs-consolidation.md).

- The legacy PGDM page keeps its head (title, meta, canonical), H1-H3 and first 200 words byte-for-byte vs PHASE1_REF;
  the merged content is only appended below.
- New FAQPage + BreadcrumbList JSON-LD parse.
- No link to /mabs-admission.php is left in website_download/ except the page itself.
- .htaccess gains exactly one line vs MERGE_BASE (the commit before this change).
"""
import json
import re
import socket
import subprocess
import time
import urllib.error
import urllib.request
import owner_edits_20261226
from pathlib import Path

import pytest

import owner_edits_20261128

from test_mba_season import _words

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
LEGACY = "maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"
OLD = "mabs-admission.php"
MERGE_BASE = "8a96383"   # HEAD before the merge (phase-1 pin a5a9f72)
RULE = f"RewriteRule ^mabs-admission\\.php$ /{LEGACY} [L,R=301]"
NEW_H2 = ["MABS PGDM at a glance (2027-29 batch)", "MABS PGDM eligibility and admission process",
          "MABS campus and facilities"]
MERGE_FILES = {LEGACY, "don-bosco-admission.php", "ndim-admission.php", "sgtbimit-admission.php",
               "api/agent-data.php", ".htaccess", "llms.txt", "sitemap.xml"}


def phase1_ref():
    t = (ROOT / "docs" / "ops" / "deploy-phase1-mba.sh").read_text()
    return re.search(r'^PHASE1_REF="([0-9a-f]{40})"', t, re.M).group(1)


def show(ref, name):
    return subprocess.run(["git", "show", f"{ref}:website_download/{name}"], cwd=ROOT,
                          capture_output=True, text=True, check=True).stdout


def cur(name):
    return (WEB / name).read_text(encoding="utf-8")


def headings(src):
    return re.findall(r"<(h[1-3])\b[^>]*>(.*?)</\1>", src, re.S) + re.findall(r"\$hero_h1 = '(.*?)';", src)


def merged_block(src):
    return "".join(re.findall(r"<!-- MABS merge.*?<!-- /MABS merge -->", src, re.S))


def test_legacy_head_title_meta_canonical_unchanged_vs_phase1_ref():
    c, b = cur(LEGACY), show(phase1_ref(), LEGACY)
    assert c.split("</head>")[0] == b.split("</head>")[0]
    assert "<title>Maharaja Agrasen Business School (MABS) | Best PGDM College in Delhi</title>" in c
    assert 'rel="canonical" href="https://ipu.co.in/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php"' in c


def test_legacy_h1_to_h3_and_first_200_words_unchanged_only_appended():
    c, b = cur(LEGACY), owner_edits_20261128.apply(LEGACY, show(phase1_ref(), LEGACY))  # + owner claim fixes
    hc, hb = headings(c), headings(b)
    assert hc[:len(hb) - 1] == hb[:-1] and hc[-1] == hb[-1]          # hero H1 (last item) and every old H2/H3
    added = [t for _, t in hc[len(hb) - 1:-1]]
    assert added == NEW_H2
    assert _words(c) == _words(b)
    # everything before the merge marker is byte-identical to PHASE1_REF
    pre = c[:c.index("\n<!-- MABS merge (Option C, owner-approved")]
    assert b.startswith(pre)


def test_merged_content_follows_the_fact_rules():
    blk = merged_block(cur(LEGACY))
    assert blk.count("<!-- /MABS merge -->") == 2
    assert "Association of Indian Universities" not in blk and "recognised by AIU" not in blk.replace("recognised by AIU or UGC", "")
    # the only figure allowed is the official fee, verbatim with its source (owner 2026-11-28)
    assert blk.count(owner_edits_20261128.MABS_FEE_NEW) == 1
    rest = blk.replace(owner_edits_20261128.MABS_FEE_NEW, "")
    assert not re.search(r"(Rs\.?|₹|INR)\s?[\d,.]+|lakh|LPA", rest), "no other MABS fee or package in the merged content"
    assert "not through GGSIPU" in blk and "AICTE" in blk
    assert "IPU programme" not in blk.replace("an IP University (GGSIPU) programme?", "")
    for src in ("https://mabs.ac.in/", "https://mabs.ac.in/admissions/"):
        assert src in blk
    assert "counsellor" not in cur(LEGACY).lower() and "counselor" not in cur(LEGACY).lower()
    cta = re.search(r"<p>Questions about MABS PGDM admission\?.*?</p>", blk, re.S).group(0)
    assert cta.index("tel:+919899991342") < cta.index("#enquiry-form")
    assert "PSP Area" not in blk


def _free_port():
    s = socket.socket(); s.bind(("127.0.0.1", 0)); p = s.getsockname()[1]; s.close(); return p


@pytest.fixture(scope="module")
def page():
    port = _free_port()
    proc = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", str(WEB)],
                            stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, cwd=WEB)
    try:
        for _ in range(50):
            try:
                with urllib.request.urlopen(f"http://127.0.0.1:{port}/{LEGACY}", timeout=20) as r:
                    yield r.read().decode("utf-8")
                    break
            except urllib.error.URLError:
                time.sleep(0.1)
    finally:
        proc.terminate(); proc.wait()


def test_new_json_ld_parses(page):
    blocks = [json.loads(b) for b in re.findall(r'<script type="application/ld\+json">(.*?)</script>', page, re.S)]
    types = [b.get("@type") for b in blocks]
    assert types.count("FAQPage") == 1 and types.count("BreadcrumbList") == 1
    faq = next(b for b in blocks if b["@type"] == "FAQPage")
    assert len(faq["mainEntity"]) == 6
    assert all(q["acceptedAnswer"]["text"] for q in faq["mainEntity"])
    assert "AICTE" in faq["mainEntity"][0]["acceptedAnswer"]["text"]
    crumbs = next(b for b in blocks if b["@type"] == "BreadcrumbList")
    assert [i["name"] for i in crumbs["itemListElement"]] == ["Home", "MBA vs PGDM", "MABS PGDM"]


def test_rendered_page_one_h1_one_form_and_no_php_error(page):
    body = page.split("</head>")[-1]
    assert len(re.findall(r"<h1\b", body)) == 1
    assert len(re.findall(r"<form\b", page)) == 1 and page.count('id="enquiry-form"') == 1
    assert not re.search(r"Fatal error|Parse error|Warning:|Notice:|Deprecated:", page)
    assert "MABS PGDM at a glance" in body


def test_no_link_to_mabs_admission_left_except_the_page_itself():
    hits = []
    for f in WEB.rglob("*"):
        if not f.is_file() or f.suffix not in {".php", ".txt", ".xml", ".json", ".html", ".js", ""} or f.name == OLD:
            continue
        t = f.read_text(encoding="utf-8", errors="replace")
        if "/mabs-admission.php" in t:
            hits.append(str(f.relative_to(WEB)))
    assert hits == []
    assert (WEB / OLD).is_file()                               # left in place; the 301 makes it unreachable
    for f in ("don-bosco-admission.php", "ndim-admission.php", "sgtbimit-admission.php"):
        assert f"'url' => '/{LEGACY}'" in cur(f), f
    llms = cur("llms.txt")
    assert f"URL: https://ipu.co.in/{LEGACY}" in llms and f"| /{LEGACY} |" in llms
    sm = cur("sitemap.xml")
    assert OLD not in sm and sm.count(f"<loc>https://ipu.co.in/{LEGACY}</loc>") == 1


def test_htaccess_has_exactly_one_new_line():
    out = subprocess.run(["git", "diff", "--unified=0", MERGE_BASE, "--", "website_download/.htaccess"], cwd=ROOT,
                         capture_output=True, text=True, check=True).stdout
    added = [l[1:] for l in out.splitlines() if l.startswith("+") and not l.startswith("+++")]
    removed = [l for l in out.splitlines() if l.startswith("-") and not l.startswith("---")]
    assert added == [RULE] and removed == []
    lines = cur(".htaccess").splitlines()
    assert lines.index(RULE) + 1 == lines.index("RewriteRule ^mait-delhi\\.php$ /mait-admission.php [L,R=301]")


def test_website_changes_since_phase1_ref_are_only_the_merge():
    out = subprocess.run(["git", "diff", "--name-only", phase1_ref(), "--", "website_download/"], cwd=ROOT,
                         capture_output=True, text=True, check=True).stdout
    changed = {l[len("website_download/"):] for l in out.splitlines()}
    # Owner-requested lead Sheet switch (2026-12-26), separate from the merge
    lead_sheet = {"sendemail.php", "include/form-handler.php", "include/helpers/lead-sheet.php",
                  "include/base-footer.php", "include/templates/paid-lander.php"}   # app.js cache version
    ok = MERGE_FILES | lead_sheet | owner_edits_20261226.FILES | {"lp/pgdm-admission.php"}
    assert changed <= ok, changed - ok
