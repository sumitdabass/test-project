# ipu.co.in — Season 2027-28 plan (SEO + calls + Ads landers + content)

Date: 2026-11-27 · Owner: Sumit · Status: APPROVED by owner 2026-11-27 ("ok" to recommended picks)
Research (read-only, 5 agents, 2026-11-27): `docs/seo/audits/2026-11-27/`
(`mba-pgdm-seo.md`, `mba-pgdm-market.md`, `other-courses-seo.md`, `conversion-visual.md`, `ads-landing-pages.md`, `year-switch-inventory.csv`). Earlier: `docs/seo/audits/2026-10-14/ads.md`.

## 1. Intent

Prepare ipu.co.in for the 2027-28 admission season so it earns more search traffic and turns more of it into **phone calls (9899991342) first, enquiry forms second**, for organic and Google Ads (Search only) visitors.

**Focus courses (owner):** MBA, PGDM, B.Tech, BBA, B.Com, BJMC, BA Economics, BA LLB, BBA LLB (+ their colleges and management-quota pages). Other courses (BCA, MCA, BA English, LLB/LLM…) get no new work this season.

**Timing (owner):** MBA + PGDM push from January 2027; other focus courses from end of February 2027.

**Success looks like:** valid leads (calls ≥30 s, real form submits) measured correctly per course and per CTA placement; 2027-28 freshness on focus pages before each course's demand rises; no ranking losses on existing terms.

## 2. What the research found (decides the order)

1. **Leads are lost and measurement is wrong (all still open on live).** `app.js:238` turns `+91 98999 91342` into `9198999913` (accepted, wrong number); `sendemail.php` silently drops submits when the browser clock is ahead; validation errors go to `/?error=…` which shows nothing; GTM (v22) counts any `/thank-you.php` view as an Ads form conversion; every tel: tap counts as a call conversion; `cta_call`/`cta_enquire` + `cta_src` never reach GA4 (no GTM trigger).
2. **Built work is not live.** Unified-layout pages (Phase 4 batch 1 `c2ce933` — in no deploy script yet — plus stage 3 X/Y/Z and stage 4 P/Q/R, verified not live today). Live MBA page: form 9,797 px down on mobile vs 1,584 px on the branch. 15/15 checked pages still double-H1 live; 11 pages missing from live sitemap.
3. **Mobile defects site-wide:** fixed header (`bundle.min.css .header-area{position:fixed!important}`) clips the H1 and shifts layout (CLS 0.10–0.30); tables with inline `min-width:500–780px` hide key columns (CAT %ile, fees) at 375 px. Speed is otherwise fine (LCP < 1 s).
4. **Seasonality (measured):** Oct–Jan 57–89 clicks/month; step-ups week of 9 Feb, 23 Mar, 20 Apr, ×2.5 week of 11 May; Jun–Aug = 84 % of clicks. IPU MBA demand peaks Jul–Sep; **January demand is PGDM / CAT-result / private B-school**, where the site has almost no footprint.
5. **Opportunities:** `ipu rank list` 18,872 impr at pos 5.27, URL 404s · MBA cutoff page pos 4.69 with 0 inbound links · official vacancy data (632 MBA seats vacant 12 Sep 2026) beats competitor "cutoff" pages built on unsourced percentile bands · `ipu-btech-via-cuet` 145,586 impr with 3 inlinks · VIPS / MAIT-fees / MAIMS-fees low CTR at high impressions · BJMC legacy URL 404 with 198 clicks · "2026" queries = 121,560 impr (13.8 % of top-1000 clicks).
6. **Fact conflicts to clean:** llms.txt MBA placements 15–20 LPA vs page 6–12 LPA; llms.txt calls MABS an IPU MBA college (it is PGDM); MBA quota page title names USMS while body says USMS has no MQ; MSIT listed as MBA college (unverified); homepage FAQ "24/7" vs Mon–Sat 9–7; homepage BPIT card shows a stock photo of a cleaner with a mop.

## 3. Goals / non-goals / anti-goals

**Goals:** fix lead capture + tracking before any season spend; ship built layout work; 2027-28 freshness in two waves; MBA/PGDM content + landers live by 24 Dec; other-course content timed to demand; Ads landers for all focus intents by 6 Feb; new posts by course / college / session / application form / counselling / helpline / management seat.

**Non-goals:** Display or Remarketing; non-focus courses; connecting the site to davya-crm; replacing n8n/news pipeline; redesigning the homepage before the 5 Jan title-test decision.

**Anti-goals (failure even if shipped):** any focus term losing >2 positions for 3 days from our edits; labelling 2026-27 official fees/dates as 2027-28; a new page cannibalising an existing ranking page; two enquiry forms on an organic page; the word "counsellor" in CTA copy; changed URLs on ranking pages.

## 4. Constraints (standing owner rules)

- SEO safety on ranking pages: never change URL, canonical, existing JSON-LD; title/meta/H1–H3/first ~200 words only with explicit owner approval per wave (Wave approvals below count as that approval for the listed pages). Additive content below the fold, CSS/JS, form internals = safe.
- New URLs evergreen (no year in slug). Existing year slugs (`IPU-B-Tech-admission-2026.php`, `ipu-*-cutoff-2025.php`…) keep their URL.
- One enquiry form per organic page; paid `/lp/` landers may have hero + footer forms.
- CTA copy: "Call Now", "Call to Expert", "Call Helpline" — never "counsellor". Orange `--action` reserved for calling.
- `include/components/trust-bar.php` content verbatim.
- Deploys: Claude cannot rsync to prod or change GTM; Claude prepares scripts (`docs/ops/`, drift-check + backup + verify pattern) and click-by-click GTM steps; **owner runs them**. Never upload repo `.htaccess`, `sitemap.xml`, `llms.txt` wholesale (live is ahead; CI appends news) — live-patch instead. `git pull` before any sync.
- Stop-loss per wave: baseline GSC export before, recheck +7/+14 days; revert trigger = watch term −2 pos for 3 days, any 200→4xx/5xx; in Dec–Jan (15–40 clicks/week) the clicks −15 % WoW trigger is replaced by a changed-pages-vs-control-pages comparison as in `seo/rechecks/2026-12-01/decision.md` *(Claude's call: low volume makes WoW noise)*.

## 5. Approaches considered

- **A. Fix first, then publish (CHOSEN by owner 2026-11-27).** Lead-capture/tracking + deploy backlog in early Dec, then MBA/PGDM wave mid-Dec, other courses from late Jan, content to demand peaks. Every later change is measurable.
- **B. Content first, fixes in parallel.** Faster visible output, but January ads/leads measured on broken tracking and +91 leads keep arriving wrong.
- **C. Ads landers only, leave organic.** Lowest SEO risk but leaves the rank-list, link and freshness gains unused.

Year-switch sub-decision: **two waves ahead of demand (owner chose "Option A")** over a single 133-page switch.

## 6. The plan

### Phase 0 — Fix + ship backlog (target live by 10 Dec)

| ID | Work | Who |
|---|---|---|
| G1–G3 | GTM: Ads form conversion on `form_submission` event (not thank-you page view); count One; pause duplicate `phone_clicks` tag | Owner in GTM (Claude writes steps) |
| G4 | GTM: `cta_call`/`cta_enquire` triggers + `cta_src` variable + GA4 custom dimension | Owner |
| C1 | Phone normalisation client + server (+91/91/0 prefixes; raise maxlength) | Claude |
| C2 | Clock-skew gate: fall back to server session time; log any drop | Claude |
| C3 | Inline validation errors; redirect back to submitting page, not `/?error=` | Claude |
| C4 | Thank-you guard; remove "within 2 hours"/"Seat Secured"; fix double `<html>` | Claude |
| C5 | Deploy backlog: write deploy script for Phase 4 batch 1 (`c2ce933`); owner runs batch 1 + stage 3 X/Y/Z + stage 4 P/Q/R; live-patch the 11 missing sitemap URLs | Claude script, owner runs |
| C7 | Header-overlap CSS fix (mobile hero padding) | Claude |
| C10 | Mobile tables: remove inline min-width / responsive wrapper, keep key columns visible at 375 px | Claude |
| C11 | `data-cta-src` fallback for untagged tel: links; tag strip/sidebar/footer correctly | Claude |
| F1 | Fact clean-up: llms.txt MBA placements + MABS = PGDM; MSIT MBA verify; homepage BPIT stock photo replaced (no-image card or real campus photo — owner supplies or we drop the image) | Claude; photo choice owner |
| F2 | Add "PGDM" to course select in forms | Claude |
| C5b | Also deploy the other converted pages in no deploy script: pilot 3 (`37c7b27`) + "remaining 10" (`c83f0ed`, incl. `IPU-B-Tech-admission-2026.php`) — own batch, own stop-loss recheck *(Claude's call: already-approved built work)* | Claude script, owner runs |

Order: G1–G3 (no deploy) → C1–C4 → G4 → C5 → C7/C10/C11/F1/F2.

### Phase 1 — MBA + PGDM wave (target live by 20 Dec; landers by 24 Dec)

- **Year switch Wave 1 (6 pages, 118 mentions):** `mba-admission-ip-university`, `mba-management-quota-ipu`, `top-mba-colleges-ipu`, `usms-admission`, `ipu-mba-cutoff-2025` (URL kept; data stays labelled 2025/2026 as actual), MABS PGDM page. Session labels, titles, H1s → 2027-28 (owner-approved by choosing Option A). Official figures keep their real year + "2027-28 to be notified" until GGSIPU publishes.
- **2026 MBA round data:** only the official 12 Sep 2026 vacancy list is available; the cutoff page gets a "2026: vacancies (closing ranks not published)" section unless the owner supplies round-wise ranks, and its title says 2026 only if real ranks exist *(Claude's call)*.
- **MBA page upgrades (additive):** 2027-28 timeline block (projected, marked tentative, from official 2025/2026 patterns); college-wise MBA fee table (sourced from 2026-27 brochure/SFRC); official vacancy + closing-rank table ("which IPU MBA colleges actually fill"); 2026 round data below 2025 on cutoff page; `top-mba-colleges-ipu` converted to unified shell with hero call (H1 dup fix = approved via wave); USMS extended below fold.
- **Links:** inbound links to MBA cutoff page + MBA quota page from MBA hub, top-MBA, USMS, college pages (both `href` and `'url' =>` arrays).
- **Fix MBA quota page contradiction** (USMS has no MQ) — title touch needs owner OK at review.
- **PGDM cluster (4–6 new evergreen pages, "alternative to IPU MBA" framing):** `mba-vs-pgdm.php`, `pgdm-colleges-rohini-dwarka.php` (or `pgdm-colleges-delhi-ipu-students.php`), `jims-rohini-pgdm.php`, `low-cat-score-mba-options-delhi.php`; refresh MABS page (consolidate with `mabs-admission.php`: decide keep-both-with-distinct-intent vs 301 at review — owner approval). PGDM = AICTE diploma, not GGSIPU; say so plainly.
- **MBA/PGDM posts:** see §6.5 list, MBA/PGDM rows.
- **gclid/UTM capture (C6) + E.164 enhanced conversions (G6)** before January ad spend, so lander-vs-organic leads can be compared in the lead Sheet *(Claude's call)*.
- **Landers:** `/lp/mba-admission.php`, `/lp/pgdm-admission.php`, `/lp/management-quota.php` (course preset by whitelisted `?course=`).

### Phase 2 — Other focus courses (Wave 2 year switch live by 31 Jan; content to course deadlines)

- **Year switch Wave 2:** the remaining ~124 pages with 2026 (inventory CSV), focus-course pages first; non-focus pages get label-only changes in the same pass. Homepage, USAR, ADGIPS switch only after the 5 Jan title-test decision.
- **New page `ipu-rank-list.php`** (evergreen; rank list explainer + links to cutoff pages).
- **Cutoff cluster:** 2026 round data added to B.Tech / law / BBA / B.Com / BJMC / BA Eco cutoff pages once owner supplies 2026 data; BA Eco cutoff page de-orphaned.
- **Internal links:** `ipu-btech-via-cuet`, MAIT/MAIMS fee pages, management-quota hub ↔ course quota pages; visible FAQ added where FAQ schema exists without visible FAQ (4 MQ pages).
- **BJMC legacy URL 301** (live-patch `.htaccess`).
- **Title/meta tests (owner approval each):** VIPS, MAIT fees, MAIMS fees; B.Tech comparison page canonical decision.
- **Landers by 6 Feb:** btech, bba, bcom, bjmc, ba-economics, law (`?course=ballb|bballb`), helpline (H1 "IPU Admission Helpline (Independent)", official contact route shown).

**Course ready-by dates (from seasonality):** technical work 15 Jan · B.Tech 20 Mar · BA LLB/BBA LLB 27 Mar · last title/meta/H1 change 31 Mar · BBA/B.Com/BJMC/BA Eco 17 Apr · colleges + MQ 24 Apr · freeze 1 May (no edits to ranking pages until Aug except dates/news).

### 6.4 Ads landers (template)

One template `include/templates/paid-lander.php` + ~10 small data files in `website_download/lp/`. First screen at 375 px: slim non-fixed header → H1 ≤40 chars matching ad group → one support line → full-width orange "Call Now: 9899991342" (`data-cta-src="lp-hero"`) → hours line → disclosure line → hero form. Below: sourced fact tiles, 3-step "how we help" with "we guide; we don't guarantee seats", college table (top 6–8), mid call strip, trust bar verbatim, 4–6 FAQs incl. "Is this the official GGSIPU office? No.", footer form + call, minimal footer linking the organic guide. SEO: `noindex, follow`, self-canonical, not in sitemap, not blocked in robots.txt, no internal links in, no FAQ/Article JSON-LD, apex URLs. Out-of-hours (IST Mon–Sat 09–19 closed): primary becomes "Request a Callback" navy + "Lines open 9 AM" — on landers only this season. Test lander vs organic final URL per ad group for 3–4 weeks.

### 6.5 New posts ("blogs")

Each post is an evergreen standalone page in `website_download/`, listed in `blog.php` `$blogs` array, linked from and to its course hub, unified layout, one form, Article + FAQ schema, sources cited. No post duplicates a page that already ranks for the same head term — posts answer a specific question under it.

| Theme | MBA/PGDM (Dec) | Other focus courses (Feb–Apr) |
|---|---|---|
| Course | Is CAT compulsory for IPU MBA?; CUET PG route for IPU MBA; MBA vs PGDM | B.Tech via JEE vs CUET; BBA vs BBA LLB; B.Com (Hons) eligibility; BJMC entrance; BA Eco maths requirement |
| College | IPU MBA colleges that actually fill (vacancy data); USMS vs MAIT vs MSIT MBA | MAIT vs MSIT B.Tech; best BBA colleges by fee; law colleges BA LLB vs BBA LLB seats |
| Session | IPU MBA admission 2027-28 timeline | IPU admission 2027-28 calendar by course |
| Application form | How to fill IPU MBA application (CAT/CMAT score entry) | IPU application form step-by-step, documents, fee |
| Counselling | IPU MBA counselling rounds explained (24–48 h windows) | Choice filling, freeze/float, spot round, physical round |
| Helpline | — (helpline page already ranks; no duplicate) | "What to ask on an IPU admission call" (links to helpline page) |
| Management seat | MBA management quota: fees, who qualifies, is it worth it | MQ for B.Tech/BBA/law: 10 % seats, process, fee cap |

**Collision rule (Claude's call):** a theme whose topic is already the head term of a ranking page (e.g. JEE vs CUET → `ipu-btech-via-cuet.php`/`ipu-btech-via-jee-main.php`; choice filling/spot → `ipu-choice-filling-strategy.php`/`ipu-counselling.php`; MBA MQ fees → `mba-management-quota-ipu.php`; MBA timeline → MBA hub block; BBA colleges by fee → existing BBA college pages; MBA vs PGDM → the cluster page only) is delivered as an additive below-fold section on that page, not a new post. Counts above are therefore ceilings; expect ~4–6 new posts in Dec and ~10–12 Feb–Apr. Every new slug is checked against GSC query→page data for an existing ranking page before it is built.

Exact titles/slugs are finalised in the plan using the owner's MBA/PGDM GSC export; ~6–8 posts in Dec, ~14–18 Feb–Apr. Posts carrying dates/fees use official sources only; projections marked "tentative".

## 6.6 Owner decisions (2026-11-27)

- **Call measurement:** Google forwarding number on ads traffic (website call conversions, ≥30 s) so call duration is measured; site keeps showing 9899991342 to organic visitors. First step: owner checks availability in Google Ads (Conversions → Phone calls). Fallback 1: existing WCM call tracking if it reports duration per page; fallback 2: taps + weekly handset-log reconciliation. tel-tap action becomes Secondary once a duration-based call conversion exists.
- **Trust bar:** omitted on PGDM pages and `/lp/pgdm-admission.php` only (GGSIPU facts would mislead on non-IPU colleges); verbatim everywhere else.
- **PGDM college set: OPEN.** Owner to list the PGDM institutes the business places students in and what a PGDM call offers. Until then build only `mba-vs-pgdm.php`, `low-cat-score-mba-options-delhi.php` and the MABS refresh; college-specific PGDM pages (JIMS, Rohini/Dwarka list) and the PGDM lander's college table wait for the list.

## 7. Inputs needed from owner

1. GSC export, last 16 months, filtered to mba / pgdm / cat / cmat, by month (before post titles are fixed — by 5 Dec).
2. 2026 cutoff/round data for B.Tech, law, BBA, B.Com, BJMC, BA Eco (by 15 Jan).
3. Run deploy scripts + GTM steps when handed over.
4. Business name to show in the disclosure line on landers (e.g. "Independent admission guidance by …").
5. Replacement image (or OK to drop) for homepage BPIT card.
6. Per-item approvals marked "approval" above (MABS consolidation, MBA quota title, VIPS/MAIT/MAIMS title tests, B.Tech comparison canonical).
7. GSC access for baselines/rechecks: either the one-time GCP service-account setup in `seo/README.md` (rechecks become scripted) or the owner exports query+page data before each wave and at +7/+14 days.
8. Round-wise 2026 MBA CAT/CMAT closing ranks, if the owner has them (optional).

*Dropped this season (Claude's call):* disclosure line on the organic hero (`page-hero.php` renders on every ranking page's first screen; landers carry the disclosure instead).

## 8. Left to the builder

Exact CSS for header/table fixes; lander template markup; deploy-script mechanics (follow `docs/ops/` pattern); per-page year-switch edits (page by page, not blind replace; inventory CSV drives it); test approach (render tests on served output, existing pytest/php suites stay green); grouping of tasks into plans (one plan per phase recommended).
