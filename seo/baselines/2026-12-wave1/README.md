# Wave-1 year switch baseline (MBA/PGDM, Dec 2026)

Put the owner's Google Search Console export here **before** the wave-1 deploy, so the
switch can be measured against it.

Pages switched (session labels 2026 -> 2027; URLs unchanged):

- /mba-admission-ip-university.php
- /mba-management-quota-ipu.php
- /top-mba-colleges-ipu.php
- /usms-admission.php
- /ipu-mba-cutoff-2025.php (session label only; title still describes 2025 data)
- /maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php (related-link label only)

Export wanted (GSC > Performance > Search results, last 3 months, filter Page = each URL):

- `Queries.csv` and `Pages.csv` per page (clicks, impressions, CTR, position)
- name files `<page-slug>-queries.csv` / `<page-slug>-pages.csv`

Compare 2 and 4 weeks after deploy. Code commit: see `git log -- tests/test_season_wave1.py`.
