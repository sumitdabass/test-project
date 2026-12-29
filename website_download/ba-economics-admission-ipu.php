<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU BA Economics (Hons) <?= ADM_YEAR ?> | Eligibility, CET, Fees, 4 Colleges</title>
<meta name="description" content="IPU BA Economics (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Eligibility, fees and seats at USHSS, VIPS, MAIMS and JIMS. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/ba-economics-admission-ipu.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU BA Economics (Hons) <?= ADM_YEAR ?> | Eligibility, CET, Fees, 4 Colleges">
<meta property="og:description" content="IPU BA Economics (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Eligibility, fees and seats at USHSS, VIPS, MAIMS and JIMS. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ba-economics-admission-ipu.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU BA Economics (Hons) <?= ADM_YEAR ?> | Eligibility, CET, Fees, 4 Colleges">
<meta name="twitter:description" content="IPU BA Economics (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Eligibility, fees and seats at USHSS, VIPS, MAIMS and JIMS. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU BA Economics (Hons) <?= ADM_YEAR ?> | Eligibility, CET, Fees, 4 Colleges",
  "description": "BA (Hons) Economics in GGSIPU: eligibility, GGSIPU CET and CUET, fees, 2026 cutoff and colleges.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-03-24",
  "dateModified": "2026-12-27"
}
</script>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "BA Economics at IPU",
  "description": "Bachelor of Arts in Economics programme at colleges affiliated to Guru Gobind Singh Indraprastha University Delhi",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University"
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['BA Economics Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU BA Economics Admission " . ADM_YEAR . " – CET, Colleges &amp; Scope");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['BA Economics Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about BA Economics';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BA Economics',
  'answer'  => 'BA (Hons) Economics in IP University (GGSIPU) is a four-year course at USHSS, the university\'s own school, and three affiliated colleges: VIPS-TC, MAIMS and JIMS Rohini. There are 540 seats. You need 50% in Class 12 with English. Seats go by GGSIPU CET rank first, then CUET. Tuition is Rs. 1,07,800 to Rs. 1,21,000 a year.',
  'intro'   => '<p>The programme code is 197. The course covers microeconomics, macroeconomics, statistics, econometrics and the Indian economy. MSI and Fairfield do not run it, though many older lists say so.</p>',
  'sections' => [
    ['eligibility', 'Eligibility', 'BA Economics eligibility in IP University', function () { off_session_note('cet'); ?>
<ul>
<li>50% in Class 12 from a recognised board, with English as a compulsory subject.</li>
<li>Any stream. Maths in Class 12 is not a condition, but 40% of the entrance paper is Maths.</li>
<li>SC, ST, defence and PwD candidates need 45%. The brochure does not give this relaxation to OBC candidates.</li>
</ul>
<?php }],
    ['process', 'Exam and process', 'BA Economics entrance exam and admission process', function () { ?>
<p>The merit list of the <strong>GGSIPU CET</strong> comes first. <strong>CUET UG</strong> is used only for the seats left after it. The 2026 CET paper had three parts:</p>
<?php off_table(['Part of the CET paper', 'Weight'], [['Mathematics', '40%'], ['Economics and statistics', '40%'], ['General English', '20%']], 'GGSIPU CET for BA Economics'); ?>
<ol>
<li>Take the CET, and CUET as a back-up (English, Economics, and Maths or Applied Maths).</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill all four colleges in your true order of preference. First and second shift are separate choices.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>
<p>More detail: <a href="/ipu-counselling.php">IPU counselling</a> and <a href="/cuet-ba-economics-admission-ipu.php">BA Economics through CUET</a>.</p>
<?php }],
    ['fees', 'Fees', 'BA Economics fees at IPU', function () { off_table(['BA Economics at', 'Tuition a year', 'With yearly university charges'], [
    ['USHSS, university campus (2026-27)', 'Rs. 1,21,000', 'Rs. 1,56,500 in year 1'],
    ['VIPS-TC', 'Rs. 1,09,800', 'Rs. 1,34,300'],
    ['MAIMS, JIMS Rohini', 'Rs. 1,07,800', 'Rs. 1,32,300'],
], 'BA Economics fees'); off_fee_note(); off_src('fee', 'uss'); ?>
<p><strong>Refunds:</strong> GGSIPU follows the UGC refund policy, and pays refunds after all counselling rounds are over.</p>
<?php }],
    ['strip', 'Questions about BA Economics fees?', 'Ask us what each college will cost for all four years', 'Call about BA Economics fees'],
    ['cutoff', 'Cutoff', 'IPU BA Economics cutoff 2026', function () { off_cutoff_course('eco', 'CET rank'); ?>
<p>Older rounds: <a href="/ipu-ba-economics-cutoff-2025.php">IPU BA Economics cutoff</a>.</p>
<?php }],
    ['colleges', 'Colleges', 'BA Economics colleges under IP University', function () { off_colleges('eco'); }],
    ['strip', 'Which college can you get?', 'Tell us your CET rank or Class 12 marks, and we will suggest colleges', 'Call about BA Economics'],
    ['management-quota', 'Management quota', 'BA Economics management quota in IPU', '<p>For 2026-27, VIPS-TC has 24 management-quota seats in BA Economics, and MAIMS and JIMS Rohini have 12 each, counting both shifts. They are filled on a merit list made from Class 12 marks. USHSS has none.</p>
<p>Steps and dates: <a href="/IP-University-management-quota-admission-eligibility-criteria.php">management quota admission in IP University</a>.</p>'],
    ['after', null, 'What you can do after BA Economics', '<ul>
<li><strong>MA Economics</strong> or an <a href="/mba-admission-ip-university.php">MBA</a>.</li>
<li><strong>Banking and finance:</strong> commercial banks, and the RBI and SEBI officer exams.</li>
<li><strong>Data and research:</strong> analytics firms, policy research and consulting.</li>
<li><strong>Civil services:</strong> economics is a well-known optional subject.</li>
</ul>'],
  ],
  'faqs' => [
    ['question' => 'How do I get admission in BA Economics at IPU?', 'answer' => 'Take the GGSIPU CET (code 197), register for GGSIPU counselling and fill your college choices. Seats are allotted on CET rank. Seats left vacant after that go to CUET UG candidates.'],
    ['question' => 'Is Mathematics required for BA Economics at IPU?', 'answer' => 'Maths in Class 12 is not a condition for admission. But 40% of the 2026 CET paper was Maths, and the course uses statistics and econometrics, so you need to be comfortable with it.'],
    ['question' => 'What is the fee for BA Economics at IPU colleges?', 'answer' => 'VIPS-TC charges Rs. 1,09,800 a year in tuition, and MAIMS and JIMS Rohini Rs. 1,07,800, under the 2025-26 fee order, plus Rs. 24,500 in university charges. USHSS charged Rs. 1,21,000 tuition in 2026-27.'],
    ['question' => 'Which IPU colleges offer BA Economics?', 'answer' => 'USHSS on the Dwarka campus (60 seats), VIPS-TC (240), MAIMS (120) and JIMS Rohini (120), counting both shifts.'],
    ['question' => 'Which is the best IPU college for BA Economics?', 'answer' => 'By 2026 cutoff, USHSS closed first, at CET rank 250 in round 3 for Delhi general students. MAIMS (727), VIPS-TC (748) and JIMS Rohini (976) followed. The gap between those three is small, so compare fee, shift and travel.'],
    ['question' => 'What is the scope of BA Economics from IPU?', 'answer' => 'Graduates go into banking, analytics, research and consulting, or on to an MA in Economics, an MBA or the civil services exam.'],
  ],
  'end' => ['Need help with BA Economics admission?', 'College choice, CET preparation plan and choice filling', 'Call about BA Economics'],
  'related' => [
    ['title' => 'IPU BA Economics Cutoff', 'url' => '/ipu-ba-economics-cutoff-2025.php', 'desc' => 'Closing ranks by college and round'],
    ['title' => 'BA English in IPU', 'url' => '/ba-english-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BA Economics Through CUET', 'url' => '/cuet-ba-economics-admission-ipu.php', 'desc' => 'Vacant seats after the CET rounds'],
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, start to finish'],
    ['title' => 'MAIMS Admission', 'url' => '/maims-admission.php', 'desc' => 'BBA, law, B.Com and BA Economics in Rohini'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
