# ipu.co.in: non-MBA courses, SEO opportunity and seasonality (season 2027)

Date: 2026-11-27. Read-only analysis; nothing edited, committed, pushed or deployed.

Scope (owner update): B.Tech, BBA, B.Com, BJMC, BA Economics, BA LLB, BBA LLB, plus the colleges and management-quota pages that serve them. MBA/PGDM is handled elsewhere. BCA, BA English, LLB/LLM, MCA get one line each (section 2.10).

Sources:
- GSC export `seo/baselines/2026-09-30-gsc-export/search/` (Chart.csv 2025-05-28 to 2026-09-27; Queries.csv top 1,000; Pages.csv 337 URLs).
- `docs/seo/audits/2026-10-14/technical.md` and `pages.csv` (live crawl of 14 Oct).
- Keyword-map spec and plan of 2026-09-30, `git log`, `seo/rechecks/2026-12-01/decision.md`.
- My own live check of 29 URLs plus the sitemap on 27 Nov 2026 (about 45 requests).

Labels used below: **[M]** = measured from the data or the live site. **[I]** = inference or assumption.

## 0. Limits of the data (read first)

- Queries.csv is the top 1,000 queries only: 15,722 clicks and 1.85M impressions, against 68,062 clicks and 5.80M impressions across pages. It covers about 23% of clicks. Long-tail course terms are understated. [M]
- Queries have no dates and there is no query-by-page data. Which page ranks for a query is inferred from titles. Per-course seasonality cannot be measured from this export. [M]
- All figures are 16-month aggregates that mix peak season with quiet months.
- Only one real season is in the data. Jun to Aug 2025 had 26k to 54k impressions a month; Jun to Aug 2026 had 1.0M to 2.1M. Average position also improved from about 14 to about 6.5 over the period, so the curve mixes demand with ranking gains. [M]
- The export predates most keyword-map work (commits dated 30 Sep). Fee FAQs, college facts, MAIT/MSIT cutoff pages and the MBS page have no post-change data here.
- "Expected CTR" comes from a generic position curve. Nearly every page on this site sits at about one third of that curve, so I compare pages with each other, not with the curve. [I]
- Five primary targets do not appear as exact queries in the top 1,000: `ipu bba`, `ipu bballb`, `ipu ba`, `ipu bcom`, `ipu computer science`. Their head-term standing is unknown from this export. [M]

## 1. Seasonality

### 1.1 Monthly curve (all queries, Chart.csv) [M]

| Month | Clicks | Impressions | CTR | Avg pos | Share of Oct 25 to Sep 26 clicks |
|---|---|---|---|---|---|
| 2025-10 | 77 | 18,244 | 0.42% | 10.7 | 0.1% |
| 2025-11 | 64 | 25,281 | 0.25% | 9.6 | 0.1% |
| 2025-12 | 57 | 26,773 | 0.21% | 9.9 | 0.1% |
| 2026-01 | 89 | 33,142 | 0.27% | 11.0 | 0.1% |
| 2026-02 | 257 | 50,815 | 0.51% | 8.0 | 0.4% |
| 2026-03 | 418 | 85,839 | 0.49% | 7.7 | 0.6% |
| 2026-04 | 1,071 | 116,368 | 0.92% | 6.4 | 1.6% |
| 2026-05 | 5,531 | 367,173 | 1.51% | 6.5 | 8.4% |
| 2026-06 | 16,419 | 1,102,105 | 1.49% | 6.1 | 24.8% |
| 2026-07 | 26,605 | 2,137,987 | 1.24% | 6.7 | 40.3% |
| 2026-08 | 12,457 | 984,689 | 1.27% | 7.7 | 18.8% |
| 2026-09 (to 27th) | 3,046 | 238,944 | 1.27% | 6.5 | 4.6% |

June to August carries 84% of the year's clicks. February to April carries 2.6%.

### 1.2 Weekly step-ups in 2026 [M]

| Week starting | Clicks | Impressions | What changed |
|---|---|---|---|
| 19 Jan | 21 | 13,921 | First impression spike (about 2.5 times the prior week) |
| 9 Feb | 72 | 13,793 | Clicks leave the 15 to 40 band |
| 23 Mar | 194 | 28,711 | Clicks double |
| 20 Apr | 357 | 34,079 | Clicks double again |
| 11 May | 1,246 | 88,214 | 2.5 times in one week; the season starts |
| 8 Jun | 4,010 | 241,559 | |
| 29 Jun | 7,672 | 575,496 | Peak week (peak day 2 Jul: 1,739 clicks) |
| 6 to 27 Jul | about 5,500 each | 407k to 477k | Plateau |
| 3 Aug | 4,139 | 338,156 | Decline starts |
| 31 Aug | 1,146 | 83,195 | |
| 21 Sep | 611 | 48,334 | Still about 10 times the previous September |

### 1.3 By course group

Not measurable from this export. What follows is inference from the admission cycle and from the site's own news posts (95 posts, section started mid-April 2026, so it cannot show anything earlier).

| Group | Likely demand shape [I] | Supporting signal [M] |
|---|---|---|
| B.Tech | Earliest and largest. Interest from Feb (JEE Main session 1), step-up late April (session 2), peak at round 1 in late June and July. | B.Tech pages hold 985,759 impressions, the largest course group. First B.Tech news post 30 Apr; three in July, three in August. |
| BA LLB, BBA LLB | Early interest (CLAT results are out before the IPU cycle), peak at June and July counselling. | First law news post 22 Apr; three in July. |
| BBA, B.Com, BJMC, BA Economics | Late. CUET-based; demand follows CUET results and peaks July to September with spot and vacant-seat rounds. | First BBA post 3 Jul, B.Com 15 Aug, BA Economics 25 Sep. 13 of 14 spot-round posts are in August. |
| Management quota | Latest. Follows the regular rounds, July to September. | No dated signal in the data. |
| Colleges (MAIT, MSIT, VIPS, BPIT, MAIMS) | Tracks choice filling: June and July. Cutoff and fee terms rise with each round. | No dated signal in the data. |

To measure this properly: GSC Performance, filter by page (one course page at a time), date range 16 months, export Chart. Ten exports would replace this table with measured curves.

### 1.4 Content-ready-by dates

Owner plan: non-MBA work starts end of February 2027. The existing plan has a 15 Jan content freeze; that freeze was written for the keyword-map batches, not for this second wave.

Assumptions [I]: Google needs about 4 weeks to settle a change; a title/meta test needs rechecks at 2 and 4 weeks; nothing risky should be mid-test when the 11 May ramp begins.

| Work | Ready (live) by | Why |
|---|---|---|
| Technical leftovers (sitemap, inlinks, 301s, FAQ visibility), all class A | 15 Jan 2027, before MBA work takes over | No ranking risk; 2.6% of clicks arrive Feb to Apr, so indexing benefits accrue in time |
| B.Tech content (pillar, fees, rank-list page, cutoff body data) | 20 Mar 2027 | Four weeks before the 20 Apr step-up |
| BA LLB / BBA LLB content | 27 Mar 2027 | Same reasoning, smaller volume |
| Any title/meta/H1 change (class C), all groups | Last deploy 31 Mar 2027 | 2-week and 4-week rechecks finish by 28 Apr, with two weeks to revert before 11 May |
| BBA, B.Com, BJMC, BA Economics content | 17 Apr 2027 | Their demand comes after CUET; four weeks before the May ramp is enough |
| College pages (MAIT, MSIT, VIPS, BPIT, MAIMS) and management-quota pages | 24 Apr 2027 | Peak is June to September |
| Freeze | 1 May 2027 | Only date and schedule updates after this |

Starting end of February leaves about three weeks for the B.Tech and law work. That is tight. If any item can move forward, move the class A technical batch (section 4) into December and January, since it needs no owner copy decisions.

## 2. Per course group

Query tables show striking-distance terms (position 5 to 20) from the top 1,000. Format: impressions, position, CTR.

### 2.1 B.Tech

- Pages [M]: 23 URLs, 10,883 clicks, 985,759 impressions, CTR 1.10%, position 6.8.
- Queries [M]: 165 queries, 1,899 clicks, 68,697 impressions, CTR 2.76%, position 5.3. Striking distance: 82 queries, 33,879 impressions.

| Page | Clicks | Impressions | CTR | Pos |
|---|---|---|---|---|
| GGSIPU-counselling-for-B-Tech-admission.php | 4,846 | 420,954 | 1.15% | 6.6 |
| ipu-btech-via-cuet.php | 1,562 | 145,586 | 1.07% | 6.54 |
| IPU-B-Tech-admission-2026.php | 1,059 | 99,026 | 1.07% | 6.1 |
| ipu-btech-cutoff-2025.php | 1,097 | 91,890 | 1.19% | 6.15 |
| top-btech-colleges-delhi.php | 1,079 | 73,890 | 1.46% | 5.08 |
| b-tech-colleges-under-IP-university.php | 369 | 46,725 | 0.79% | 8.51 |
| ipu-b-tech-pillar.php | 177 | 32,722 | 0.54% | 11.56 |
| ipu-btech-via-jee-main.php | 271 | 23,395 | 1.16% | 7.85 |
| top-btech-colleges-ipu-comparison.php | 72 | 9,591 | 0.75% | 5.19 |
| best-btech-colleges-ipu.php | 67 | 8,307 | 0.81% | 4.29 |

Striking-distance terms [M]:

| Query | Impr | Pos | CTR |
|---|---|---|---|
| btech counselling 2026 date | 2,642 | 5.19 | 1.25% |
| ipu btech (primary target) | 2,203 | 9.45 | 0.59% |
| ipu colleges for btech | 1,774 | 5.58 | 3.21% |
| ipu btech fees | 1,468 | 6.36 | 1.23% |
| ggsipu btech counselling | 1,043 | 7.71 | 1.05% |
| ggsipu btech fees | 1,027 | 5.45 | 0.88% |
| ipu btech colleges | 918 | 6.51 | 3.05% |
| when will ggsipu counselling start for btech | 885 | 5.76 | 1.13% |
| ggsipu btech | 853 | 8.46 | 0.59% |
| ggsipu colleges for btech | 826 | 5.76 | 2.66% |
| ggsipu choice filling 2026 date btech | 715 | 6.36 | 1.12% |
| ipu counselling btech | 696 | 8.85 | 1.87% |
| ipu rank list btech | 678 | 6.42 | 1.47% |

Related generic terms that B.Tech pages serve: `ipu rank list` 18,872 impressions, pos 5.27, CTR 0.72%; `ipu ranklist` 1,716, pos 6.55, 0.23%; `ipu cutoff 2026` 1,762, pos 9.05; `ipu cutoff` 1,425, pos 8.21.

"Computer science" (primary target): 24 queries with `cse` or `computer science`, 234 clicks, 15,087 impressions. The largest are average-package queries with no sourced answer on the site: `usict cse average package` 3,148 (pos 9.28), `mait cse average package` 1,845 (8.92), `msit cse average package` 1,605 (9.63). [M]

No-page terms:
- `ipu rank list`: `/ipu-rank-list.php` returns 404 today. The October audit proposed it; it was not built. [M]
- CSE average package: blocked by the sourced-facts rule. MSIT (7.1 LPA, 2025) and BPIT (CSE 7.7 LPA) are already sourced in `college-facts-2026.json`; MAIT and USICT are not. [M]

Year and structure [M]:
- `IPU-B-Tech-admission-2026.php` has the year in URL, title and H1. It ranks; do not rename. A 2027 URL must not be created. The owner needs to decide how this URL is treated for 2027 (section 2.11).
- `ipu-btech-cutoff-2025.php` and `ipu-cet-cutoff-2025.php`: 2025 in URL, title and H1.
- `include/data/` holds only `btech-cutoffs-2025.php`. No 2026 cutoff dataset exists in the repo, so the MAIT and MSIT cutoff pages and the B.Tech cutoff page show 2025 rounds. The plan lists the 2026 round text as awaited from the owner.
- Three pages share one intent: `top-btech-colleges-ipu-comparison.php` (no canonical, confirmed live today, not in sitemap, 1 inlink), `best-btech-colleges-ipu.php`, `b-tech-colleges-under-IP-university.php`.
- `ipu-b-tech-pillar.php`: 471 words, position 11.56, linked from every footer (224 inlinks).
- `ipu-btech-via-cuet.php`: 145,586 impressions with 3 inlinks.

### 2.2 BBA

- Pages [M]: 4 live URLs, 3,226 clicks, 224,677 impressions, CTR 1.44%, position 5.7.
- Queries [M]: 40 queries, 295 clicks, 13,969 impressions, CTR 2.11%, position 5.8. Striking distance: 28 queries, 10,400 impressions.

| Page | Clicks | Impressions | CTR | Pos |
|---|---|---|---|---|
| comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php | 1,003 | 86,554 | 1.16% | 6.85 |
| ipu-bba-cutoff.php | 1,178 | 69,449 | 1.70% | 4.9 |
| top-bba-colleges-ipu.php | 849 | 54,012 | 1.57% | 5.24 |
| cuet-bba-admission-ipu.php | 183 | 13,635 | 1.34% | 4.82 |

| Query | Impr | Pos | CTR |
|---|---|---|---|
| ggsipu bba fees | 1,988 | 6.13 | 0.40% |
| ipu bba fees | 1,628 | 7.14 | 0.80% |
| top 10 ipu colleges for bba | 770 | 5.68 | 3.64% |
| top 10 colleges of ip university for bba | 652 | 6.84 | 1.23% |
| ip university bba fees | 644 | 6.79 | 1.40% |
| top ipu colleges for bba | 621 | 7.67 | 1.29% |
| ipu top colleges for bba | 547 | 7.64 | 1.65% |
| best ipu colleges for bba | 384 | 7.77 | 1.30% |
| ipu bba cutoff 2026 / ipu bba cutoff | 203 / 173 | 6.15 / 6.5 | 1.97% / 2.89% |

College-level BBA fee terms sit in the college groups: `vips bba fees` 3,396 (pos 4.72, 1.12%), `maims bba fees` 1,382 (6.63), `vips college bba fees` 777 (5.2), `usms bba fees` 322 (6.21).

Notes:
- Fee FAQs and fee-page anchors shipped on 30 Sep (commit 17268e6). The numbers above predate that. Recheck before adding more. [M]
- `top-bba-colleges-ipu.php` has two H1s live and 6 inlinks. Two guides (the long-slug guide and the top-10 page) compete for "top colleges for bba" terms at pos 5.7 to 7.8. [M for the facts, I for the cannibalisation]
- No-page term: the head term `ipu bba` is not in the top 1,000. No dedicated BBA admission page exists in the `*-admission-ipu.php` pattern (B.Com, BCA and BA Economics have one; BBA has only the guide and the CUET page). [M] A year-free `bba-admission-ipu.php` would be a class B candidate, but it risks cannibalising the 86k-impression guide. I would not build it without query-by-page data. [I]

### 2.3 B.Com (Hons)

- Pages [M]: 4 URLs, 2,539 clicks, 139,468 impressions, CTR 1.82%, position 5.1.
- Queries [M]: 21 queries, 163 clicks, 4,165 impressions, CTR 3.91%, position 3.9. Striking distance: 1 query (`ipu bcom fees`, 358, pos 5.16).

This group already ranks in the top 5 on almost everything. The gap is CTR and structure, not position:
- `bcom-admission-ipu.php`: 49,104 impressions, pos 4.85, CTR 1.29%. `mca-admission-ipu.php` at the same position (4.89) gets 2.78%. [M]
- `ipu bcom hons fees` 729 (pos 4.72, 1.23%), `ggsipu bcom hons fees` 560 (4.65, 0.71%). [M]
- `bcom-admission-ipu.php` and `top-bcom-colleges-ipu.php` both have two H1s live. [M]
- `ipu-bcom-cutoff-2025.php`: 14,443 impressions, 2 inlinks, 2025 in URL, title and H1. [M]
- `cuet-bcom-admission-ipu.php` (166 clicks) is not in the live sitemap. [M]

### 2.4 BJMC

- Pages [M]: 3 live URLs plus one dead legacy URL; 1,134 clicks, 59,283 impressions, CTR 1.91%.
- Queries [M]: 8 queries, 52 clicks, 1,089 impressions, position 4.6. Striking distance: `ipu journalism and mass communication` 97 (pos 6.73), `bjmc ip university` 94 (6.21).

Notes:
- The legacy URL `blog-detail.php?url=guide-to-bjmc-colleges-…` earned 198 clicks on 9,881 impressions and returns 404 today. A live equivalent exists (`guide-to-bjmc-colleges-under-ip-university.php`, 645 clicks). A 301 is the single clearest BJMC action. [M]
- `ipu-bjmc-cutoff-2025.php`: 8,602 impressions, 1 inlink, two BreadcrumbList blocks. [M]
- `cuet-bjmc-admission-ipu.php` (95 clicks) is not in the live sitemap and has 2 inlinks. [M]
- The guide page had no canonical in July; it has one now. [M]

### 2.5 BA Economics

- Pages [M]: 4 live URLs, 924 clicks, 42,510 impressions, CTR 2.17%, position 5.8.
- Queries [M]: none in the top 1,000 contain "economics". All evidence is page-level.

| Page | Clicks | Impressions | Pos | Issue |
|---|---|---|---|---|
| ba-economics-admission-ipu.php | 385 | 15,478 | 5.45 | Two H1s live, 5 inlinks |
| ipu-ba-economics-cutoff-2025.php | 308 | 12,536 | 5.38 | 0 inlinks (orphan), 2025 in URL/title/H1 |
| cuet-ba-economics-admission-ipu.php | 92 | 4,614 | 4.75 | Not in live sitemap, 2 inlinks |
| economics-admission-ip-university.php | 42 | 2,880 | 10.04 | 595 words, not in live sitemap, 2 inlinks, same intent as the first page |
| economics-admission-2025.php (301 to the first page) | 97 | 7,002 | 6.22 | Redirect confirmed live |

Two admission pages serve one intent. Merging the weaker into the stronger is a URL/canonical change (class C). [I]

### 2.6 BA LLB and the law hub

- Pages [M]: 7 URLs, 4,080 clicks, 237,853 impressions, CTR 1.72%, position 5.7.
- Queries [M] (all law, including LLB/LLM): 34 queries, 248 clicks, 7,548 impressions, position 5.5. Striking distance: 18 queries, 4,053 impressions.

| Page | Clicks | Impressions | CTR | Pos | Notes |
|---|---|---|---|---|---|
| IPU-Law-Admission.php | 1,045 | 67,260 | 1.55% | 5.81 | |
| top-law-colleges-ipu.php | 1,281 | 65,007 | 1.97% | 5.59 | Two H1s, 3 inlinks |
| ipu-ba-llb-cutoff.php | 707 | 27,967 | 2.53% | 5.02 | Not in live sitemap, 3 inlinks |
| ultimate-guide-to-ballb-admission-in-ip-university.php | 296 | 25,821 | 1.15% | 6.99 | 4 inlinks, 797 words |
| cuet-law-admission-ipu.php | 348 | 24,189 | 1.44% | 6.51 | Not in live sitemap |
| ipu-law-cutoff-2025.php | 291 | 14,338 | 2.03% | 4.82 | 1 inlink, 2025 in URL/title/H1 |

| Query | Impr | Pos | CTR |
|---|---|---|---|
| uslls ba llb fees | 844 | 6.18 | 0.71% |
| vips ba llb fees | 823 | 6.64 | 0.73% |
| guru gobind singh indraprastha university ba llb fees | 546 | 5.33 | 1.10% |
| ipu ba llb fees | 473 | 5.0 | 1.27% |
| ipu ba llb counselling 2026 | 371 | 8.91 | 2.96% |
| ggsipu ba llb admission 2026 | 269 | 6.72 | 1.49% |
| ipu ballb (primary target) | 266 | 7.93 | 1.50% |
| ipu ba llb admission 2026 | 211 | 6.58 | 2.84% |
| ipu law colleges | 182 | 8.21 | 2.20% |

The BA LLB guide is the weakest law page for its role: it is the page named for the primary target `ballb`, yet has 4 inlinks and 797 words while the hub pages around it carry 65k impressions each. [M]

### 2.7 BBA LLB

- Page [M]: `comprehensive-guide-to-bballb-admission-in-ip-university.php`: 3 clicks, 402 impressions, position 13.0 in 16 months.
- Queries [M]: one in the top 1,000: `ggsipu bba llb fees` 266 (pos 4.8, 3.38%), probably served by another page.
- Already done [M]: title and duplicate-description fix is live (verified today: "IPU BBA LLB Admission 2026 – Fees, CLAT Eligibility & Top Colleges"); FAQs and fees section added 30 Sep. Rechecks were planned for 29 Jan and 12 Feb.
- This is a primary target with almost no captured demand. The cutoff page `ipu-ba-llb-cutoff.php` already covers "BA-LLB / BBA-LLB" in its title. There is no BBA LLB management-quota page; `ballb-management-quota-ipu.php` (5,034 impressions, pos 7.91) is the nearest. [M]
- Next step is links, not copy: the guide has 7 inlinks; `IPU-Law-Admission.php` and `top-law-colleges-ipu.php` (132k impressions between them) are the natural sources. [I]

### 2.8 Management quota

- Pages [M] (excluding MBA): 4 URLs, 859 clicks, 59,548 impressions, CTR 1.44%, position 6.5.
- Queries [M]: 18 queries, 136 clicks, 6,286 impressions, position 6.8. Striking distance: 13 queries, 5,330 impressions.

| Page | Clicks | Impressions | CTR | Pos | Words | Inlinks |
|---|---|---|---|---|---|---|
| IP-University-management-quota-admission-eligibility-criteria.php | 473 | 29,487 | 1.60% | 5.14 | 947 | 224 |
| bba-management-quota-ipu.php | 148 | 14,719 | 1.01% | 8.84 | 586 | 9 |
| btech-management-quota-ipu.php | 147 | 10,306 | 1.43% | 6.23 | 587 | 20 |
| ballb-management-quota-ipu.php | 91 | 5,034 | 1.81% | 7.91 | 948 | 9 |

| Query | Impr | Pos | CTR |
|---|---|---|---|
| ipu management quota 2026 | 805 | 6.55 | 2.61% |
| vips management quota | 781 | 6.13 | 0.51% |
| management quota in ipu | 594 | 6.11 | 1.35% |
| ipu management quota (primary target) | 572 | 13.06 | 1.05% |
| vips management quota fees | 569 | 7.52 | 0.70% |
| ggsipu management quota 2026 | 433 | 5.94 | 1.85% |
| ipu direct admission 2026 | 403 | 5.43 | 2.98% |
| usict management quota | 283 | 6.67 | 2.83% |
| msit management quota cutoff | 196 | 7.53 | 4.08% |
| mait management quota cutoff | 191 | 8.99 | 2.62% |

Notes:
- The year-less head term sits at 13.06 while the "2026" variant sits at 6.55. [M] The hub probably ranks on the year in its title and H1. [I]
- All four pages carry FAQPage schema whose questions are not visible on the page (audit finding 7). [M]
- "Direct admission" wording: 0 occurrences on `vips-admission.php`, `mait-admission.php`, `msit-admission.php`, `maims-admission.php` in the repo; each mentions "management quota" 3 times. [M] The Ads data in the spec shows this wording converts.
- This is the highest-intent group for phone calls. [I] Volumes in organic are small; the pages matter more as landing pages than as traffic sources.

### 2.9 Colleges serving these courses

| College | Pages | Page impressions | CTR | Head term (impr, pos, CTR) | Striking-distance highlights |
|---|---|---|---|---|---|
| MAIT / MAIMS | 5 | 307,297 | 0.84% | `mait` 10,941, 7.49, 0.59%; `maims` 19,130, 7.94, 0.15% | `mait cutoff` 3,741 (8.87, 0.29%); `mait cutoff 2026` 1,160 (9.56); `mait delhi` 2,167 (5.47); `mait campus area in acres` 1,928 (5.84); `maims college` 1,909 (7.16); `maims ipu` 1,727 (8.47); `maims rohini` 1,492 (8.6); `maims bba fees` 1,382 (6.63) |
| VIPS | 1 | 148,153 | 1.01% | `vips` 9,147, 7.06, 0.34% | `vips college` 7,602 (7.78, 0.33%); `vips college fees` 4,280 (6.58, 0.58%); `vips pitampura` 3,991 (7.01, 0.43%); `vips ipu` 1,977 (7.13); `vips bcom hons fees` 826 (5.45); `vips ba llb fees` 823 (6.64); `vips btech fees` 786 (9.45) |
| MSIT / MSI | 3 | 92,994 | 0.78% | `msit` 1,854, 7.54, 0.70% | `msit cutoff` 5,784 (7.93, 0.19%); `msit janakpuri` 1,739 (9.12); `msit cse average package` 1,605 (9.63); `msit cutoff 2026` 1,143 (7.4); `msit fees` 664 (7.36) |
| BPIT | 1 | 33,570 | 0.81% | `bpit` 4,607, 8.84, 0.28% | `bpit fees` 1,071 (8.91); `bhagwan parshuram institute of technology fees structure` 651 (8.94); `bpit fees btech cse` 523 (6.48) |

Notes [M]:
- VIPS is one page carrying 148k impressions and every VIPS query (37 queries, 43,937 impressions, 38,550 in striking distance). `vips-pitampura-courses.php` does not appear in Pages.csv.
- MAIT has four URLs (`mait-admission`, `mait-delhi-fees-courses-placements`, `exploring-MAIT-and-MAIMS`, `mait-cutoff`); MAIMS has three. `exploring-MAIT-and-MAIMS.php` has the lowest CTR of the set (0.44% on 52,938 impressions).
- `mait-delhi-fees-courses-placements.php` and `maims-delhi-fees-courses.php` have 2 inlinks each and two H1s, on 88,733 and 83,642 impressions.
- `mait-cutoff.php` and `msit-cutoff.php` are live, single H1, canonical, in the sitemap. Their effect on `mait cutoff` and `msit cutoff` is not in this export.
- College-facts sections shipped for MAIT, MSIT, MAIMS and BPIT on 30 Sep. VIPS has no sourced numeric facts (the plan records this as still needed from the owner).
- Other colleges with large head-term gaps, for reference: `gnit ipu` 4,936 (7.99), `gtb4cec` 4,753 (8.17), `fairfield institute of management and technology` 4,073 (7.28), `usict` 5,524 (8.85), `usar` 9,384 (9.13; title test due 1 Dec).

### 2.10 Out of focus (one line each)

- BCA: 122,470 page impressions, pos 4.9; `bca-admission-ipu.php` has the weakest CTR for its position on the site (1.19% at pos 4.1).
- BA English: 10,983 impressions, pos 5.7; two H1s, CUET page not in sitemap.
- LLB 3-year / LLM: 16,352 impressions, CTR 2.87%; healthy, hold.
- MCA: 72,378 impressions, CTR 2.57%, pos 5.2; best-performing course group, hold.

### 2.11 Year-stale titles and H1s (SEO-sensitive; owner approval needed for any change)

Measured from the 14 Oct crawl (127 non-news pages) and my live check:
- 103 titles contain 2026 (2 of those also contain 2025); 8 contain only 2025; 16 have no year.
- Queries containing "2026": 165 queries, 2,172 clicks, 121,560 impressions. That is 13.8% of top-1,000 clicks. Queries containing "2025": 14 queries, 111 clicks, 4,853 impressions. None contain 2027 (export ends September).
- Pages with 2025 in title and H1: `ipu-cutoff-analysis.php` (54,486 impressions), `ipu-btech-cutoff-2025.php` (91,890), `ipu-law-cutoff-2025.php`, `ipu-bcom-cutoff-2025.php`, `ipu-ba-economics-cutoff-2025.php`, `ipu-bjmc-cutoff-2025.php`, `ipu-cet-cutoff-2025.php`, `ipu-mba-cutoff-2025.php`. Seven of these have 2025 in the URL as well.
- `ipu-bba-cutoff.php` and `ipu-ba-llb-cutoff.php` use "2025 Session · 2026 Guide" in the title on a year-free URL.
- Year in URL on a ranking page: `IPU-B-Tech-admission-2026.php` (99,026 impressions).
- The three title tests going live on 1 Dec all keep "2026" in the new titles.

Inference: the "2026" queries will become "2027" queries during the January to March ramp, and pages still titled 2026 will lose relevance for them. The 2025-to-2026 ratio above (4,853 against 121,560) suggests last-year terms retain about 4% of the volume. A planned 2026-to-2027 rollover of titles and H1s is therefore the largest single class C decision for next season. It touches about 100 pages, so it needs owner approval as a programme, a fixed order, and a stop-loss.

Suggested handling [I]:
1. Roll over body dates and facts first (class A), only where 2027 information is official.
2. Roll titles and H1s in waves from late January, lowest-traffic pages first, the top 10 pages last, finishing by 31 Mar.
3. Do not create any 2027 URL. For `IPU-B-Tech-admission-2026.php` and the seven `-2025.php` cutoff URLs, keep the URL and change only title and H1, or decide once on a year-free URL with a 301. The second option is a URL change on ranking pages and the riskiest item in this report.
4. Cutoff pages should say what they contain. Until 2026 round data is ingested, a 2026 or 2027 title would be inaccurate.

## 3. Low-CTR, high-impression pages (candidates for owner-approved title/meta tests)

Method: pages with at least 5,000 impressions, CTR compared with other pages on this site at a similar position. Brand-driven pages are listed separately because official-site sitelinks cap their CTR.

Focus-course candidates [M for figures, I for the judgement]:

| Page | Impr | Pos | CTR | Comparison at similar position | Current live title |
|---|---|---|---|---|---|
| mait-delhi-fees-courses-placements.php | 88,733 | 5.33 | 1.12% | top-mca 2.49% at 5.28; top-bcom 2.27% at 5.14 | MAIT Delhi: Full Form, Govt or Private, Fees, Cutoff, Placements 2026 |
| maims-delhi-fees-courses.php | 83,642 | 6.16 | 0.72% | ipu-fees-structure 2.05% at 5.9 | MAIMS Rohini: Full Form, Govt or Private, BBA/MBA Fees, Placements 2026 |
| vips-admission.php | 148,153 | 6.4 | 1.01% | usms-admission 1.28% at 6.43 | VIPS-TC Pitampura Admission 2026 \| BBA, BCA, BCom, BJMC, BA-LLB, B.Tech – IPU |
| bcom-admission-ipu.php | 49,104 | 4.85 | 1.29% | mca-admission 2.78% at 4.89 | IPU B.Com (Hons) Admission 2026 \| Fees, CUET Cutoff, Best Colleges |
| exploring-MAIT-and-MAIMS.php | 52,938 | 7.28 | 0.44% | BPIT 0.81% at 7.32 | not checked |
| mait-admission.php | 66,551 | 6.45 | 0.88% | usms-admission 1.28% at 6.43 | MAIT Delhi Admission 2026 \| Fees, Cutoff, Govt/Private, Placements – IPU |
| msit-admission.php | 48,643 | 7.25 | 0.86% | | MSIT Janakpuri Admission 2026 \| B.Tech Fees, Cutoff, Placements – IPU |
| explore-MSIT-and-MSI-janakpuri.php | 22,664 | 8.51 | 0.38% | b-tech-colleges-under-IP 0.79% at 8.51 | not checked |
| IPU-B-Tech-admission-2026.php | 99,026 | 6.1 | 1.07% | ipu-fees-structure 2.05% at 5.9 | not checked |
| ipu-btech-via-cuet.php | 145,586 | 6.54 | 1.07% | | not checked |
| top-btech-colleges-delhi.php | 73,890 | 5.08 | 1.46% | top-bcom 2.27% at 5.14 | Best B.Tech Colleges in Delhi 2026 \| Top 10 IPU Engineering Colleges |
| best-btech-colleges-ipu.php | 8,307 | 4.29 | 0.81% | top-ipu-colleges 2.34% at 4.36 | not checked |
| cuet-bba-admission-ipu.php | 13,635 | 4.82 | 1.34% | | not checked |
| bba-management-quota-ipu.php | 14,719 | 8.84 | 1.01% | | not checked |
| BPIT.php | 33,570 | 7.32 | 0.81% | | BPIT Rohini 2026 \| B.Tech Admission, Courses & Placements – IPU |

Observations [I]:
- The VIPS title leads with "VIPS-TC", while searchers type `vips`, `vips college`, `vips pitampura`, `vips college fees`. The title carries no "fees". This is the largest single-page test candidate in the focus set (148k impressions).
- The MAIT and MAIMS "Full Form, Govt or Private" titles match informational queries (`mait is private or government` gets 1.16% at pos 3.92) but carry most of the impressions for fee and cutoff queries too.
- Query CTRs for head terms are far lower than page CTRs (`maims` 0.15%, `msit cutoff` 0.19%, `bpit` 0.28%, `vips` 0.34%). Part of this is navigational intent for the college's own site, which no snippet fixes.

Brand and generic pages (largest absolute numbers, lowest expected lift): `ipu-colleges-list.php` 1,055,620 impressions at 0.84%; `GGSIPU-counselling-for-B-Tech-admission.php` 420,954 at 1.15%; homepage 436,431 at 0.54% (test due 1 Dec); `ipu-counselling.php` 269,757 at 1.49%; `ipu-helpline-contact-number.php` 290,390 at 1.18%.

Rules for any test: one page at a time; not before the 1 Dec tests read out (15 and 29 Dec, decision 5 Jan); baseline from `seo/baselines/2026-09-30-gsc-export/` or a fresher export; revert if a watch term drops more than 2 positions; last deploy 31 Mar 2027. If the year rollover in 2.11 is approved, fold each title test into that page's rollover so the page changes once, not twice.

## 4. Technical leftovers that would hold back next season

Live state measured 27 Nov 2026 unless marked "audit" (14 Oct crawl).

| # | Issue | Evidence | Class | Status |
|---|---|---|---|---|
| 1 | Pages missing from the live sitemap | Live sitemap has 215 `<loc>` entries. Absent today: `ipu-ba-llb-cutoff.php` (707 clicks), `cuet-admission-ipu.php`, `cuet-btech/bba/bcom/law/bjmc/ba-economics-admission-ipu.php`, `economics-admission-ip-university.php`, `bvicam-admission.php`, `top-btech-colleges-ipu-comparison.php`. Audit listed 24 in total; I rechecked 11 and all 11 are still missing. The 8-page fix (commit 679cdde) is in the repo, not live. | A | Open |
| 2 | Double H1 | Still two H1s live on: `ipu-colleges-list`, `top-ipu-colleges`, `ipu-counselling`, `ipu-fees-structure`, `bcom-admission-ipu`, `ba-economics-admission-ipu`, `top-bba/bcom/law-colleges-ipu`, `top-btech-colleges-delhi`, `mait-admission`, `msit-admission`, `usar-admission`, `mait-delhi-fees-courses-placements`, `maims-delhi-fees-courses` (15 of 15 checked). Audit: 59 pages live. Commit bcd0758 demotes 25 in the repo (owner-approved) with a staged deploy script; not deployed. | C (approved for the 25) | Built, not deployed |
| 3 | Missing canonical | `top-btech-colleges-ipu-comparison.php` has no canonical (confirmed live). Every other page checked has exactly one. BPIT, BJMC guide and `economics-admission-ip-university.php` now have one. | C (decision: canonical, 301 or expand) | Open |
| 4 | Orphans and thin inlinks on focus pages | Audit: `ipu-ba-economics-cutoff-2025.php` 0 inlinks (308 clicks); `ipu-law-cutoff-2025` 1; `ipu-bjmc-cutoff-2025` 1; `ipu-bcom-cutoff-2025` 2; `mait-delhi-fees…` 2; `maims-delhi-fees…` 2; `top-law-colleges-ipu` 3; `ipu-btech-via-cuet` 3 (145,586 impressions); `ipu-ba-llb-cutoff` 3; `top-ipu-colleges` 4; `ipu-counselling` 4; BA LLB guide 4. 29 pages with 150+ clicks have 6 or fewer inlinks. | A | Open (not rechecked today) |
| 5 | Junk `?q=` URLs | `/?q=test-junk` returns 200 with the homepage (canonical to `/`). Audit: 28 such URLs, 574 impressions, 4 clicks. Low impact; a 301 rule is drafted in `redirects_and_rules_proposed.txt`. | A | Open, low priority |
| 6 | Legacy `blog-detail.php?url=` | BJMC legacy URL returns 404 today; 198 clicks, 9,881 impressions in the export. Six URLs, 202 clicks in total. 301 map drafted. | A | Open |
| 7 | `.htaccess` drift | Repo copy has fewer news 301 rules than live (audit: 12 against at least 34). Items 5 and 6 need `.htaccess` edits, so the live file must be pulled first or 22 live redirects are lost. | A, with deploy risk | Open |
| 8 | FAQPage schema without visible FAQ | Audit: 17 pages, including all four management-quota pages, `ipu-b-tech-pillar`, `b-tech-colleges-under-IP-university`, `ipu-btech-via-jee-main`, `BPIT`, `BVP`. | A | Open (not rechecked) |
| 9 | Duplicate URL variant | `/ipu-counselling.php/` returns 200. | A | Open |
| 10 | Duplicate BreadcrumbList | Audit: five cutoff pages (`bjmc`, `bcom`, `ba-economics`, `mba`, `cet` cutoff 2025). | A | Open (not rechecked) |
| 11 | No 2026 cutoff dataset | `include/data/` has `btech-cutoffs-2025.php` only. Cutoff queries total 30,647 impressions, 28,893 in striking distance. | A (data), C (titles) | Waiting on owner for round text |
| 12 | 1 Dec title tests | Homepage, USAR and ADGITM still show the old titles today, as expected before 1 Dec. USAR has two H1s; the test changes title and meta only. | C (approved) | Scheduled |
| 13 | Conflicting facts | Audit: affiliated colleges stated as 60+, 80+ and 110+; counselling fee Rs 1,500 on two pages and Rs 1,000 in one meta description. Live `ipu-colleges-list.php` title still says "80+". | A body, C meta | Open |
| 14 | Old 2025 URLs | `IPU-Law-Admission-2025.php`, `economics-admission-2025.php`, `IPU-BCA-admission-2026.php`, `ipu-bba-cutoff-2025.php` all 301 correctly. | none | Fine |

Not checked: Core Web Vitals, index coverage, GSC query-by-page. One security item from the July audit (an FTP credential committed in tracked files and history) is outside SEO scope; I did not verify whether it was rotated.

## 5. Prioritised opportunities

| # | Opportunity | Evidence [M] | Class | Owner approval |
|---|---|---|---|---|
| 1 | Deploy what is already built: 25-page H1 fix and the 8-page sitemap fix, then add the remaining missing pages to the sitemap | 15 of 15 checked pages still double-H1 live; 11 of 11 checked pages still absent from the sitemap; audit counts 1,829 clicks on the 16 never-listed pages | C (approved) + A | Deploy go-ahead only |
| 2 | Decide the 2026-to-2027 title/H1 rollover as one programme | 103 of 127 titles carry 2026; "2026" queries are 121,560 impressions and 13.8% of top-1,000 clicks; "2025" queries retained 4,853 | C | Yes, per wave |
| 3 | Cutoff cluster: ingest 2026 rounds, link the orphans, then settle titles | Cutoff queries 30,647 impressions, 28,893 at pos 5 to 20; `msit cutoff` 5,784 at 0.19%; `mait cutoff` 3,741 at 0.29%; BA Economics cutoff page has 0 inlinks and 308 clicks | A, then C | Data from owner; yes for titles |
| 4 | Build a year-free `ipu-rank-list.php` | `ipu rank list` 18,872 impressions, pos 5.27, CTR 0.72%; `ipu ranklist` 1,716; URL returns 404 | B | No (new page), owner review of content |
| 5 | Internal-link batch for focus pages | `ipu-btech-via-cuet` 145,586 impressions with 3 inlinks; `top-law-colleges-ipu` 65,007 with 3; MAIT and MAIMS fee pages 88,733 and 83,642 with 2 each; BA LLB guide 4; BBA LLB guide 7 | A | No |
| 6 | VIPS title/meta test | Page 148,153 impressions, CTR 1.01%; `vips` 9,147 at 0.34%; `vips college` 7,602 at 0.33%; `vips college fees` 4,280 at 0.58%; title leads with "VIPS-TC" and has no "fees" | C | Yes |
| 7 | MAIT and MAIMS fee-page title/meta tests, and one role per MAIT page | 88,733 at 1.12% (pos 5.33) and 83,642 at 0.72% (pos 6.16); `maims` 19,130 at 0.15%; four MAIT URLs | C (titles), A (roles via links) | Yes for titles |
| 8 | B.Tech head terms: expand the pillar, settle the three duplicate "best B.Tech" pages | `ipu btech` 2,203 at pos 9.45; pillar 32,722 impressions at pos 11.56 with 471 words; comparison page 9,591 impressions with no canonical | A (pillar), C (canonical/301) | Yes for the duplicate decision |
| 9 | Management quota: visible FAQs, "direct admission" wording, VIPS section | `ipu management quota` 572 at pos 13.06 against 805 at 6.55 for the 2026 variant; `vips management quota` 781 at 0.51%; four pages with invisible FAQ schema; 0 "direct admission" mentions on four college pages | A | No |
| 10 | 301 the dead BJMC legacy URL (with the live `.htaccess` pulled first) and merge the two BA Economics admission pages | 198 clicks and 9,881 impressions on a 404; `economics-admission-ip-university.php` at pos 10.04 beside the main page at 5.45 | A (301), C (merge) | Yes for the merge |

Also worth a test once the above are settled: `bcom-admission-ipu.php` meta (49,104 impressions, 1.29% at pos 4.85 against 2.78% for MCA at the same position). BBA fee terms (`ggsipu bba fees` 1,988 at 0.40%, `ipu bba fees` 1,628 at 0.80%) need a fresh export first, because fee FAQs shipped after this baseline.

What I would not do: build a new BBA admission page without query-by-page data, rename any dated URL, or run more than one title change per page before May.
