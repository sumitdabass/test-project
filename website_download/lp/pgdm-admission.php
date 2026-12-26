<?php
// Paid lander (Google Ads). One page, two ad groups (owner 2026-12-26):
//   /lp/pgdm-admission.php            PGDM ads: PGDM headline, PGDM list first, leads saved as PGDM
//   /lp/pgdm-admission.php?course=mba MBA ads:  MBA headline, IPU MBA list first, leads saved as MBA
// noindex; not linked from organic pages; not in sitemap.xml. ?course= is whitelisted and never printed.
// PGDM is an AICTE-approved diploma, not a GGSIPU programme: no trust bar.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';

$is_mba = ($_GET['course'] ?? '') === 'mba';

// ---- PGDM list: exams as published on each institute's own site (checked 26.12.2026). No official rank is quoted.
$pgdm_table = [
    'heading' => 'PGDM colleges in Delhi',
    'intro'   => 'AICTE-approved PGDM institutes in Delhi and the entrance scores each one says it accepts. Listed A to Z, not by rank.',
    'columns' => ['College', 'Location', 'Entrance scores accepted'],
    'rows'    => [
        ['Apeejay School of Management (ASM)', 'Dwarka Sector 8', 'CAT, XAT, CMAT, MAT, ATMA, GMAT'],
        ['Fortune Institute of International Business (FIIB)', 'Vasant Vihar', 'CAT, XAT, CMAT, MAT, ATMA, GMAT'],
        ['Jagan Institute of Management Studies (JIMS), Rohini', 'Rohini Sector 5', 'CAT, XAT, CMAT, GMAT; MAT with conditions'],
        ['Jagannath International Management School (JIMS), Kalkaji', 'Kalkaji', 'CAT, XAT, CMAT, MAT, ATMA'],
        ['Lal Bahadur Shastri Institute of Management (LBSIM)', 'Dwarka Sector 11', 'CAT, XAT, GMAT'],
        ['Maharaja Agrasen Business School (MABS)', 'Rohini Sector 22', 'CAT, XAT, CMAT, MAT, ATMA, GMAT'],
        ['New Delhi Institute of Management (NDIM)', 'Tughlakabad Institutional Area', 'CAT, XAT, CMAT, MAT, ATMA, GMAT'],
    ],
    'note'    => 'Source: each institute\'s own website, checked on 26.12.2026. Confirm the current rules, fee and last date with the institute before you apply. We are independent and not affiliated with any institute listed here.',
];

// ---- IPU MBA list: official GGSIPU data only. 2025 closing rank first, then fewest seats left vacant in 2026.
$mba = include __DIR__ . '/../include/data/mba-2026-official.php';
$vacant = [];
foreach ($mba['vacancy_2026_09_12'] as $r) {
    $inst = str_replace(' (2nd Shift)', '', $r['institute']);
    $vacant[$inst] = ($vacant[$inst] ?? 0) + $r['vacant'];
}
$closing = [];
$full = ['USMS' => 'University School of Management Studies', 'MAIT' => 'Maharaja Agrasen Institute of Technology'];
foreach ($mba['closing_ranks_2025'] as $r) {
    if ($r['programme'] === 'MBA') { $closing[$full[$r['institute']]] = [$r['exam'] . ' rank ' . number_format($r['rank']), $r['institute']]; }
}
$names = array_keys($vacant);
usort($names, static fn($a, $b) => [isset($closing[$b]), $vacant[$a], $a] <=> [isset($closing[$a]), $vacant[$b], $b]);
$mba_rows = [];
foreach (array_slice($names, 0, 10) as $i => $n) {
    $mba_rows[] = [(string) ($i + 1), $n . (isset($closing[$n]) ? ' (' . $closing[$n][1] . ')' : ''), $closing[$n][0] ?? 'Not published', (string) $vacant[$n]];
}
$mba_table = [
    'heading' => 'Top 10 IPU MBA colleges, by demand',
    'intro'   => 'GGSIPU does not publish a college ranking, so this order uses its own admission data: colleges with an official 2025 closing rank come first, then those with the fewest MBA seats left in 2026.',
    'columns' => ['Rank', 'College', '2025 closing rank', 'Seats left, 12.09.2026'],
    'rows'    => $mba_rows,
    'note'    => 'All MBA programmes of an institute added together, after the online rounds. The rank is our own order, not a GGSIPU ranking.',
    'source'  => $mba['source_urls']['vacancy_2026'],
    'source_label' => 'GGSIPU vacancy list, 12.09.2026 (PDF)',
];

$fact_pgdm = [
    ['label' => 'What a PGDM is', 'value' => 'A diploma from an AICTE-approved institute, not an IPU degree', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide'],
    ['label' => 'When to apply for PGDM', 'value' => 'Usually about September to March, with interviews from December to April', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide'],
];
$fact_mba = [
    ['label' => 'How IPU MBA works', 'value' => 'GGSIPU counselling on CAT, CMAT and IPU CET scores, with CUET PG last (2026-27 cycle)', 'source' => $mba['source_urls']['final_offline_2026'], 'source_label' => 'GGSIPU notice, 12.09.2026'],
    ['label' => 'IPU MBA seats left in 2026', 'value' => array_sum($vacant) . ' seats were vacant on 12.09.2026, after the online rounds', 'source' => $mba['source_urls']['vacancy_2026'], 'source_label' => 'GGSIPU vacancy list'],
];

$lp = [
    'slug'        => 'pgdm-admission',
    'title'       => $is_mba ? 'MBA Colleges in Delhi 2027: IPU MBA and PGDM | Call 9899991342' : 'PGDM Admission 2027 in Delhi: College List | Call 9899991342',
    'description' => 'PGDM colleges in Delhi with accepted entrance scores, and IPU MBA colleges ordered by official admission data. Independent guidance, free first call.',
    'h1'          => $is_mba ? 'MBA Admission 2027 in Delhi' : 'PGDM Admission 2027 in Delhi',
    'support'     => $is_mba
        ? 'See the IPU MBA colleges in order, and the PGDM colleges in Delhi with the scores they accept. Free first call.'
        : 'See the PGDM colleges in Delhi and which scores they accept, plus the IPU MBA colleges in order. Free first call.',
    'course'      => $is_mba ? 'MBA' : 'PGDM',
    'facts'       => $is_mba ? array_merge($fact_mba, $fact_pgdm) : array_merge($fact_pgdm, $fact_mba),
    'college_tables' => $is_mba ? [$mba_table, $pgdm_table] : [$pgdm_table, $mba_table],
    'tables_first'   => true,
    'faqs'        => [
        ['q' => 'Is this the official GGSIPU office?', 'a' => 'No. This is an independent admission guidance service, not affiliated with GGSIPU or any institute listed here. PGDM is not a GGSIPU programme.'],
        ['q' => 'Is a PGDM the same as an MBA?', 'a' => 'Not automatically. A PGDM is a diploma from an AICTE-approved institute. Whether it counts as equal to an MBA depends on AIU equivalence for that programme, so check it before you pay a fee.'],
        ['q' => 'Can I apply for PGDM and IPU MBA in the same year?', 'a' => 'Yes. PGDM applications usually run from about September to March, while IPU MBA counselling ran from July to September in 2026. Read each institute\'s refund rules before paying a seat deposit.'],
        ['q' => 'Can you guarantee a seat?', 'a' => 'No. PGDM institutes select their own students, and IPU MBA seats are allotted by GGSIPU counselling. We help you shortlist, track deadlines and prepare your applications.'],
        ['q' => 'Do I pay for the first call?', 'a' => 'No. The first call is free.'],
    ],
    'organic_url'    => '/mba-vs-pgdm.php',
    'organic_label'  => 'Read the full MBA vs PGDM guide',
    'show_trust_bar' => false,
];
include __DIR__ . '/../include/templates/paid-lander.php';
