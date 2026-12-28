<?php
// Paid lander (Google Ads, B.Tech ads). noindex; not linked from organic pages; not in sitemap.xml.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';
require_once __DIR__ . '/../include/helpers/lp-course.php';

[$n, $seats] = off_count('btech');
$table = lp_rank_table('btech', 'btech', 'Computer Science & Engineering (CSE)', 'B.Tech CSE', 'JEE Main rank');
$lp = [
    'slug'        => 'btech-admission',
    'title'       => 'B.Tech Admission in IP University 2027 | Call 9899991342',
    'description' => 'IPU B.Tech admission 2027 through JEE Main: CSE colleges by 2026 closing rank, tuition and seats from official GGSIPU lists. Free first call.',
    'h1'          => 'B.Tech Admission in IP University 2027',
    'h1_accent'   => 'IP University 2027',
    'badges'      => ['Through JEE Main 2027', 'Official GGSIPU data', 'Free help and guidance'],
    'support'     => 'Your JEE Main rank can open more doors than you think. Share it and see the IPU colleges and branches that fit, on a free call.',
    'notice'      => 'JEE Main 2027 Session 1 runs from 20 to 28 January 2027. Session 2 is in April.',
    'course'      => 'B.Tech',
    'stats'       => [['value' => (string) $n, 'label' => 'IPU colleges with B.Tech'], ['value' => off_inr($seats), 'label' => 'B.Tech seats in 2026-27'], ['value' => off_inr(lp_quota_seats('btech')), 'label' => 'Management quota seats']],
    'college_tables' => [$table],
    'tables_first' => true,
    'facts'       => [
        lp_fact('Entrance test', 'JEE Main Paper 1 first, then CUET for the remaining seats (2026-27 cycle)', LP_UG . 'ch01.pdf', 'UG Brochure 2026-27, Ch 1'),
        lp_fact('Eligibility', 'Class 12 with Maths and at least 55% in Physics, Chemistry and Maths together, plus a pass in English. Some branches accept another subject in place of Chemistry', LP_UG . 'ch02.pdf', 'UG Brochure 2026-27, Ch 2'),
        lp_quota_fact('btech'),
        lp_seat_fee_fact(true),
    ],
    'faqs'        => lp_common_faqs('B.Tech', [
        ['q' => 'Can I get B.Tech in IPU without JEE Main?', 'a' => 'Yes, through CUET, for the seats that remain after the JEE Main list. This was the 2026-27 rule; the 2027-28 brochure will confirm it.'],
        lp_counselling_faq('B.Tech', '2 July'),
        ['q' => 'Do other branches close at a lower or higher rank than CSE?', 'a' => 'At most colleges, CSE closes first and branches such as Mechanical or Civil stay open for students with a much larger rank number. Call us with your rank and we will check each branch in the official list.'],
    ]),
    'organic_url'    => '/IPU-B-Tech-admission-2026.php',
    'organic_label'  => 'Read the full IPU B.Tech admission guide',
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
