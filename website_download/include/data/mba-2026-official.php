<?php
// IPU MBA (Programme Code 101): official GGSIPU figures for the 2026-27 cycle.
// Every row carries the official notice / brochure URL it was read from.
// Research log: docs/seo/audits/2026-11-27/mba-pgdm-market.md (sections 1.2, 1.3, 1.5).
// Nothing for 2027-28 has been published by GGSIPU yet: timeline_2027 is a projection
// from the 2025 and 2026 cycles and is always shown as "tentative".
// Affiliated-college MBA fees are fixed by the 6th SFRC notification (scanned PDF, not
// extracted here): pages link to it instead of quoting per-college numbers.

$u = [
    'pg_brochure_ch14'   => 'https://www.ipu.ac.in/adm2026/adm2026br/br280126pgprg/ch14.pdf',
    'notices'            => 'https://ipu.admissions.nic.in/schedule-notices/',
    'nlt_2025'           => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2025/04/2025043050.pdf',
    'round1_2026'        => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607011911227585.pdf',
    'round1_result_2026' => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607101223656253.pdf',
    'round2_2026'        => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607221516002588.pdf',
    'spot_2026'          => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/08/20260813832858778.pdf',
    'cuet_merit_2026'    => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/08/202608251372057596.pdf',
    'final_offline_2026' => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/09/202609131169792341.pdf',
    'vacancy_2026'       => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/09/202609131605798467.pdf',
    'cet_last_2026'      => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/04/202604101558809269.pdf',
    'nlt_last_2026'      => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/05/202605151653011200.pdf',
    'cutoff_2025'        => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2025/09/202509011281367694.pdf',
    'sfrc_2025'          => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/01/20260102850241896.pdf',
    'sfrc_ncr_2025'      => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/01/202601191976133366.pdf',
];

$vac = static function (string $institute, string $programme, int $vacant) use ($u): array {
    return ['institute' => $institute, 'programme' => $programme, 'vacant' => $vacant, 'source' => $u['vacancy_2026']];
};

return [
    // Year-1 tuition by batch. Only figures read from an official document are listed.
    'fees' => [
        'University School of Management Studies (USMS), Dwarka' => [
            'tuition_yr1' => 193600,      // PG Brochure 2026-27, Ch 14, Section 14.1(H)
            'total_yr1'   => 229100,      // tuition + university charges + exam, innovation, development, alumni
            'batch'       => '2026-27',
            'source'      => $u['pg_brochure_ch14'],
        ],
    ],

    // Paid at seat allotment / application, 2026-27 cycle (all institutes).
    'charges_2026' => [
        ['label' => 'Part academic fee to confirm an allotted seat', 'amount' => 96000, 'source' => $u['round1_result_2026']],
        ['label' => 'Online registration fee (non-refundable)', 'amount' => 2500, 'source' => $u['round2_2026']],
    ],

    // "Vacant seats for MBA (CET Code-101)", 12.09.2026, after all online rounds. All 24 rows, official order.
    'vacancy_2026_09_12' => [
        $vac('Army Institute of Management & Technology', 'MBA', 1),
        $vac('Army Institute of Management & Technology', 'MBA (Analytics)', 1),
        $vac('Banarsidas Chandiwala Institute of Professional Studies', 'MBA', 92),
        $vac('Bhagwan Parshuram Institute of Technology', 'MBA', 43),
        $vac('C-DAC, Noida', 'MBA', 55),
        $vac('Delhi Institute of Advanced Studies', 'MBA', 64),
        $vac('Delhi Institute of Advanced Studies', 'MBA (Financial Management)', 20),
        $vac('Don Bosco Institute of Technology', 'MBA', 2),
        $vac('Echelon Institute of Technology', 'MBA', 58),
        $vac('Gitarattan International Business School (2nd Shift)', 'MBA', 27),
        $vac('Gitarattan International Business School', 'MBA', 51),
        $vac('Gitarattan International Business School', 'MBA (International Business)', 23),
        $vac('Institute of Information Technology and Management', 'MBA', 7),
        $vac('Maharaja Agrasen Institute of Technology', 'MBA', 2),
        $vac('Maharaja Surajmal Institute', 'MBA', 0),
        $vac('Management Education & Research Institute', 'MBA', 71),
        $vac('Rukmini Devi Institute of Advanced Studies (2nd Shift)', 'MBA', 24),
        $vac('Rukmini Devi Institute of Advanced Studies', 'MBA', 34),
        $vac('Shri Balwant Institute of Technology', 'MBA', 9),
        $vac('Tecnia Institute of Advanced Studies (2nd Shift)', 'MBA', 16),
        $vac('Tecnia Institute of Advanced Studies', 'MBA', 31),
        $vac('University School of Management Studies', 'MBA', 1),
        $vac('University School of Management Studies', 'MBA (Analytics)', 0),
        $vac('University School of Management Studies', 'MBA (Financial Analysis)', 0),
    ],

    // 2025-26 "Tentative vacancy and maximum cut-off rank" (01.09.2025): the only rows with a closing rank.
    'closing_ranks_2025' => [
        ['institute' => 'USMS', 'programme' => 'MBA', 'exam' => 'CAT', 'rank' => 371, 'source' => $u['cutoff_2025']],
        ['institute' => 'USMS', 'programme' => 'MBA (Analytics)', 'exam' => 'CAT', 'rank' => 702, 'source' => $u['cutoff_2025']],
        ['institute' => 'USMS', 'programme' => 'MBA (Financial Analysis)', 'exam' => 'CAT', 'rank' => 560, 'source' => $u['cutoff_2025']],
        ['institute' => 'MAIT', 'programme' => 'MBA', 'exam' => 'CMAT', 'rank' => 18019, 'source' => $u['cutoff_2025']],
    ],

    // What actually happened in the 2026-27 cycle (official notices).
    // Before counselling, 2026-27 (Notifications 11/2026 and 19/2026, read from the scans).
    'before_rounds_2026' => [
        ['step' => 'IPU CET registration closed', 'when' => '11.04.2026, with no further extension', 'source' => $u['cet_last_2026']],
        ['step' => 'IPU CET exams', 'when' => 'Announced to run from the last week of April 2026', 'source' => $u['cet_last_2026']],
        ['step' => 'Last date for the CAT/CMAT application form', 'when' => '30.05.2026 (after extensions)', 'source' => $u['nlt_last_2026']],
    ],
    'rounds_2026' => [
        ['step' => 'Round 1 enrolment and choice filling', 'when' => 'Enrolment 03-09.07.2026; choices 06-09.07.2026', 'source' => $u['round1_2026']],
        ['step' => 'Round 1 result', 'when' => '10.07.2026 (fee by 14.07, withdrawal till 16.07)', 'source' => $u['round1_result_2026']],
        ['step' => 'Round 2', 'when' => 'Registration and choices 21-22.07.2026; result 23.07.2026', 'source' => $u['round2_2026']],
        ['step' => 'Round 3 and sliding', 'when' => '29-30.07.2026; result by 31.07.2026', 'source' => $u['notices']],
        ['step' => 'Online spot round', 'when' => 'Registration and fresh choices 13-17.08.2026', 'source' => $u['spot_2026']],
        ['step' => 'CUET merit list for MBA', 'when' => '25.08.2026', 'source' => $u['cuet_merit_2026']],
        ['step' => 'Final offline counselling (CAT/CMAT/CET first, then CUET)', 'when' => '14.09.2026, Dwarka campus', 'source' => $u['final_offline_2026']],
    ],

    // Tentative 2027-28 calendar: projection only, each row grounded in the 2025 and/or 2026 official dates.
    'timeline_2027' => [
        ['when' => 'Late Jan - early Feb 2027', 'event' => 'PG brochure released, registration opens', 'basis' => '2026: PG brochure files dated 28.01.2026', 'source' => $u['pg_brochure_ch14']],
        ['when' => 'Mid April 2027', 'event' => 'IPU CET registration closes', 'basis' => '2026: last and final opportunity 11.04.2026', 'source' => $u['notices']],
        ['when' => 'April - May 2027', 'event' => 'Last date to apply with a CAT/CMAT score (usually extended)', 'basis' => '2025: 30.04.2025; 2026: extended to 30.05.2026', 'source' => $u['nlt_2025']],
        ['when' => 'Mid June - early July 2027', 'event' => 'Round 1 result', 'basis' => '2025: about 26.06.2025; 2026: 10.07.2026', 'source' => $u['round1_result_2026']],
        ['when' => 'Mid - late July 2027', 'event' => 'Rounds 2 and 3, sliding (windows of 24-30 hours)', 'basis' => '2026: Round 2 result 23.07.2026, Round 3 result 31.07.2026', 'source' => $u['round2_2026']],
        ['when' => 'August 2027', 'event' => 'Online spot round', 'basis' => '2025: notified 04.08.2025; 2026: 13-17.08.2026', 'source' => $u['spot_2026']],
        ['when' => 'Late Aug - mid Sep 2027', 'event' => 'Offline spot / final round (CUET PG used last)', 'basis' => '2025: CUET-based round 11-12.09.2025; 2026: 14.09.2026', 'source' => $u['final_offline_2026']],
    ],

    'source_urls' => $u,
];
