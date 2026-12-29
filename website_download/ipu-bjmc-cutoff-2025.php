<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU BJMC Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission</title>
<meta name="description" content="IPU BJMC cutoff 2026: closing CET ranks for VIPS-TC, MAIMS, USMC, JIMS and every other college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="ipu bjmc cutoff, bjmc cutoff ipu, bjmc colleges in delhi cutoff, ipu bjmc cutoff 2025, ggsipu bjmc closing score">
<link rel="canonical" href="https://ipu.co.in/ipu-bjmc-cutoff-2025.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU BJMC Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission">
<meta property="og:description" content="IPU BJMC cutoff 2026: closing CET ranks for VIPS-TC, MAIMS, USMC, JIMS and every other college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-bjmc-cutoff-2025.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU BJMC Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission">
<meta name="twitter:description" content="IPU BJMC cutoff 2026: closing CET ranks for VIPS-TC, MAIMS, USMC, JIMS and every other college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU BJMC Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission",
  "description": "College-wise BJMC closing ranks in GGSIPU counselling 2026, based on GGSIPU CET ranks.",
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
    {"@type": "ListItem", "position": 3, "name": "BJMC Cutoff 2025"}
  ]
}
</script>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU BJMC Cutoff 2026 – CET Ranks for " . ADM_YEAR . " Admission");
$hero_intro = "College-wise GGSIPU CET closing ranks for BJMC colleges under GGSIPU";
$hero_breadcrumbs = [['Home', '/'], ['Cutoff Analysis', '/ipu-cutoff-analysis.php'], ['BJMC Cutoff 2026', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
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
  'answer'  => 'In 2026, BJMC (BA JMC) at VIPS-TC closed at GGSIPU CET rank 500 in round 3 for Delhi general students. MAIMS closed at 972, USMC at 1,178 and JIMS Vasant Kunj at 1,411 (first shift). Seats go by CET rank first; CUET is used only for vacant seats. The table below gives every college, from the official lists.',
  'intro'   => '<p>GGSIPU publishes closing ranks, not percentiles. Percentile tables you may see elsewhere are guesses.</p>',
  'sections' => [
    ['cutoff', 'Cutoff 2026', 'BJMC cutoff 2026 by college', function () { off_cutoff_course('jmc', 'CET rank', null, 25); }],
    ['strip', 'Not sure where your rank fits?', 'Tell us your rank and category, and we will check it against these lists', 'Call about BJMC cutoff'],
    ['use', 'How to use it', ('How to use these ranks for ' . ADM_YEAR . ' admission'), '<ol>
<li>Find your GGSIPU CET rank when the 2027 result is out. Use the rank, not the marks or the percentile.</li>
<li>Pick the right column. Delhi students (Class 12 from a Delhi school) and students from outside Delhi have separate lists.</li>
<li>Put the colleges you want most at the top, then add some where the round 1 closing rank is later than yours.</li>
<li>Expect some movement. Ranks change every year with the number of candidates and seats, so treat this list as a guide.</li>
</ol>
<p>The rounds are explained in <a href="/ipu-counselling.php">IPU counselling</a>.</p>'],
    ['next', null, 'Fees, seats and eligibility', '<p>Eligibility, fees and seats are in <a href="/guide-to-bjmc-colleges-under-ip-university.php">BJMC admission in IP University</a>.</p>'],
  ],
  'faqs' => [
    ['question' => 'What rank is needed for BJMC at VIPS?', 'answer' => 'In 2026, VIPS-TC BJMC (first shift) closed at CET rank 251 in round 1 and 500 in round 3 for Delhi general students. For students from outside Delhi it closed at 92 and 281.'],
    ['question' => 'Is IPU BJMC admission based on CUET or IPU CET?', 'answer' => 'The GGSIPU CET comes first. CUET UG scores are used only for seats left vacant after the CET merit list.'],
    ['question' => 'Does BVP offer BJMC?', 'answer' => 'BVICAM does. It is a separate Bharati Vidyapeeth institute at the same Paschim Vihar address as the BVP engineering college.'],
    ['question' => 'Where is the 2025 cutoff?', 'answer' => ('GGSIPU keeps the 2025-26 lists on its admission site, ipu.admissions.nic.in. This page shows the newer 2026-27 lists, which are the better guide for ' . ADM_YEAR . '.')],
  ],
  'end' => ['Need help reading the BJMC cutoff?', 'Rank check, college choice and choice filling', 'Call about BJMC cutoff'],
  'related' => [
      ['title' => 'BJMC Admission in IPU', 'url' => '/guide-to-bjmc-colleges-under-ip-university.php', 'desc' => 'Colleges, fees and cutoff'],
      ['title' => 'BVICAM Admission', 'url' => '/bvicam-admission.php', 'desc' => 'BJMC and MCA at Paschim Vihar'],
      ['title' => 'VIPS-TC Pitampura', 'url' => '/vips-admission.php', 'desc' => 'Courses, seats and fees'],
      ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
    ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>