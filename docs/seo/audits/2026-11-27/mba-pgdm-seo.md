# MBA + PGDM SEO opportunity for ipu.co.in (prepared 2026-11-27, read-only analysis)

Sources: GSC export to 2026-09-30 (16 months, web search), `docs/seo/audits/2026-10-14/` (crawl of live site), files in `website_download/` as of today, and live curl checks of 4 MBA pages today. Labels: **[M]** = measured, **[I]** = inference.

## 0. Headline findings

1. **[M] MBA is a small slice of the site today.** The five core MBA pages (top-mba, mba-admission, usms, mba-cutoff, mba-management-quota) total 1,472 clicks / 84,950 impressions in 16 months, against 68,062 clicks / 5.80M impressions site-wide: about 2.2% of clicks, 1.5% of impressions.
2. **[M] The top-1000 query export hides about 90% of MBA demand.** Only 18 queries containing "mba" make the top 1000 (191 clicks, 6,279 impressions). The MBA pages have 84,950 impressions, so the rest is long tail not in the export. There are **zero** queries containing "pgdm", "cat", "cmat" or "mba cutoff" in the top 1000, even though the MBA cutoff page has 8,351 impressions. Cluster sizes below are floors, not totals.
3. **[M] PGDM has almost no organic footprint.** Two pages: the legacy MABS PGDM page (16 clicks, 3,247 impressions, pos 9.56) and `mabs-admission.php` (2 clicks, 607 impressions, pos 11.78). No PGDM hub, no "PGDM colleges in Delhi" page, "pgdm" appears in only 10 non-news files.
4. **[M] Already-ranking MBA pages sit at positions 4.7 to 6.4**, i.e. bottom of page one. Nothing MBA-related is top 3 except small college-fee and "top colleges" terms.
5. **[M] Disk is ahead of live.** Live `mba-admission-ip-university.php` and `top-mba-colleges-ipu.php` contain 0 links to `mba-management-quota-ipu.php`; the disk versions do. The quota-page rewrite itself is live (59 KB, new sections present). `ipu-mba-cutoff-2025.php` has 0 inbound links both on disk and live.

## 1. Query clusters (Queries.csv, top 1000 only)

| Cluster | Queries (in top 1000) | Clicks | Impressions | CTR | Impr-weighted pos |
|---|---|---|---|---|---|
| MAIMS brand (mostly BBA intent) | 8 | 69 | 28041 | 0.25% | 7.9 |
| USMS (brand, mixed UG+MBA) | 7 | 48 | 6221 | 0.77% | 7.6 |
| Mgmt quota / direct admission (generic, cross-course) | 11 | 84 | 4860 | 1.73% | 6.9 |
| Fees: IPU MBA generic | 4 | 38 | 2179 | 1.74% | 5.7 |
| Fees: college MBA | 5 | 54 | 1901 | 2.84% | 4.3 |
| Admission process / counselling | 5 | 45 | 1642 | 2.74% | 6.2 |
| Colleges list / ranking | 4 | 54 | 543 | 9.94% | 4.1 |


**MAIMS brand (mostly BBA intent)**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| maims | 28 | 19130 | 0.15% | 7.94 |
| maims college | 9 | 1909 | 0.47% | 7.16 |
| maims ipu | 5 | 1727 | 0.29% | 8.47 |
| maims rohini | 4 | 1492 | 0.27% | 8.6 |
| maharaja agrasen institute of management studies | 6 | 1478 | 0.41% | 8.47 |
| maharaja agrasen institute of management studies packages | 4 | 1234 | 0.32% | 7.91 |
| maharaja agrasen institute of management studies fee structure | 9 | 687 | 1.31% | 6.73 |
| maharaja agrasen institute of management studies nearest metro | 4 | 384 | 1.04% | 2.12 |

**USMS (brand, mixed UG+MBA)**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| usms ipu | 14 | 3488 | 0.4% | 7.97 |
| usms | 5 | 1403 | 0.36% | 6.67 |
| usms delhi | 6 | 549 | 1.09% | 8.84 |
| university school of management studies | 6 | 488 | 1.23% | 6.68 |
| university school of management studies admissions | 5 | 121 | 4.13% | 4.72 |
| usms mba | 5 | 113 | 4.42% | 6.97 |
| usms placement report | 7 | 59 | 11.86% | 7.61 |

**Mgmt quota / direct admission (generic, cross-course)**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| ipu management quota 2026 | 21 | 805 | 2.61% | 6.55 |
| vips management quota | 4 | 781 | 0.51% | 6.13 |
| management quota in ipu | 8 | 594 | 1.35% | 6.11 |
| ipu management quota | 6 | 572 | 1.05% | 13.06 |
| vips management quota fees | 4 | 569 | 0.7% | 7.52 |
| ggsipu management quota 2026 | 8 | 433 | 1.85% | 5.94 |
| ipu direct admission 2026 | 12 | 403 | 2.98% | 5.43 |
| ggsipu management quota | 4 | 253 | 1.58% | 6.28 |
| management quota | 7 | 233 | 3% | 3.37 |
| direct admission | 4 | 131 | 3.05% | 4.11 |
| ip management quota | 6 | 86 | 6.98% | 7.44 |

**Fees: IPU MBA generic**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| ipu mba fees | 16 | 902 | 1.77% | 5.19 |
| ggsipu mba fees | 7 | 712 | 0.98% | 6.16 |
| ip university mba fees | 11 | 470 | 2.34% | 6.13 |
| ipu university mba fees | 4 | 95 | 4.21% | 5.59 |

**Fees: college MBA**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| usms mba fees | 16 | 624 | 2.56% | 4.05 |
| vips mba fees | 5 | 414 | 1.21% | 5.38 |
| maims mba fees | 19 | 328 | 5.79% | 2.76 |
| usms ipu mba fees | 7 | 285 | 2.46% | 4.02 |
| maharaja agrasen institute of management studies mba fees | 7 | 250 | 2.8% | 5.36 |

**Admission process / counselling**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| ipu mba counselling 2026 | 26 | 620 | 4.19% | 4.1 |
| ipu mba | 5 | 544 | 0.92% | 8.68 |
| ipu mba admission 2026 | 5 | 258 | 1.94% | 5.78 |
| ggsipu mba admission | 4 | 121 | 3.31% | 8.54 |
| ipu pg counselling 2026 | 5 | 99 | 5.05% | 3.39 |

**Colleges list / ranking**

| Query | Clicks | Impr | CTR | Pos |
|---|---|---|---|---|
| ipu mba colleges | 19 | 244 | 7.79% | 4.67 |
| top 10 mba colleges of ip university | 18 | 173 | 10.4% | 3.73 |
| ipu mba colleges rank wise | 9 | 78 | 11.54% | 4.15 |
| top ipu colleges for mba | 8 | 48 | 16.67% | 3.0 |
Notes on the clusters:
- **[M]** No query for: PGDM, CAT/CMAT, MBA cutoff, MBA management quota, MBA placements, JIMS/GIBS/RDIAS/Tecnia MBA. The export is sorted by clicks and its last row has 4 clicks, so any query with 3 or fewer clicks is absent however many impressions it has. Absence therefore means "earned under 4 clicks", not "no demand": low-CTR, high-impression MBA terms are exactly what is hidden.
- **[M]** "vips mba fees" has 414 impressions at pos 5.38 with no page that answers it. **[I]** Verify whether VIPS currently offers MBA before writing anything.
- **[I]** The MAIMS and generic management-quota clusters are mostly BBA/B.Tech intent; they are listed because they are the internal-link sources with the most traffic that can feed MBA pages.

## 2. Page map (Pages.csv + disk + 2026-10-14 crawl)

| Page | Clicks | Impr | CTR | Pos | Words (crawl) | Inlinks (crawl / disk files today) | In sitemap | Schema | Issues |
|---|---|---|---|---|---|---|---|---|---|
| top-mba-colleges-ipu.php | 821 | 38,388 | 2.14% | 5.51 | 2,141 | 5 / 5 | yes | Article, ItemList, FAQ 8/8, Breadcrumb | 2 H1s (live today); Ads audit landing score 2.5/5: no call button in first screen, form 8,160 px down on mobile; not in llms.txt; year 2026 in title |
| mba-admission-ip-university.php | 294 | 19,692 | 1.49% | 5.39 | 1,689 | sitewide (footer, sidebar) | yes | FAQPage, Breadcrumb | FAQ schema 0/6 visible (crawl); "Important Dates 2026-27" table still says "Registration Starts April 2026 ... tentative"; no link to the cutoff page; 0 mentions of PGDM |
| usms-admission.php | 230 | 17,918 | 1.28% | 6.43 | 1,007 | 4 / 5 | yes | Article, CollegeOrUniversity, Course, FAQ 5/5 | 2 H1s; few inlinks for a page with 6.2k+ brand impressions; no placement-report or cutoff section |
| ipu-mba-cutoff-2025.php | 123 | 8,351 | 1.47% | 4.69 | 1,284 | **0 / 0 (orphan)** | yes | Article, FAQ 5/5, **2 BreadcrumbList blocks** | year in URL and title; contains 2025 x20, 2026 x4; no 2026 round data although Round 3 2026 cutoff news went out 2026-09-07 |
| mba-management-quota-ipu.php | 4 | 601 | 0.67% | 30.74 | 1,068 (rewritten since) | 2 crawl / 5 disk / **live pages still lack the new links** | yes | Article, FAQ, no Breadcrumb | title says "USMS, MAIT, MSIT MBA Guide" but body says USMS is outside management quota; MSIT listed as an MBA college (verify); not in llms.txt |
| IP-University-management-quota-admission-eligibility-criteria.php | 473 | 29,487 | 1.6% | 5.14 | 947 | sitewide (nav) | yes | FAQ, Breadcrumb | only 5 "MBA" mentions; generic hub outranks the MBA quota page for every quota query |
| maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php | 16 | 3,247 | 0.49% | 9.56 | 615 crawl / ~454 body | 2 | **no** | **none** | thin, no JSON-LD, no breadcrumb, excluded from template unification, only 4 phone mentions |
| mabs-admission.php | 2 | 607 | 0.33% | 11.78 | 1,115 | 3 | yes | CollegeOrUniversity, FAQ 5/5 | title "IPU PGDM Business School" (PGDM is AICTE, not an IPU degree; llms.txt also calls MABS an "IPU MBA college"); competes with the legacy MABS page |
| jims-admission.php | 215 | 26,962 | 0.8% | 6.38 | 1,225 | 11 | yes | College, FAQ | the only other page with real PGDM text (15 mentions); MBA/PGDM is a side section |
| gibs-admission.php | 66 | 8,291 | 0.8% | 5.72 | 1,387 | 8 | yes | College, FAQ 7/7 | 24 MBA mentions; good internal-link source |
| maims-delhi-fees-courses.php | 606 | 83,642 | 0.72% | 6.16 | 1,608 | 2 | yes | Article, FAQ 8/8 | ranks 2.76 for "maims mba fees"; biggest MBA-adjacent traffic source; links to legacy MABS page |
| ipu-fees-structure.php | 1,500 | 73,209 | 2.05% | 5.9 | 2,494 | 11 | yes | Article, FAQ 10/10 | 13 MBA mentions; no college-wise MBA fee table |
| MBA news posts (6) | 66 | 2,252 | ~2.9% | 6 to 28 | n/a | 0 links to evergreen MBA pages from any news file | yes | NewsArticle | published 11 Jul to 7 Sep 2026; none links to mba-admission, cutoff or quota pages |

GSC gives no query-to-page join in this export, so the mapping of clusters to pages below is **[I]** from titles and positions.

| Cluster | Likely ranking page | Gap |
|---|---|---|
| Admission process / counselling (1,642+ impr, pos 6.2) | mba-admission-ip-university.php | stale dates table; "ipu mba" head term at 8.68 |
| Colleges list / ranking (543+ impr in export, page has 38,388) | top-mba-colleges-ipu.php | strongest MBA asset; weak call CTA |
| Cutoff / exams (0 queries in export; page 8,351 impr, pos 4.69) | ipu-mba-cutoff-2025.php | orphan, 2025-only data, no CAT/CMAT score-to-college content |
| Fees generic (2,179 impr, pos 5.7, CTR 1.74%) | mba-admission or ipu-fees-structure (unclear which) | no dedicated college-wise MBA fee page; possible split between two pages |
| Fees by college (1,901 impr, pos 4.3) | usms-admission, maims-delhi-fees-courses | VIPS MBA fees unanswered |
| MBA management quota (0 queries in export; page 601 impr, pos 30.74) | generic quota hub outranks the MBA page | cannibalised by hub + starved of links |
| USMS brand (6,221 impr, pos 7.6, CTR 0.77%) | usms-admission.php | low CTR, 2 H1s, few inlinks |
| PGDM (0 queries in export) | legacy MABS page / mabs-admission | two pages compete; no hub; no JIMS/other PGDM pages |

### Striking distance (pos 5 to 20, in export)
ipu mba (544, 8.68) · ggsipu mba admission (121, 8.54) · ipu mba fees (902, 5.19) · ggsipu mba fees (712, 6.16) · ip university mba fees (470, 6.13) · ipu mba admission 2026 (258, 5.78) · vips mba fees (414, 5.38) · MAIMS MBA fees long form (250, 5.36) · usms mba (113, 6.97) · usms ipu (3,488, 7.97) · usms (1,403, 6.67) · usms delhi (549, 8.84) · usms placement report (59, 7.61) · ipu management quota (572, 13.06). Page-level: legacy MABS PGDM page 9.56, mabs-admission 11.78, mba-management-quota 30.74 (beyond striking distance).

### Cannibalisation
- **[M]** MABS: two URLs for one college (3,247 impr at 9.56 vs 607 impr at 11.78).
- **[M]** MBA management quota: generic hub 29,487 impr at 5.14 vs MBA page 601 impr at 30.74. **[I]** Google treats the hub as the answer; the MBA page needs links and a distinct angle (college list with seat counts, CAT/CMAT minimums), not just length.
- **[I]** MBA fees: mba-admission (fee in title) and ipu-fees-structure (MBA in title) both target "ipu mba fees"; pos 5 to 6 with CTR under 2% is consistent with a split.
- **[M]** Prefix-typo URLs in Pages.csv (`top-ipu-mba-colleges.php`, `top-mba-top-mba-colleges-ipu.php`, 1 impression each) are noise, not real duplicates.

### Fact conflicts across MBA content (all [M], found on disk)
- llms.txt: MBA "Average placement: 15-20 LPA", "600+ seats"; top-mba page says placements 6-12 LPA; MABS described as "IPU MBA college".
- mba-management-quota title names USMS while the body says USMS has no management quota.
- Keyword plan Task 8 drafted an FAQ at Rs. 1,30,000/yr for IPU MBA while pages now cite Rs. 1,93,600 (USMS) and Rs. 1.10 to 1.30 lakh (affiliated). Check before any FAQ ships.

## 3. Seasonality

**[M] Site-wide daily averages (Chart.csv):**

| Month | Clicks/day | Impr/day |
|---|---|---|
| 2025-06 | 16.5 | 1,635 |
| 2025-07 | 12.0 | 1,738 |
| 2025-08 | 6.4 | 846 |
| 2025-09 | 2.6 | 509 |
| 2025-10 | 2.5 | 589 |
| 2025-11 | 2.1 | 843 |
| 2025-12 | 1.8 | 864 |
| 2026-01 | 2.9 | 1,069 |
| 2026-02 | 9.2 | 1,815 |
| 2026-03 | 13.5 | 2,769 |
| 2026-04 | 35.7 | 3,879 |
| 2026-05 | 178.4 | 11,844 |
| 2026-06 | 547.3 | 36,737 |
| 2026-07 | 858.2 | 68,967 |
| 2026-08 | 401.8 | 31,764 |
| 2026-09 | 112.8 | 8,850 |

- **[M]** The site is dormant September to January, lifts in February (impressions +70% on January, clicks x3), and peaks in July. 2026 is roughly 40x 2025 at peak, so year-on-year shape is distorted by growth.
- **[M]** There is no MBA-only time series in the repo. `seo.db` holds two weekly snapshots (14 to 20 May, 26 May to 1 Jun 2026) with 8 and 14 MBA queries; too thin for a trend.
- **[M]** MBA news posts on the site are dated 11 Jul to 7 Sep 2026 (Round 1 results, spot rounds, Round 3 cutoff), so IPU's own MBA counselling runs July to September.
- **[I]** IPU MBA search demand therefore most likely follows the site curve with a later tail (July to September), not January. January to March demand is CAT-result and CMAT driven and is primarily a **PGDM / private B-school** market (applications close December to March), plus early IPU MBA researchers. The owner's January start fits PGDM and management-quota lead capture better than IPU-counselling queries. This is an inference; confirm with a GSC export filtered to query regex `mba|pgdm|cat |cmat|usms` and to the 5 MBA pages, by month, before committing content effort.

**What must be live by when [I]:**
- By **15 December 2026**: internal-link fixes and any new pages, so they are crawled and settled before January (new pages on this site took weeks to rank; allow 4 to 6 weeks).
- By **early January 2027**: 2027 dates/fees refresh on mba-admission, PGDM hub, MBA fee table, call-first CTA on top-mba.
- By **end February 2027**: cutoff page with 2026 final-round data and CAT/CMAT score guidance; USMS additions.
- **June 2027**: counselling-round updates through news posts linking to the evergreen pages.

## 4. Recommendations (safety class: A = additive, safe; C = needs owner approval)

| # | Action | Evidence | Class |
|---|---|---|---|
| 1 | Deploy the inbound links already on disk and add links to the cutoff page: from mba-admission, top-mba, usms, the 6 MBA news posts and maims-delhi-fees-courses (83,642 impr) into mba-cutoff, mba-management-quota and usms | cutoff page 0 inlinks with 8,351 impr; quota page pos 30.74; live pages carry 0 links to quota page | A (related-pages entries and below-content links) |
| 2 | Pull an MBA-filtered GSC export (query regex + page filter, monthly, 16 months) | top 1000 shows 6,279 of 84,950 MBA-page impressions; 0 PGDM/CAT/CMAT queries visible | none (data) |
| 3 | Make top-mba-colleges-ipu.php call-first: tap-to-call button in the first screen and a short form higher on mobile | 38,388 impr, 821 clicks, the top MBA page; Ads audit score 2.5/5, form 8,160 px down | C if it touches the hero / first 200 words; A if added as a sticky or inserted block below the intro. The second H1 fix is C |
| 4 | PGDM: build one hub and resolve the MABS duplicate. Keep the legacy MABS URL (it has the impressions), add it to the sitemap, add schema + breadcrumb + FAQ below existing content; point mabs-admission at it via internal links | 3,247 impr at 9.56 vs 607 at 11.78; legacy page not in sitemap, 0 JSON-LD, ~454 words | A for sitemap/schema additions (new JSON-LD where none exists) and new hub; C for any 301 or title change on either MABS page |
| 5 | 2027 freshness on mba-admission-ip-university.php: add a dated "2027-28 timeline" block below the existing dates table; do not edit the existing table without approval | dates table still says "Registration Starts April 2026 (tentative)"; page has 19,692 impr at 5.39 | A for the new block; C for editing the old table, title or meta year |
| 6 | MBA fees: add a college-wise MBA fee table (USMS, MAIMS, BPIT 2,40,220, ADGIPS 1,74,000, JIMS, GIBS, RDIAS, with source notes) | fee cluster 4,080 impr across 9 queries, pos 4.3 to 5.7, CTR 1.7 to 2.8% | A as a new page or as a section low on ipu-fees-structure |
| 7 | Cutoff: add 2026 Round 1 to 3 CAT/CMAT tables and a "what can I get at X percentile" section below existing content on ipu-mba-cutoff-2025.php; remove the duplicate BreadcrumbList | 8,351 impr at pos 4.69, best-positioned MBA page; 2025-only data; 2 BreadcrumbList blocks | A for content; C for the JSON-LD dedupe and for any move to an evergreen URL |
| 8 | USMS page: add placement-report, MBA fee and cutoff sections below content; raise inlinks from 5 | 17,918 impr, pos 6.43; "usms ipu" 3,488 impr at CTR 0.4%; "usms placement report" pos 7.61 | A; H1 dedupe is C |
| 9 | Fix fact conflicts: llms.txt MBA placement/seat claims and MABS label; quota-page title naming USMS; verify MSIT and VIPS MBA status | see section 2 | llms.txt A (not a ranking page; note CI appends news to it, edit the live copy); title C |

### New pages (evergreen slugs)

| Slug | Target queries | Measured demand | Note |
|---|---|---|---|
| `pgdm-colleges-delhi.php` | pgdm colleges in delhi, pgdm admission delhi, pgdm vs mba, CAT/CMAT/MAT score acceptance | none visible in GSC (0 queries); existing PGDM pages 3,854 impr combined | [I] demand is unmeasured; the site's topical authority is IPU, so expect slow ranking. Justified mainly as a landing page for the owner's January push and for Ads |
| `ipu-mba-fees.php` | ipu mba fees (902), ggsipu mba fees (712), ip university mba fees (470), usms mba fees (624), vips mba fees (414), maims mba fees (328) | 4,080 impr in export | [I] risk of a third page competing for "ipu mba fees"; alternative is the additive table in rec 6. Decide one |
| `mba-colleges-accepting-cmat-cat-delhi.php` (or fold into cutoff page) | cat percentile / cmat score for IPU MBA and Delhi PGDM | none visible | [I] January to March intent; lower priority until rec 2 data exists |
| `jims-rohini-pgdm.php` (optional) | jims pgdm fees/admission | none visible; jims-admission has 26,962 impr, mostly BBA | [I] only if the owner places PGDM students at JIMS |

Not recommended: a new `ipu-mba-cutoff.php` alongside the 2025 URL. The 2025 page ranks 4.69; a twin would split it. If the owner wants an evergreen URL, do it as a 301 with approval, outside the season.

## 5. Items needing explicit owner approval
- Any title/meta year change (2026 to 2027) on top-mba, mba-admission, usms, mabs, jims, cutoff pages.
- Second-H1 removal on top-mba-colleges-ipu.php and usms-admission.php.
- Title correction on mba-management-quota-ipu.php ("USMS, MAIT, MSIT") and mabs-admission.php ("IPU PGDM").
- Removing the duplicate BreadcrumbList JSON-LD on the cutoff page.
- Any 301 between the two MABS pages or from the 2025 cutoff URL.
- Hero/first-screen CTA changes on ranking pages.

## 6. Limits of this analysis
- No query-by-page or query-by-month data; cluster-to-page mapping and MBA seasonality are inferred.
- GSC data ends 2026-09-30; October and November are not covered.
- Word counts and inlink counts come from the 2026-10-14 crawl; disk has moved since, and disk differs from live (undeployed template-unification work). Only four MBA pages were re-checked live today.
- Search volumes outside the site's own impressions (true market size for PGDM terms) were not measured.
