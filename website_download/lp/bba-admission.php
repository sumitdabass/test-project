<?php
// Paid lander (Google Ads, BBA ads). noindex; not linked from organic pages; not in sitemap.xml.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';
require_once __DIR__ . '/../include/helpers/lp-course.php';

[$n, $seats] = off_count('bba');
$lp = [
    'slug'        => 'bba-admission',
    'title'       => 'BBA Admission in IP University 2027 | Call 9899991342',
    'description' => 'IPU BBA admission 2027 through the GGSIPU CET: colleges by 2026 closing rank, tuition and seats from official lists. Free first call.',
    'h1'          => 'BBA Admission in IP University 2027',
    'h1_accent'   => 'IP University 2027',
    'badges'      => ['Through GGSIPU CET', 'Official GGSIPU data', 'Free help and guidance'],
    'support'     => 'Start your business career at a NAAC A++ university. Get your BBA college shortlist and CET plan on a free call.',
    'notice'      => 'Start early for CET 2027. Last year the form closed on 11 April and tests were scheduled from 25 April to 23 May.',
    'course'      => 'BBA',
    'stats'       => [['value' => (string) $n, 'label' => 'IPU colleges with BBA'], ['value' => off_inr($seats), 'label' => 'BBA seats in 2025-26'], ['value' => '50%', 'label' => 'Minimum marks in Class 12']],
    'college_tables' => [lp_rank_table('bba', 'bba', 'BBA', 'BBA', 'GGSIPU CET rank')],
    'tables_first' => true,
    'facts'       => [
        lp_fact('Entrance test', 'GGSIPU CET first, then CUET for the remaining seats (2026-27 cycle)', LP_UG . 'ch01.pdf', 'UG Brochure 2026-27, Ch 1'),
        lp_fact('Last date in 2026', 'CET registration closed on 11 April 2026', LP_GGSIPU . '04/202604101558809269.pdf', 'GGSIPU notice, 10.04.2026'),
        lp_quota_fact('bba'),
        lp_seat_fee_fact(true),
    ],
    'faqs'        => lp_common_faqs('BBA', [
        ['q' => 'Which test do I need for BBA in IPU?', 'a' => 'The GGSIPU CET is the main route. In 2026-27, CUET scores were used for the seats that remained after the CET list, so sitting for both gives you two chances.'],
        ['q' => 'What marks do I need in Class 12?', 'a' => 'At least 50% in aggregate and a pass in English, under the 2026-27 brochure.'],
        lp_counselling_faq('BBA', '2 July'),
    ]),
    'organic_url'    => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php',
    'organic_label'  => 'Read the full IPU BBA admission guide',
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
