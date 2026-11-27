# ipu.co.in Season 2027-28 — Phase 1: MBA + PGDM wave — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** MBA/PGDM pages fresh for 2027-28, call-first, well linked, with a bounded PGDM cluster, 4–6 MBA/PGDM posts and three Google Ads landers — pages live by 20 Dec, landers by 24 Dec 2026.

**Architecture:** Content pages use the unified shell (`include/components/page-hero.php` + `.ipu-body` grid, `include/components/sidebar-enquiry.php` as the single form, `related-pages` via `$related_pages` arrays). New shared MBA data lives in PHP data includes so pages and landers read the same numbers. Landers are `website_download/lp/<slug>.php` data files rendering one template `include/templates/paid-lander.php`.

**Tech Stack:** PHP 8.2, pytest + `php scripts/tests/run.php`, headless Chrome checker `scripts/check_mobile_layout.py` (from Phase 0).

**Spec:** `docs/superpowers/specs/2026-11-27-ipu-season-2027-design.md` (§6 Phase 1, §6.4, §6.5, §6.6). Research: `docs/seo/audits/2026-11-27/mba-pgdm-seo.md`, `mba-pgdm-market.md`, `ads-landing-pages.md` §3, `year-switch-inventory.csv`.

**Depends on:** Phase 0 Tasks 1–5 (phone normaliser, error return, thank-you guard, `data-cta-src`) merged on the branch.

## Global Constraints

- All Phase 0 global constraints apply (SEO safety, one form, no "counsellor", no wholesale `.htaccess`/`sitemap.xml`/`llms.txt`, owner runs deploys, `index.php` untouched in this phase).
- Wave 1 year switch is owner-approved for exactly these 6 files: `mba-admission-ip-university.php`, `mba-management-quota-ipu.php`, `top-mba-colleges-ipu.php`, `usms-admission.php`, `ipu-mba-cutoff-2025.php`, `maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php`. Title/meta/H1 year changes allowed there only; URLs never change.
- Year rule: session labels → "2027-28" / "2027"; official figures (fees, dates, cutoffs, seat counts) keep their real year and carry "(2027-28 to be notified)" until GGSIPU publishes. Projected dates are labelled "tentative, based on the 2025 and 2026 cycles".
- Every fact on new content cites its source (GGSIPU notice/brochure URL or the site's own sourced page). PGDM is described as an AICTE-approved diploma, not a GGSIPU programme.
- Trust bar (`include/components/trust-bar.php`) is omitted on PGDM pages and the PGDM lander; verbatim elsewhere.
- New URLs are evergreen (no year). Before creating any new slug, check `seo/baselines/2026-09-30-gsc-export/search/Pages.csv` and the owner's MBA/PGDM export (if received) for an existing page ranking on its target query; if one exists, deliver as a below-fold section there instead (spec §6.5 collision rule).
- Waiting on owner: PGDM college list. Until it arrives, build only Tasks 5a/5b (no JIMS / Rohini-Dwarka list pages, PGDM lander without a college table).

## Review Focus

1. A 2026-27 official fee or date relabelled as 2027-28 → must never happen; test greps changed pages for each sourced figure next to "2026-27". Pinned in Task 1.
2. Lander reachable by Google → must be `noindex, follow`, absent from `sitemap.xml`, no internal links from organic pages. Pinned in Task 7.
3. Lander `?course=` with an unknown/malicious value → falls back to the generic variant, never echoes input. Pinned in Task 7.
4. Two forms on an organic page after adding sections (e.g. a strip that embeds a form) → exactly one `<form` posting to `/sendemail.php`. Pinned in Tasks 2, 5, 6.
5. New post cannibalising a ranking page → slug/target check recorded in the commit message. Pinned in Task 6.

---

### Task 1: Year switch Wave 1 (6 MBA/PGDM pages)

**Files:**
- Modify: the 6 files above
- Create: `tests/test_season_wave1.py`, `seo/baselines/2026-12-wave1/README.md` (owner GSC export goes here before deploy)

- [ ] **Step 1: Failing tests** `test_wave1_titles_say_2027` (each `<title>` and H1 that contained 2026 now contains 2027, not 2026); `test_wave1_sourced_figures_keep_year` — for `mba-admission-ip-university.php` the strings `1,93,600` and `96,000` (if present) still sit within 120 chars of `2026-27`; `test_wave1_urls_unchanged` (files exist under the same names; canonical tags byte-identical to HEAD~ via `git show`); `test_wave1_jsonld_unchanged` (existing JSON-LD blocks byte-identical except `"name"`/`"headline"` year tokens — list allowed diffs explicitly).
- [ ] **Step 2: Run** → FAIL.
- [ ] **Step 3: Edit page by page** using `docs/seo/audits/2026-11-27/year-switch-inventory.csv`: classify each `2026` occurrence as label (switch), official figure (keep + "2027-28 to be notified"), or historical (keep). Cutoff page: title says 2025 data stays honest — change only session labels.
- [ ] **Step 4: Run** suites → PASS. **Step 5: Commit** `content(mba): wave-1 2027-28 session labels on 6 MBA/PGDM pages (owner-approved)`.

### Task 2: MBA hub + top-MBA page upgrades

**Files:**
- Create: `website_download/include/data/mba-2026-official.php` — `return ['fees' => [...college => ['tuition_yr1' => int, 'source' => url]], 'vacancy_2026_09_12' => [...college => int], 'rounds_2026' => [...], 'source_urls' => [...]]` filled only from sources in `mba-pgdm-market.md`
- Create: `website_download/include/components/mba-tables.php` — renders `mba_fee_table()`, `mba_vacancy_table()`, `mba_timeline_2027()` from the data file
- Modify: `mba-admission-ip-university.php` (append sections inside `.ipu-body__rest`, below existing content: "IPU MBA 2027-28 timeline (tentative)", "College-wise MBA fees", "Which IPU MBA colleges actually fill"), `top-mba-colleges-ipu.php` (convert to unified shell with `scripts/unify_legacy_page.py --demote-h1`; owner-approved via wave), `usms-admission.php` (below-fold USMS MBA section + link block)
- Test: `tests/test_mba_season.py`

- [ ] **Step 1: Failing tests:** data file returns arrays whose every row has a `source` URL starting `https://`; hub contains the three new H2s after the original last H2 (order check); top-MBA has one H1, one form, hero call button `data-cta-src="hero"`; first 200 words of each page unchanged vs `git show HEAD:<file>` (strip tags, compare).
- [ ] **Step 2–4:** Run FAIL → implement → run PASS; mobile checker on the three pages (no overflow, H1 clear).
- [ ] **Step 5: Commit** `content(mba): timeline, college fee and vacancy tables from official data; top-MBA on unified shell`.

### Task 3: MBA internal links + cutoff page 2026 section + quota page fixes

**Files:**
- Modify: `$related_pages` arrays and in-body links in `mba-admission-ip-university.php`, `top-mba-colleges-ipu.php`, `usms-admission.php`, `mait-admission.php`, `msit-admission.php`, `mba-management-quota-ipu.php` → link `ipu-mba-cutoff-2025.php` and `mba-management-quota-ipu.php`; `ipu-mba-cutoff-2025.php` (append "2026: vacancies (closing ranks not published)" section from the data file, unless owner supplied ranks); `mba-management-quota-ipu.php` body: USMS-has-no-MQ consistency below the first 200 words (title change NOT in this task — raise to owner)
- Test: `tests/test_mba_season.py`

- [ ] Steps: failing tests (cutoff page has ≥4 inbound links counting both `href="/ipu-mba-cutoff-2025.php"` and `'url' => '/ipu-mba-cutoff-2025.php'`; quota page ≥4 inbound; cutoff page has the 2026 vacancy H2; one BreadcrumbList is not required here — don't touch JSON-LD) → implement → PASS → commit `seo(mba): link cutoff and quota pages; 2026 vacancy section`.

### Task 4: MABS / PGDM page refresh + consolidation decision memo

**Files:**
- Modify: `maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php` (unified shell, PGDM-is-AICTE statement below first 200 words, no trust bar, link to `mba-vs-pgdm.php`), add it to `sitemap.xml` via the live-patch script list (Task 8)
- Create: `docs/seo/decisions/2026-12-mabs-consolidation.md` — the two pages' metrics (3,247 impr pos 9.56 vs 607 impr pos 11.78), options (keep both with distinct intent: legacy = PGDM, `mabs-admission.php` = IPU-affiliated programmes vs 301), recommendation, owner sign-off line
- Test: `tests/test_mba_season.py`

- [ ] Steps: failing tests (one H1, one form, no `trust-bar` markup, contains "AICTE") → implement → PASS → commit `content(pgdm): MABS page refresh on unified shell; consolidation memo for owner`.

### Task 5: PGDM cluster pages (owner-list-independent)

**Files:**
- Create: `website_download/mba-vs-pgdm.php` (a), `website_download/low-cat-score-mba-options-delhi.php` (b) — unified shell, `page-hero.php` with form, Article + FAQPage JSON-LD (FAQ answers without the phone number), `$related_pages` to MBA hub, top-MBA, MABS, quota page; sitemap entries via Task 8 patch list; `blog.php` `$blogs` entries
- Test: `tests/test_pgdm_cluster.py`

- [ ] Steps: failing tests (200 OK render, one H1, one form, no trust bar, FAQ answers contain no `9899991342`, every fee/exam date has a source link, listed in `blog.php`) → write content from `mba-pgdm-market.md` §2 (question list → FAQs) → PASS → commit `content(pgdm): MBA vs PGDM and low-CAT options pages`.
- [ ] **5c (blocked on owner PGDM list):** JIMS Rohini PGDM page + Rohini/Dwarka PGDM list — same template; do not start until the list is in `docs/seo/decisions/`.

### Task 6: MBA/PGDM posts (4–6)

**Files:**
- Create: one evergreen page per post in `website_download/`, entries in `blog.php` `$blogs`, `$related_pages` on the MBA hub
- Test: `tests/test_mba_posts.py`

Candidate list (final titles after the owner's GSC export; apply the collision rule — topics marked * go as sections, not posts): `is-cat-compulsory-for-ipu-mba.php`, `ipu-mba-through-cuet-pg.php`, `ipu-mba-counselling-rounds-explained.php`, `ipu-mba-application-form-guide.php`, `usms-vs-mait-vs-msit-mba.php`; *MBA timeline → hub (Task 2); *MBA MQ fees → quota page; *MBA vs PGDM → Task 5a.

- [ ] Steps per post: collision check (write result in commit body) → failing test (render, one H1, one form, sources, in `blog.php`, not linking to `/lp/`) → write → PASS → commit `content(mba): post <slug>`.

### Task 7: Paid lander template + MBA, PGDM, management-quota landers

**Files:**
- Create: `website_download/include/templates/paid-lander.php`, `website_download/lp/mba-admission.php`, `website_download/lp/pgdm-admission.php`, `website_download/lp/management-quota.php`
- Test: `tests/test_paid_landers.py`

**Interfaces:**
- Data contract each lander sets before `include`: `$lp = ['slug'=>string,'h1'=>string(≤40 chars),'support'=>string,'course'=>string,'facts'=>[['label','value','source']],'colleges'=>[...]|null,'faqs'=>[['q','a']],'organic_url'=>string,'show_trust_bar'=>bool]`. `management-quota.php` picks a variant from `$_GET['course']` ∈ `mba|btech|bba|law`, default generic.

- [ ] **Step 1: Failing tests:** each lander renders 200; `<meta name="robots" content="noindex, follow">`; self-canonical `https://ipu.co.in/lp/<slug>.php`; no `FAQPage`/`Article` JSON-LD; first tel link is `tel:+919899991342` with `data-cta-src="lp-hero"` and visible text `9899991342`; disclosure text "Not affiliated with GGSIPU" present before the first `<form`; ≤2 forms, each with hidden `course` preset; `management-quota.php?course=<script>` renders generic variant and never echoes `<script>`; PGDM lander has no trust bar; `sitemap.xml` contains no `/lp/`; no organic page links to `/lp/` (grep `website_download/*.php`). Out-of-hours: with a mocked IST clock Sunday 11:00 the primary button reads "Request a Callback" and a "Lines open 9 AM" note shows; Monday 10:00 primary is the call button.
- [ ] **Step 2–4:** FAIL → build per `ads-landing-pages.md` §3.2 first-screen order (slim non-fixed header, H1, support line, full-width orange call button ≥52 px, hours line, disclosure, hero form; below: fact tiles, 3-step how-we-help with "we guide; we don't guarantee seats", college table if provided, mid call strip `lp-mid`, trust bar if `show_trust_bar`, FAQs incl. "Is this the official GGSIPU office? No.", footer form + call `lp-footer`, minimal footer linking `organic_url`). Disclosure business name: placeholder constant `IPU_LP_BUSINESS_NAME` in the template — owner fills (spec §7 item 4). Run mobile checker at 375×812: call button + disclosure inside first screen.
- [ ] **Step 5: Commit** `feat(ads): paid lander template + MBA, PGDM, management-quota landers (noindex)`.

### Task 7b: gclid/UTM capture + E.164 enhanced-conversion data (spec C6/G6)

**Files:**
- Modify: form components (`include/components/sidebar-enquiry.php`, `include/sidebar-cta.php`, lander template), `assets/js/app.js` (fill hidden `gclid` from URL `gclid` param or `_gcl_aw` cookie; `utm_source|medium|campaign|term`), `sendemail.php` (include fields in mail body + Sheet payload, sanitised, ≤200 chars each), `thank-you.php` (enhanced-conversion phone as `+91XXXXXXXXXX`)
- Append to: `docs/ops/gtm-ads-runbook-phase0.md` section "G6 enhanced conversions (after this task is live)"
- Test: `tests/test_phase0_forms.py`

- [ ] Steps: failing tests (forms carry hidden `gclid` + 4 `utm_*` inputs; sendemail mail body includes `GCLID:` line when posted; values with CRLF are stripped; thank-you enhanced block emits `+91` + 10 digits) → implement → PASS → note for owner: confirm the Apps Script Sheet accepts extra columns → commit `feat(tracking): capture gclid/UTM on leads; E.164 phone for enhanced conversions`.

### Task 8: Phase 1 deploy scripts + recheck schedule

**Files:**
- Create: `docs/ops/deploy-phase1-mba.sh` (batches: `W1` = Task 1 files; `M` = Tasks 2–4; `N` = Tasks 5–6 new pages; `L` = Task 7 `lp/` + template), `docs/ops/patch-live-sitemap-phase1.sh` (adds new evergreen pages + MABS legacy URL; never `/lp/`), `seo/rechecks/2026-12-wave1/decision.md` (watch terms from `mba-pgdm-seo.md`, control pages, +7/+14 dates, revert data = `git show` refs)
- Test: `tests/test_deploy.py` (add)

- [ ] Steps: failing test (files exist; no `.htaccess`/`index.php`/`llms.txt` in lists; sitemap patch excludes `/lp/`) → write scripts on the stage-4 pattern with `--verify` (200, one H1, ≤1 form on organic, noindex on `/lp/`) → run `--verify` read-only against live → commit `docs(ops): phase-1 MBA/PGDM deploy + recheck plan`.
- [ ] Hand owner the order: GSC baseline export → W1 → M → N → L (by 24 Dec) → sitemap patch → rechecks +7/+14.

---

**Done when:** Tasks 1–4, 5a/5b, 6, 7, 7b, 8 committed and green; 5c waits on the PGDM list; owner has the deploy order. Phase 2 plan is written in January after the 5 Jan title-test decision.
