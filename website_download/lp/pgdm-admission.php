<?php
// Paid lander (Google Ads). One page, two ad groups (owner 2026-12-26):
//   /lp/pgdm-admission.php            PGDM ads: PGDM headline, PGDM list first, leads saved as PGDM
//   /lp/pgdm-admission.php?course=mba MBA ads:  MBA headline, IPU MBA list first, leads saved as MBA
// noindex; not linked from organic pages; not in sitemap.xml. ?course= is whitelisted and never printed.
// PGDM is an AICTE-approved diploma, not a GGSIPU programme: no trust bar.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';
require_once __DIR__ . '/../include/helpers/lp-course.php';

$is_mba = ($_GET['course'] ?? '') === 'mba';

// ---- PGDM list: exams as published on each institute's own site (checked 26.12.2026). No official rank is quoted.
$pgdm_table = [
    'heading' => 'PGDM colleges in Delhi',
    'intro'   => 'AICTE-approved PGDM institutes in Delhi and the entrance scores each one says it accepts. Listed A to Z.',
    'cards'   => true,
    'rows'    => [
        ['short' => 'ASM', 'name' => 'Apeejay School of Management', 'location' => 'Dwarka Sector 8', 'exams' => ['CAT', 'XAT', 'CMAT', 'MAT', 'ATMA', 'GMAT']],
        ['short' => 'FIIB', 'name' => 'Fortune Institute of International Business', 'location' => 'Vasant Vihar', 'exams' => ['CAT', 'XAT', 'CMAT', 'MAT', 'ATMA', 'GMAT']],
        ['short' => 'JIMS Kalkaji', 'url' => '/jims-kalkaji-admission.php', 'name' => 'Jagannath International Management School', 'location' => 'Kalkaji', 'exams' => ['CAT', 'XAT', 'CMAT', 'MAT', 'ATMA']],
        ['short' => 'JIMS Rohini', 'url' => '/jims-admission.php', 'name' => 'Jagan Institute of Management Studies', 'location' => 'Rohini Sector 5', 'exams' => ['CAT', 'XAT', 'CMAT', 'MAT', 'GMAT'], 'exam_note' => 'MAT is accepted with conditions.'],
        ['short' => 'LBSIM', 'name' => 'Lal Bahadur Shastri Institute of Management', 'location' => 'Dwarka Sector 11', 'exams' => ['CAT', 'XAT', 'GMAT']],
        ['short' => 'MABS', 'url' => '/mabs-admission.php', 'name' => 'Maharaja Agrasen Business School', 'location' => 'Rohini Sector 22', 'exams' => ['CAT', 'XAT', 'CMAT', 'MAT', 'ATMA', 'GMAT']],
        ['short' => 'NDIM', 'url' => '/ndim-admission.php', 'name' => 'New Delhi Institute of Management', 'location' => 'Tughlakabad', 'exams' => ['CAT', 'XAT', 'CMAT', 'MAT', 'ATMA', 'GMAT']],
    ],
    'note'    => 'Source: each institute\'s own website, checked on 26.12.2026. Confirm the current rules, fee and last date with the institute before you apply.',
];

// ---- IPU MBA list: official GGSIPU round 3 ranks, 2026. On PGDM ads it is secondary, so it starts folded.
$mba = include __DIR__ . '/../include/data/mba-2026-official.php';
$mba_table = lp_mba_table($is_mba ? 0 : 5);
[$mba_colleges, $mba_seats] = off_count('mba');

$pgdm_exams = array_unique(array_merge(...array_column($pgdm_table['rows'], 'exams')));

$fact_pgdm = [
    ['label' => 'What a PGDM is', 'value' => 'A management diploma from an AICTE-approved institute', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide'],
    ['label' => 'When to apply for PGDM', 'value' => 'Usually about September to March, with interviews from December to April', 'source' => '/mba-vs-pgdm.php', 'source_label' => 'MBA vs PGDM guide'],
];
$fact_mba = [
    ['label' => 'How IPU MBA works', 'value' => 'GGSIPU counselling on CAT, CMAT and IPU CET scores, then CUET PG (2026-27 cycle)', 'source' => $mba['source_urls']['final_offline_2026'], 'source_label' => 'GGSIPU notice, 12.09.2026'],
    lp_quota_fact('mba'),
];

$lp = [
    'slug'        => 'pgdm-admission',
    'title'       => $is_mba ? 'MBA Colleges in Delhi 2027: IPU MBA and PGDM | Call 9899991342' : 'PGDM Admission 2027 in Delhi: College List | Call 9899991342',
    'description' => 'PGDM colleges in Delhi with accepted entrance scores, and IPU MBA colleges by official 2026 round 3 rank. Free first call.',
    'h1'          => $is_mba ? 'MBA Admission 2027 in Delhi' : 'PGDM Admission 2027 in Delhi',
    'h1_accent'   => '2027 in Delhi',
    'badges'      => $is_mba ? ['IPU MBA and PGDM', 'Official GGSIPU data', 'Free help and guidance'] : ['AICTE-approved institutes', count($pgdm_table['rows']) . ' colleges compared', 'Free help and guidance'],
    'notice'      => $is_mba ? 'In 2026, IPU MBA counselling ran from July to September. PGDM applications usually run from about September to March.' : 'PGDM applications usually run from about September to March, with interviews from December to April.',
    'stats'       => $is_mba
        ? [['value' => (string) $mba_colleges, 'label' => 'IPU colleges with MBA'], ['value' => off_inr($mba_seats), 'label' => 'IPU MBA seats in 2026-27'], ['value' => (string) count($pgdm_table['rows']), 'label' => 'PGDM colleges compared']]
        : [['value' => (string) count($pgdm_table['rows']), 'label' => 'PGDM colleges compared'], ['value' => (string) count($pgdm_exams), 'label' => 'Entrance exams accepted'], ['value' => 'Sep–Mar', 'label' => 'Usual application months']],
    'support'     => $is_mba
        ? 'One free call, two strong options: IPU MBA and PGDM. Get a college shortlist that fits your score and budget.'
        : 'Turn your CAT, XAT, CMAT or MAT score into a PGDM college shortlist on a free call.',
    'course'      => $is_mba ? 'MBA' : 'PGDM',
    'facts'       => $is_mba ? array_merge($fact_mba, $fact_pgdm) : array_merge($fact_pgdm, $fact_mba),
    'college_tables' => $is_mba ? [$mba_table, $pgdm_table] : [$pgdm_table, $mba_table],
    'tables_first'   => true,
    'faqs'        => [
        ['q' => 'Is a PGDM the same as an MBA?', 'a' => 'A PGDM is a diploma from an AICTE-approved institute, and an MBA is a university degree. A PGDM with AIU equivalence is treated as equal to an MBA. Call us and we will check it for the college you choose.'],
        ['q' => 'Can I apply for PGDM and IPU MBA in the same year?', 'a' => 'Yes. PGDM applications usually run from about September to March, while IPU MBA counselling ran from July to September in 2026. Read each institute\'s refund rules before paying a seat deposit.'],
        ['q' => 'How do you help with my admission?', 'a' => 'We help you shortlist, track deadlines and prepare your applications.'],
        ['q' => 'Is the first call free?', 'a' => 'Yes. The first call is free.'],
    ],
    'process'     => $is_mba ? null : [
        ['Fill the form', 'Apply to each institute you like with your entrance score.'],
        ['Attend the selection round', 'Shortlisted students are called by the institute, usually for an interview.'],
        ['Pay the fee', 'Accept your offer and pay the fee by the institute\'s date.'],
        ['Report to the college', 'Submit your original documents and complete the admission.'],
    ],
    'organic_url'    => '/mba-vs-pgdm.php',
    'organic_label'  => 'Read the full MBA vs PGDM guide',
    'show_trust_bar' => $is_mba,
];
include __DIR__ . '/../include/templates/paid-lander.php';
