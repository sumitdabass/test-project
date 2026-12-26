"""Phase 1 Task 7: paid lander template + MBA, PGDM, management-quota landers (Google Ads final URLs).

Pins: noindex+self-canonical, no JSON-LD, call-first hero (lp-hero tel link, disclosure before the first form),
<= 2 enquiry forms with a hidden course preset, ?course= whitelist (never echoes input), no trust bar on PGDM,
/lp/ absent from sitemap.xml and from every organic page, IST out-of-hours swap with an injected clock,
and base-head / base-nav output unchanged for organic pages.
"""
import html as _html
import os
import re
import socket
import subprocess
import time
import urllib.request
from datetime import datetime, timedelta, timezone
from pathlib import Path

import pytest

ROOT = Path(__file__).resolve().parents[1]
WEB = ROOT / "website_download"
LANDERS = {
    "mba-admission": "lp/mba-admission.php",
    "pgdm-admission": "lp/pgdm-admission.php",
    "management-quota": "lp/management-quota.php",
}
MONDAY_10 = "2026-11-30T10:00"   # Monday, inside Mon-Sat 9 AM-7 PM IST
SUNDAY_11 = "2026-11-29T11:00"   # Sunday


def _free_port():
    s = socket.socket(); s.bind(("127.0.0.1", 0)); p = s.getsockname()[1]; s.close(); return p


def _start(env_now=None):
    port = _free_port()
    env = dict(os.environ)
    env.pop("IPU_LP_NOW", None)
    if env_now:
        env["IPU_LP_NOW"] = env_now
    proc = subprocess.Popen(["php", "-S", f"127.0.0.1:{port}", "-t", str(WEB)], env=env,
                            stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, cwd=WEB)
    base = f"http://127.0.0.1:{port}"
    for _ in range(50):
        try:
            urllib.request.urlopen(base + "/robots.txt", timeout=1); break
        except Exception:
            time.sleep(0.1)
    return proc, base


def _get(base, path, headers=None):
    req = urllib.request.Request(base + "/" + path, headers=headers or {})
    with urllib.request.urlopen(req, timeout=15) as r:
        return r.status, r.read().decode("utf-8", "replace")


@pytest.fixture(scope="module")
def open_srv():
    proc, base = _start(MONDAY_10); yield base; proc.terminate(); proc.wait()


@pytest.fixture(scope="module")
def closed_srv():
    proc, base = _start(SUNDAY_11); yield base; proc.terminate(); proc.wait()


@pytest.fixture(scope="module")
def real_srv():
    proc, base = _start(None); yield base; proc.terminate(); proc.wait()


def _tel_links(page):
    return re.findall(r'<a\b[^>]*href="tel:[^"]*"[^>]*>.*?</a>', page, re.S)


def _text(fragment):
    return _html.unescape(re.sub(r"<[^>]+>", " ", fragment))


@pytest.mark.parametrize("slug,path", LANDERS.items())
def test_lander_head_and_structure(open_srv, slug, path):
    status, page = _get(open_srv, path)
    assert status == 200
    assert '<meta name="robots" content="noindex, follow">' in page
    assert page.count('name="robots"') == 1
    canon = re.findall(r'<link rel="canonical" href="([^"]+)"', page)
    assert canon == [f"https://ipu.co.in/lp/{slug}.php"]
    assert "application/ld+json" not in page
    assert "FAQPage" not in page and '"Article"' not in page
    assert page.count("<h1") == 1
    h1 = _text(re.search(r"<h1[^>]*>(.*?)</h1>", page, re.S).group(1)).strip()
    assert 0 < len(h1) <= 40
    assert not re.search(r"counsell?or", page, re.I)

    first_tel = _tel_links(page)[0]
    assert 'href="tel:+919899991342"' in first_tel
    assert 'data-cta-src="lp-hero"' in first_tel
    assert "9899991342" in _text(first_tel)

    first_form = page.index("<form")
    assert "Not affiliated with GGSIPU" in page[:first_form]
    assert "Independent admission guidance by" in page[:first_form]
    assert "Official site:" in page[:first_form]

    forms = re.findall(r"<form\b.*?</form>", page, re.S)
    assert 1 <= len(forms) <= 2
    for f in forms:
        assert 'action="/sendemail.php"' in f and 'class="enquiry-form"' in f
        assert re.search(r'<input type="hidden" name="course" value="[^"]+">', f)
        for field in ("name", "phone", "page_url", "website", "form_loaded_at"):
            assert f'name="{field}"' in f
    assert 'id="enquiry-form"' in page          # ?form_error redirect anchor
    assert 'data-cta-src="lp-mid"' in page and 'data-cta-src="lp-footer"' in page
    assert "we don't guarantee seats" in page.lower()
    assert "Is this the official GGSIPU office?" in page
    # tracking parity with organic pages: GTM loader, delegated cta listener, sticky bar
    assert "GTM-5GXCN7Z" in page and "cta_enquire" in page and 'data-cta-src="sticky"' in page


def test_hero_call_button_is_first_cta_and_sticky_bar_comes_later(open_srv):
    _, page = _get(open_srv, LANDERS["mba-admission"])
    assert page.index('data-cta-src="lp-hero"') < page.index('data-cta-src="sticky"')


def test_course_presets(open_srv):
    want = {
        "lp/mba-admission.php": "MBA",
        "lp/pgdm-admission.php": "PGDM",
        "lp/management-quota.php": "Management Quota",
        "lp/management-quota.php?course=mba": "MBA Management Quota",
        "lp/management-quota.php?course=btech": "B.Tech Management Quota",
        "lp/management-quota.php?course=bba": "BBA Management Quota",
        "lp/management-quota.php?course=law": "Law Management Quota",
    }
    for path, course in want.items():
        _, page = _get(open_srv, path)
        presets = re.findall(r'name="course" value="([^"]*)"', page)
        assert presets and set(presets) == {course}, path


@pytest.mark.parametrize("q", ["%3Cscript%3Ealert(1)%3C/script%3E", "generic", "MBA", "mba%00", "course[]=mba"])
def test_management_quota_unknown_course_falls_back_to_generic(open_srv, q):
    path = "lp/management-quota.php?" + (q if q.startswith("course[]") else "course=" + q)
    status, page = _get(open_srv, path)
    assert status == 200
    assert "<h1>IPU Management Quota Admission</h1>" in page
    assert "<script>alert" not in page
    assert re.findall(r'name="course" value="([^"]*)"', page) == ["Management Quota", "Management Quota"]


def test_management_quota_canonical_ignores_variant(open_srv):
    _, page = _get(open_srv, "lp/management-quota.php?course=btech")
    assert '<link rel="canonical" href="https://ipu.co.in/lp/management-quota.php">' in page
    assert 'href="/btech-management-quota-ipu.php"' in page


def test_trust_bar_only_where_allowed(open_srv):
    marker = "Students Graduated"   # trust-bar.php
    assert marker not in _get(open_srv, LANDERS["pgdm-admission"])[1]
    assert marker in _get(open_srv, LANDERS["mba-admission"])[1]


def _tables(page):
    out = {}
    for h, t in re.findall(r"<h2>([^<]*)</h2>(?:(?!<h2>).)*?<tbody>(.*?)</tbody>", page, re.S):
        out[h] = [[re.sub(r"\s+", " ", c) for c in re.findall(r"<td>(.*?)</td>", r)] for r in re.findall(r"<tr>(.*?)</tr>", t, re.S)]
    return out


PGDM_H, MBA_H = "PGDM colleges in Delhi", "Top 10 IPU MBA colleges, by demand"


@pytest.mark.parametrize("query,course,h1,order", [
    ("", "PGDM", "PGDM Admission 2027 in Delhi", [PGDM_H, MBA_H]),
    ("?course=mba", "MBA", "MBA Admission 2027 in Delhi", [MBA_H, PGDM_H]),
    ("?course=%3Cscript%3Ex", "PGDM", "PGDM Admission 2027 in Delhi", [PGDM_H, MBA_H]),
])
def test_pgdm_lander_shows_both_lists_and_matches_the_ad(open_srv, query, course, h1, order):
    """Owner 2026-12-26: one page for PGDM and MBA ads, with a PGDM list and a rank-wise IPU MBA list."""
    _, page = _get(open_srv, LANDERS["pgdm-admission"] + query)
    assert f"<h1>{h1}</h1>" in page and "<script>x" not in page
    assert set(re.findall(r'name="course" value="([^"]*)"', page)) == {course}
    assert list(_tables(page)) == order
    assert page.index("<table") < page.index("Key facts")          # the lists are the first thing after the hero
    assert "not affiliated with any institute listed here" in page and "not a GGSIPU ranking" in page
    assert 'canonical" href="https://ipu.co.in/lp/pgdm-admission.php"' in page


def test_pgdm_lander_mba_order_comes_from_official_data(open_srv):
    rows = _tables(_get(open_srv, LANDERS["pgdm-admission"])[1])[MBA_H]
    assert [r[0] for r in rows] == [str(i) for i in range(1, 11)]
    assert rows[0][1:3] == ["University School of Management Studies (USMS)", "CAT rank 371"]
    assert rows[1][1:3] == ["Maharaja Agrasen Institute of Technology (MAIT)", "CMAT rank 18,019"]
    rest = [int(r[3]) for r in rows[2:]]
    assert rest == sorted(rest) and all(r[2] == "Not published" for r in rows[2:])
    assert not re.search("MAIMS|JIMS|Agrasen Business", str(rows))


def test_pgdm_list_is_alphabetical_and_quotes_no_rank_or_fee(open_srv):
    rows = _tables(_get(open_srv, LANDERS["pgdm-admission"])[1])[PGDM_H]
    assert len(rows) == 7 and [r[0] for r in rows] == sorted(r[0] for r in rows)
    assert not re.search(r"NIRF|lakh|Rs|\brank", str(rows), re.I)


def test_mba_facts_come_from_official_data(open_srv):
    _, page = _get(open_srv, LANDERS["mba-admission"])
    assert "1,93,600" in page and "2026-27 batch" in page
    assert "632 MBA seats vacant on 12.09.2026" in page   # sum of the official 24-row list
    assert "202609131605798467.pdf" in page
    assert 'href="/mba-admission-ip-university.php"' in page


def test_sitemap_has_no_lp():
    assert "/lp/" not in (WEB / "sitemap.xml").read_text(encoding="utf-8")
    robots = (WEB / "robots.txt").read_text(encoding="utf-8")
    assert "/lp" not in robots   # AdsBot + Googlebot must be able to fetch the landers


def test_no_organic_page_links_to_lp():
    link = re.compile(r"""(href=|'url'\s*=>\s*)["'](?:https?://(?:www\.)?ipu\.co\.in)?/lp/""")
    offenders = []
    for f in WEB.rglob("*.php"):
        rel = f.relative_to(WEB).as_posix()
        if rel.startswith("lp/") or rel == "include/templates/paid-lander.php":
            continue
        if link.search(f.read_text(encoding="utf-8", errors="replace")):
            offenders.append(rel)
    for f in [WEB / "llms.txt", WEB / "llms-full.txt"]:
        if f.exists() and "/lp/" in f.read_text(encoding="utf-8"):
            offenders.append(f.name)
    assert offenders == []


def test_in_hours_primary_is_call_button(open_srv):
    _, page = _get(open_srv, LANDERS["mba-admission"])
    primary = re.search(r'<a class="[^"]*\blp-primary\b[^"]*"[^>]*>.*?</a>', page, re.S).group(0)
    assert 'href="tel:+919899991342"' in primary and 'data-cta-src="lp-hero"' in primary
    assert "Call Now: 9899991342" in _text(primary)
    assert "lp-call" in re.search(r'class="([^"]*)"', primary).group(1).split()
    assert "Lines open 9 AM" not in page


def test_out_of_hours_primary_is_request_callback(closed_srv):
    for path in LANDERS.values():
        _, page = _get(closed_srv, path)
        primary = re.search(r'<a class="[^"]*\blp-primary\b[^"]*"[^>]*>.*?</a>', page, re.S).group(0)
        assert "Request a Callback" in _text(primary)
        assert 'href="#enquiry-form"' in primary and 'data-cta-src="lp-hero-enquire"' in primary
        # navy fill, not the orange call style (orange is reserved for call buttons)
        cls = re.search(r'class="([^"]*)"', primary).group(1).split()
        assert "lp-callback" in cls and "lp-call" not in cls, cls
        assert "Lines open 9 AM Monday" in page
        # the number stays visible as a secondary hero call link
        first_tel = _tel_links(page)[0]
        assert 'data-cta-src="lp-hero"' in first_tel and "9899991342" in _text(first_tel)


def test_clock_cannot_be_set_by_a_request(real_srv):
    """The real-clock server must ignore any request attempt to inject a time."""
    ist = datetime.now(timezone(timedelta(hours=5, minutes=30)))
    if ist.minute in (59, 0) and ist.hour in (8, 9, 18, 19):
        pytest.skip("too close to an opening-hours boundary")
    open_now = ist.isoweekday() <= 6 and 9 <= ist.hour < 19
    fake = SUNDAY_11 if open_now else MONDAY_10
    _, page = _get(real_srv, f"lp/mba-admission.php?IPU_LP_NOW={fake}&lp_now={fake}",
                   headers={"IPU_LP_NOW": fake, "X-IPU-LP-NOW": fake, "Cookie": f"IPU_LP_NOW={fake}"})
    primary = re.search(r'<a class="[^"]*\blp-primary\b[^"]*"[^>]*>.*?</a>', page, re.S).group(0)
    assert ("tel:" in primary) == open_now


def test_hours_logic_via_cli():
    """Direct include with an injected $lp_now covers the edges (before 9, 7 PM, Saturday night)."""
    php = (
        "ob_start(); $lp=['slug'=>'x','h1'=>'x']; $_SERVER['REQUEST_URI']='/lp/x.php';"
        "$lp_now = new DateTimeImmutable($argv[1], new DateTimeZone('Asia/Kolkata'));"
        "include 'include/templates/paid-lander.php'; $o=ob_get_clean();"
        "preg_match('/lp-primary\"[^>]*>(.*?)<\\/a>/s', $o, $m); preg_match('/Lines open 9 AM ([a-zA-Z]+)/', $o, $n);"
        "echo (strpos($m[0] ?? '', 'tel:') !== false ? 'call' : 'callback') . '|' . ($n[1] ?? '');"
    )
    cases = {
        "2026-11-30T08:59": "callback|today",
        "2026-11-30T09:00": "call|",
        "2026-11-30T18:59": "call|",
        "2026-11-30T19:00": "callback|tomorrow",
        "2026-12-05T12:00": "call|",          # Saturday
        "2026-12-05T19:30": "callback|Monday",
        "2026-11-29T23:00": "callback|Monday",
    }
    for when, want in cases.items():
        out = subprocess.run(["php", "-r", php, when], cwd=WEB, capture_output=True, text=True, timeout=30)
        assert out.stdout.strip().endswith(want), (when, out.stdout[-300:], out.stderr[-300:])


def test_lp_htaccess_noindex_and_no_shared_cache():
    ht = (WEB / "lp" / ".htaccess").read_text(encoding="utf-8")
    assert 'X-Robots-Tag "noindex, follow"' in ht
    assert "no-cache" in ht


def test_base_head_optional_tags_unset_by_default():
    src = (WEB / "include" / "base-head.php").read_text(encoding="utf-8")
    for var in ("head_title", "head_description", "head_robots", "head_canonical"):
        assert f"if (isset(${var}))" in src


def test_base_nav_shares_sticky_bar_and_listener_partials():
    nav = (WEB / "include" / "base-nav.php").read_text(encoding="utf-8")
    tpl = (WEB / "include" / "templates" / "paid-lander.php").read_text(encoding="utf-8")
    for part in ("sticky-cta-css.php", "sticky-cta.php", "cta-listener.php"):
        assert part in nav and part in tpl


def test_callback_button_css_is_navy_and_call_css_orange():
    css = (WEB / "include" / "templates" / "paid-lander.php").read_text(encoding="utf-8")
    cb = re.search(r"a\.lp-callback\{([^}]*)\}", css).group(1)
    assert "background:var(--ink)" in cb and "--action" not in cb
    assert "--ink:#0d1b6e" in css and "--action:#ff7a1a" in css
    call = re.search(r"a\.lp-call\{([^}]*)\}", css).group(1)
    assert "background:var(--action)" in call


def test_mba_lander_vacancy_table_lists_only_institutes_under_10_vacant(open_srv):
    _, page = _get(open_srv, LANDERS["mba-admission"])
    assert "MBA institutes with fewer than 10 seats vacant on 12.09.2026" in page
    assert "matter most" not in page and "fewest seats left" not in page
    tbl = page[page.index("MBA institutes with fewer than 10 seats vacant"):]
    tbl = tbl[:tbl.index("</table>")]
    vac = [int(x) for x in re.findall(r"<td[^>]*>\s*(\d+)\s*</td>", tbl)]
    assert len(vac) == 7 and all(v < 10 for v in vac), vac
