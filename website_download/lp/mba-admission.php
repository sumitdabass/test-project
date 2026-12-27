<?php
// Paid lander (Google Ads, MBA admission ad group). noindex; not linked from organic pages; not in sitemap.xml.
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('nocache'); session_start(); }
require_once __DIR__ . '/../include/form-handler.php';

// Facts come from the same official data file as the organic MBA pages.
$mba = include __DIR__ . '/../include/data/mba-2026-official.php';
$mba_u = $mba['source_urls'];
$usms = $mba['fees']['University School of Management Studies (USMS), Dwarka'];
$vacant_total = array_sum(array_column($mba['vacancy_2026_09_12'], 'vacant'));
$inr = static function (int $n): string {
    $s = (string) $n; if (strlen($s) <= 3) return $s;
    return preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($s, 0, -3)) . ',' . substr($s, -3);
};
$seat_fee = 0;
foreach ($mba['charges_2026'] as $c) { if (strpos($c['label'], 'confirm an allotted seat') !== false) { $seat_fee = $c['amount']; $seat_src = $c['source']; } }

// Institutes with fewer than 10 MBA seats vacant on 12.09.2026 (all programmes of an institute summed).
$by_inst = [];
foreach ($mba['vacancy_2026_09_12'] as $r) { $by_inst[$r['institute']] = ($by_inst[$r['institute']] ?? 0) + $r['vacant']; }
asort($by_inst);
$rows = [];
foreach ($by_inst as $inst => $v) { if ($v < 10) { $rows[] = [$inst, (string) $v]; } }

$lp = [
    'slug'        => 'mba-admission',
    'title'       => 'MBA Admission in IP University 2027 | Call 9899991342',
    'description' => 'IPU MBA admission 2027-28: CAT, CMAT, IPU CET and CUET PG routes, fees and seats from official GGSIPU notices. Independent guidance, not affiliated with GGSIPU.',
    'h1'          => 'MBA Admission in IP University 2027',
    'h1_accent'   => 'IP University 2027',
    'badges'      => ['Programme code 101', 'Official GGSIPU data', 'Free first call'],
    'support'     => 'Talk to an admission expert about eligibility, colleges and fees.',
    'course'      => 'MBA',
    'facts'       => [
        ['label' => 'Entrance routes', 'value' => 'CAT, CMAT and IPU CET; CUET PG is used last for remaining seats (2026-27 cycle)', 'source' => $mba_u['final_offline_2026'], 'source_label' => 'GGSIPU notice, 12.09.2026'],
        ['label' => 'USMS fee', 'value' => 'Rs. ' . $inr($usms['tuition_yr1']) . ' year-1 tuition, ' . $usms['batch'] . ' batch (2027-28 to be notified)', 'source' => $usms['source'], 'source_label' => 'PG Brochure 2026-27, Ch 14'],
        ['label' => 'To confirm a seat', 'value' => 'Rs. ' . $inr($seat_fee) . ' part academic fee at allotment (2026-27 cycle)', 'source' => $seat_src, 'source_label' => 'GGSIPU notice, 10.07.2026'],
        ['label' => 'Seats left after online rounds', 'value' => $vacant_total . ' MBA seats vacant on 12.09.2026', 'source' => $mba_u['vacancy_2026'], 'source_label' => 'GGSIPU vacancy list, 12.09.2026'],
    ],
    'colleges'    => [
        'heading' => 'MBA institutes with fewer than 10 seats vacant on 12.09.2026',
        'intro'   => 'Most IPU MBA seats were still open after the online rounds. These institutes had fewer than 10 seats vacant (0 means every seat was filled), so at these colleges seats ran out or nearly did in 2026.',
        'columns' => ['Institute', 'MBA seats vacant on 12.09.2026'],
        'rows'    => $rows,
        'note'    => 'All MBA programmes of an institute added together; ' . $vacant_total . ' seats were vacant across all institutes.',
        'source'  => $mba_u['vacancy_2026'],
        'source_label' => 'GGSIPU, Vacant seats for MBA (CET Code-101), 12.09.2026 (PDF)',
    ],
    'faqs'        => [
        ['q' => 'Is this the official GGSIPU office?', 'a' => 'No. This is an independent admission guidance service, not affiliated with GGSIPU. For official notices, use ipu.ac.in and ipu.admissions.nic.in.'],
        ['q' => 'Can you guarantee an MBA seat?', 'a' => 'No. Seats are allotted by GGSIPU counselling on merit. We help you choose colleges, fill choices on time and avoid missing a round.'],
        ['q' => 'Which scores does IPU accept for MBA?', 'a' => 'In the 2026-27 cycle: CAT, CMAT and IPU CET, with CUET PG used last for remaining seats. The 2027-28 routes will be confirmed in the GGSIPU brochure.'],
        ['q' => 'When does IPU MBA counselling happen?', 'a' => 'Tentative, based on the 2025 and 2026 cycles: registration opens around late January to early February 2027, Round 1 results come mid June to early July, and spot rounds run in August and September.'],
        ['q' => 'Do I pay for the first call?', 'a' => 'No. The first call is free.'],
    ],
    'organic_url'    => '/mba-admission-ip-university.php',
    'organic_label'  => 'Read the full IPU MBA admission guide',
    'show_trust_bar' => true,
];
include __DIR__ . '/../include/templates/paid-lander.php';
