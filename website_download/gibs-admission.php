<?php require_once __DIR__ . '/include/season.php';
$college_data = [
    'layout' => 'v2',
    'slug' => 'gibs-admission',
    'name' => 'Gitarattan International Business School',
    'short_name' => 'GIBS',
    'title' => ('GIBS Rohini Admission ' . ADM_YEAR . ' | MBA, BBA, BCA, BBA-MBA, Law & LLM – IPU'),
    'meta_desc' => ('GIBS Rohini admission ' . ADM_YEAR . ' under IPU: MBA, BBA, BCA, BBA-MBA, BA LLB, BBA LLB and LLM. Seats, fees, closing ranks and process. Call 9899991342.'),
    'og_title' => ('GIBS Rohini Admission ' . ADM_YEAR . ' | MBA, BBA, BCA, BBA-MBA, Law & LLM – IPU'),
    'og_desc' => ('GIBS Rohini admission ' . ADM_YEAR . ' under IPU: MBA, BBA, BCA, BBA-MBA, BA LLB, BBA LLB and LLM. Seats, fees, closing ranks and process. Call 9899991342.'),
    'address' => 'PSP 2A & 2B Complex-II, Madhuban Chowk, Sector-14, Rohini, Delhi – 110085',
    'founded' => '',
    'accreditation' => 'NAAC A, AICTE, BCI, UGC',
    'last_updated' => '2026-12-27',
    'courses' => [
        ['name' => 'MBA'], ['name' => 'MBA (International Business)'], ['name' => 'BBA-MBA, integrated'], ['name' => 'BBA'], ['name' => 'BCA'],
        ['name' => 'BA LLB'], ['name' => 'BBA LLB'], ['name' => 'LLB'], ['name' => 'LLM'],
    ],
    'pf' => (function () {
        require_once 'include/templates/college-sections.php';
        return [
  'enquiry' => 'MBA',
  'answer'  => 'GIBS (Gitarattan International Business School), Rohini, is a private college under GGSIPU for MBA, BBA, BCA and law. It has 150 MBA seats, 360 BBA seats and 120 seats each in BA LLB and BBA LLB. MBA admission starts with CAT, BBA uses the GGSIPU CET and law uses CLAT. MBA tuition is Rs. 1,85,200 a year in the 2025-26 fee order.',
  'intro'   => '<p>GIBS is at Madhuban Chowk, Rohini, and is approved by AICTE and the Bar Council of India. It is one of the few IPU colleges with a five-year integrated BBA-MBA, which has 60 seats.</p>',
  'sections' => college_sections([
    'key' => 'gibs', 'name' => 'GIBS', 'exam' => 'cat',
    'process' => '<h3>MBA</h3>
<p>Seats go to CAT candidates first, then CMAT, then GGSIPU CET, then CUET PG. See <a href="/mba-admission-ip-university.php">MBA admission in IP University</a>.</p>
<h3>BBA, BBA-MBA and BCA</h3>
<p>Seats go to GGSIPU CET candidates first, then CUET. You need 50% in Class 12 with a pass in English. BCA also needs Maths or a computer subject.</p>
<h3>BA LLB and BBA LLB</h3>
<p>Seats go to CLAT candidates first, then CUET. There is no GGSIPU CET for the five-year law courses. The three-year LLB is for graduates and uses only the GGSIPU CET.</p>
<p>For all of these, register on the GGSIPU admission portal, fill your choices, pay the part fee when a seat is allotted, and report to the college.</p>',
    'placements' => '<p>We could not verify an average package for GIBS from a dated college document, so we do not quote one. Ask the placement cell for last year\'s list for your course: students registered, students placed and the median offer. The college says its BBA was ranked first in the Times B-School Survey 2023.</p>',
    'quota' => ['/mba-management-quota-ipu.php', 'MBA management quota in IPU'],
    'campus' => '<p>GIBS is at PSP 2A and 2B, Complex II, Madhuban Chowk, Rohini, Delhi. The college has a moot court, computer labs, a library and seminar halls, and the metro is close by.</p>',
    'similar' => [
      ['/rdias-admission.php', 'RDIAS, Rohini', 'BBA, B.Com and MBA, on the same road'],
      ['/maims-admission.php', 'MAIMS, Rohini', 'BBA and law, with earlier closing ranks'],
      ['/tecnia-admission.php', 'Tecnia, Rohini', 'MBA and BBA with lower tuition'],
      ['/vips-admission.php', 'VIPS-TC, Pitampura', 'BBA and law, with earlier closing ranks'],
    ],
  ]),
  'faqs' => [
    ['question' => 'Does GIBS offer MBA under IPU?', 'answer' => 'Yes. GIBS has 120 general MBA seats over two shifts and 30 seats in MBA (International Business) for 2026-27. Admission is by CAT, then CMAT, then the GGSIPU CET.'],
    ['question' => 'What is the MBA fee at GIBS?', 'answer' => 'Yearly tuition is Rs. 1,85,200 in the 2025-26 government fee order, for both the MBA and the MBA (International Business). University charges add Rs. 24,500 a year.'],
    ['question' => 'What is the BBA-MBA integrated programme at GIBS?', 'answer' => 'It is a five-year course with 60 seats that leads to an MBA. You join after Class 12 through the GGSIPU CET for BBA.'],
    ['question' => 'What is the cutoff for GIBS BBA?', 'answer' => 'In 2026, GIBS BBA (first shift) closed at GGSIPU CET rank 3,941 in round 1 and 8,470 in round 3 for Delhi general students. For students from outside Delhi it closed at 2,554 and 4,553.'],
    ['question' => 'Does GIBS offer law programmes?', 'answer' => 'Yes: BA LLB (120 seats), BBA LLB (120), three-year LLB (60) and LLM in four specialisations. The five-year courses use CLAT. In round 3 of 2026, BA LLB closed at CLAT rank 66,545 for Delhi general students.'],
    ['question' => 'Does GIBS offer BCA?', 'answer' => 'Yes, a four-year BCA with 60 seats in 2026-27. Admission is through the GGSIPU CET for BCA, then CUET for seats left vacant.'],
    ['question' => 'How does GIBS compare to RDIAS for BBA?', 'answer' => 'Both have 360 BBA seats in Rohini and the same tuition, Rs. 1,13,200. Their 2026 first-shift cutoffs were close: 3,941 at GIBS and 3,508 at RDIAS in round 1 for Delhi general students. GIBS adds law and the BBA-MBA; RDIAS adds B.Com.'],
  ],
  'end' => ['Need help with GIBS admission?', 'MBA, BBA or law, cutoff check, choice filling and management quota', 'Call about GIBS'],
        ];
    })(),
];
include 'include/templates/college-page-template.php';
