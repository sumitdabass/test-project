# ipu.co.in Season 2027-28 — Phase 0: Fix lead capture + ship backlog — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Stop losing/corrupting leads, make call/enquiry measurement trustworthy, fix the two site-wide mobile defects, and get the already-built unified pages live — target live by 10 Dec 2026.

**Architecture:** Vanilla PHP site in `website_download/`. Form submits go to `sendemail.php` (most pages) or are handled in-page by `include/form-handler.php`. Shared CSS lives inline in `include/base-head.php`; CTA JS in `include/base-nav.php`; per-form JS in `assets/js/app.js`. Claude cannot deploy or touch GTM: every deploy is a `docs/ops/*.sh` script the owner runs (drift check → backup → upload → `--verify`), and GTM work is a click-by-click runbook.

**Tech Stack:** PHP 8.2, vanilla JS, pytest (`tests/`, renders PHP via `subprocess php`), PHP test runner (`php scripts/tests/run.php`), headless Chrome for mobile checks.

**Spec:** `docs/superpowers/specs/2026-11-27-ipu-season-2027-design.md` (§6 Phase 0, §6.6 decisions). Research: `docs/seo/audits/2026-11-27/ads-landing-pages.md` §4, `conversion-visual.md`.

## Global Constraints

- Branch `claude/2026-04-30-ipu-session`; commit per task; never push without owner OK; never rsync to prod (owner runs scripts).
- SEO safety: on ranking pages never change URL, canonical, title, meta description, H1–H3 text, first ~200 words, existing JSON-LD. CSS/JS/form internals are allowed.
- Exactly one enquiry form per organic page. CTA copy never contains "counsellor"/"counselor".
- `index.php` carries the held 1 Dec title commit (`0629ac6`/`5c4116e`): any `index.php` change ships only in or after the 1 Dec batch — never earlier.
- Never upload repo `.htaccess`, `sitemap.xml` or `llms.txt` wholesale; live-patch (pull live, apply diff, upload) — live is ahead of the repo.
- Helpline number in code: `tel:+919899991342`. Office hours: Mon–Sat 09:00–19:00 IST.
- Suites must stay green: `pytest -q` and `php scripts/tests/run.php`.

## Review Focus

1. Phone typed/pasted as `+91 98999 91342`, `+91-9899991342`, `919899991342`, `09899991342`, `98999 91342` → stored as `9899991342` (client and server). Pinned in Task 1.
2. Browser clock ahead of the server (future `form_loaded_at`) → lead is delivered, not silently dropped; a genuinely fast bot submit is still blocked. Pinned in Task 2.
3. Invalid phone on a deep page → user lands back on the same page at `#enquiry-form` with a visible message, not on the homepage. Pinned in Task 3.
4. Direct visit / reload of `/thank-you.php` → no `form_submission` push. Pinned in Task 4.
5. `form_error` value reflected into HTML → only whitelisted codes render; arbitrary input is never echoed (XSS). Pinned in Task 3.

---

### Task 1: Phone normalisation (client + server)

**Files:**
- Create: `website_download/include/helpers/phone.php`
- Modify: `website_download/sendemail.php` (sanitise block ~line 59), `website_download/include/form-handler.php` (~line 50), `website_download/assets/js/app.js:233-248`, phone `<input>` in `include/components/sidebar-enquiry.php:59`, `include/sidebar-cta.php`, `index.php:183`, `b-tech-colleges-under-IP-university.php`, `course/index.php`
- Test: `tests/test_phase0_forms.py`

**Interfaces:**
- Produces: `ipu_normalize_phone(string $raw): ?string` — returns the 10-digit mobile (`^[6-9]\d{9}$`) or `null`. Algorithm: strip everything except digits; if 12 digits starting `91` drop `91`; if 11 digits starting `0` drop `0`; return result only if it matches `^[6-9]\d{9}$`.
- Produces (JS): `window.ipuNormalizePhone(str) -> string|null`, same rules, defined in `app.js`.

- [ ] **Step 1: Write failing tests** in `tests/test_phase0_forms.py`: `test_normalize_phone_accepts_prefixed_forms` runs php `require 'include/helpers/phone.php'; echo json_encode(array_map('ipu_normalize_phone', [...]))` and asserts `["+91 98999 91342","+91-9899991342","919899991342","09899991342","98999 91342","9899991342"]` all → `"9899991342"`; `test_normalize_phone_rejects_bad` asserts `["12345","5899991342","+1 415 555 0100","98999913421",""]` → all `null`. `test_phone_inputs_allow_prefix` asserts every phone input in the 5 files has `maxlength` ≥ 16 and no `pattern="[6-9][0-9]{9}"`. `test_app_js_no_ten_digit_truncation` asserts `app.js` no longer contains `.slice(0, 10)` on the phone input and defines `ipuNormalizePhone`.
- [ ] **Step 2: Run** `pytest tests/test_phase0_forms.py -q` → FAIL (helper missing).
- [ ] **Step 3: Implement** helper; in `sendemail.php` and `form-handler.php` replace the raw `$phone` with `ipu_normalize_phone(trim($_POST['phone'] ?? ''))` (null → existing invalid-phone path) before `htmlspecialchars`. In `app.js`: on `input` strip only characters other than digits, `+`, space, `-`; on `blur` and on `submit` set `value` to `ipuNormalizePhone(value)` when non-null and toggle `is-valid`/`is-invalid`. Inputs: `maxlength="16"`, drop `pattern`, keep `inputmode="tel"`.
- [ ] **Step 4: Run** `pytest -q && php scripts/tests/run.php` → all PASS.
- [ ] **Step 5: Headless check:** `php -S 127.0.0.1:8023 -t website_download` + headless Chrome type `+91 98999 91342` in the BPIT form, blur → field shows `9899991342`.
- [ ] **Step 6: Commit** `fix(forms): normalise +91/91/0-prefixed phones client and server instead of truncating`.

### Task 2: Time gate tolerates clock skew; no silent drops

**Files:**
- Modify: `website_download/sendemail.php` (Layer 2, lines 25-31); `include/form-handler.php` sets `$_SESSION['form_loaded_at']` on GET if not already set (check it already does; add if missing)
- Test: `tests/test_phase0_forms.py`

**Interfaces:**
- Consumes: `lead_fallback_save(array $lead, string $reason)` from `include/helpers/lead-fallback.php` (exists).
- Produces: `ipu_effective_loaded_at(int $posted, int $session, int $now): int` in new `include/helpers/form-gates.php`. Returns `$posted` when `0 < $posted <= $now` and `$now - $posted <= 86400`; else `$session` when `0 < $session <= $now`; else `0` (gate skipped).

- [ ] **Step 1: Failing tests** `test_loaded_at_future_falls_back_to_session` (`(now+120, now-60, now)` → `now-60`), `test_loaded_at_future_no_session_skips_gate` (`(now+120, 0, now)` → `0`), `test_loaded_at_normal` (`(now-10, 0, now)` → `now-10`), `test_loaded_at_ancient_ignored` (`(now-200000, 0, now)` → `0`).
- [ ] **Step 2: Run** → FAIL.
- [ ] **Step 3: Implement** and use it in Layer 2; when Layer 2 blocks, call `lead_fallback_save([...posted fields...], 'time_gate')` before redirect so a false positive is recoverable.
- [ ] **Step 4: Run** full suites → PASS.
- [ ] **Step 5: Commit** `fix(forms): time gate ignores future client timestamps; log gated submits to fallback`.

### Task 3: Validation errors return to the submitting page

**Files:**
- Modify: `website_download/sendemail.php` (lines 62-75 redirects), `include/components/sidebar-enquiry.php` (error slot near line 26), `include/sidebar-cta.php`, `index.php` form block (~169), `assets/js/app.js` (submit handler)
- Test: `tests/test_phase0_forms.py`

**Interfaces:**
- Produces: `ipu_safe_return_path(string $page_url): string` in `include/helpers/form-gates.php` — returns the path if it starts with `/` and not `//`, contains no scheme/CRLF; else `/`. Redirect target: `<path>?form_error=<code>#enquiry-form`, code ∈ `fields|phone|email`.
- Produces: `ipu_form_error_message(?string $code): string` — `fields` → "Please fill in Name, Phone and Course.", `phone` → "Please enter a valid 10-digit mobile number.", `email` → "Please enter a valid email address.", anything else → `''`.

- [ ] **Step 1: Failing tests:** `test_safe_return_path` (`/BPIT.php`→same; `//evil.com`→`/`; `https://evil.com`→`/`; `/a\r\nLocation: x`→`/`); `test_form_error_whitelist` (`'phone'`→message; `'<script>'`→`''`); `test_sidebar_renders_error_from_query` renders `sidebar-enquiry.php` with `$_GET['form_error']='phone'` and asserts the message appears once and `<script>` payload never appears.
- [ ] **Step 2: Run** → FAIL.
- [ ] **Step 3: Implement.** Replace `/?error=…` redirects with the return path. Forms show the message (role="alert") above the submit button when `$_GET['form_error']` is a known code; page-level `$form_error` from form-handler keeps working. JS: on submit, if `ipuNormalizePhone` returns null, `preventDefault()`, add `is-invalid` and show the same phone message inline.
- [ ] **Step 4: Run** suites → PASS; headless: submit `12345` on BPIT → stays on `/BPIT.php#enquiry-form` with message.
- [ ] **Step 5: Commit** `fix(forms): show validation errors on the submitting page instead of redirecting home`.

### Task 4: Thank-you page guard + honest copy

**Files:**
- Modify: `website_download/sendemail.php` (success path ~line 160: set `$_SESSION['lead_ok'] = 1`), `include/form-handler.php` success path (same flag), `website_download/thank-you.php` (lines ~7-12, 323, 337, 365, 379)
- Test: `tests/test_phase0_forms.py`

- [ ] **Step 1: Failing tests:** render `thank-you.php` with empty session and `$_GET=[]` → output has no `'event': 'form_submission'`; with `$_SESSION['lead_ok']=1, $_GET['src']='submit'` → exactly one push; after that render the flag is unset (second render → none). Copy: output contains none of `within 2 hours`, `within minutes`, `Seat Secured`, `counsellor`; contains `Mon–Sat, 9 AM–7 PM`. Exactly one `<html` in served output.
- [ ] **Step 2: Run** → FAIL.
- [ ] **Step 3: Implement.** Push `form_submission` (and the existing enhanced-conversion block) only when `src=submit` AND `lead_ok` set; unset `lead_ok` immediately. Copy: "We've got your details. Our team will call you back during office hours (Mon–Sat, 9 AM–7 PM)."; replace the "within minutes" card text with "Your enquiry goes to an admission expert who knows your course."; replace "Seat Secured" card with "Clear next steps" + one line on eligibility/college shortlist. Keep the Call Now button.
- [ ] **Step 4: Run** suites → PASS. **Step 5: Commit** `fix(thank-you): fire form_submission once per real lead; remove unverifiable promises`.

### Task 5: CTA attribution completeness

**Files:**
- Modify: `include/base-nav.php` (listener ~169-180), `include/components/cta-strip.php` (mid-page strip tag), sidebar number link in `include/components/sidebar-enquiry.php`, footer tel link (grep `tel:` in `include/base-footer*.php` / footer include)
- Test: `tests/test_phase0_forms.py`

- [ ] **Step 1: Failing tests:** `cta-strip.php` render has `data-cta-src="strip"` (not `hero`); sidebar tel has `data-cta-src="sidebar"`; footer tel has `data-cta-src="footer"`; `base-nav.php` listener matches `a[href^="tel:"]` without `data-cta-src` and reports `cta_src` `"untagged"`.
- [ ] **Step 2: Run** → FAIL. **Step 3: Implement** (listener: `el = closest('[data-cta-src]') || closest('a[href^="tel:"]')`; src from attribute else `'untagged'`). **Step 4: Run** → PASS.
- [ ] **Step 5: Commit** `feat(tracking): tag strip/sidebar/footer calls; report untagged tel taps`.

### Task 6: Mobile header overlap + wide tables (CSS only, global)

**Files:**
- Modify: `include/base-head.php` (CSS near lines 36, 66, 178)
- Create: `scripts/check_mobile_layout.py` (headless Chrome, 375×812: for a URL list prints H1 top vs header bottom and, per table, whether `scrollWidth > clientWidth`)
- Test: `tests/test_template_foundation.py` (add)

- [ ] **Step 1: Baseline** `python3 scripts/check_mobile_layout.py --base http://127.0.0.1:8023 BPIT.php mba-admission-ip-university.php ipu-mba-cutoff-2025.php top-mba-colleges-ipu.php IPU-B-Tech-admission-2026.php ipu-fees-structure.php` → records overlap and overflowing tables (expect failures).
- [ ] **Step 2: Failing test** `test_mobile_header_static_beats_bundle`: base-head CSS contains a `@media (max-width:767px)` rule using `html body .header-area` with `position:relative!important` (specificity above `bundle.min.css`'s `.header-area`); `test_wide_tables_collapse_on_mobile`: contains a `max-width:575px` rule targeting `table[style*="min-width"]` with `min-width:0!important`.
- [ ] **Step 3: Implement** the two rules (+ `font-size:13px` and `word-break:break-word` on those table cells at ≤575px).
- [ ] **Step 4: Re-run** the checker → H1 below header on all URLs, no table wider than viewport; screenshot BPIT + top-mba to `docs/seo/audits/2026-11-27/phase0-shots/`. Suites PASS.
- [ ] **Step 5: Commit** `fix(mobile): header no longer covers hero H1; wide tables fit 375px`.

### Task 7: Fact clean-up + PGDM option

**Files:**
- Modify: `website_download/llms.txt` lines 50, 222 (repo copy, for the live-patch diff), forms' course `<select>` in the 5 form files (add `<option>PGDM</option>` after MBA), `index.php` BPIT card (line 262 `img`) — homepage edit rides the 1 Dec batch or later
- Test: `tests/test_ai_facing_files.py` (add), `tests/test_phase0_forms.py`

- [ ] **Step 1: Failing tests:** llms.txt has no `15-20 LPA`; MABS block says PGDM and not "IPU MBA college"; every course select has a `PGDM` option; homepage BPIT card does not use `breadcrumbs.jpg`.
- [ ] **Step 2: Implement.** llms.txt line 50: placement claim → "Placements vary widely by college; see the top MBA colleges page for college-wise figures." Line 222: "MABS Rohini — PGDM (AICTE-approved) institute, not a GGSIPU MBA programme." BPIT card: use an existing BPIT asset from `assets/images/` if one exists (grep `bpit`), else render the card without an image (check the card template supports `img`-less rows; if not, add that branch). MSIT MBA claim: verify against `msit-admission.php`/official list; if unverified remove MSIT from the MBA quota page's MBA college list (body text below the first 200 words only) and note it in the commit.
- [ ] **Step 3: Run** suites → PASS. **Step 4: Commit** `fix(facts): correct MBA placement + MABS PGDM claims; add PGDM to course select; replace homepage BPIT stock photo`.

### Task 8: Deploy scripts — backlog + Phase 0

**Files:**
- Create: `docs/ops/deploy-stage5-backlog-pages.sh` (batch 1 `c2ce933` 18 pages, pilot `37c7b27` 3 pages, `c83f0ed` 10 pages — derive file lists with `git show --name-only`; batches `B1|B2|B3`), `docs/ops/deploy-phase0-fixes.sh` (Tasks 1–7 files except `index.php`), `docs/ops/patch-live-sitemap-phase0.sh` (adds the 11 missing URLs from `docs/seo/audits/2026-11-27/other-courses-seo.md` to the LIVE sitemap), `docs/ops/patch-live-llms-phase0.sh`
- Test: `tests/test_deploy.py` (add)

- [ ] **Step 1:** Copy the structure of `docs/ops/deploy-stage4-double-h1-pages.sh` (drift check vs live, backup to `~/ipu-prod-backups/<stamp>/`, ordered upload, `--verify` read-only checks: 200, no `Fatal error`, one H1, one enquiry form). Phase-0 `--verify` adds: `app.js` served without `.slice(0, 10)`; `/thank-you.php` direct GET has no `form_submission`.
- [ ] **Step 2: Failing test** in `tests/test_deploy.py`: every file listed in the new scripts exists in the repo; no script lists `.htaccess`, `sitemap.xml`, `llms.txt`, `index.php`; patch scripts pull live first.
- [ ] **Step 3:** Run every script with `--dry-run`/`--verify` locally against live (read-only) → verify lists the expected pre-deploy FAILs.
- [ ] **Step 4: Commit** `docs(ops): stage-5 backlog deploy, phase-0 fix deploy, live sitemap/llms patches`.
- [ ] **Step 5: Owner deploy order** (written at the top of `deploy-phase0-fixes.sh`): stage 3 X→Y→Z, stage 4 P→Q→R (existing), stage 5 B1→B2→B3, phase-0 fixes, sitemap patch, llms patch; `--verify` after each; GSC baseline export before stage 3 and recheck +7/+14 days (control-page comparison).

### Task 9: GTM + Ads runbook for the owner

**Files:**
- Create: `docs/ops/gtm-ads-runbook-phase0.md`

- [ ] **Step 1:** Write click-by-click steps (no code) for: G1 Custom Event trigger `form_submission` → move Ads form conversion `IVcxCLiB87IbEK-6-c0o` onto it, delete the `/thank-you.php` page-view trigger, Preview check: direct `/thank-you.php` fires nothing; G2 Ads form action count = One, no duplicate GA4 import; G3 pause GA4 `phone_clicks` (plural) tag; G4 triggers `cta_call` + `cta_enquire`, DLV `cta_src`, GA4 event tags, register `cta_src` custom dimension; G5 call conversion per spec §6.6 — check forwarding-number availability (Google Ads → Goals → Conversions → New → Phone calls → "Calls to a phone number on your website"), if available enable with 30 s minimum and set tel-tap action Secondary; if not, check WCM per-page duration; else weekly handset-log reconciliation sheet; G7 account hygiene (auto-tagging on, Search Partners/Display expansion off, location presence India); G8 publish with version note, keep v22.
- [ ] **Step 2:** Add a "how to verify" line per step (GTM Preview + GA4 DebugView/Realtime) and the order: G1–G3 immediately (no deploy needed), G4 after Task 5 is live.
- [ ] **Step 3: Commit** `docs(ops): GTM/Ads phase-0 runbook`.

---

**Done when:** all 9 tasks committed, suites green, scripts verified read-only against live, owner handed the deploy order + runbook. Then the Phase 1 plan (`2026-11-27-ipu-season-phase1-mba-pgdm.md`) executes.
