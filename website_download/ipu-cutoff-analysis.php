<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU Cutoff 2026: Course-wise GGSIPU Ranks for <?= ADM_YEAR ?> Admission</title>
<meta name="description" content="IPU cutoff 2026, course by course: JEE Main, CET and CLAT closing ranks for B.Tech, BBA and law, to plan your <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="ipu cutoff, ggsipu cutoff, ipu cutoff 2025, ggsipu cutoff 2025, ipu admission cutoff, ipu college cutoff">
<link rel="canonical" href="https://ipu.co.in/ipu-cutoff-analysis.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU Cutoff 2026: Course-wise GGSIPU Ranks for <?= ADM_YEAR ?> Admission">
<meta property="og:description" content="IPU cutoff 2026, course by course: JEE Main, CET and CLAT closing ranks for B.Tech, BBA and law, to plan your <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-cutoff-analysis.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU Cutoff 2026: Course-wise GGSIPU Ranks for <?= ADM_YEAR ?> Admission">
<meta name="twitter:description" content="IPU cutoff 2026, course by course: JEE Main, CET and CLAT closing ranks for B.Tech, BBA and law, to plan your <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU Cutoff 2026: Course-wise GGSIPU Ranks for <?= ADM_YEAR ?> Admission",
  "description": "Master cutoff hub for all IPU courses including B.Tech, BBA and Law with round-wise college-wise analysis.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2025-10-15",
  "dateModified": "2026-03-25"
}
</script>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU Cutoff 2026 – Course-wise GGSIPU Ranks for " . ADM_YEAR . " Admission");
$hero_intro = "B.Tech, BBA & Law cutoff data for all major IPU colleges – Round 1 & Round 3";
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['IPU Cutoff 2026', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about IPU cutoff';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'The IPU cutoff is the last rank that got a seat in each counselling round. In 2026, B.Tech CSE at MAIT closed at JEE Main rank 97,331, BBA at VIPS-TC at CET rank 540, and BA LLB at USLLS at CLAT rank 4,267 (Delhi general, round 3). GGSIPU publishes ranks, not percentiles. Use the table to open the full list for your course.',
  'intro'   => '',
  'sections' => [
    ['courses', 'By course', 'IPU cutoff 2026 by course', function () { off_table(['Course', 'Rank used', 'Some 2026 closing ranks (round 3, Delhi general)', 'Full list'], [['B.Tech CSE', 'JEE Main', 'USICT 60,416; MAIT 97,331; MSIT 1,30,100', '<a href="/ipu-btech-cutoff-2025.php">B.Tech cutoff</a>'], ['MBA', 'CAT first', 'USMS 304 (rank in the GGSIPU CAT list)', '<a href="/ipu-mba-cutoff-2025.php">MBA cutoff</a>'], ['BBA', 'GGSIPU CET', 'USMS 151; VIPS-TC 540; MSI 1,058', '<a href="/ipu-bba-cutoff.php">BBA cutoff</a>'], ['B.Com (Hons)', 'GGSIPU CET', 'USMS 202; VIPS-TC 538; MSI 576', '<a href="/ipu-bcom-cutoff-2025.php">B.Com cutoff</a>'], ['BCA', 'GGSIPU CET', 'MSI 336; VIPS-TC 546; MAIMS 899', '<a href="/top-bca-colleges-ipu.php">BCA colleges</a>'], ['BJMC', 'GGSIPU CET', 'VIPS-TC 500; MAIMS 972; USMC 1,178', '<a href="/ipu-bjmc-cutoff-2025.php">BJMC cutoff</a>'], ['BA Economics', 'GGSIPU CET', 'USHSS 250; MAIMS 727; VIPS-TC 748', '<a href="/ipu-ba-economics-cutoff-2025.php">BA Economics cutoff</a>'], ['BA LLB', 'CLAT', 'USLLS 4,267; VIPS-TC 17,957; MSI 31,327', '<a href="/ipu-law-cutoff-2025.php">Law cutoff</a>'], ['BBA LLB', 'CLAT', 'USLLS 5,091; VIPS-TC 22,934; MSI 36,724', '<a href="/ipu-law-cutoff-2025.php">Law cutoff</a>']], 'IPU cutoff by course'); ?>
<p>GGSIPU publishes closing ranks for each round. It does not publish percentiles or scores, so any table of percentiles is a guess.</p>
<p class="ipu-src">Source: <a href="https://ipu.admissions.nic.in/cut-off-2026-27/" target="_blank" rel="noopener">GGSIPU cutoff lists for 2026-27</a>.</p>
<?php }],
    ['strip', 'Not sure where your rank fits?', 'Tell us your course, rank and category, and we will check it against the official list', 'Call about IPU cutoff'],
    ['colleges', 'By college', 'Cutoff by college', '<p>MAIT and MSIT have their own pages, with every branch and round: <a href="/mait-cutoff.php">MAIT cutoff</a> and <a href="/msit-cutoff.php">MSIT cutoff</a>. For the other colleges, the cutoff is on the college page. See the <a href="/ipu-colleges-list.php">list of IPU colleges</a>.</p>'],
    ['use', 'How to use it', ('How to use the cutoff for ' . ADM_YEAR . ' admission'), '<ol>
<li>Find the rank that your course uses: JEE Main, GGSIPU CET, CLAT or CAT.</li>
<li>Pick the right list. Delhi students (Class 12 from a Delhi school) and students from outside Delhi are counted separately.</li>
<li>Compare your rank with the round 1 and round 3 closing ranks. If you are inside round 1, the seat is realistic. If you are between the two, keep the college in your list and wait for later rounds.</li>
<li>Add some colleges that closed well after your rank.</li>
</ol>'],
    ['dates', '2027 dates', '2027 exam dates', function () { off_session_note('jee'); off_session_note('clat'); }],
  ],
  'faqs' => [
    ['question' => 'What is the IPU cutoff?', 'answer' => 'It is the rank of the last student who got a seat in a college, course and category in one counselling round. A lower rank is a better rank.'],
    ['question' => 'Does IPU publish cutoff percentiles?', 'answer' => 'No. GGSIPU publishes opening and closing ranks. Percentile tables elsewhere are estimates.'],
    ['question' => 'Is the cutoff different for students from outside Delhi?', 'answer' => 'Yes. Seats for Delhi students and for students from outside Delhi have separate closing ranks. The Delhi list depends on where you passed Class 12.'],
    ['question' => 'Will the 2027 cutoff be the same as 2026?', 'answer' => 'Not exactly. It moves with the number of candidates and seats. The order of colleges usually changes little, so the 2026 list is the best guide you have.'],
  ],
  'end' => ['Need help reading the cutoff?', 'Rank check, college choice and choice filling', 'Call about IPU cutoff'],
  'related' => [
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, step by step'],
    ['title' => 'IPU Counselling', 'url' => '/ipu-counselling.php', 'desc' => 'Rounds, choice filling and documents'],
    ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare IPU engineering colleges'],
    ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>