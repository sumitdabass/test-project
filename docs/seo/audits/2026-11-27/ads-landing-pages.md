# ipu.co.in: Google Ads landing-page plan for the 2027 season

Date: 2026-11-27. Read-only work: nothing was edited, committed, pushed, deployed or changed in GTM/GA4/Ads. No form was submitted. Search Network only throughout.

Conversion goal: phone call to 9899991342 first, enquiry form second.
Season: MBA + PGDM from January 2027; B.Tech, BBA, B.Com, BJMC, BA Economics, BA LLB, BBA LLB from end of February 2027.

How to read this: **[M]** = measured today, **[A]** = taken from the 2026-10-14 audit and not re-measured, **[I]** = my inference or recommendation.

---

## 1. What changed since the 2026-10-14 audit

### 1.1 Three states of the site (this matters for every score below)

| State | What it contains | Evidence |
|---|---|---|
| **Live** (ipu.co.in) | Stage-1 foundation only: shared CSS, "Call Now" wording, "Experts online" badge. Page bodies are still the pre-conversion versions. | [M] Live MBA page has 0 `class="ipu-body"` wrappers, local has 4. Live `top-mba-colleges-ipu.php`, `bcom-admission-ipu.php`, `ba-economics-admission-ipu.php` still render the legacy thin banner with 2 H1s. |
| **Pushed, not deployed** (origin/claude/2026-04-30-ipu-session) | 31 legacy-body pages on the unified body grid, including MBA, B.Tech 2026, BBA guide, Law, BJMC guide and the management-quota pages. | [M] Those files are identical between origin and local HEAD; their last commits are dated 2026-10-14. |
| **Local only** (11 unpushed commits) | 46 more pages converted (21 banner pages + 25 double-H1 pages), CTA wording, BPIT/BVP image removal, four deploy scripts. | [M] `git log origin/..HEAD` = 11 commits, 66 files. |

No commit since 2026-10-14 touches `assets/js/app.js`, `sendemail.php`, `thank-you.php`, `include/base-head.php` or `index.php` [M]. The only commits after the audit date are automated news posts (to 2026-10-31) [M].

**Consequence [M]:** the audit's form-position numbers were measured on the local copy. On the live site today the enquiry form on the "good" pages is far lower than the audit table says. Example: `/mba-admission-ip-university.php` form top is 9,797 px down on live at 375 px, against 1,584 px on the local branch (audit recorded 1,471 px).

### 1.2 Audit findings: still open or fixed

All rows verified today against the current code, the live site and the public GTM container (still **version 22**, tag/trigger set unchanged).

| # | Audit finding | Status | Evidence today |
|---|---|---|---|
| 1 | Form conversion fires on any `/thank-you.php` view | **OPEN** | [M] Container rule: `gtm.dom` + path contains `/thank-you.php` fires Ads label `IVcxCLiB87IbEK-6-c0o`. No trigger for `form_submission` exists. |
| 2 | Every tel: tap is a call conversion, no duration filter | **OPEN** | [M] Custom event `phone_click` fires Ads label `rtNZCIPY8rIbEK-6-c0o`. The three call-conversion (`awcc`) tags are still paused. |
| 3 | Duplicate GA4 event `phone_clicks` (link URL contains "tel") | **OPEN** | [M] Tag still active alongside `phone_click`. |
| 4 | `cta_call` / `cta_enquire` have no GTM trigger | **OPEN** | [M] No predicate for either event in the container. The site still pushes them (`base-nav.php` lines 170-173). |
| 5 | `app.js` truncates +91 / 91-prefixed phones | **OPEN** | [M] Live `app.js` is byte-identical to local; line 238 is still `replace(/[^0-9]/g,'').slice(0,10)`. |
| 6 | `sendemail.php` silently drops when client clock is ahead | **OPEN** | [M] Lines 26-31 unchanged: client `form_loaded_at` preferred, `time() - form_loaded < 3` redirects to the thank-you page. |
| 7 | Validation errors redirect to `/?error=...`, which nothing reads | **OPEN** | [M] Lines 64 and 68 unchanged; no file reads `$_GET['error']`; live `/?error=phone` returns the plain homepage. |
| 8 | 24 legacy thin-banner pages score poorly | **OPEN on live; fixed in the undeployed branch** | [M] Live B.Com and BA Economics pages: thin banner, 2 H1s, no call button in the first screen, form at 6,069 px and 5,645 px. Local branch: one H1, hero call button, form at 1,849 px and 1,699 px. |
| 9 | Mobile header overlaps the H1 on unified pages | **OPEN, and wider than reported** | [M] Live: H1 top 48 px under a 56 px fixed header on 14 of the 19 final-URL candidates. Local branch: still 48/56 on the pages without a breadcrumb (MBA, PGDM/MABS, Law, BA LLB guide, BBA LLB guide, all four course management-quota pages, economics). Not fixed by deploying the branch. |
| 10 | "Not affiliated with GGSIPU" only in the footer | **OPEN** | [M] First disclosure text sits 5,367-11,346 px down on the candidates (helpline page: 2,620 px, in an FAQ). `page-hero.php` and `trust-bar.php` contain no disclosure. |
| 11 | Stale homepage copy "Admission 2026 open, limited seats" | **OPEN** | [M] Live homepage, 348 px down: "IPU Admission 2026 open — Limited seats, apply early!" |
| 12 | Thank-you page promises "within 2 hours" / "Seat Secured" | **OPEN** | [M] Live thank-you HTML still contains "within 2 hours", "within minutes" and "Seat Secured"; the document still has two `<html>` tags. |
| 13 | Enhanced conversions off; phone hashed without +91 | **OPEN** | [M] `vtp_enableEnhancedConversionsCheckbox:false` on both Ads tags; user-data tag paused. |
| 14 | No gclid stored with the lead | **OPEN** | [M] No `gclid` / `_gcl` reference in `sendemail.php`, form components or `app.js`. |
| 15 | 66% of tel: links lack `data-cta-src` | **OPEN** | [M] On the 19 candidates, 2-6 of the 4-8 tel: links per page have no `data-cta-src`. |
| 16 | CTA label "Call a counsellor" | **FIXED on live** | [M] Live sticky bar reads "Call Now"; no "counsellor" string in the live MBA page. |

One useful confirmation [M]: the live thank-you page already emits `{'event':'form_submission'}` when the URL carries `?src=submit` and does not emit it without. So finding 1 can be fixed in GTM alone, with no site deploy.

Not verifiable from here: anything inside the GTM workspace (unpublished drafts), GA4 key-event settings, and Google Ads conversion-action settings.

---

## 2. Final URL per focus intent: today's best page, score, gaps

Measurement [M]: Playwright driving Chrome at 375 x 812, DPR 2, touch; third-party hosts blocked so no analytics hits were sent; one load per page. "Score /4" is the audit rubric without the speed component (speed was not re-measured): phone CTA + form access + message/hero + trust, each 0-1. "Branch /4" is the same measurement on the local branch served with `php -S`.

| Intent | Best existing final URL | Live /4 | Branch /4 | Live form top | Branch form top | What it lacks |
|---|---|---|---|---|---|---|
| MBA admission | `/mba-admission-ip-university.php` | 2.75 | 3.50 | 9,797 px | 1,584 px | H1 clipped by header; no disclosure near top; title/H1 say 2026; hero has no reason-to-call line. Page is a programme guide (code 101, CAT/CMAT), not a call-first page. |
| MBA management quota | `/mba-management-quota-ipu.php` | 2.75 | 3.50 | 6,298 px | 1,282 px | H1 clipped; no disclosure near top. |
| PGDM | `/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php` (only PGDM page with a hero call button) | 2.75 | 2.75 | 4,033 px | 4,033 px | **No generic PGDM page exists.** This is a single-college article. Not improved by the branch. Enquiry form has no "PGDM" course option. H1 clipped. |
| PGDM (alternative) | `/mabs-admission.php` | 1.75 | 3.25 | 4,221 px | 1,820 px | Single college; live version has no hero call button. Title says "IPU PGDM Business School" (see caution below). |
| B.Tech admission | `/IPU-B-Tech-admission-2026.php` | 2.75 | 3.25 | 6,949 px | 1,723 px | H1 clipped on live; year in URL and title is 2026; long guide. |
| B.Tech management quota | `/btech-management-quota-ipu.php` | 2.75 | 3.50 | 3,753 px | 1,257 px | H1 clipped; no disclosure near top. |
| BBA admission | `/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php` (`/ipu-bba-admission.php` redirects here) | 2.75 | 3.75 | 5,194 px | 1,477 px | Title is "Top 10 BBA Colleges" while H1 is "BBA Admission": weak message match for "bba admission" ads. H1 clipped on live. |
| BBA management quota | `/bba-management-quota-ipu.php` | 3.00 | 3.50 | 3,460 px | 1,282 px | H1 clipped; no disclosure near top. |
| B.Com admission | `/bcom-admission-ipu.php` | 1.50 | 3.25 | 6,069 px | 1,849 px | Live: thin banner, 2 H1s, sticky bar is the only call target in the first screen. Unusable for ads until the branch is deployed. |
| BJMC admission | `/guide-to-bjmc-colleges-under-ip-university.php` | 2.75 | 3.75 | 6,082 px | 1,546 px | Title is "Top BJMC Colleges" (list intent); H1 clipped on live. |
| BA Economics admission | `/economics-admission-ip-university.php` today; `/ba-economics-admission-ipu.php` after the branch deploy | 2.75 / 1.50 | 3.50 / 3.75 | 4,268 / 5,645 px | 1,488 / 1,699 px | Two pages compete for the same intent. The live `ba-economics` page is legacy (2 H1s, no hero call button). |
| BA LLB admission | `/ultimate-guide-to-ballb-admission-in-ip-university.php` | 2.75 | 3.50 | 4,942 px | 1,591 px | H1 clipped; no disclosure near top. (`/IPU-Law-Admission.php` is the broader law hub: 2.75 live, 3.50 branch.) |
| BA LLB management quota | `/ballb-management-quota-ipu.php` | 2.75 | 3.50 | 4,983 px | 1,628 px | H1 clipped. |
| BBA LLB admission | `/comprehensive-guide-to-bballb-admission-in-ip-university.php` | 2.75 | 2.75 | 6,978 px | 6,437 px | **Not fixed by the branch**: form stays about 6,400 px down. H1 is a 100+ character sentence, clipped by the header. No BBA LLB management-quota page exists. |
| Management quota (generic / direct admission) | `/IP-University-management-quota-admission-eligibility-criteria.php` | 2.75 | 3.25 | 6,933 px | 1,788 px | H1 clipped on live; form far down on live. |
| Helpline / contact | `/ipu-helpline-contact-number.php` | 1.75 | 1.75 | 3,793 px | 3,793 px | **Not touched by the branch.** No tap-sized call button in the first screen on a page whose whole purpose is the phone number; no trust bar; "not the official helpline" appears only at 2,620 px. Highest honesty exposure of any intent. |
| Brand / generic | `/` | 2.75 | 2.75 | 553 px | 553 px | No tap-sized call button in the first screen; stale "2026 open, limited seats" line; 14 px inputs (iOS zoom). On the 5 January hold list. |

Shared gaps on every existing page [M]:
- The first screen at 375 px is H1 + chips + call button + the university-facts trust bar. Nothing in the first two screens says who is answering the phone or that the site is independent.
- No page stores the gclid; no page shows a visible error if the phone number is rejected.
- Titles and H1s say 2026. The ads will run for 2027-28 admission.

Organic demand in the top-1,000 GSC queries [A, recomputed today from the 2026-09-30 export]: B.Tech 76,856 impressions; helpline/contact 50,869; BBA 23,417; law 8,523; MBA 6,279; B.Com 5,147; BJMC 1,446; BBA LLB 266; **PGDM 0; BA Economics 0**. This is organic, not paid, but it says PGDM and BA Economics have no proven demand on this site yet, so their paid traffic will be entirely new and should start with small budgets.

**Caution on PGDM [I, verify before writing copy]:** PGDM is an AICTE-approved diploma awarded by the institute, not a GGSIPU degree, and admission is not through IPU counselling. A PGDM lander and its ads must not imply "IPU PGDM". The existing title "MABS Admission 2026 | IPU PGDM Business School" already blurs this. This matters for Google's misrepresentation policy as well as for honesty.

---

## 3. Recommendation: hybrid, with dedicated paid landers for the call-first intents

### 3.1 The decision

**Build one reusable paid-lander template and use it for every focus intent; keep the organic pages as the fallback final URLs.** [I]

Reasoning, by the four criteria asked for:

| Criterion | Organic pages as final URLs | Dedicated `/lp/` landers |
|---|---|---|
| Landing-page experience / Quality Score | Strong topical relevance (long guides), but the action is slow: on live the form is 3,500-9,800 px down and the H1 is clipped. After the branch deploy this improves to about 1,250-1,850 px, still a guide first and a call page second. | First screen can be built around the call. Risk: a thin lander reads as a bridge page. Mitigated by putting real content on it (eligibility, fee range, college list, process, FAQ), which already exists on the organic pages. |
| Message match per ad group | Limited by SEO-safety: titles, H1s and meta on ranking pages cannot be changed for an ad. "Top 10 BBA Colleges" title answering a "bba admission" ad cannot be fixed. 2026 wording cannot be changed freely either. | H1, year (2027) and offer can match the ad group exactly, with no ranking risk. This is the main advantage. |
| SEO cannibalisation | None. | None if handled as in 3.3 (noindex, out of the sitemap, no internal links). |
| Maintenance cost (solo operator) | Zero new pages, but every ads-driven change needs an SEO-risk review. | One template + one data array. A new lander is about 30 lines of data. Fees and dates must be kept in step with the organic pages; reduce that by pulling facts from the same data includes where they exist and keeping lander copy year-light. |

Two facts tip it [M]:
1. For three focus intents the existing page cannot be made good by the pending deploy: **PGDM** (no generic page), **BBA LLB** (form stays 6,437 px down) and **helpline** (1.75/4, untouched by the branch).
2. The rule "one enquiry form per page" binds organic pages, and the owner rule explicitly exempts dedicated paid landers. A hero form plus a footer form is only possible on a lander.

What I am **not** recommending: a lander per keyword, or replacing the organic pages. Ten landers from one template is the ceiling.

Uncertainty: I have no access to the account's Quality Score, landing-page-experience ratings or conversion rates by final URL, so the expected lift is not quantified. Treat the first four weeks as a test (see 3.5).

### 3.2 Lander template outline

File layout [I]: `website_download/lp/<slug>.php`, each a small file that sets a data array and includes `include/templates/paid-lander.php`. Reuse `base-head.php` (GTM loader, `phone_click` listener) and the existing sticky bar so tracking is identical to the rest of the site.

**First screen at 375 x 812 (target: everything below fits above the sticky bar)**

| Order | Element | Notes |
|---|---|---|
| 1 | Slim header, not fixed (or body padding equal to its height) | Logo text only, no menu drawer. Avoids the 48/56 px overlap bug by design. |
| 2 | H1, 2 lines max, about 40 characters | Matches the ad group, e.g. "MBA Admission in IP University 2027". No "guaranteed", "official", "limited seats". |
| 3 | One support line | What the caller gets: "Talk to an admission expert about eligibility, colleges and fees. Free first call." |
| 4 | Primary call button, full width, at least 52 px tall | Label "Call Now: 9899991342" (number visible). `href="tel:+919899991342"`, `data-cta-src="lp-hero"`. Never the word "counsellor". |
| 5 | Hours line under the button | "Mon-Sat, 9 AM-7 PM". Outside hours swap the primary action to "Request a Callback" (scrolls to the form) and show "Lines open 9 AM". |
| 6 | Disclosure line, plain text, visible without scrolling | "Independent admission guidance by Davya's Consultancy. Not affiliated with GGSIPU. Official site: ipu.ac.in". Use the real business name the owner wants shown. |
| 7 | Hero form, starting inside or just below the first screen | See fields below. On mobile the call button comes first, the form second, matching the conversion priority. |
| Fixed | Existing sticky bar (Call Now + Enquire) | Already present under 768 px; `data-cta-src="sticky"`. |

**Below the first screen**

1. Three or four fact tiles specific to the course (eligibility, entrance route, fee range, number of colleges), each with a source line. Facts only where the site already has a sourced figure.
2. "How we help" in three steps (call, shortlist, application/counselling support), with an explicit "we guide; we do not guarantee seats" line.
3. College table for the course (top 6-8 rows, fee and location), reusing the data behind the organic page.
4. Mid-page call strip (`data-cta-src="lp-mid"`).
5. The canonical trust strip, `include/components/trust-bar.php` verbatim per the owner rule, but placed here with a small caption "About GGSIPU (university facts)" so university figures are not read as the consultancy's own record. The caption is a new element: confirm with the owner before adding.
6. FAQ, 4-6 questions, including "Is this the official GGSIPU office?" answered "No".
7. Footer form (second form, allowed on paid landers) + call button (`data-cta-src="lp-footer"`).
8. Minimal footer: business name, address, hours, privacy link, the standard disclosure, a link to the full organic guide.

**Form fields** (same contract as `sendemail.php`, so no handler change is needed for the basic version)

- Name (required), phone (required, `type=tel`, accepts +91/0 prefixes once the `app.js` fix is in), course (hidden and preset on the lander; visible select only on the generic and helpline landers), email omitted or optional.
- Hidden: `page_url` (already captures `/lp/<slug>.php` plus the query string, so gclid and UTMs arrive in the lead email as soon as the lander is the page of submission), `form_loaded_at`, honeypot, and new `gclid` / `utm_*` fields once code task C6 is done.
- All inputs 16 px or larger, at least 48 px tall. Submit label "Request a Callback".
- Visible inline error for an invalid phone. Do not rely on the `/?error=` redirect.
- Add a "PGDM" option to the course select (missing today).

### 3.3 SEO handling of the landers

- `<meta name="robots" content="noindex, follow">` on every `/lp/` page.
- **Self-referencing canonical (or none). Do not combine noindex with a canonical pointing at the organic page**: the two signals conflict, and Google may ignore one of them. noindex alone prevents cannibalisation. [I, based on Google's published guidance]
- Do **not** add `Disallow: /lp/` to `robots.txt`. AdsBot must fetch the page for Quality Score, and Googlebot must fetch it to see the noindex.
- Keep `/lp/` out of `sitemap.xml`; no internal links from organic pages to landers; landers may link out to the organic guide.
- No `Article` / `FAQPage` JSON-LD on landers.
- Final URLs on the apex `https://ipu.co.in/lp/...`, never `www`.
- `/lp/` returns 404 on live today [M], so there is no legacy URL to collide with.

### 3.4 Ad group to lander map

| Campaign / ad group | Final URL (lander) | Fallback organic URL | Launch |
|---|---|---|---|
| MBA admission (ipu mba admission, mba in ip university, cat/cmat ipu) | `/lp/mba-admission.php` | `/mba-admission-ip-university.php` | January |
| MBA management quota / direct admission | `/lp/management-quota.php?course=mba` (same template, H1 and course preset by a whitelisted parameter) or its own file | `/mba-management-quota-ipu.php` | January |
| PGDM admission Delhi | `/lp/pgdm-admission.php` | `/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php` | January |
| B.Tech admission (JEE Main + CUET) | `/lp/btech-admission.php` | `/IPU-B-Tech-admission-2026.php` | End of February |
| B.Tech management quota | `/lp/management-quota.php?course=btech` | `/btech-management-quota-ipu.php` | End of February |
| BBA admission | `/lp/bba-admission.php` | `/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php` | End of February |
| BBA management quota | `/lp/management-quota.php?course=bba` | `/bba-management-quota-ipu.php` | End of February |
| B.Com (Hons) admission | `/lp/bcom-admission.php` | `/bcom-admission-ipu.php` (only after the branch deploy) | End of February |
| BJMC admission | `/lp/bjmc-admission.php` | `/guide-to-bjmc-colleges-under-ip-university.php` | End of February |
| BA Economics admission | `/lp/ba-economics-admission.php` | `/economics-admission-ip-university.php` | End of February |
| BA LLB admission | `/lp/law-admission.php?course=ballb` | `/ultimate-guide-to-ballb-admission-in-ip-university.php` | End of February |
| BBA LLB admission | `/lp/law-admission.php?course=bballb` | `/comprehensive-guide-to-bballb-admission-in-ip-university.php` | End of February |
| Law management quota | `/lp/management-quota.php?course=law` | `/ballb-management-quota-ipu.php` | End of February |
| Management quota generic / "direct admission ipu" | `/lp/management-quota.php` | `/IP-University-management-quota-admission-eligibility-criteria.php` | January (MBA terms), full set end of February |
| Helpline / contact number | `/lp/helpline.php` | `/ipu-helpline-contact-number.php` | End of February, capped budget |
| Own brand (exact) | `/` | n/a | After the 5 January hold |

That is 10 lander files (mba, pgdm, btech, bba, bcom, bjmc, ba-economics, law, management-quota, helpline) from one template. If the owner prefers no query-parameter variants, split law and management-quota into separate files; the template cost is the same.

Helpline lander needs extra care [I]: H1 such as "IPU Admission Helpline (Independent)", the disclosure above the call button, and the official university contact route shown plainly. People searching "ggsipu helpline number" often want the university; a lander that hides that will produce short calls and policy risk.

### 3.5 How to test the choice

Per ad group, run the lander and the organic fallback as two ads (or an ad-variation experiment) for the first 3-4 weeks, Search only, and compare calls of 30 s or more and valid form submits per click. This needs the tracking fixes in section 4 first; with today's tracking the comparison would be meaningless.

---

## 4. Tracking must-fixes before ads go live (in order)

### 4.1 GTM / Ads UI tasks (owner; no site deploy)

| Order | Task | Why first |
|---|---|---|
| G1 | New Custom Event trigger `form_submission`. Move the Ads form conversion (label `IVcxCLiB87IbEK-6-c0o`) onto it and remove the "`/thank-you.php` path + DOM Ready" trigger. Preview: a direct visit to `/thank-you.php` must fire nothing. | Stops reloads, dedup and honeypot redirects counting as leads. The site already pushes the event on live [M]. |
| G2 | In Google Ads set the form action to count **One**; confirm no second action imports the same event from GA4. | Same lead must not count twice. |
| G3 | Pause the GA4 `phone_clicks` (plural) tag. | Removes the duplicate per tap. |
| G4 | Add Custom Event triggers `cta_call` and `cta_enquire`, a Data Layer Variable `cta_src`, and GA4 event tags carrying it. Register `cta_src` as a GA4 custom dimension. | Needed to compare lander hero vs sticky vs footer, and lander vs organic. |
| G5 | Decide the call conversion: either re-enable website call conversions (the paused `awcc` tags, Google forwarding number) with a 30 s minimum, or use call assets with call reporting. Then make the tel-tap action Secondary. **Check first that forwarding numbers are offered for this account in India; I could not verify this.** If not available, keep tel-tap as the call signal but count One per click and reconcile weekly against the handset call log. | The goal is calls; a tap is not a call. |
| G6 | Enhanced conversions: enable "include user-provided data" on the form tag with a User-Provided Data variable. **Only after code task C6.** | Needs E.164 phone before hashing. |
| G7 | Account settings: auto-tagging on; final-URL suffix with UTMs; Search Partners and Display expansion off; location = presence, India. | Hygiene before spend. |
| G8 | Publish with a version note; keep v22 for rollback. | |

### 4.2 Code tasks (branch, test locally, owner-gated deploy)

| Order | Task | Files |
|---|---|---|
| C1 | Phone normalisation: strip spaces/dashes, drop a leading `+91`, `91` or `0` when 10 digits remain, then validate. Raise `maxlength` so a pasted +91 number is not cut before normalisation. Mirror the same normalisation server-side. | `assets/js/app.js`, form components, `sendemail.php` |
| C2 | Time gate: ignore a client `form_loaded_at` that is in the future or implausible and fall back to the server-stamped session value. Log any silent drop to `leads-fallback.jsonl`. | `sendemail.php` |
| C3 | Validation errors: redirect back to the submitting page with a visible message (and block the submit client-side with an inline error) instead of `/?error=...`. | `sendemail.php`, `sidebar-enquiry.php`, `index.php`, `app.js` |
| C4 | Thank-you page: one-time session guard before pushing `form_submission`; remove "within 2 hours", "within minutes", "Seat Secured"; fix the double `<html>`. | `sendemail.php`, `thank-you.php` |
| C5 | Deploy the pending branch (stages 2-4, owner runs the scripts after `git pull`) so the fallback organic URLs have the hero call button and the form near the top. | existing `docs/ops/deploy-stage*.sh` |
| C6 | Hidden `gclid` (from the `_gcl_aw` cookie) and UTM fields into the email and Sheet row; E.164 phone (`+91...`) before hashing on the thank-you page. Check the Apps Script accepts the extra fields. | form components, `sendemail.php`, `thank-you.php` |
| C7 | Header overlap: mobile top padding on `.ipu-page-hero` (or body padding for the fixed header) so the H1 clears 56 px. CSS only. | `include/base-head.php` |
| C8 | Disclosure line in the shared hero, within the first screen. Class-A change (no title/meta/H1), but it appears on ranking pages, so owner sign-off. | `include/components/page-hero.php` |
| C9 | Build the lander template + data files (section 3.2), with `data-cta-src` on every tel: link and "PGDM" in the course select. | `lp/*.php`, `include/templates/paid-lander.php` |
| C10 | Fallback `data-cta-src` for untagged tel: links in the delegated listener. | `include/base-nav.php` |
| C11 | Homepage stale line and 14 px inputs, after the 5 January hold. | `index.php` |

Order across both lists [I]: G1-G3 this week (independent of code) -> C1-C4 (lead loss) -> G4 -> C5 -> C7-C9 -> C6 then G6 -> G5 -> C10-C11.

---

## 5. Timeline

Today is 27 November 2026. The existing hold on homepage / USAR / ADGIPS (deploy 1 December, rechecks to 5 January) is respected.

### Ready by early January (MBA + PGDM launch)

| By | Item |
|---|---|
| 4 Dec | G1, G2, G3 in GTM/Ads. Owner runs the audit's physical tests (direct thank-you visit, one valid submit). |
| 11 Dec | C1-C4 coded, tested locally (five phone formats, clock ahead by 10 minutes, invalid phone, duplicate submit), deployed with the full pre-deploy check. |
| 18 Dec | C5: pending branch pushed and deployed in stages. C7 header overlap. G4 placement events. |
| 24 Dec | C9: lander template + `/lp/mba-admission.php`, `/lp/pgdm-admission.php`, `/lp/management-quota.php` (MBA variant). PGDM copy fact-checked (awarding body, approval, admission route). Localhost walk of every CTA. |
| 31 Dec | C6 + G6 (gclid capture, enhanced conversions). G5 decision on call measurement. Campaigns built paused in Ads Editor: MBA admission, MBA management quota, PGDM. RSAs year-free or "2027", disclosure pinned in a description. |
| 5-9 Jan | End-to-end test with real clicks on a small budget: one call, one form per lander; reconcile GTM Preview, GA4, Ads and the lead email/Sheet. Then switch MBA + PGDM on. |

Minimum acceptable for a January start if time runs short [I]: G1-G3, C1-C4 and the two landers. Everything else can follow, but not these.

### Ready by mid-February (B.Tech, BBA, B.Com, BJMC, BA Economics, BA LLB, BBA LLB)

| By | Item |
|---|---|
| 16 Jan | Review 2 weeks of MBA/PGDM data: lander vs organic fallback, `cta_src` split, call durations. Adjust the template once, before cloning it. |
| 30 Jan | Landers: btech, bba, bcom, bjmc, ba-economics, law (BA LLB + BBA LLB variants), remaining management-quota variants. C10. C11 after the homepage hold ends. |
| 6 Feb | Helpline lander with the stricter disclosure layout. Year decision (2027 wording) for organic titles/H1s is a separate owner-approved SEO task; ads point at landers, so it does not block launch. |
| 13 Feb | All campaigns built paused; shared negative lists attached (the audit's section 6 additions are still not in `docs/ads/2026-10-negatives.csv`, which has the same 8 rows [M]); call-asset schedule Mon-Sat 9-7. |
| 16-20 Feb | Test clicks on each lander; fix; freeze. |
| Last week of Feb | Launch in the order: management quota, B.Tech, BBA, law, then B.Com / BJMC / BA Economics on small budgets (no proven demand in GSC), helpline last and capped. |

---

## 6. Limits of this work

- Speed was not re-measured; scores are /4 without the speed component. One page load per page, lab conditions, third parties blocked.
- An early measurement of `/economics-admission-ip-university.php` was taken during a network drop and discarded; the figures above are from the repeat run.
- Local-branch scores come from `php -S` on the working tree, not from a deployed copy.
- No access to GTM workspace, GA4 or Google Ads. Container facts are from the public `gtm.js` (version 22) fetched today.
- Availability of Google forwarding numbers for website call conversions in India: not verified.
- The PGDM status note (AICTE diploma, not a GGSIPU programme) is from general knowledge, not from a source in the repo. Verify before writing copy.
- Expected Quality Score or conversion-rate lift from landers is not quantified; section 3.5 describes how to measure it.

Working files (session scratchpad, may be cleared): measurement script `/private/tmp/claude-502/-Users-Sumit/e230e792-2d4f-4315-be94-e84a64433ce4/scratchpad/research/tools/measure.js`; raw results `/private/tmp/claude-502/-Users-Sumit/e230e792-2d4f-4315-be94-e84a64433ce4/scratchpad/research/live3.json` and `/private/tmp/claude-502/-Users-Sumit/e230e792-2d4f-4315-be94-e84a64433ce4/scratchpad/research/local.json`; first-screen screenshots in `/private/tmp/claude-502/-Users-Sumit/e230e792-2d4f-4315-be94-e84a64433ce4/scratchpad/research/shots/` (live) and `/private/tmp/claude-502/-Users-Sumit/e230e792-2d4f-4315-be94-e84a64433ce4/scratchpad/research/shots-local/` (branch).
