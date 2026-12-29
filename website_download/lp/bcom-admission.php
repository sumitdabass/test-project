<?php require_once __DIR__ . '/../include/season.php';
// Paid lander (Google Ads, B.Com ads). noindex; not linked from organic pages; not in sitemap.xml.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';
require_once __DIR__ . '/../include/helpers/lp-course.php';

[$n, $seats] = off_count('bcom');
$lp = [
    'slug'        => 'bcom-admission',
    'title'       => ('B.Com Admission in IP University ' . ADM_YEAR . ' | Call 9899991342'),
    'description' => ('IPU B.Com admission ' . ADM_YEAR . ' through the GGSIPU CET: colleges by 2026 closing rank, tuition and seats from official lists. Free first call.'),
    'h1'          => ('B.Com Admission in IP University ' . ADM_YEAR),
    'h1_accent'   => ('IP University ' . ADM_YEAR),
    'support'     => 'Admission through the GGSIPU CET. Last year the form closed on 11 April.',
    'course'      => 'B.Com',
    'stats'       => [['value' => (string) $n, 'label' => 'IPU colleges with B.Com'], ['value' => off_inr($seats), 'label' => 'B.Com seats in 2026-27'], ['value' => '50%', 'label' => 'Minimum marks in Class 12']],
    'college_tables' => [lp_rank_table('bcom', 'bcom', 'B.Com (H)', 'B.Com', 'GGSIPU CET rank')],
    'tables_first' => true,
    'facts'       => [
        lp_fact('Entrance test', 'GGSIPU CET first, then CUET for the remaining seats (2026-27 cycle)', LP_UG . 'ch01.pdf', 'UG Brochure 2026-27, Ch 1'),
        lp_fact('Last date in 2026', 'CET registration closed on 11 April 2026', LP_GGSIPU . '04/202604101558809269.pdf', 'GGSIPU notice, 10.04.2026'),
        lp_quota_fact('bcom'),
        lp_seat_fee_fact(false),
    ],
    'faqs'        => lp_common_faqs('B.Com', [
        ['q' => 'Which test do I need for B.Com in IPU?', 'a' => 'The GGSIPU CET is the main route. In 2026-27, CUET scores were used for the seats that remained after the CET list, so sitting for both gives you two chances.'],
        ['q' => 'What marks do I need in Class 12?', 'a' => 'At least 50% in aggregate with a pass in five subjects, under the 2026-27 brochure.'],
        lp_counselling_faq('B.Com', '30 June'),
    ]),
    'organic_url'    => '/bcom-admission-ipu.php',
    'organic_label'  => 'Read the full IPU B.Com admission guide',
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
