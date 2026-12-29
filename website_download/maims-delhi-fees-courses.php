<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MAIMS Rohini <?= ADM_YEAR ?>: Fees, BBA Courses &amp; Placements</title>
<meta name="description" content="MAIMS Rohini (Maharaja Agrasen Institute of Management Studies): full form, private or govt, BBA tuition Rs. 1,13,200, <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="maims, maims full form, maims full form in medical, maims bba fees, maims delhi, maims ipu, maims rohini, maims college, maims courses, maims mba fees, maims placement, maharaja agrasen college mba fees, maharaja agrasen business school, maharaja agrasen institute of management studies">
<link rel="canonical" href="https://ipu.co.in/maims-delhi-fees-courses.php">

<!-- Open Graph -->
<meta property="og:title" content="MAIMS Rohini <?= ADM_YEAR ?>: Fees, BBA Courses &amp; Placements">
<meta property="og:description" content="MAIMS Rohini (Maharaja Agrasen Institute of Management Studies): full form, private or govt, BBA tuition Rs. 1,13,200, <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/maims-delhi-fees-courses.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MAIMS Rohini <?= ADM_YEAR ?>: Fees, BBA Courses &amp; Placements">
<meta name="twitter:description" content="MAIMS Rohini (Maharaja Agrasen Institute of Management Studies): full form, private or govt, BBA tuition Rs. 1,13,200, <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "MAIMS Rohini <?= ADM_YEAR ?>: Fees, BBA Courses & Placements",
  "description": "Complete guide to Maharaja Agrasen Institute of Management Studies (MAIMS) Rohini Delhi – BBA, BCA, BA LLB, B.Com, MBA fees, courses and placements.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-04-07",
  "dateModified": "2026-04-07"
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Colleges', '/college-admission-delhi.php'], ['MAIMS Rohini', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("MAIMS Rohini: Full Form, Fees, Courses &amp; Placements " . ADM_YEAR);
$hero_intro = "Maharaja Agrasen Institute of Management Studies – Complete Guide";
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/college-admission-delhi.php'], ['MAIMS Rohini', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MAIMS';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BBA',
  'answer'  => 'MAIMS stands for Maharaja Agrasen Institute of Management Studies. It is a private, self-financing college in Sector 22, Rohini, Delhi, affiliated to IP University (GGSIPU). Yearly tuition is Rs. 1,13,200 for BBA, Rs. 1,07,800 for B.Com and Rs. 1,15,000 for BA LLB in the 2025-26 fee order. MAIMS does not run an MBA or any medical course.',
  'intro'   => '<p>This page covers the name, fees, courses and location. For the admission steps and the 2026 cutoff, see <a href="/maims-admission.php">MAIMS admission</a>.</p>',
  'sections' => [
    ['facts', 'Quick facts', 'MAIMS Rohini: quick facts', function () { off_session_note(); off_table(['Detail', 'MAIMS'], [
      ['Full form', 'Maharaja Agrasen Institute of Management Studies'],
      ['Type', 'Private, self-financing'],
      ['Run by', 'Maharaja Agrasen Technical Education Society'],
      ['University', 'Guru Gobind Singh Indraprastha University (GGSIPU)'],
      ['Address', 'PSP Area, Plot No. 1, Sector 22, Rohini, Delhi-110086'],
      ['Nearest metro', 'Rithala, Red Line'],
      ['Sister college', '<a href="/mait-admission.php">MAIT</a>, on the same campus'],
    ], 'MAIMS quick facts'); }],
    ['full-form', 'Full form', 'MAIMS full form', '<p>MAIMS stands for <strong>Maharaja Agrasen Institute of Management Studies</strong>. Some people search for "MAIMS full form in medical". This MAIMS has no MBBS, BDS or nursing course: it teaches management, commerce, law, media and computer applications. It is also different from Maharaja Agrasen College in Vasundhara Enclave, which belongs to Delhi University.</p>'],
    ['private', 'Government or private', 'Is MAIMS government or private?', '<p>MAIMS is private. The university it belongs to, GGSIPU, is a Delhi government state university, and that is where the confusion comes from. The degree is from GGSIPU, but the college runs on student fees. A government committee fixes the most it can charge.</p>'],
    ['fees', 'Fees', 'MAIMS fees: BBA, B.Com, BCA and law', function () { off_fees('maims'); }],
    ['strip', 'Questions about MAIMS fees?', 'Ask us what the full course will cost, year by year', 'Call about MAIMS fees'],
    ['courses', 'Courses', 'MAIMS courses and seats', function () { off_seats('maims'); ?>
<p>MAIMS does not run BA English. For that course, see <a href="/ba-english-admission-ipu.php">BA English in IP University</a>.</p>
<?php }],
    ['mba', 'MBA', 'MAIMS MBA fees: the MBA is at MAIT', '<p>MAIMS has no MBA of its own. The MBA of the Maharaja Agrasen group runs at MAIT, on the same campus, with 180 seats. Tuition there is Rs. 1,88,700 a year in the 2025-26 fee order, plus Rs. 24,500 a year in university charges. Seats go by CAT first, then CMAT, GGSIPU CET and CUET PG. See <a href="/mba-admission-ip-university.php">MBA admission in IP University</a>.</p>'],
    ['strip', 'Want to know if you can get MAIMS?', 'Tell us your rank and category, and we will check it against the 2026 list', 'Call about MAIMS admission'],
    ['placements', 'Placements', 'MAIMS placements', '<p>MAIMS does not publish an average package that we could verify, so we do not quote one. Ask the placement cell for last year\'s list for your course: students registered, students placed and the median offer.</p>'],
    ['location', null, 'MAIMS location and nearest metro', '<p>MAIMS is at PSP Area, Plot No. 1, Sector 22, Rohini, Delhi-110086, next to MAIT. The nearest metro station is Rithala on the Red Line, a short auto or bus ride away.</p>'],
  ],
  'faqs' => [
    ['question' => 'Is MAIMS Rohini government or private?', 'answer' => 'Private. MAIMS is a self-financing college run by the Maharaja Agrasen Technical Education Society. It is affiliated to GGSIPU, which is a Delhi government state university.'],
    ['question' => 'What is the full form of MAIMS?', 'answer' => 'Maharaja Agrasen Institute of Management Studies. It is in Sector 22, Rohini, Delhi.'],
    ['question' => 'Is there a MAIMS full form in medical?', 'answer' => 'Not for this college. MAIMS Rohini has no medical, dental or nursing course. If you saw MAIMS in a medical context, it was a different institute.'],
    ['question' => 'What are the MAIMS BBA fees?', 'answer' => 'BBA tuition is Rs. 1,13,200 a year in the 2025-26 fee order. With yearly university charges of Rs. 24,500 it comes to Rs. 1,37,700. BBA is a four-year course, and the fee rises each year.'],
    ['question' => 'What are the MAIMS MBA fees?', 'answer' => 'MAIMS does not offer an MBA. The MBA is at MAIT, the sister college, where tuition is Rs. 1,88,700 a year in the 2025-26 fee order.'],
    ['question' => 'What courses are offered at MAIMS Rohini?', 'answer' => 'BBA (420 seats), B.Com Hons (240), BCA (120), BA JMC (120), BA Economics (120), BA LLB (180), BBA LLB (120), LLM and a five-year BBA-MBA. The BBA number is from the 2025-26 list and the rest are from 2026-27.'],
    ['question' => 'Where is Maharaja Agrasen College in Delhi located?', 'answer' => 'MAIMS and MAIT are in Sector 22, Rohini, Delhi-110086. Maharaja Agrasen College under Delhi University is a different college, in Vasundhara Enclave.'],
  ],
  'end' => ['Need help with MAIMS admission?', 'BBA, B.Com, law and BJMC: cutoff check, choice filling and management quota', 'Call about MAIMS'],
  'related' => [
    ['title' => 'MAIMS Admission', 'url' => '/maims-admission.php', 'desc' => 'Process, 2026 cutoff and management quota'],
    ['title' => 'MAIT Fees and Courses', 'url' => '/mait-delhi-fees-courses-placements.php', 'desc' => 'The sister engineering college'],
    ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'IPU Counselling', 'url' => '/ipu-counselling.php', 'desc' => 'Rounds, choice filling and documents'],
    ['title' => 'Maharaja Agrasen Business School (PGDM)', 'url' => '/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php', 'desc' => 'PGDM in Rohini'],
    ['title' => 'BBA Management Quota', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
