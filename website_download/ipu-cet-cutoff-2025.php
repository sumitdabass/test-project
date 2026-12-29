<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU CET Cutoff 2026: BBA, BCA, BJMC, B.Com Ranks for <?= ADM_YEAR ?></title>
<meta name="description" content="IPU CET cutoff 2026: closing CET ranks for BBA, BCA, BJMC and B.Com, and why CET still comes before CUET for <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="ipu cet cutoff, ggsipu cet cutoff, ipu cet score, ipu cet cutoff 2025, ipu cet vs cuet, ggsipu cet closing score">
<link rel="canonical" href="https://ipu.co.in/ipu-cet-cutoff-2025.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU CET Cutoff 2026: BBA, BCA, BJMC, B.Com Ranks for <?= ADM_YEAR ?>">
<meta property="og:description" content="IPU CET cutoff 2026: closing CET ranks for BBA, BCA, BJMC and B.Com, and why CET still comes before CUET for <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-cet-cutoff-2025.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU CET Cutoff 2026: BBA, BCA, BJMC, B.Com Ranks for <?= ADM_YEAR ?>">
<meta name="twitter:description" content="IPU CET cutoff 2026: closing CET ranks for BBA, BCA, BJMC and B.Com, and why CET still comes before CUET for <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU CET Cutoff 2026: BBA, BCA, BJMC, B.Com Ranks for <?= ADM_YEAR ?>",
  "description": "Course-wise IPU CET cutoff analysis for BBA, BCA, BJMC, B.Com with the official 2026 closing ranks.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2025-10-15",
  "dateModified": "2026-03-25"
}
</script>

<!-- BreadcrumbList Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://ipu.co.in/"},
    {"@type": "ListItem", "position": 2, "name": "Cutoff Analysis", "item": "https://ipu.co.in/ipu-cutoff-analysis.php"},
    {"@type": "ListItem", "position": 3, "name": "IPU CET Cutoff 2026"}
  ]
}
</script>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU CET Cutoff 2026 – Course-wise Ranks for " . ADM_YEAR . " Admission");
$hero_intro = "Official 2026 closing ranks, and which exam is used first";
$hero_breadcrumbs = [['Home', '/'], ['Cutoff Analysis', '/ipu-cutoff-analysis.php'], ['IPU CET Cutoff 2026', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about CET cutoff';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BBA',
  'answer'  => 'The GGSIPU CET is still the first route into BBA, B.Com, BJMC, BCA, BA English and BA Economics. CUET has not replaced it: CUET scores are used only for seats left vacant. In 2026, BBA at VIPS-TC closed at CET rank 540, B.Com at 538 and BJMC at 500 for Delhi general students in round 3.',
  'intro'   => '<p>Some websites say IP University has moved these courses to CUET. The 2026-27 admission brochure and the official cutoff lists, which are headed "CET", say otherwise.</p>',
  'sections' => [
    ['cutoff', 'CET cutoff', 'IPU CET cutoff 2026 by course', function () { off_table(['Course', 'Rank used', 'Some 2026 closing ranks (round 3, Delhi general)', 'Full list'], [['BBA', 'GGSIPU CET', 'USMS 151; VIPS-TC 540; MSI 1,058', '<a href="/ipu-bba-cutoff.php">BBA cutoff</a>'], ['B.Com (Hons)', 'GGSIPU CET', 'USMS 202; VIPS-TC 538; MSI 576', '<a href="/ipu-bcom-cutoff-2025.php">B.Com cutoff</a>'], ['BCA', 'GGSIPU CET', 'MSI 336; VIPS-TC 546; MAIMS 899', '<a href="/top-bca-colleges-ipu.php">BCA colleges</a>'], ['BJMC', 'GGSIPU CET', 'VIPS-TC 500; MAIMS 972; USMC 1,178', '<a href="/ipu-bjmc-cutoff-2025.php">BJMC cutoff</a>'], ['BA Economics', 'GGSIPU CET', 'USHSS 250; MAIMS 727; VIPS-TC 748', '<a href="/ipu-ba-economics-cutoff-2025.php">BA Economics cutoff</a>']], 'IPU cutoff by course'); ?>
<p>GGSIPU publishes closing ranks for each round. It does not publish percentiles or scores, so any table of percentiles is a guess.</p>
<p class="ipu-src">Source: <a href="https://ipu.admissions.nic.in/cut-off-2026-27/" target="_blank" rel="noopener">GGSIPU cutoff lists for 2026-27</a>.</p>
<?php }],
    ['strip', 'Not sure where your CET rank fits?', 'Tell us your course, rank and category, and we will check it', 'Call about CET cutoff'],
    ['exams', 'Which exam', 'Which exam is used for which course', function () { off_table(['Course', 'Used first', 'Used next'], [['BBA, B.Com, BJMC, BCA, BA English, BA Economics', 'GGSIPU CET', 'CUET UG, for vacant seats'], ['B.Tech', 'JEE Main', 'CUET UG, for vacant seats'], ['BA LLB, BBA LLB', 'CLAT', 'CUET UG, for vacant seats'], ['LLB (3 years)', 'GGSIPU CET', 'None'], ['MBA', 'CAT, then CMAT', 'GGSIPU CET, then CUET PG'], ['MCA', 'NIMCET', 'GGSIPU CET, then CUET PG']], 'Entrance exams at IP University'); ?>
<p class="ipu-src">Source: GGSIPU admission brochures for 2026-27.</p>
<?php }],
    ['plan', ('CET ' . ADM_YEAR), ('Should you take the CET or CUET in ' . ADM_YEAR . '?'), '<p>Take both if you can. The CET decides most seats in these courses, so prepare for it first. CUET is a second chance if seats stay vacant, and it also counts at other universities. The CET 2027 and CUET UG 2027 dates are not out yet. We checked on 27 December 2026.</p>'],
  ],
  'faqs' => [
    ['question' => 'Is the IPU CET still conducted?', 'answer' => 'Yes. The CET was held in 2026 and was used first for BBA, B.Com, BJMC, BCA, BA English and BA Economics. The 2027 dates are not announced yet.'],
    ['question' => 'Has CUET replaced the IPU CET?', 'answer' => 'No. CUET UG scores are used only for seats left vacant after the CET merit list.'],
    ['question' => 'What is a good rank in the IPU CET for BBA?', 'answer' => 'For Delhi general students in 2026, rank 540 was enough for VIPS-TC, 1,058 for MSI and 1,944 for MAIMS by round 3 (first shift).'],
    ['question' => 'Is the BBA rank the same as the B.Com rank?', 'answer' => 'No. Each course has its own CET paper and its own rank list.'],
  ],
  'end' => ['Need help with your CET rank?', 'Rank check, college choice and choice filling', 'Call about CET cutoff'],
  'related' => [
    ['title' => 'IPU BBA Cutoff', 'url' => '/ipu-bba-cutoff.php', 'desc' => 'Closing ranks by college'],
    ['title' => 'IPU B.Com Cutoff', 'url' => '/ipu-bcom-cutoff-2025.php', 'desc' => 'Closing ranks by college'],
    ['title' => 'IPU BJMC Cutoff', 'url' => '/ipu-bjmc-cutoff-2025.php', 'desc' => 'Closing ranks by college'],
    ['title' => 'CUET Route in IPU', 'url' => '/cuet-admission-ipu.php', 'desc' => 'How vacant seats are filled'],
    ['title' => 'IPU Counselling', 'url' => '/ipu-counselling.php', 'desc' => 'Rounds, choice filling and documents'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>