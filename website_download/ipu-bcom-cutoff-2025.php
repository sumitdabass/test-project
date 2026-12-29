<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU B.Com Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission</title>
<meta name="description" content="IPU B.Com cutoff 2026: closing CET ranks for USMS, VIPS-TC, MSI, MAIMS and every other college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="ipu bcom cutoff, ip university bcom cutoff, ipu bcom cutoff 2025, ggsipu bcom closing score, bcom colleges in ipu cutoff">
<link rel="canonical" href="https://ipu.co.in/ipu-bcom-cutoff-2025.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU B.Com Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission">
<meta property="og:description" content="IPU B.Com cutoff 2026: closing CET ranks for USMS, VIPS-TC, MSI, MAIMS and every other college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-bcom-cutoff-2025.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU B.Com Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission">
<meta name="twitter:description" content="IPU B.Com cutoff 2026: closing CET ranks for USMS, VIPS-TC, MSI, MAIMS and every other college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU B.Com Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission",
  "description": "College-wise B.Com closing ranks in GGSIPU counselling 2026, based on GGSIPU CET ranks.",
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
    {"@type": "ListItem", "position": 3, "name": "B.Com Cutoff 2025"}
  ]
}
</script>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU B.Com Cutoff 2026 – CET Ranks for " . ADM_YEAR . " Admission");
$hero_intro = "College-wise GGSIPU CET closing ranks for B.Com colleges under GGSIPU";
$hero_breadcrumbs = [['Home', '/'], ['Cutoff Analysis', '/ipu-cutoff-analysis.php'], ['B.Com Cutoff 2026', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about B.Com';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Com',
  'answer'  => 'In 2026, B.Com (Hons) at USMS closed at GGSIPU CET rank 202 in round 3 for Delhi general students. VIPS-TC closed at 538, MSI at 576 and MAIMS at 982 (first shift). B.Com seats go by CET rank first; CUET is used only for vacant seats. The table below gives every college, from the official lists.',
  'intro'   => '<p>GGSIPU publishes closing ranks, not percentiles. Percentile tables you may see elsewhere are guesses.</p>',
  'sections' => [
    ['cutoff', 'Cutoff 2026', 'B.Com cutoff 2026 by college', function () { off_cutoff_course('bcom', 'CET rank', null, 20); }],
    ['strip', 'Not sure where your rank fits?', 'Tell us your rank and category, and we will check it against these lists', 'Call about B.Com cutoff'],
    ['use', 'How to use it', ('How to use these ranks for ' . ADM_YEAR . ' admission'), '<ol>
<li>Find your GGSIPU CET rank when the 2027 result is out. Use the rank, not the marks or the percentile.</li>
<li>Pick the right column. Delhi students (Class 12 from a Delhi school) and students from outside Delhi have separate lists.</li>
<li>Put the colleges you want most at the top, then add some where the round 1 closing rank is later than yours.</li>
<li>Expect some movement. Ranks change every year with the number of candidates and seats, so treat this list as a guide.</li>
</ol>
<p>The rounds are explained in <a href="/ipu-counselling.php">IPU counselling</a>.</p>'],
    ['next', null, 'Fees, seats and eligibility', '<p>Eligibility, fees and seats are in <a href="/bcom-admission-ipu.php">B.Com admission in IP University</a>. For a comparison, see <a href="/top-bcom-colleges-ipu.php">top B.Com colleges in IPU</a>.</p>'],
  ],
  'faqs' => [
    ['question' => 'What rank is needed for B.Com at VIPS?', 'answer' => 'In 2026, VIPS-TC B.Com (first shift) closed at CET rank 221 in round 1 and 538 in round 3 for Delhi general students. For students from outside Delhi it closed at 135 and 364.'],
    ['question' => 'Is IPU B.Com admission based on CUET or IPU CET?', 'answer' => 'The GGSIPU CET comes first. CUET UG scores are used only for seats left vacant after the CET merit list.'],
    ['question' => 'Which B.Com college in IPU has the highest cutoff?', 'answer' => 'USMS, the university\'s own school, closed first in 2026. VIPS-TC, MSI and MAIMS followed.'],
    ['question' => 'Where is the 2025 cutoff?', 'answer' => ('GGSIPU keeps the 2025-26 lists on its admission site, ipu.admissions.nic.in. This page shows the newer 2026-27 lists, which are the better guide for ' . ADM_YEAR . '.')],
  ],
  'end' => ['Need help reading the B.Com cutoff?', 'Rank check, college choice and choice filling', 'Call about B.Com cutoff'],
  'related' => [
      ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'Top B.Com Colleges in IPU', 'url' => '/top-bcom-colleges-ipu.php', 'desc' => 'Compare the leading colleges'],
      ['title' => 'IPU BBA Cutoff', 'url' => '/ipu-bba-cutoff.php', 'desc' => 'Closing ranks by college'],
      ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
    ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>