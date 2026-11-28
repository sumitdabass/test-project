# Decision memo: two MABS pages (consolidate or keep both)

Prepared 2026-11-27 for the owner (Phase 1, Task 4). **Option C approved by the owner 2026-11-28; built and committed locally (ac89a5c), NOT deployed** (see "What was done" at the end). The 301 and the title change on `mabs-admission.php` are owner-gated (class C in `docs/seo/audits/2026-11-27/mba-pgdm-seo.md` §5).

## The two pages

| | Legacy PGDM page | `mabs-admission.php` |
|---|---|---|
| URL | `/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php` | `/mabs-admission.php` |
| GSC, 16 months to 2026-09-30 | **16 clicks, 3,247 impr, CTR 0.49%, pos 9.56** | 2 clicks, 607 impr, CTR 0.33%, pos 11.78 |
| Size | ~454 body words (615 in the crawl) | ~1,115 words |
| In sitemap | no (Task 8 adds it through the live-patch list) | yes |
| JSON-LD | none | CollegeOrUniversity, FAQ 5/5, BreadcrumbList |
| Inbound links (files on disk today) | `ipu-colleges-list.php`, `maims-delhi-fees-courses.php` | `don-bosco-admission.php`, `ndim-admission.php`, `sgtbimit-admission.php`, `llms.txt` (2 entries) |
| State after Task 4 | unified shell, no IPU trust bar, sourced "What a PGDM is" section, link to `/mba-vs-pgdm.php` | unchanged |

Metrics: `docs/seo/audits/2026-11-27/mba-pgdm-seo.md` (§2 page map, §0 finding 3), from the GSC export to 2026-09-30. They are measured, not estimated.

## What each page actually says

The plan assumed `mabs-admission.php` might cover MABS's IPU-affiliated programmes. **It does not.** It describes the same thing as the legacy page, the institute's own PGDM:
- H1: "MABS Admission 2026 – Maharaja Agrasen Business School PGDM".
- Body: "AICTE-approved PGDM programme", with admission "independent of the IPU counselling system" (CAT / MAT / XAT / CMAT / ATMA).
- There is no IPU programme on it anywhere.

MABS also does not appear on GGSIPU's official 2026 MBA (code 101) vacancy list (24 rows, 12.09.2026, held in `website_download/include/data/mba-2026-official.php`). **[INFERENCE]** MABS runs PGDM only, so there is no separate IPU-programme intent for a second page to serve.

So the two URLs compete for one intent: "MABS" / "MABS PGDM" / "MABS admission".

Problems on `mabs-admission.php` that need fixing whatever is decided:
- The title says "IPU PGDM Business School". PGDM is an AICTE diploma, not an IPU programme.
- The page states "recognised by the Association of Indian Universities (AIU)" in its body and in its FAQ JSON-LD. The research says this needs checking on aiu.ac.in, and it has not been checked.
- The address is given as "PSP Area, Rohini". The research (Careers360) gives "Rohini Sec-22". The institute should confirm which is right.

## Options

**A. Keep both and cross-link (no redirect).**
- The legacy page stays the main MABS page.
- `mabs-admission.php` gets a link to the legacy page, and its 3 inbound links plus llms.txt are pointed at the legacy URL.
- The title of `mabs-admission.php` is corrected.
- Risk: lowest. Cost: the two pages keep splitting impressions, and the weaker one keeps a misleading title until it is fixed.

**B. Give each page its own intent (legacy = PGDM, `mabs-admission.php` = IPU-affiliated programmes).**
- Not viable. MABS has no IPU programme to describe (see above). Rewriting the page around something that does not exist would be inaccurate.

**C. Merge, then 301 `mabs-admission.php` to the legacy URL. (recommended)**
1. Move the useful content of `mabs-admission.php` into the legacy page, **below** the existing content, only after checking each fact against a source: specialisations, the admission process, facilities, and the FAQ. Drop the AIU claim unless it is verified on aiu.ac.in.
2. Add BreadcrumbList and FAQPage JSON-LD to the legacy page. It has none today, so this is new schema and does not change any existing schema.
3. Repoint the 3 internal links and both llms.txt entries to the legacy URL.
4. In the sitemap, swap `mabs-admission.php` out for the legacy URL. The legacy URL itself goes in with Task 8.
5. Add **one** 301 line to `.htaccess`, an additive edit (never a wholesale replacement): `mabs-admission.php` to the legacy URL.
- Risk: low.
  - The redirect source has 2 clicks in 16 months.
  - The target keeps its URL, title and H1, and has 5x the impressions and the better position.
  - Rollback is to delete the one `.htaccess` line.

## Recommendation

**Option C, done after the Phase 1 deploy (Task 8) is live and before mid-December.**

Why:
- The research puts PGDM enquiries at their peak from December to March (`mba-pgdm-market.md` §2.4). One strong MABS page should be in place for that window rather than two half-pages splitting it.
- The page that is kept is the one with the impressions (3,247 at 9.56 against 607 at 11.78).
- Nothing on the ranking page changes except additions below its existing content.

If you do not want a redirect, use Option A, but still fix the "IPU PGDM" title on `mabs-admission.php`. That title change is also owner-gated.

Before step 1 of Option C, measure: take a GSC snapshot of both URLs (queries + pages, last 3 months) and save it to `seo/baselines/2026-12-wave1/`. Then compare again 4 weeks after the redirect.

## Not decided here (open facts)

- **MABS fee.** Careers360's 2027 page says Rs 8.9 lakh, another snippet says Rs 12.98 lakh. Neither is official, so neither page quotes a fee. The institute needs to confirm it.
- **Existing unsourced claims on the legacy page.** These were left untouched under the SEO-safety rule: the first-batch packages (Rs 5 / 8 / 15 / 22 LPA), the "Rs 1.2 Crore" group package, and "Google, Amazon, Meta" in the FAQ. They should be verified or removed in the merge pass. Removing them is an owner decision.

## Owner sign-off

- [x] Option C approved (merge + 301 `mabs-admission.php` -> legacy URL), approved by owner 2026-11-28 (chat) / [ ] Option A instead (keep both, cross-link, fix title)
- [ ] Title fix on `mabs-admission.php` approved (remove "IPU") (moot under Option C: the page is 301'd and its title is no longer served)

Signed: ______________________ (Sumit)   Date: ____________

## What was done (2026-11-28, Option C)

Commit ac89a5c (content) and the deploy-script commit after it. Nothing is deployed.

- **Legacy page** (`maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php`): head (title, meta
  description, canonical), H1-H3 and the first 200 words are byte-identical to `PHASE1_REF` a5a9f72. Three sections are
  appended at the end of `.ipu-body__rest`, below the existing PGDM section: "MABS PGDM at a glance (2027-29 batch)",
  "MABS PGDM eligibility and admission process", "MABS campus and facilities", plus a phone-first CTA (9899991342, then
  the enquiry form). Each fact was checked on [mabs.ac.in](https://mabs.ac.in/) and
  [mabs.ac.in/admissions](https://mabs.ac.in/admissions/) on 28 Nov 2026 and the page cites them. Still one form.
- **New JSON-LD**: FAQPage (6 questions, `faq-section.php`) and BreadcrumbList (Home > MBA vs PGDM > MABS PGDM).
- **Links**: the related cards on `don-bosco-admission.php`, `ndim-admission.php`, `sgtbimit-admission.php` (their
  "BBA and management courses" description was wrong too: now "AICTE-approved PGDM at MABS Rohini (not an IPU
  programme)"), both `llms.txt` entries, and the two entries in `api/agent-data.php` now point at the legacy URL.
- **Sitemap**: the repo `sitemap.xml` swaps the `mabs-admission.php` entry for the legacy URL.
- **.htaccess**: one line, `RewriteRule ^mabs-admission\.php$ /maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php [L,R=301]`,
  in the existing 301 block. `mabs-admission.php` stays on disk.
- **Deploy**: `docs/ops/deploy-mabs-merge.sh` (refuses unless Phase 1 W1 is live at `PHASE1_REF`; patches the LIVE
  .htaccess with the one line, never uploads the repo copy). Sitemap: `docs/ops/patch-live-sitemap-mabs.sh` or a merge
  to main. llms.txt: merge to main or a live patch.

Dropped from `mabs-admission.php` (not carried over):
- "Recognised by the Association of Indian Universities (AIU)": MABS is not in AIU's PGDM Institution List (June 2026,
  aiu.ac.in) as text-searched on 28 Nov 2026. The FAQ only tells readers to check the AIU list.
- "PSP Area, Rohini": the institute gives Maharaja Agrasen Chowk, Plot No. 1, Sector 22, Rohini, Delhi 110086.
- "Maharaja Agrasen Education Society": the institute names MATES (Maharaja Agrasen Technical Education Society).
- The specialisation list (International Business, the old "Business Analytics" set): replaced by the institute's list.
- Generic placement-cell, recruiter-sector and facility copy that the institute's site does not state; any fee.
- The selection weightage percentages (the published figures do not add up to 100), described in words instead.

Still open (owner decision, untouched): the legacy page's first-batch packages (Rs 5 / 8 / 15 / 22 LPA), the
"Rs 1.2 Crore" group package, "Google, Amazon, Meta" in its FAQ, and the group "Consistent top placements" line. (Its "10-acre campus" matches the
institute's "10+ acres".)

## Owner follow-up 2026-11-28 (chat "ok")

- Fee added to the merged block: Rs 8,90,000 for two years (PGDM 2027-29), application fee Rs 1,200, source mabs.ac.in/admissions.
- Unsourced claims on the legacy page replaced with the institute's published figures (mabs.ac.in/placements, PGDM 2024-26 batch):
  90.4% placed, average Rs 8.05 LPA, median Rs 7.1 LPA, highest Rs 13.96 LPA. Removed: Rs 5/8/15/22 LPA, "Rs 1.2 Crore",
  "Consistent top placements for 3+ years", "global MNCs", and "Google, Amazon, Meta" (Google and Meta are not on the
  official recruiter list). H3 headings are unchanged. These edits ship with deploy-mabs-merge.sh (after the W1 +14 recheck).
