#!/usr/bin/env python3
"""Rebuild the fixed part of llms.txt from the site itself.

Short answers come from the rendered pages and seats/fees from api/agent-data.php, so llms.txt says what the
pages say. The "## IPU News" part (written by scripts/build-news.php) is kept as it is.
Usage: serve website_download locally, then: python3 scripts/build-llms.py http://localhost:8123 website_download/llms.txt [YYYY-MM-DD]
"""
import datetime, html, json, re, sys
from concurrent.futures import ThreadPoolExecutor
from urllib.request import urlopen

base, out = sys.argv[1].rstrip('/'), sys.argv[2]
day = sys.argv[3] if len(sys.argv) > 3 else datetime.date.today().isoformat()
get = lambda path: urlopen(base + path, timeout=30).read().decode('utf-8')
data = json.loads(get('/api/agent-data.php?action=all'))['data']
text = lambda s: re.sub(r'\s+([.,])', r'\1', re.sub(r'\s+', ' ', html.unescape(re.sub('<[^>]+>', ' ', s)))).strip()

def answer(path):
    m = re.search(r'Short answer:</strong>(.*?)</p>', get(path), re.S)
    return re.sub(r' The tables? below [^.]*\.', '', text(m[1])) if m else ''

def inr(n):
    s = str(n)
    if len(s) <= 3: return s
    head, tail = s[:-3], s[-3:]
    return re.sub(r'(?<=\d)(?=(\d\d)+$)', ',', head) + ',' + tail

GUIDES = [
    ('IPU admission guide', '/ipu-admission-guide.php'), ('IPU courses, with exam, cutoff and college links', '/ipu-courses.php'), ('IPU counselling', '/ipu-counselling.php'),
    ('Management quota', '/IP-University-management-quota-admission-eligibility-criteria.php'),
]
CUTS = [
    ('B.Tech cutoff (JEE Main ranks)', '/ipu-btech-cutoff-2025.php'), ('MBA cutoff', '/ipu-mba-cutoff-2025.php'), ('BBA cutoff', '/ipu-bba-cutoff.php'),
    ('B.Com cutoff', '/ipu-bcom-cutoff-2025.php'), ('BJMC cutoff', '/ipu-bjmc-cutoff-2025.php'), ('BA LLB and BBA LLB cutoff (CLAT ranks)', '/ipu-law-cutoff-2025.php'),
    ('BA LLB cutoff, all categories', '/ipu-ba-llb-cutoff.php'), ('BA Economics cutoff', '/ipu-ba-economics-cutoff-2025.php'), ('MAIT cutoff', '/mait-cutoff.php'), ('MSIT cutoff', '/msit-cutoff.php'),
]
OTHER = [
    ('Top MBA colleges', '/top-mba-colleges-ipu.php'), ('Top B.Tech colleges in Delhi', '/top-btech-colleges-delhi.php'), ('Top BBA colleges', '/top-bba-colleges-ipu.php'),
    ('Top B.Com colleges', '/top-bcom-colleges-ipu.php'), ('Top law colleges', '/top-law-colleges-ipu.php'), ('All IPU colleges', '/ipu-colleges-list.php'),
    ('IPU colleges in Dwarka', '/ipu-colleges-in-dwarka.php'), ('B.Tech management quota', '/btech-management-quota-ipu.php'), ('BBA management quota', '/bba-management-quota-ipu.php'),
    ('BA LLB management quota', '/ballb-management-quota-ipu.php'), ('CUET route for vacant seats', '/cuet-admission-ipu.php'), ('MAIT fees and courses', '/mait-delhi-fees-courses-placements.php'),
    ('MAIMS fees and courses', '/maims-delhi-fees-courses.php'), ('Helpline and contact', '/ipu-helpline-contact-number.php'),
]
L = ['# ipu.co.in: IP University (GGSIPU) admission guide', '',
     '> Admission guidance service by IPU Admission for students applying to Guru Gobind Singh Indraprastha University (GGSIPU, IP University), Delhi.', '',
     f'Last updated: {day}', 'Phone: +91-9899991342 (free first call, Mon-Sat, 9 AM - 7 PM)', 'Email: admission@ipu.co.in',
     'Data for software: https://ipu.co.in/api/agent-data.php?action=all (JSON)', '',
     '## Session status', '', '- The 2026-27 admission cycle is over. Seats, cutoffs and fees below are the latest official ones.']
for e in data['admission_timeline']:
    L.append(f"- {e['event']}: {e['timeline']}")
L += ['', '## Rules that are often reported wrongly', '',
      '- BBA, B.Com, BJMC, BCA, BA English and BA Economics: GGSIPU CET ranks are used first. CUET is used only for seats left vacant.',
      '- BA LLB and BBA LLB: CLAT first, then CUET for vacant seats. There is no GGSIPU CET for these courses.',
      '- B.Tech: JEE Main first, then CUET for vacant seats. MBA: CAT, then CMAT, then GGSIPU CET, then CUET PG.',
      '- BBA, B.Com, BJMC, BCA, BA English and BA Economics are four-year courses.',
      '- The 5% relaxation in marks is for SC, ST, defence and PwD candidates. The brochure does not give it to OBC candidates.',
      '- Management quota is up to 10% of seats, in private unaided colleges only, filled on a merit list. University schools have none.',
      '- GGSIPU publishes closing ranks, not percentiles or scores.', '', '## Courses', '']
with ThreadPoolExecutor(8) as ex:
    paths = [c['page'][len('https://ipu.co.in'):] for c in data['courses']] + [p for _, p in GUIDES + CUTS]
    answers = dict(zip(paths, ex.map(answer, paths)))
for c in data['courses']:
    p = c['page'][len('https://ipu.co.in'):]
    L += [f"### {c['name']} (programme code {c['programme_code']})", f"URL: {c['page']}", f"Duration: {c['duration']}. Entrance order: {c['entrance_order']}."]
    if answers[p]: L.append('Summary: ' + answers[p])
    else: L.append('Eligibility: ' + c['eligibility'] + '.')
    L.append('')
for title, rows in (('Admission guides', GUIDES), ('Cutoffs', CUTS)):
    L += ['## ' + title, '']
    for t, p in rows: L.append(f'- [{t}](https://ipu.co.in{p})' + (': ' + answers[p] if answers[p] else ''))
    L.append('')
L += ['## Comparisons and other pages', ''] + [f'- [{t}](https://ipu.co.in{p})' for t, p in OTHER] + ['', '## Colleges', '',
      'Seats are from the GGSIPU 2026-27 seat lists, except BBA, which is from the 2025-26 list. Tuition is per year, before university charges. The source and year are given with each college.', '']
for c in data['colleges']:
    L += [f"### {c['name']}", f"URL: https://ipu.co.in{c['page']}", f"Location: {c['location']}"]
    seats, fees = c.get('seats'), c.get('tuition_per_year_rs')
    L.append('Courses and seats: ' + ', '.join(f'{k} ({inr(v)})' for k, v in seats.items()) if seats else 'Courses: ' + ', '.join(c['courses']))
    if fees: L.append(f"Tuition per year ({c['tuition_source']}): " + ', '.join(f'{k} Rs. {inr(v)}' for k, v in fees.items()))
    L.append('')
old = open(out, encoding='utf-8').read()
news = old[old.index('## IPU News'):] if '## IPU News' in old else ''
open(out, 'w', encoding='utf-8').write('\n'.join(L) + '\n' + news)
