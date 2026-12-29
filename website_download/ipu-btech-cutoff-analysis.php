<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<title>IPU B.Tech Cutoff Analysis | MAIT, MSIT, BPIT, BVP, USICT (Delhi & Outside Delhi)</title>

<meta name="description" content="IP University B.Tech cutoff analysis for MAIT, MSIT, BPIT, BVP and USICT. Compare Delhi and Outside Delhi cutoff trends for CS, IT, CSAI, CSAIML and ECE branches.">

<meta name="keywords" content="ipu btech cutoff, mait cutoff ipu, msit cutoff, best btech cutoff ipu, ip university cutoff analysis">

<link rel="canonical" href="https://ipu.co.in/ipu-btech-cutoff-analysis.php">



<?php include 'include/components/article-frame-css.php'; ?>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[
    {"@type":"ListItem","position":1,"name":"Home","item":"https://ipu.co.in/"},
    {"@type":"ListItem","position":2,"name":"B.Tech Cutoff Analysis","item":"https://ipu.co.in/ipu-btech-cutoff-analysis.php"}
]}
</script>
</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<!-- ===== BANNER ===== -->

<?php
$hero_h1 = 'IPU B.Tech Cutoff Analysis (Delhi vs Outside Delhi)';
$hero_intro = 'MAIT • MSIT • BPIT • BVP • USICT – Last 3 Year Trends';
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about B.Tech cutoff';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'For IPU B.Tech, students from outside Delhi need a better JEE Main rank than Delhi students. In 2026, MAIT CSE closed at 97,331 for Delhi general students and 58,737 for students from outside Delhi in round 3. At MSIT it was 1,30,100 and 69,493. The Delhi list has 85% of the seats, so it runs longer.',
  'intro'   => '<p>This page compares the two lists. For every branch and round, see <a href="/ipu-btech-cutoff-2025.php">IPU B.Tech cutoff</a>.</p>',
  'sections' => [
    ['compare', 'Delhi and outside', 'Delhi and outside-Delhi cutoff compared (CSE, 2026)', function () { off_cutoff_course('btech', 'JEE Main rank', 'Computer Science & Engineering (CSE)', 20); }],
    ['strip', 'Not sure which list you are in?', 'Tell us where you passed Class 12 and your rank, and we will check both lists', 'Call about B.Tech cutoff'],
    ['who', 'Which list', 'Who counts as a Delhi student', '<p>It depends on the school where you passed Class 12, not on where you live. If your school is in Delhi, you are on the Delhi list. If it is in Noida, Gurugram, Ghaziabad or any other place, you are on the outside-Delhi list.</p>'],
    ['it', 'IT and ECE', 'IT cutoff 2026 by college', function () { off_cutoff_course('btech', 'JEE Main rank', 'Information Technology (IT)', 12); }],
    ['use', 'How to use it', ('How to use these ranks for ' . ADM_YEAR), '<ol>
<li>Find your JEE Main rank (CRL). Do not use the percentile.</li>
<li>Pick your list, Delhi or outside Delhi.</li>
<li>If your rank is better than the round 1 figure, the seat is realistic early. If it falls between round 1 and round 3, keep the choice and wait.</li>
<li>Add a few colleges that closed well after your rank.</li>
</ol>'],
  ],
  'faqs' => [
    ['question' => 'What is the Delhi region cutoff in IP University?', 'answer' => 'It is the closing rank for students who passed Class 12 from a school in Delhi. They have 85% of the seats.'],
    ['question' => 'Is the cutoff different for outside Delhi students?', 'answer' => 'Yes. Fewer seats are open to them, so they need a better rank. For MAIT CSE in 2026 it was 58,737, against 97,331 for Delhi students.'],
    ['question' => 'Which branch has the highest cutoff in IPU?', 'answer' => 'CSE usually fills first at each college, followed by IT and the AI branches.'],
  ],
  'end' => ['Need help reading the B.Tech cutoff?', 'Rank check, branch choice and choice filling', 'Call about B.Tech cutoff'],
  'related' => [
    ['title' => 'IPU B.Tech Cutoff', 'url' => '/ipu-btech-cutoff-2025.php', 'desc' => 'Round-wise JEE Main ranks'],
    ['title' => 'IPU B.Tech Admission', 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'MAIT Cutoff', 'url' => '/mait-cutoff.php', 'desc' => 'Closing ranks by branch'],
    ['title' => 'MSIT Cutoff', 'url' => '/msit-cutoff.php', 'desc' => 'Closing ranks by branch'],
    ['title' => 'IPU Counselling', 'url' => '/ipu-counselling.php', 'desc' => 'Rounds, choice filling and documents'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>


</body>
</html>