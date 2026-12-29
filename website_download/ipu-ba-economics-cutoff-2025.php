<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU BA Economics Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission</title>
<meta name="description" content="IPU BA Economics cutoff 2026: closing CET ranks for USHSS, MAIMS, VIPS-TC and JIMS Rohini, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="ipu ba economics cutoff, ipu ba eco cutoff, ipu ba economics cutoff 2025, ggsipu ba economics closing score, ba economics colleges in ipu">
<link rel="canonical" href="https://ipu.co.in/ipu-ba-economics-cutoff-2025.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU BA Economics Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission">
<meta property="og:description" content="IPU BA Economics cutoff 2026: closing CET ranks for USHSS, MAIMS, VIPS-TC and JIMS Rohini, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-ba-economics-cutoff-2025.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU BA Economics Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission">
<meta name="twitter:description" content="IPU BA Economics cutoff 2026: closing CET ranks for USHSS, MAIMS, VIPS-TC and JIMS Rohini, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU BA Economics Cutoff 2026: CET Ranks for <?= ADM_YEAR ?> Admission",
  "description": "College-wise BA Economics closing ranks in GGSIPU counselling 2026, based on GGSIPU CET ranks.",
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
    {"@type": "ListItem", "position": 3, "name": "BA Economics Cutoff 2025"}
  ]
}
</script>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU BA Economics Cutoff 2026 – CET Ranks for " . ADM_YEAR . " Admission");
$hero_intro = "College-wise GGSIPU CET closing ranks for BA Economics colleges under GGSIPU";
$hero_breadcrumbs = [['Home', '/'], ['Cutoff Analysis', '/ipu-cutoff-analysis.php'], ['BA Economics Cutoff 2026', '']];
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
  'answer'  => 'In 2026, BA (Hons) Economics at USHSS closed at GGSIPU CET rank 250 in round 3 for Delhi general students. MAIMS closed at 727, VIPS-TC at 748 and JIMS Rohini at 976 (first shift). These four are the only IPU colleges with the course. Seats go by CET rank first; CUET is used only for vacant seats.',
  'intro'   => '<p>GGSIPU publishes closing ranks, not percentiles. Percentile tables you may see elsewhere are guesses.</p>',
  'sections' => [
    ['cutoff', 'Cutoff 2026', 'BA Economics cutoff 2026 by college', function () { off_cutoff_course('eco', 'CET rank'); }],
    ['strip', 'Not sure where your rank fits?', 'Tell us your rank and category, and we will check it against these lists', 'Call about BA Economics cutoff'],
    ['use', 'How to use it', ('How to use these ranks for ' . ADM_YEAR . ' admission'), '<ol>
<li>Find your GGSIPU CET rank when the 2027 result is out. Use the rank, not the marks or the percentile.</li>
<li>Pick the right column. Delhi students (Class 12 from a Delhi school) and students from outside Delhi have separate lists.</li>
<li>Put the colleges you want most at the top, then add some where the round 1 closing rank is later than yours.</li>
<li>Expect some movement. Ranks change every year with the number of candidates and seats, so treat this list as a guide.</li>
</ol>
<p>The rounds are explained in <a href="/ipu-counselling.php">IPU counselling</a>.</p>'],
    ['next', null, 'Fees, seats and eligibility', '<p>Eligibility, fees and seats are in <a href="/ba-economics-admission-ipu.php">BA Economics admission in IP University</a>.</p>'],
  ],
  'faqs' => [
    ['question' => 'What rank is needed for BA Economics at VIPS?', 'answer' => 'In 2026, VIPS-TC BA Economics (first shift) closed at CET rank 250 in round 1 and 748 in round 3 for Delhi general students. For students from outside Delhi it closed at 200 and 654.'],
    ['question' => 'Is BA Economics admission in IPU based on CUET or IPU CET?', 'answer' => 'The GGSIPU CET comes first. CUET UG scores are used only for seats left vacant after the CET merit list.'],
    ['question' => 'Does MSI offer BA Economics?', 'answer' => 'No. MSI is not in the 2026-27 seat notice or the cutoff list for this course. USHSS, VIPS-TC, MAIMS and JIMS Rohini are.'],
    ['question' => 'Where is the 2025 cutoff?', 'answer' => ('GGSIPU keeps the 2025-26 lists on its admission site, ipu.admissions.nic.in. This page shows the newer 2026-27 lists, which are the better guide for ' . ADM_YEAR . '.')],
  ],
  'end' => ['Need help reading the BA Economics cutoff?', 'Rank check, college choice and choice filling', 'Call about BA Economics cutoff'],
  'related' => [
      ['title' => 'BA Economics in IPU', 'url' => '/ba-economics-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'BA English in IPU', 'url' => '/ba-english-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
    ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>