<?php require_once __DIR__ . '/../include/season.php';
// Paid lander (Google Ads, law: BA LLB ads use the plain URL, BBA LLB ads add ?course=bballb). noindex; not linked from organic pages; not in sitemap.xml.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';
require_once __DIR__ . '/../include/helpers/lp-course.php';

$bba = ($_GET['course'] ?? '') === 'bballb';      // whitelisted, never printed
$code = $bba ? 'bballb' : 'ballb'; $other = $bba ? 'ballb' : 'bballb';
$name = $bba ? 'BBA LLB' : 'BA LLB'; $other_name = $bba ? 'BA LLB' : 'BBA LLB';
[$n, $seats] = off_count($code);

$lp = [
    'slug'        => 'law-admission',
    'title'       => $name . (' Admission in IP University ' . ADM_YEAR . ' | Call 9899991342'),
    'description' => 'IPU ' . $name . (' admission ' . ADM_YEAR . ' through CLAT: colleges by 2026 closing rank, tuition and seats from official GGSIPU lists. Free first call.'),
    'h1'          => $name . (' Admission in IP University ' . ADM_YEAR),
    'h1_accent'   => ('IP University ' . ADM_YEAR),
    'support'     => 'Admission through CLAT. Your December 2026 CLAT score counts for 2027-28.',
    'course'      => $name,
    'stats'       => [['value' => (string) $n, 'label' => 'IPU colleges with ' . $name], ['value' => off_inr($seats), 'label' => $name . ' seats in 2026-27'], ['value' => off_inr(lp_quota_seats($code)), 'label' => 'Management quota seats']],
    'college_tables' => [
        lp_rank_table($code, 'llb', $name, $name, 'CLAT rank'),
        lp_rank_table($other, 'llb', $other_name, $other_name, 'CLAT rank', 5),
    ],
    'tables_first' => true,
    'facts'       => [
        lp_fact('Entrance test', 'CLAT UG first, then CUET for the remaining seats (2026-27 cycle)', LP_UG . 'ch01.pdf', 'UG Brochure 2026-27, Ch 1'),
        lp_fact('Eligibility', 'Class 12 with at least 50% in aggregate and a pass in English', LP_UG . 'ch02.pdf', 'UG Brochure 2026-27, Ch 2'),
        lp_quota_fact($code),
        lp_seat_fee_fact(false),
    ],
    'faqs'        => lp_common_faqs($name, [
        ['q' => 'Can I get ' . $name . ' in IPU without CLAT?', 'a' => 'Yes, through CUET, for the seats that remain after the CLAT list. This was the 2026-27 rule; the 2027-28 brochure will confirm it.'],
        lp_counselling_faq('law', '30 June'),
        ['q' => 'Is there a 3-year LLB too?', 'a' => 'Yes, for graduates. It uses the GGSIPU CET. Call us if that is the course you want.'],
    ]),
    'organic_url'    => $bba ? '/IPU-Law-Admission.php' : '/ultimate-guide-to-ballb-admission-in-ip-university.php',
    'organic_label'  => $bba ? 'Read the full IPU law admission guide' : 'Read the full BA LLB admission guide',
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
