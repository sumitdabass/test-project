# ipu.co.in — conversion + visual audit (27 Nov 2026)

Read-only audit. Nothing edited, committed, pushed or deployed. No forms submitted; live /thank-you.php was never opened in a browser (HEAD only).
Method: local `php -S` of `website_download/` (branch claude/2026-04-30-ipu-session, 11 unpushed commits) + live https://ipu.co.in, headless Chrome 158 driven over CDP with a forced viewport (375x667 @2x mobile, 1280x800 desktop; `innerWidth` asserted = requested on every run). GA/Ads/Clarity collect endpoints were blocked in the browser. Public GTM container GTM-5GXCN7Z (version 22) was downloaded and decoded.

Evidence folder: `shots/` (per-page `live|local-m|d-<page>-fold|full|scrolled.jpg`, plus `sheet-*.jpg` contact sheets and `strip-*.jpg` sliced full pages), `tools/data-live.json`, `tools/data-local.json`, `tools/data-live-thr.json` (throttled mobile), `tools/summ-*.txt`, `tools/gtm.js`, `html/` (served HTML live + local).
Note: the per-page `live-*-fold.jpg` files were re-captured by the throttled pass (same content). Blank image boxes in `*-full.jpg` are a lazy-loading capture artefact, not a site bug.

## 1. Headline answers

| Question | Answer |
|---|---|
| Is the call the most prominent action above the fold on mobile? | Yes on every page: the sticky orange "Call Now" (246x50) + "Enquire" bar is on all 16 pages, live and local. A second hero "Call: 9899991342" button is in the fold on pages using `page-hero.php`; it is missing on legacy `hero-banner` pages (live: ipu-mba-cutoff-2025, top-mba-colleges-ipu, ipu-colleges-list, bcom-admission-ipu, ba-economics-admission-ipu) and on the homepage (mobile). |
| Taps/scrolls to call | 1 tap, 0 scrolls, everywhere (sticky bar). |
| One form per page | Yes, exactly 1 `<form>` on all 16 pages, live and local. |
| Form position on mobile | Bad on live: the sidebar form stacks under all the content (see table). Good on the locally converted pages (1.3k-2.3k px). |
| Page weight / speed | Not a problem. 81-158 KB transferred per page (brotli), throttled mobile (150 ms RTT, 1.6 Mbps, 4x CPU) FCP/LCP 0.64-1.0 s. One render-blocking file: bootstrap5.min.css (233 KB raw, 28 KB br, ~300-400 ms). |
| cta_call / cta_enquire reaching GA4 | No. Events are pushed to dataLayer only; `gtag` is undefined on live and the GTM container has no trigger or tag for them. |

## 2. Per-page mobile numbers (375px)

Form Y = pixel offset of the enquiry form; page height in brackets. "Hero call" = orange call button inside the hero, in the first viewport.

| Page | Live template | Live form Y (page H) | Local form Y | Live hero call | Live H1s | Wide tables (cut off) | Deploy path for local version |
|---|---|---|---|---|---|---|---|
| mba-admission-ip-university | legacy blog-wrapper + page-hero | 9797 (12443) | 1584 | yes | 1 | 4/4 (500px in 343) | none found (batch 1, commit c2ce933, pushed) |
| mba-management-quota-ipu | legacy blog-wrapper | 6298 (9384) | 1282 | yes | 1 | 0 | none found (batch 1) |
| ipu-mba-cutoff-2025 | legacy hero-banner | 4975 (8953) | 2309 | NO (first tel link is text at y=633) | 1 | 4/4 | stage 3 script (unpushed) |
| top-mba-colleges-ipu | legacy hero-banner | 8519 (12176) | 8519 (not converted) | NO | 2 | 1/1 (780px in 351, 6 cols) | not converted, in no script |
| maharaja-agrasen-...-PGDM-colleges-in-delhi | legacy blog-wrapper | 4033 (6464) | 4033 (not converted) | yes (no Enquire button) | 1 | 0/1 | not converted |
| index | home | 553 | 553 | no (sticky only; first in-flow call at y=2536) | 1 | - | live |
| BPIT (reference) | unified | 1594 | 1594 | yes | 1 | 1/2 (868px) | live |
| ipu-colleges-list | legacy hero-banner | 7857 (12653) | 1720 | NO (first tel at 1302) | 2 | 5/5 (600px) | stage 4 (unpushed) |
| IPU-B-Tech-admission-2026 | legacy blog-wrapper | 6949 (11021) | 1723 | yes | 1 | 3/3 | none found |
| comprehensive-guide-to-bba-colleges... | legacy blog-wrapper | 5194 (10468) | 1477 | yes | 1 | 1/1 | none found |
| bcom-admission-ipu | legacy hero-banner | 6069 (9904) | 1849 | NO (first tel at 1321) | 2 | 0/1 | stage 4 |
| guide-to-bjmc-colleges-under-ip-university | legacy blog-wrapper | 6082 (9664) | 1546 | yes | 1 | 1/1 | none found |
| ba-economics-admission-ipu | legacy hero-banner | 5645 (9124) | 1699 | NO (first tel at 1191) | 2 | 1/3 | stage 4 |
| IPU-Law-Admission | legacy blog-wrapper | 6980 (11330) | 1637 | yes | 1 | 2/2 | none found (batch 1) |
| ultimate-guide-to-ballb-admission... | legacy blog-wrapper | 4942 (7373) | 1591 | yes | 1 | 0 | none found (batch 1) |
| comprehensive-guide-to-bballb-admission... | legacy blog-wrapper | 6978 (10528) | 6437 (still low after conversion) | yes | 1 | 0 | none found (batch 1) |

"None found" = I grepped `docs/ops/deploy-stage*.sh`; stages 1-4 do not list these files. Stage 1 only curl-verifies mba-admission and the B.Tech hub. The unified versions of the MBA, B.Tech, BBA, BJMC, Law, BA LLB and BBA LLB hubs therefore have no deploy script that I could find, even after stages 3 and 4 run. Worth confirming before January.

## 3. Findings

### A. Leads and tracking (verified in code and at runtime)

A1. **+91 numbers are saved as a wrong number.** `assets/js/app.js:238` does `value.replace(/[^0-9]/g,'').slice(0,10)`. Measured in the browser: `+919899991342`, `+91 98999 91342` and `919899991342` all become `9198999913`, which passes the server check `/^[6-9]\d{9}$/` in `sendemail.php` (and `include/form-handler.php`). The lead is mailed and written to the Sheet with a number that cannot be called, and the visitor sees the thank-you page. Android/iOS autofill (`autocomplete="tel"`) commonly supplies the +91 form. Applies to every enquiry form.

A2. **Other bad numbers lose the lead silently.** `09899991342` becomes `0989999134`, the server rejects it and redirects to `/?error=phone` (`sendemail.php`). Nothing reads `error=` (only sendemail.php references it), so the visitor lands on the homepage with no message and an empty form. The form is `novalidate`, so the `pattern` attribute never fires client-side.

A3. **Google Ads form conversion fires on any thank-you.php view.** GTM v22: tag 10 (Ads conversion 10900888879 / IVcxCLiB87IbEK-6-c0o) fires on rule "Page Path contains /thank-you.php AND event = gtm.dom". The repo's `src=submit` gate only controls a `form_submission` dataLayer event that no GTM trigger listens for (0 references in the container). Honeypot hits, <3 s submits, the 5-minute cooldown, per-IP rate limit and all three duplicate-phone layers redirect to `/thank-you.php` and so count as conversions, as do reloads and direct visits.

A4. **cta_call / cta_enquire never reach GA4.** `base-nav.php` calls `gtag()` if defined, else `dataLayer.push`. On live `typeof gtag === 'undefined'` (GTM-only), and the container has 0 references to `cta_call`, `cta_enquire` or `cta_src`. What does reach GA4: `phone_click` (dataLayer event, tag 12, also fires Ads call conversion rtNZCIPY8rIbEK via tag 9) and `phone_clicks` (link-click trigger, tag 7) — two event names for the same click, neither carrying placement. Enquire clicks are not measured at all. The CTA spec's success metric (week-over-week `cta_call`) is currently unmeasurable.

A5. **Attribution holes in the markup** (click-simulated on local with GTM blocked):
- mid-page `cta-strip.php` button is tagged `data-cta-src="hero"`, so strip and hero are indistinguishable;
- no `data-cta-src` on: sidebar phone number (`sidebar-enquiry.php`), footer number, inline text numbers, the homepage desktop hero button (`.nav-phone-btn`, index.php:152), the MABS `.cta-btn`. 3-7 of the visible tel links per page are untagged;
- "Ask about <college>" buttons all send `row` (spec says `row-<college-slug>`).

A6. **Enhanced-conversion phone hash is not E.164.** thank-you.php hashes the bare 10-digit number; Google expects `+91XXXXXXXXXX`. The `enhanced_conversion` dataLayer event is also pushed asynchronously after gtm.dom and nothing in the container listens for it (tag 10 uses automatic collection).

A7. UTM/gclid: `sendemail.php` does not store UTM fields separately (only `form-handler.php` does, and forms post to sendemail.php). The query string survives inside `page_url`, so it is recoverable from the Sheet's "message" column but not filterable.

### B. Layout bugs on live mobile

B1. **Fixed header covers the top of every hero, and the page jumps.** `assets/css/bundle.min.css` (loaded deferred) contains `.header-area{position:fixed !important}`, which overrides the inlined `position:relative!important` in base-head.php (same specificity, later wins). Measured at 375px on live: header fixed 0-56px, hero starts at 0 with 48px padding. Result: the H1's first line is cut on pages without breadcrumbs (mba-admission H1 starts at y=48, header ends at 56; same on mba-management-quota, MABS, B.Tech, BBA, BJMC), and breadcrumbs are half hidden on BPIT and the cutoff page. When the deferred CSS lands the hero jumps 60px up: layout-shift 0.10 on mba-admission, 0.30 on top-mba-colleges (mobile). Desktop ends `relative`, but pages still shift 0.07-0.15, and legacy hero-banner pages 0.39-0.44 (top-mba, bcom, ba-economics). See `shots/sheet-live-m-fold-MBA.jpg`.

B2. **The key table column is off-screen on mobile.** Tables carry inline `min-width:500px` (780px on top-mba, 600px on colleges-list, 868px on BPIT) inside a 343-351px scroller with no scroll cue. On ipu-mba-cutoff-2025 the visible columns are "College | Opening" and the hidden one is "Closing CAT %ile" — the number the reader came for. On mba-admission the "Notes" and "Tentative Date" columns are cut; 2-column fee tables are forced to scroll for no reason. On top-mba only Rank/College/Location show; fees, cutoff and placement are hidden. See `shots/strip-local-m-mba-cutoff-1.jpg`, `strip-local-m-top-mba-1.jpg`.

B3. **Homepage college cards show wrong stock photos (live).** The BPIT card uses `breadcrumbs.webp`: a stock photo of a cleaner with mop and bucket, filling half the image box. The next card (BVP) shows an "IPU - BJMC" graphic. See `shots/live-m-index-cards-at-3400.jpg`.

B4. Legacy end-of-page CTA band (`section.counter-area`, mba-admission line 451, mba-management-quota line 255): navy heading on a navy background, so "MBA Admission Help:" is invisible and only a default-blue phone link shows. It also pulls a 41 KB background image.

B5. Smaller: white strip under the footer on mobile (body padding for the sticky bar); the scroll-to-top button sits over the form/"Popular guides" block on mobile; stray "·" after "Last Updated" when the byline wraps; live cutoff page has 38px H2s and unspaced lists (fixed by the stage 3 conversion).

### C. Consistency with the CTA system and BPIT reference

C1. "Request a Callback" submit button is orange (`--ipu-orange #e65c00`, white label) on every page, and the homepage desktop hero call button is the old `#e65c00` pill with a white label. The spec reserves orange for calling, with a navy label.
C2. "Experts online" green badge and "Mon-Sat 9 AM - 7 PM" are static; outside hours the badge is untrue (out-of-hours swap not built). Homepage FAQ says "The 24/7 IPU admission helpline number is 9899991342", contradicting the stated hours.
C3. Phone numbers remain in FAQ answers (known, not built): e.g. ipu-mba-cutoff-2025 FAQ 1, homepage FAQs.
C4. top-mba-colleges-ipu is the only MBA page still on the old hero-banner with 2 H1s and no hero call; it is in neither the 46-page conversion nor any stage script. It does have "Ask about <college>" buttons (good).
C5. MABS/PGDM page: no hero Enquire button, no mid-page CTA strip, plain-text FAQ, form at y=4033, a banner image whose text is illegible on mobile, and the GGSIPU trust strip (100,000+ students, 60+ affiliated colleges, NAAC A++) on a PGDM school that is not a GGSIPU programme.
C6. The trust strip takes ~300px (2x2 grid) directly under the hero on mobile, pushing content and form down on every unified page. It is owner-approved copy; a compact 4-in-a-row mobile variant is a CSS-only option.
C7. Mobile header has no call button (desktop only); the sticky bar covers it, so no change needed.
C8. No "counsellor" wording found in CTA copy on any audited page.

### D. Readiness for the January MBA/PGDM season

D1. **Stale-by-January content on MBA pages** (needs owner approval where it touches title/H1/H2):
- mba-admission-ip-university: title and H1 "2026"; "Important Dates 2026-27" table (Registration April 2026, CET June 2026, Counselling July-August 2026); "CAT 2025 / CMAT 2026" priority text; last updated 6 May 2026; body says average packages Rs 4-8 LPA while top-mba says 8-18 LPA at USMS.
- ipu-mba-cutoff-2025: URL, title, H1 and all tables are 2025 round data — two cycles old for a January 2027 reader; H2 "How to Use MBA Cutoff Data for 2026 Admission". Text year counts: 2025 x8, 2026 x5, 2027 x0.
- top-mba-colleges-ipu: "2026" x21 including title/H1s.
- mba-management-quota-ipu: 2026 x6, 2026-27 x6.
- Homepage: H1 "IPU Admission 2026", banner "IPU Admission 2026 open — Limited seats, apply early!", section headings "...2026"; sidebar "Popular Guides" says "B.Tech Admission 2026 / Law Admission 2026".
D2. **There is no PGDM hub.** The only PGDM pages are the MABS article (575 words, no fees, eligibility, accepted exams or dates) and mabs-admission.php. PGDM does not appear in the season-2027 keyword plan. The enquiry form's course dropdown has no PGDM option, so PGDM leads arrive labelled MBA/Other.
D3. Main nav has no course links (Home, Admissions, Management Quota, Counselling, Colleges, Helpline, News, Blog). MBA is reachable from the homepage course tiles and footer only.
D4. mba-admission lists six "Popular Affiliated MBA Colleges" but links only MAIMS; no "Ask about <college>" buttons there.

### E. Other focus-course hubs (brief)

All have the sticky bar (1 tap) and one form. Live issues are the same template issues as above:
- BBA (comprehensive-guide-to-bba...), BJMC (guide-to-bjmc...), Law (IPU-Law-Admission), BA LLB (ultimate-guide-to-ballb...), BBA LLB (comprehensive-guide-to-bballb...), B.Tech hub: hero call present, H1 clipped by the fixed header, form 4.9k-7.0k px down on live; unified locally with no deploy script found.
- B.Com (bcom-admission-ipu) and BA Economics (ba-economics-admission-ipu): live has no hero call, 2 H1s, form 5.6k-6.1k px down, desktop CLS 0.39-0.43; fixed by stage 4.
- BBA LLB guide keeps the form at y=6437 even in the local unified version — the sidebar include sits late in that file.
- Law hub LCP element is an image named `IPU-Law-Admission-2025.webp` (1.0 s throttled; fine).

## 4. Prioritised fixes (impact x effort)

| # | Fix | Where | Impact | Effort | SEO-safe? |
|---|---|---|---|---|---|
| 1 | Normalise phone input: strip leading `+91`/`91`/`0` before taking 10 digits, in app.js and again server-side; show an inline error instead of redirecting to `/?error=phone` | assets/js/app.js, sendemail.php, include/form-handler.php | High (wrong/lost leads today) | Low | Yes (form internals) |
| 2 | GTM: add GA4 event tags + triggers for `cta_call`/`cta_enquire` with `cta_src` param; register `cta_src` as a GA4 custom dimension | GTM console | High (measurement for the whole CTA programme) | Low | Yes (needs GTM access) |
| 3 | GTM: change the Ads form-conversion trigger from "path contains /thank-you.php" to the `form_submission` event (already pushed only on `src=submit`) | GTM console | High (inflated conversions steer Ads bidding) | Low | Yes (will lower reported conversions; owner should know) |
| 4 | Stop the fixed header covering the hero + the 60px jump: either keep the header non-fixed on mobile with a stronger inlined selector, or keep it fixed and inline `body{padding-top:56px}` | include/base-head.php (CSS) | High (every page, every mobile visit) | Low | Yes (CSS) |
| 5 | Ship the unified MBA pages before January: write/run a deploy for batch 1 (mba-admission, mba-management-quota + the other hubs), then stages 3-4. Moves the mobile form from ~9800px to ~1600px on mba-admission | deploy scripts | High | Medium | Owner gate (deploy; H1 demotion on stage 4 already approved) |
| 6 | Make tables readable at 375px: drop inline `min-width` for 2-3 column tables via CSS override, smaller cell padding, and a visible scroll cue for 4+ columns; on the cutoff page make sure "Closing" is visible | base-head.php CSS (override), cutoff + MBA pages | Medium-High | Low | Yes (CSS) |
| 7 | Convert top-mba-colleges-ipu to the unified hero (hero call + Enquire, form near top, single H1) | top-mba-colleges-ipu.php | Medium | Medium | Needs approval (second H1 demoted) |
| 8 | Fix attribution markup: strip = `strip`, add `data-cta-src` to sidebar number, footer, homepage hero button, MABS button; `row-<slug>` on college buttons | cta-strip.php, sidebar-enquiry.php, base-footer.php, index.php, base-nav.php JS | Medium (only useful after #2) | Low | Yes |
| 9 | Refresh for the 2027 season: MBA dates table, CAT 2026/CMAT 2027 wording, 2026 cutoff rounds added to the cutoff page, homepage banner; add PGDM to the course dropdown; decide on a PGDM hub page | MBA pages, index.php, sidebar-enquiry.php | High for January | Medium-High | Mixed: dropdown + additive sections are safe; titles/H1/H2/first 200 words and a new PGDM page need owner approval |
| 10 | Trust/visual clean-up: replace the mop-and-bucket and "IPU - BJMC" images on homepage college cards; fix the invisible heading in the navy CTA band; recolour "Request a Callback" off orange; remove "24/7" from the homepage FAQ; build the out-of-hours swap | index.php, MBA pages, base-head.php, base-nav.php | Medium | Low-Medium | Images/CSS/out-of-hours are safe; the FAQ text edit touches FAQ JSON-LD, so needs approval |

## 5. Not verified

- GA4 property settings (whether `phone_click` is marked as a key event, any custom dimensions) and Google Ads conversion settings — no account access; findings are from the public container only.
- Whether a deploy script for batch 1 exists outside `docs/ops/`.
- Real-device behaviour of browser autofill with the `maxlength="10"` phone field (logic reproduced by setting values and firing `input`).
- Real-user Core Web Vitals (lab numbers only; CLS varied between runs because it depends on when the deferred stylesheet arrives).
- A small white dot at the left edge of several mobile hero screenshots; source not identified, possibly a capture artefact.
