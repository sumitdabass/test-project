<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<title>Top BJMC Colleges in IPU <?= ADM_YEAR ?> | Fees, CET Cutoff, Eligibility Guide</title>

<meta name="description" content="BJMC admission in IP University <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Fees, 2026 closing ranks and colleges like VIPS, MAIMS, JIMS. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/guide-to-bjmc-colleges-under-ip-university.php">



<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['BJMC Admission', '']];
include 'include/components/breadcrumb-schema.php';
include 'include/components/article-frame-css.php';
?>
</head>

<body>

<?php include_once("include/base-nav.php") ?>

<!-- ================= BANNER ================= -->

<?php
$hero_h1 = 'BJMC Admission in IP University (GGSIPU) — Top Colleges, Counselling &amp; Career Guide';
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['IPU Admission Guide', 'ipu-admission-guide.php'], ['BJMC Admission', '']];
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about BJMC';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BJMC',
  'answer'  => 'BJMC in IP University (GGSIPU) is officially called BA (JMC). It is a four-year course at USMC, the university\'s own school, and 11 affiliated colleges, with about 1,560 seats. You need 50% in Class 12, in any stream, with a pass in English. Seats go by GGSIPU CET rank first, then CUET. Tuition is Rs. 82,900 to Rs. 1,21,000 a year.',
  'intro'   => '<p>The programme code is 126. The course covers reporting, writing, television and radio, digital media, advertising and public relations. First time? Read the <a href="/ipu-admission-guide.php">IP University admission guide</a>.</p>',
  'sections' => [
    ['eligibility', 'Eligibility', 'BJMC eligibility in IP University', function () { off_session_note('cet'); ?>
<ul>
<li>50% in Class 12, in any stream, from a recognised board.</li>
<li>A pass in English (core, elective or functional).</li>
<li>SC, ST, defence and PwD candidates need 45%. The brochure does not give this relaxation to OBC candidates.</li>
<li>If you are in Class 12 now, you can apply and show your marks later.</li>
</ul>
<?php }],
    ['process', 'Exam and process', 'BJMC entrance exam and admission process', '<p>The merit list of the <strong>GGSIPU CET</strong> comes first. <strong>CUET UG</strong> is used only for the seats left after it. The 2026 CET paper had four equal parts: English, general awareness, reasoning and media aptitude.</p>
<ol>
<li>Take the CET, and CUET as a back-up (English, Mass Media and the General Test).</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill your college choices in your true order of preference.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>
<p>More detail: <a href="/ipu-counselling.php">IPU counselling</a> and <a href="/cuet-bjmc-admission-ipu.php">BJMC admission through CUET</a>.</p>'],
    ['fees', 'Fees', 'BJMC fees at IPU colleges', function () { off_table(['BA (JMC) at', 'Tuition a year', 'With yearly university charges'], [
    ['USMC, university campus (2026-27)', 'Rs. 1,21,000', 'Rs. 1,56,500 in year 1'],
    ['VIPS-TC', 'Rs. 1,15,300', 'Rs. 1,39,800'],
    ['BVICAM, MAIMS, IITM, JIMS Vasant Kunj, TIPS, DME, KCC, Lingayas', 'Rs. 1,13,200', 'Rs. 1,37,700'],
    ['Tecnia, MERI', 'Rs. 82,900', 'Rs. 1,07,400'],
], 'BJMC fees'); off_fee_note(); off_src('fee', 'feencr', 'uss'); ?>
<p><strong>Refunds:</strong> GGSIPU follows the UGC refund policy, and pays refunds after all counselling rounds are over. You must withdraw online within the dates in the counselling schedule.</p>
<?php }],
    ['strip', 'Questions about BJMC fees?', 'Ask us what each college will cost for all four years', 'Call about BJMC fees'],
    ['cutoff', 'Cutoff', 'IPU BJMC cutoff 2026', function () { off_cutoff_course('jmc', 'CET rank'); ?>
<p>Older rounds: <a href="/ipu-bjmc-cutoff-2025.php">IPU BJMC cutoff</a>.</p>
<?php }],
    ['colleges', 'Colleges', 'BJMC colleges under IP University', function () { ?>
<p>VIPS-TC has the most seats (300), then BVICAM (240). MAIT and JIMS Rohini do not run BJMC: the nearest matches are MAIMS and JIMS Vasant Kunj.</p>
<?php off_colleges('jmc'); }],
    ['strip', 'Which BJMC college can you get?', 'Tell us your CET rank or Class 12 marks, and we will suggest colleges', 'Call about BJMC'],
    ['management-quota', 'Management quota', 'BJMC management quota in IPU', '<p>Private colleges under IP University may fill up to 10% of their BJMC seats through the management quota, on a merit list made from Class 12 marks. For 2026-27, VIPS-TC has 30 such seats, BVICAM 24, IITM 18, and MAIMS, MERI, Tecnia and TIPS 12 each. USMC and JIMS Vasant Kunj have none: all their seats go through counselling.</p>
<p>Steps and dates: <a href="/IP-University-management-quota-admission-eligibility-criteria.php">management quota admission in IP University</a>.</p>'],
    ['choose', null, 'How to choose a BJMC college', '<ul>
<li>Visit the studio and the editing lab, and ask how many hours a week students use them.</li>
<li>Ask for the list of internships done by last year\'s batch, with the names of the media houses.</li>
<li>Look at student work: a campus paper, a channel or a podcast that is still running.</li>
<li>Compare the fee for all four years, not only the first.</li>
</ul>'],
    ['after', null, 'What you can do after BJMC', '<p>Graduates work in news, digital media, advertising, public relations, content writing and video production. For further study, USMC and VIPS-TC offer an MA in Mass Communication, and some students move to an <a href="/mba-admission-ip-university.php">MBA</a>.</p>'],
  ],
  'faqs' => [
    ['question' => 'Which exam is required for BJMC admission in IP University?', 'answer' => 'The GGSIPU CET (code 126) comes first. CUET UG scores are used only for seats left vacant after the CET merit list.'],
    ['question' => 'What is the eligibility for BJMC at IPU?', 'answer' => 'You need 50% in Class 12 from any stream, with a pass in English. SC, ST, defence and PwD candidates need 45%. Marks are not rounded off.'],
    ['question' => 'Which colleges offer BJMC under IPU?', 'answer' => 'USMC on the university campus, and VIPS-TC, BVICAM, MAIMS, IITM, JIMS Vasant Kunj, TIPS, Tecnia, MERI, DME, Lingayas and KCC.'],
    ['question' => 'Which is the best BJMC college under IPU?', 'answer' => 'In round 1 of 2026, USMC and VIPS-TC closed at the best CET ranks: 229 and 251 for Delhi general students. After them came MAIMS (373) and JIMS Vasant Kunj (604). Then compare studio time, internships and travel.'],
    ['question' => 'What is the BJMC fee at IPU?', 'answer' => 'Affiliated colleges charge Rs. 82,900 to Rs. 1,15,300 a year in tuition under the 2025-26 fee order, plus Rs. 24,500 a year in university charges. USMC charges Rs. 1,21,000 tuition, or Rs. 1,56,500 in all for the first year (2026-27).'],
    ['question' => 'How many BJMC seats does IPU offer in total?', 'answer' => 'About 1,560 seats at 12 colleges in 2026-27, counting both shifts. VIPS-TC has 300 and BVICAM 240. USMC has 60.'],
    ['question' => 'Does IPU also offer a master\'s in mass communication?', 'answer' => 'Yes. USMC on the East Delhi campus and VIPS-TC offer a two-year MA in Mass Communication. Seats are in the GGSIPU PG brochure for the year.'],
  ],
  'end' => ['Need help with BJMC admission?', 'College choice, CET preparation plan and choice filling', 'Call about BJMC'],
  'related' => [
    ['title' => 'IPU BJMC Cutoff', 'url' => '/ipu-bjmc-cutoff-2025.php', 'desc' => 'Closing ranks by college and round'],
    ['title' => 'BJMC Through CUET', 'url' => '/cuet-bjmc-admission-ipu.php', 'desc' => 'Vacant seats after the CET rounds'],
    ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
    ['title' => 'BVICAM Admission', 'url' => '/bvicam-admission.php', 'desc' => 'BJMC and MCA at Paschim Vihar'],
    ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
    ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- Course Schema (BJMC at GGSIPU) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Bachelor of Arts in Journalism and Mass Communication (BA-JMC) at Guru Gobind Singh Indraprastha University",
  "description": "4-year BA(JMC) programme offered at USMC (on-campus) and 11 affiliated colleges under GGSIPU with about 1,560 seats in 2026-27. Admission: GGSIPU CET first, then CUET UG for vacant seats.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Arts in Journalism and Mass Communication (BA-JMC)",
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "Onsite",
    "courseWorkload": "P4Y",
    "location": {"@type": "Place", "name": "Delhi NCR"}
  },
  "offers": {
    "@type": "Offer",
    "category": "Tuition",
    "priceCurrency": "INR",
    "priceSpecification": {"@type": "PriceSpecification", "price": "121000", "priceCurrency": "INR", "description": "USMC tuition per annum 2026-27 (affiliated colleges Rs. 82,900-1,15,300, 2025-26 fee order)"}
  }
}
</script>

<?php include_once("include/base-footer.php") ?>

</body>
</html>