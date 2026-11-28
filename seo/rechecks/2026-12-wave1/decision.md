# Phase 1 wave-1 MBA/PGDM recheck plan (deploy Dec 2026, pending)

Deploy script: `docs/ops/deploy-phase1-mba.sh` (batches I -> N -> W1 -> M -> L; header has the full owner order).
Baseline export: `seo/baselines/2026-12-wave1/README.md` (do it BEFORE batch I). Older numbers below are the
GSC export to 2026-09-30 (16 months, `docs/seo/audits/2026-11-27/mba-pgdm-seo.md`) and are context only; the
decision compares against the fresh pre-deploy export.

## Clock

Day 0 = the date batch **W1** goes live (it carries the owner-approved 2026 -> 2027 session labels). Fill in:

| Step | Date |
|---|---|
| GSC baseline export saved | ____ (before batch I) |
| Batch I live | ____ |
| Batch N live (7 new pages + blog.php) | ____ |
| Day 0: batch W1 live | ____ (target by 20 Dec 2026) |
| Batch M live | ____ |
| Batch L live (landers, noindex) | ____ (by 24 Dec 2026) |
| Sitemap patch applied (`patch-live-sitemap-phase1.sh --apply`) | ____ (after N and W1) |
| **+7 recheck** (Day 0 + 7) | ____ (if Day 0 = 20 Dec: 27 Dec 2026) |
| **+14 recheck** (Day 0 + 14) | ____ (if Day 0 = 20 Dec: 3 Jan 2027) |
| Keep / revert decision | by 5 Jan 2027 (same day as the 1 Dec title-test decision) |

Note the season: the site is dormant September to January (mba-pgdm-seo.md section 3), so December impressions are
low and noisy. Judge on position, not clicks, and always against the control pages.

## Pages under test (W1) and watch terms

Each W1 page also carries the Task 2-4 body changes (timeline, fee and vacancy tables, related links): the
upload is one file per page from `PHASE1_REF` a5a9f72 (final-review fix wave e36bc34 plus the owner-approved 2026-11-28 fixes: hub title fee labelled 2026-27, quota title MSI, USMS official fee and no GD/PI; meta descriptions of the hub and top-MBA now label the 2026-27 fee and 2026-cycle exam years), so a revert reverts both.

| Page | Change | Watch terms (pos/impr to 2026-09-30) | Page-level baseline |
|---|---|---|---|
| mba-admission-ip-university.php | title/meta/H1 2026 -> 2027; links to the 7 new pages | `ipu mba counselling 2026` (620, p4.1), `ipu mba` (544, p8.68), `ipu mba admission 2026` (258, p5.78), `ggsipu mba admission` (121, p8.54), `ipu mba fees` (902, p5.19), `ggsipu mba fees` (712, p6.16), `ip university mba fees` (470, p6.13), `ipu pg counselling 2026` (99, p3.39) | 19,692 impr, p5.39 |
| top-mba-colleges-ipu.php | title/meta/headline 2026 -> 2027; unified shell | `ipu mba colleges` (244, p4.67), `top 10 mba colleges of ip university` (173, p3.73), `ipu mba colleges rank wise` (78, p4.15), `top ipu colleges for mba` (48, p3.0) | 38,388 impr, p5.51 |
| usms-admission.php | title/meta/H1 2026 -> 2027 | `usms ipu` (3,488, p7.97), `usms` (1,403, p6.67), `usms delhi` (549, p8.84), `usms mba` (113, p6.97), `usms mba fees` (624, p4.05), `usms ipu mba fees` (285, p4.02), `university school of management studies` (488, p6.68) | 17,918 impr, p6.43 |
| mba-management-quota-ipu.php | title/meta 2026 -> 2027 | page-level only (no query in the export) | 601 impr, p30.74 |
| ipu-mba-cutoff-2025.php | session label + 2026 vacancy section; title unchanged | page-level only | 8,351 impr, p4.69 |
| maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php | unified-shell refresh, PGDM-is-AICTE statement, link to mba-vs-pgdm; title unchanged | page-level only | 3,247 impr, p9.56 |

**Cannibalisation watch: `ipu mba counselling 2026`.** The hub ranks p4.1 for it today; batch N adds
`ipu-mba-counselling-rounds-explained.php`, which targets the same intent. At +7 and +14, filter GSC by this query and
check which URL gets the impressions. If the new post takes impressions while the hub drops more than 2 positions,
that is cannibalisation, not a title effect: propose (owner approval needed) re-pointing the post's title at
"rounds explained" and adding a stronger in-body link from the post to the hub. Do not 301 or noindex either page.

Also watch the 7 new N pages for first impressions (expect weeks, not days) and `/lp/` for zero organic impressions
(they are noindex; any organic impression means the X-Robots-Tag header or meta failed).

## Control pages (untouched by Phase 1)

`GGSIPU-counselling-for-B-Tech-admission.php`, `ipu-btech-via-cuet.php`, `ipu-bba-cutoff.php`, plus control terms
`bpit` and `vips`. If these move by a similar amount in the same direction, the swing is site-wide (season, core
update), not the deploy.

## How to compare

```
python3 seo/scripts/watch_terms.py compare seo/baselines/2026-09-30-keyword-map-watch-terms.csv <new Queries.csv>
```
covers `ipu mba`, `ipu mba fees`, `usms ipu`, `usms mba fees`, `bpit`, `vips`. For the other watch terms use the
per-page exports in `seo/baselines/2026-12-wave1/` (pre-deploy) vs the same filter at +7 / +14:
```
grep -iE '^"?(ipu mba counselling 2026|ipu mba admission 2026|ggsipu mba admission|top 10 mba colleges of ip university|ipu mba colleges|usms|usms mba)"?,' <Queries.csv>
```

## Rule

Revert a W1 page if any of its watch terms (or, for page-level rows, the page's average position) worsens by more
than 2 positions or goes MISSING at +14, unless the control pages fell by a similar amount. At +7 only note the
movement; do not revert on +7 alone unless a page lost more than 5 positions or returns errors.

## Revert data

Revert target for every Phase 1 file = its content before Phase 1 = `git show e3056b1:website_download/<file>`
(what is live once stages 3/4/5 and Phase 0 are live). The deploy also writes a backup directory under
`~/ipu-prod-backups/phase1-<batch>-<timestamp>`; `bash docs/ops/rollback-stage1.sh <that dir>` restores the whole
batch (thank-you.php first). For one page only:

```
git show e3056b1:website_download/<file> > /tmp/revert/<file>    # then upload that one file (rsync -aR from /tmp/revert)
```

| Page (W1) | Before (revert target title) | After (a5a9f72) |
|---|---|---|
| mba-admission-ip-university.php | `git show e3056b1:website_download/mba-admission-ip-university.php` - IPU MBA Admission 2026 \| Programme Code 101, CAT/CMAT/CET, USMS Fee Rs.1.93L/yr | IPU MBA Admission 2027 \| ... |
| top-mba-colleges-ipu.php | `git show e3056b1:website_download/top-mba-colleges-ipu.php` - Top 10 MBA Colleges in IPU 2026 \| Fees, CAT Cutoff, Placements Ranking | ... IPU 2027 \| ... |
| usms-admission.php | `git show e3056b1:website_download/usms-admission.php` - USMS IPU Admission 2026 – MBA Programme & Placements | ... 2027 ... |
| mba-management-quota-ipu.php | `git show e3056b1:website_download/mba-management-quota-ipu.php` - MBA Management Quota Admission in IP University (GGSIPU) 2026 \| USMS, MAIT, MSIT MBA Guide | ... 2027 ... |
| ipu-mba-cutoff-2025.php | `git show e3056b1:website_download/ipu-mba-cutoff-2025.php` (title unchanged) | same title |
| maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php | `git show e3056b1:website_download/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php` (title unchanged) | same title |

A full-file revert also removes the Task 2-4 tables and the links to the N pages. If only the year label is the
problem, the smaller revert is a new commit putting the "before" title/meta/H1 back on the current file (owner
approval, then ship that one file with a fresh pinned ref).

Other batches: M (`mait-admission.php` only; msit-admission.php is unchanged from e3056b1) and `blog.php` revert to `git show e3056b1:website_download/<file>`.
New files (N pages, lp/, include partials) have no previous version; to withdraw one, delete it on the server with
the `rm -f` command the deploy printed (after removing the links: blog.php and the hub via their e3056b1 versions).

## MABS merge (after this recheck only)

`docs/ops/deploy-mabs-merge.sh` runs only after the +14 decision above, and only if the legacy MABS PGDM page was kept.
Once the merge is live, the legacy page's revert target is no longer e3056b1: roll back the merge first with
`bash docs/ops/rollback-stage1.sh <mabs-merge backup dir>` (restores the PHASE1_REF pages and the live `.htaccess`
without the 301 line), and only then apply a W1 revert. Never revert the legacy page alone while the 301 is live.
