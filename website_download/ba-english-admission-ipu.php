<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU BA English Admission <?= ADM_YEAR ?> – CET, Colleges &amp; Career</title>
<meta name="description" content="IPU BA English (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET for vacant seats. Colleges, fees, eligibility and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/ba-english-admission-ipu.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU BA English Admission <?= ADM_YEAR ?> – CET, Colleges &amp; Career">
<meta property="og:description" content="IPU BA English (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET for vacant seats. Colleges, fees, eligibility and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ba-english-admission-ipu.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU BA English Admission <?= ADM_YEAR ?> – CET, Colleges &amp; Career">
<meta name="twitter:description" content="IPU BA English (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET for vacant seats. Colleges, fees, eligibility and process. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU BA English Admission <?= ADM_YEAR ?> – CET, Colleges & Career",
  "description": "BA (Hons) English in GGSIPU: eligibility, GGSIPU CET and CUET, fees, 2026 cutoff and colleges.",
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
  "name": "BA English at IPU",
  "description": "Bachelor of Arts in English programme at colleges affiliated to Guru Gobind Singh Indraprastha University Delhi",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University"
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['BA English Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU BA English Admission " . ADM_YEAR . " – CET, Colleges &amp; Career");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['BA English Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about BA English';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BA English',
  'answer'  => 'BA (Hons) English in IP University (GGSIPU) is a four-year course at USHSS, the university\'s own school, and three affiliated colleges: VIPS-TC, Fairfield and Bharatiya Vidya Bhavan. There are 330 seats. You need 50% in Class 12, in any stream. Seats go by GGSIPU CET rank first, then CUET. USHSS tuition was Rs. 78,650 in 2026-27.',
  'intro'   => '<p>The programme code is 184. The course covers British, American, Indian and postcolonial writing, with language study and critical theory. MSI and MAIMS do not run it, though many older lists say so.</p>',
  'sections' => [
    ['eligibility', 'Eligibility', 'BA English eligibility in IP University', function () { off_session_note('cet'); ?>
<ul>
<li>50% in Class 12, in any stream, from a recognised board.</li>
<li>SC, ST, defence and PwD candidates need 45%. The brochure does not give this relaxation to OBC candidates.</li>
<li>If you are in Class 12 now, you can apply and show your marks later.</li>
</ul>
<?php }],
    ['process', 'Exam and process', 'BA English entrance exam and admission process', function () { ?>
<p>The merit list of the <strong>GGSIPU CET</strong> comes first. <strong>CUET UG</strong> is used only for the seats left after it. The 2026 CET paper had three parts:</p>
<?php off_table(['Part of the CET paper', 'Weight'], [['General English', '50%'], ['Literary aptitude', '30%'], ['General awareness', '20%']], 'GGSIPU CET for BA English'); ?>
<ol>
<li>Take the CET, and CUET as a back-up (English and the General Test).</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill all four colleges in your true order of preference. With so few seats, do not leave one out unless you would refuse it.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>
<p>More detail: <a href="/ipu-counselling.php">IPU counselling</a> and <a href="/cuet-ba-english-admission-ipu.php">BA English through CUET</a>.</p>
<?php }],
    ['fees', 'Fees', 'BA English fees at IPU', function () { off_table(['BA English at', 'Tuition a year', 'With yearly university charges'], [
    ['USHSS, university campus (2026-27)', 'Rs. 78,650', 'Rs. 1,14,150 in year 1'],
    ['VIPS-TC', 'Rs. 1,09,800', 'Rs. 1,34,300'],
    ['Fairfield', 'Rs. 1,07,800', 'Rs. 1,32,300'],
    ['Bharatiya Vidya Bhavan', 'Rs. 80,500', 'Rs. 1,05,000'],
], 'BA English fees'); off_fee_note(); off_src('fee', 'uss'); ?>
<p><strong>Refunds:</strong> GGSIPU follows the UGC refund policy, and pays refunds after all counselling rounds are over.</p>
<?php }],
    ['strip', 'Questions about BA English fees?', 'Ask us what each college will cost for all four years', 'Call about BA English fees'],
    ['cutoff', 'Cutoff', 'IPU BA English cutoff 2026', function () { off_cutoff_course('eng', 'CET rank'); }],
    ['colleges', 'Colleges', 'BA English colleges under IP University', function () { off_colleges('eng'); }],
    ['strip', 'Which college can you get?', 'Tell us your CET rank or Class 12 marks, and we will suggest colleges', 'Call about BA English'],
    ['management-quota', 'Management quota', 'BA English management quota in IPU', '<p>VIPS-TC has 12 management-quota seats in BA English for 2026-27 and Fairfield has 2. They are filled on a merit list made from Class 12 marks. USHSS and Bharatiya Vidya Bhavan fill all their seats through counselling.</p>
<p>Steps and dates: <a href="/IP-University-management-quota-admission-eligibility-criteria.php">management quota admission in IP University</a>.</p>'],
    ['after', null, 'What you can do after BA English', '<ul>
<li><strong>Writing and publishing:</strong> content writing, copywriting, editing.</li>
<li><strong>Media:</strong> print, digital and broadcast journalism. If this is your main goal, compare <a href="/guide-to-bjmc-colleges-under-ip-university.php">BJMC in IP University</a>.</li>
<li><strong>Teaching:</strong> after an MA or a B.Ed.</li>
<li><strong>Civil services</strong> and corporate communication.</li>
</ul>'],
  ],
  'faqs' => [
    ['question' => 'How do I get admission in BA English at IPU?', 'answer' => 'Take the GGSIPU CET (code 184), register for GGSIPU counselling and fill your college choices. Seats are allotted on CET rank. Seats left vacant after that go to CUET UG candidates.'],
    ['question' => 'Which CUET subjects are needed for BA English at IPU?', 'answer' => 'English (code 101) and the General Test. CUET is only the second route: the GGSIPU CET merit list comes first.'],
    ['question' => 'What is the fee for BA English at IPU colleges?', 'answer' => 'USHSS charged Rs. 78,650 tuition in 2026-27, or Rs. 1,14,150 in all for the first year. Affiliated colleges charge Rs. 80,500 to Rs. 1,09,800 a year in tuition under the 2025-26 fee order, plus Rs. 24,500 in university charges.'],
    ['question' => 'Which IPU colleges offer BA English?', 'answer' => 'USHSS on the Dwarka campus (120 seats), VIPS-TC (120), Bharatiya Vidya Bhavan (60) and Fairfield (30 over two shifts).'],
    ['question' => 'Can science or commerce students apply for BA English at IPU?', 'answer' => 'Yes. Any stream is allowed, with 50% in Class 12.'],
    ['question' => 'What career options are available after BA English from IPU?', 'answer' => 'Content writing, journalism, publishing, corporate communication and teaching are common choices. Many graduates go on to an MA, a B.Ed or the civil services exam.'],
  ],
  'end' => ['Need help with BA English admission?', 'College choice, CET preparation plan and choice filling', 'Call about BA English'],
  'related' => [
    ['title' => 'BA Economics in IPU', 'url' => '/ba-economics-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BJMC Admission in IPU', 'url' => '/guide-to-bjmc-colleges-under-ip-university.php', 'desc' => 'Colleges, fees and cutoff'],
    ['title' => 'BA English Through CUET', 'url' => '/cuet-ba-english-admission-ipu.php', 'desc' => 'Vacant seats after the CET rounds'],
    ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, start to finish'],
    ['title' => 'VIPS-TC Pitampura', 'url' => '/vips-admission.php', 'desc' => 'Courses, seats and fees'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
