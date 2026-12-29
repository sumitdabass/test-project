# Change the admission year (once a year, normally December)

1. In `website_download/include/season.php` set `ADM_YEAR` and `ADM_YEAR_END` (for 2028-29: `'2028'` and `'29'`).
   Titles, headings, menus, exam names, FAQ questions and link names on every page follow.
2. Run `php scripts/admission-year-check.php`. It lists each line that still names the old year, with file and line number,
   and each line where the new year now stands beside an older one (such as "Cutoff 2026 for 2028 admission").
3. Go through that list by hand. These never change on their own, because each needs a real figure or a real date:
   - "the brochure / dates / fee are not out yet" sentences and the exam dates beside them
   - fees and seats (GGSIPU notices), and the cutoff pages once new closing ranks are published
   - the tentative MBA calendar (`include/data`, `mba_timeline`)
   - `api/agent-data.php`, `.well-known/ai.json`, `AI_AGENT_README.md`, and `llms.txt` (built by `scripts/build-llms.py`)
4. Leave as they are: past cutoffs and dates, news posts, and every page address, even one with a year in it.
5. Page titles change with step 1. If a Google title test is running, wait for it to finish first.
6. Upload `season.php` before any page that uses it, and push to main at the same time (the nightly Site watch compares both).
