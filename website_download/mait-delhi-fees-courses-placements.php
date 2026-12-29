<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MAIT Delhi: Full Form, Govt or Private, Fees, Cutoff, Placements <?= ADM_YEAR ?></title>
<meta name="description" content="MAIT Delhi (Maharaja Agrasen Institute of Technology), Rohini: private, not govt. Full form, B.Tech tuition Rs. 1,53,500 and cutoff. Call 9899991342.">
<meta name="keywords" content="mait full form, mait delhi private or government, mait btech fees, mait delhi, maharaja agrasen institute of technology, mait ipu, mait rohini, mait campus area, mait nirf ranking, mait address, mait college">
<link rel="canonical" href="https://ipu.co.in/mait-delhi-fees-courses-placements.php">

<!-- Open Graph -->
<meta property="og:title" content="MAIT Delhi: Full Form, Govt or Private, Fees, Cutoff, Placements <?= ADM_YEAR ?>">
<meta property="og:description" content="MAIT Delhi (Maharaja Agrasen Institute of Technology), Rohini: private, not govt. Full form, B.Tech tuition Rs. 1,53,500 and cutoff. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/mait-delhi-fees-courses-placements.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MAIT Delhi: Full Form, Govt or Private, Fees, Cutoff, Placements <?= ADM_YEAR ?>">
<meta name="twitter:description" content="MAIT Delhi (Maharaja Agrasen Institute of Technology), Rohini: private, not govt. Full form, B.Tech tuition Rs. 1,53,500 and cutoff. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "MAIT Delhi: Full Form, Govt or Private, Fees, Cutoff, Placements <?= ADM_YEAR ?>",
  "description": "Complete profile of Maharaja Agrasen Institute of Technology (MAIT) Rohini Delhi – full form, govt/private status, campus area, fees, cutoffs and placements.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-04-07",
  "dateModified": "2026-04-07"
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Colleges', '/top-btech-colleges-delhi.php'], ['MAIT Delhi', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("MAIT Delhi: Full Form, Govt or Private, Fees &amp; Courses " . ADM_YEAR);
$hero_intro = "Maharaja Agrasen Institute of Technology, Sector-22 Rohini – Complete Guide";
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/top-btech-colleges-delhi.php'], ['MAIT Delhi', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MAIT';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'MAIT stands for Maharaja Agrasen Institute of Technology. It is a private, self-financing college in Sector 22, Rohini, Delhi, affiliated to IP University (GGSIPU). It is not a government college. B.Tech tuition is Rs. 1,53,500 a year in the 2025-26 fee order, MBA is Rs. 1,88,700 and BBA is Rs. 1,15,300. University charges add Rs. 24,500 a year.',
  'intro'   => '<p>This page covers the name, fees, courses, placements and location. For the admission steps, see <a href="/mait-admission.php">MAIT admission</a>, and for ranks see <a href="/mait-cutoff.php">MAIT cutoff</a>.</p>',
  'sections' => [
    ['facts', 'Quick facts', 'MAIT Delhi: quick facts', function () { off_session_note('jee'); off_table(['Detail', 'MAIT'], [
      ['Full form', 'Maharaja Agrasen Institute of Technology'],
      ['Type', 'Private, self-financing'],
      ['Opened', '1999'],
      ['Run by', 'Maharaja Agrasen Technical Education Society'],
      ['University', 'Guru Gobind Singh Indraprastha University (GGSIPU)'],
      ['Address', 'PSP Area, Plot No. 1, Sector 22, Rohini, Delhi-110086'],
      ['B.Tech seats', '1,440 in 2026-27'],
      ['Nearest metro', 'Rithala, Red Line'],
      ['Sister college', '<a href="/maims-admission.php">MAIMS</a>, on the same campus'],
    ], 'MAIT quick facts'); }],
    ['private', 'Government or private', 'Is MAIT government or private?', '<p>MAIT is private. The university it belongs to, GGSIPU, is a Delhi government state university, and that is where the confusion comes from. The degree is from GGSIPU, but the college runs on student fees. A government committee fixes the most it can charge. MSIT, BPIT, BVCOE and GTBIT work the same way. If you want the university\'s own engineering school, look at <a href="/usict-admission.php">USICT</a>.</p>'],
    ['full-form', null, 'MAIT full form', '<p>MAIT stands for <strong>Maharaja Agrasen Institute of Technology</strong>. It opened in 1999 and is named after Maharaja Agrasen.</p>'],
    ['fees', 'Fees', 'MAIT B.Tech, MBA and BBA fees', function () { off_fees('mait'); }],
    ['strip', 'Questions about MAIT fees?', 'Ask us what the full course will cost, year by year', 'Call about MAIT fees'],
    ['courses', 'Courses', 'MAIT courses and seats', function () { off_seats('mait'); }],
    ['cutoff', 'Cutoff', 'MAIT cutoff 2026 (JEE Main rank)', function () { off_cutoff_college('mait', ['btech']); }],
    ['strip', 'Can you get MAIT with your rank?', 'Tell us your rank and category, and we will check it against this list', 'Call about MAIT admission'],
    ['placements', 'Placements', 'MAIT placements', college_placement_facts('mait', 'MAIT') . '<p>MAIT does not publish an average package for every branch, so we do not quote one. Ask the placement cell for the branch-wise list.</p>'],
    ['location', 'Location', 'MAIT address and nearest metro', '<p>MAIT is at PSP Area, Plot No. 1, Sector 22, Rohini, Delhi-110086, in north-west Delhi. The nearest metro station is Rithala on the Red Line, a short auto or bus ride away.</p>'],
  ],
  'faqs' => [
    ['question' => 'Is MAIT Delhi government or private?', 'answer' => 'Private. MAIT is a self-financing college run by the Maharaja Agrasen Technical Education Society. It is affiliated to GGSIPU, which is a Delhi government state university.'],
    ['question' => 'What is the full form of MAIT?', 'answer' => 'Maharaja Agrasen Institute of Technology. It opened in 1999 and is in Sector 22, Rohini, Delhi.'],
    ['question' => 'What are the MAIT B.Tech fees?', 'answer' => 'Tuition is Rs. 1,53,500 a year in the 2025-26 government fee order. University charges add Rs. 24,500 a year. The fee rises each year, so ask for the 2027-28 figure before you pay.'],
    ['question' => 'What is the MAIT CSE cutoff?', 'answer' => 'In 2026, MAIT CSE (first shift) closed at JEE Main rank 71,153 in round 1 and 97,331 in round 3 for Delhi general students. For students from outside Delhi it closed at 44,869 and 58,737.'],
    ['question' => 'How can I get admission to MAIT?', 'answer' => 'For B.Tech, take JEE Main and register for GGSIPU counselling. For BBA, take the GGSIPU CET. For MBA, the order is CAT, CMAT, GGSIPU CET, then CUET PG.'],
    ['question' => 'What is the nearest metro station to MAIT?', 'answer' => 'Rithala on the Red Line. Autos and buses run from there to Sector 22, Rohini.'],
  ],
  'end' => ['Need help with MAIT admission?', 'Branch choice, cutoff check, choice filling and management quota', 'Call about MAIT'],
  'related' => [
    ['title' => 'MAIT Admission', 'url' => '/mait-admission.php', 'desc' => 'Process, cutoff and management quota'],
    ['title' => 'MAIT Cutoff', 'url' => '/mait-cutoff.php', 'desc' => 'Closing ranks by branch and round'],
    ['title' => 'MAIMS Fees and Courses', 'url' => '/maims-delhi-fees-courses.php', 'desc' => 'The sister management college'],
    ['title' => 'IPU B.Tech Cutoff', 'url' => '/ipu-btech-cutoff-2025.php', 'desc' => 'Round-wise JEE Main ranks'],
    ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare IPU engineering colleges'],
    ['title' => 'B.Tech Management Quota', 'url' => '/btech-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
