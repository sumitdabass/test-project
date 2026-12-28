<?php
// Paid lander (Google Ads, BJMC ads use the plain URL, BA Economics ads ?course=eco, BA English ads ?course=eng). noindex; not linked from organic pages; not in sitemap.xml.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';
require_once __DIR__ . '/../include/helpers/lp-course.php';

$variants = [
    'jmc' => ['BJMC', 'BA (JMC)', '/guide-to-bjmc-colleges-under-ip-university.php', 'At least 50% in aggregate and a pass in English, under the 2026-27 brochure.', 'Start your media career at a NAAC A++ university.'],
    'eco' => ['BA Economics', 'BA Economics', '/ba-economics-admission-ipu.php', 'At least 50% in aggregate with English as a compulsory subject, under the 2026-27 brochure.', 'Study economics at a NAAC A++ university in Delhi.'],
    'eng' => ['BA English', 'BA English', '/ba-english-admission-ipu.php', 'At least 50% in aggregate, under the 2026-27 brochure.', 'Study English literature at a NAAC A++ university in Delhi.'],
];
$code = $_GET['course'] ?? '';
$code = (is_string($code) && isset($variants[$code])) ? $code : 'jmc';      // whitelisted, never printed
[$name, $label, $organic, $marks, $pitch] = $variants[$code];
[$n, $seats] = off_count($code);

$lp = [
    'slug'        => 'bjmc-ba-admission',
    'title'       => $name . ' Admission in IP University 2027 | Call 9899991342',
    'description' => 'IPU ' . $name . ' admission 2027 through the GGSIPU CET: colleges by 2026 closing rank, tuition and seats from official lists. Free first call.',
    'h1'          => $name . ' Admission in IP University 2027',
    'h1_accent'   => 'IP University 2027',
    'badges'      => ['Through GGSIPU CET', 'Official GGSIPU data', 'Free help and guidance'],
    'support'     => $pitch . ' Get your college shortlist and CET plan on a free call.',
    'notice'      => 'Start early for CET 2027. Last year the form closed on 11 April and tests were scheduled from 25 April to 23 May.',
    'course'      => $name,
    'stats'       => [['value' => (string) $n, 'label' => 'IPU colleges with ' . $name], ['value' => off_inr($seats), 'label' => $name . ' seats in 2026-27'], ['value' => '50%', 'label' => 'Minimum marks in Class 12']],
    'college_tables' => [lp_rank_table($code, $code, $label, $name, 'GGSIPU CET rank')],
    'tables_first' => true,
    'facts'       => [
        lp_fact('Entrance test', 'GGSIPU CET first, then CUET for the remaining seats (2026-27 cycle)', LP_UG . 'ch01.pdf', 'UG Brochure 2026-27, Ch 1'),
        lp_fact('Last date in 2026', 'CET registration closed on 11 April 2026', LP_GGSIPU . '04/202604101558809269.pdf', 'GGSIPU notice, 10.04.2026'),
        lp_quota_fact($code),
        lp_seat_fee_fact(false),
    ],
    'faqs'        => lp_common_faqs($name, [
        ['q' => 'Which test do I need for ' . $name . ' in IPU?', 'a' => 'The GGSIPU CET is the main route. In 2026-27, CUET scores were used for the seats that remained after the CET list, so sitting for both gives you two chances.'],
        ['q' => 'What marks do I need in Class 12?', 'a' => $marks],
        lp_counselling_faq($name, '30 June'),
    ]),
    'organic_url'    => $organic,
    'organic_label'  => 'Read the full IPU ' . $name . ' admission guide',
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
