<?php
// Paid lander (Google Ads, management quota ad groups). noindex; not linked from organic pages; not in sitemap.xml.
// Variant picked from a whitelisted ?course= (mba|btech|bba|law); anything else renders the generic variant
// and the raw value is never printed.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';

$ch12     = 'https://www.ipu.ac.in/adm2026/adm2026br/br280126pgprg/ch12.pdf';
$arc_cap  = 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2025/05/2025053010.pdf';
$advisory = 'https://www.ipu.ac.in/Pubinfo2026/nt140720260331.pdf';

$variants = [
    'generic' => ['h1' => 'IPU Management Quota Admission', 'course' => 'Management Quota', 'what' => 'your course',
                  'organic' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'label' => 'Read the full IPU management quota guide'],
    'mba'     => ['h1' => 'MBA Management Quota in IPU', 'course' => 'MBA Management Quota', 'what' => 'MBA',
                  'organic' => '/mba-management-quota-ipu.php', 'label' => 'Read the full MBA management quota guide'],
    'btech'   => ['h1' => 'B.Tech Management Quota in IPU', 'course' => 'B.Tech Management Quota', 'what' => 'B.Tech',
                  'organic' => '/btech-management-quota-ipu.php', 'label' => 'Read the full B.Tech management quota guide'],
    'bba'     => ['h1' => 'BBA Management Quota in IPU', 'course' => 'BBA Management Quota', 'what' => 'BBA',
                  'organic' => '/bba-management-quota-ipu.php', 'label' => 'Read the full BBA management quota guide'],
    'law'     => ['h1' => 'Law Management Quota in IPU', 'course' => 'Law Management Quota', 'what' => 'BA LLB / BBA LLB',
                  'organic' => '/ballb-management-quota-ipu.php', 'label' => 'Read the full law management quota guide'],
];
$key = $_GET['course'] ?? '';
$key = (is_string($key) && $key !== 'generic' && isset($variants[$key])) ? $key : 'generic';
$v = $variants[$key];

$facts = [
    ['label' => 'Seat share', 'value' => '10% of seats in unaided (self-financing) institutes; none at University Schools, minority or government institutes',
     'source' => $ch12, 'source_label' => 'GGSIPU Brochure 2026-27, Ch 12'],
    ['label' => 'How seats are filled', 'value' => 'Apply to each institute; it publishes a merit list on qualifying-exam marks and must give at least 18 days to apply',
     'source' => $ch12, 'source_label' => 'GGSIPU Brochure 2026-27, Ch 12'],
    ['label' => 'Registration fee', 'value' => 'Capped at Rs. 2,500, whatever the number of courses you apply for',
     'source' => $arc_cap, 'source_label' => 'GGSIPU notice, 29.05.2025'],
    ['label' => 'Beware of touts', 'value' => 'GGSIPU warns every year against anyone promising a seat for money; seats go only through the merit process',
     'source' => $advisory, 'source_label' => 'GGSIPU advisory, 14.07.2026'],
];
if ($key === 'mba') {
    // MBA: most regular seats went unfilled, which is worth knowing before paying for a quota seat.
    $mba = include __DIR__ . '/../include/data/mba-2026-official.php';
    $facts[3] = ['label' => 'Regular seats left', 'value' => array_sum(array_column($mba['vacancy_2026_09_12'], 'vacant')) . ' MBA seats were vacant on 12.09.2026 after the online counselling rounds; USMS has no management quota',
                 'source' => $mba['source_urls']['vacancy_2026'], 'source_label' => 'GGSIPU vacancy list, 12.09.2026'];
}

$lp = [
    'slug'        => 'management-quota',
    'title'       => $v['h1'] . ' | Call 9899991342',
    'description' => 'Management quota admission in GGSIPU-affiliated colleges: seat share, institute-run merit process and the Rs. 2,500 fee cap, from official notices. Independent guidance.',
    'h1'          => $v['h1'],
    'h1_accent'   => $key === 'generic' ? 'Admission' : 'in IPU',
    'badges'      => ['Rules from official notices', 'Fee capped at Rs. 2,500', 'Free first call'],
    'support'     => 'Talk to an admission expert about management quota rules, colleges and fees for ' . $v['what'] . '.',
    'course'      => $v['course'],
    'facts'       => $facts,
    'colleges'    => null,
    'faqs'        => [
        ['q' => 'Is this the official GGSIPU office?', 'a' => 'No. This is an independent admission guidance service, not affiliated with GGSIPU or any college. For official notices, use ipu.ac.in.'],
        ['q' => 'Can you guarantee a management quota seat?', 'a' => 'No. Management quota seats are filled by each institute from its own merit list. Nobody can sell you a seat; we help you find which institutes have seats, apply on time and follow the official process.'],
        ['q' => 'How much is the management quota registration fee?', 'a' => 'GGSIPU caps it at Rs. 2,500, whatever the number of courses you apply for. Ask for a receipt.'],
        ['q' => 'When do management quota applications open?', 'a' => 'Tentative, based on the 2025 and 2026 cycles: GGSIPU publishes the management quota seat list around mid to late July, and institute portals open from about mid July to mid August.'],
        ['q' => 'Do I pay for the first call?', 'a' => 'No. The first call is free.'],
    ],
    'organic_url'    => $v['organic'],
    'organic_label'  => $v['label'],
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
