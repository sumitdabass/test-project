<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU Law Cutoff 2026: CLAT Ranks for <?= ADM_YEAR ?> Admission</title>
<meta name="description" content="IPU Law cutoff 2026: closing CLAT ranks for BA LLB and BBA LLB at every law college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta name="keywords" content="ipu law cutoff, ggsipu clat cutoff, uslls clat cut off, ipu law cutoff 2025, ipu ba llb cutoff, usls clat cutoff">
<link rel="canonical" href="https://ipu.co.in/ipu-law-cutoff-2025.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU Law Cutoff 2026: CLAT Ranks for <?= ADM_YEAR ?> Admission">
<meta property="og:description" content="IPU Law cutoff 2026: closing CLAT ranks for BA LLB and BBA LLB at every law college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ipu-law-cutoff-2025.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU Law Cutoff 2026: CLAT Ranks for <?= ADM_YEAR ?> Admission">
<meta name="twitter:description" content="IPU Law cutoff 2026: closing CLAT ranks for BA LLB and BBA LLB at every law college, to plan <?= ADM_YEAR ?> admission. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU Law Cutoff 2026: CLAT Ranks for <?= ADM_YEAR ?> Admission",
  "description": "Complete college-wise law cutoff analysis for GGSIPU 2025 based on CLAT scores.",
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
$hero_h1 = ("IPU Law Cutoff 2026 – CLAT Ranks for " . ADM_YEAR . " Admission");
$hero_intro = "College-wise CLAT cutoff for USLS, VIPS Law, MAIMS Law & Trinity – General Category, Delhi Quota";
$hero_breadcrumbs = [['Home', '/'], ['Law Admission', '/IPU-Law-Admission.php'], ['Law Cutoff 2026', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about law';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BA LLB',
  'answer'  => 'In 2026, BA LLB at USLLS closed at CLAT rank 4,267 in round 3 for Delhi general students, and BBA LLB at 5,091. VIPS-TC closed at 17,957 for BA LLB, MSI at 31,327 and MAIMS at 33,240. GGSIPU publishes CLAT ranks, not marks. The tables below give every law college, from the official lists.',
  'intro'   => '<p>GGSIPU publishes closing ranks. Tables of CLAT marks you may see elsewhere are guesses.</p>',
  'sections' => [
    ['ba-llb', 'BA LLB', 'BA LLB cutoff 2026 by college', function () { off_cutoff_course('llb', 'CLAT rank', 'BA LLB', 20); }],
    ['bba-llb', 'BBA LLB', 'BBA LLB cutoff 2026 by college', function () { off_cutoff_course('llb', 'CLAT rank', 'BBA LLB', 20); }],
    ['strip', 'Not sure where your rank fits?', 'Tell us your rank and category, and we will check it against these lists', 'Call about law cutoff'],
    ['use', 'How to use it', ('How to use these ranks for ' . ADM_YEAR . ' admission'), '<ol>
<li>Find your CLAT rank when the 2027 result is out. Use the rank, not the marks or the percentile.</li>
<li>Pick the right column. Delhi students (Class 12 from a Delhi school) and students from outside Delhi have separate lists.</li>
<li>Put the colleges you want most at the top, then add some where the round 1 closing rank is later than yours.</li>
<li>Expect some movement. Ranks change every year with the number of candidates and seats, so treat this list as a guide.</li>
</ol>
<p>The rounds are explained in <a href="/ipu-counselling.php">IPU counselling</a>.</p>'],
    ['next', null, 'Fees, seats and eligibility', '<p>Eligibility, fees and seats are in <a href="/ultimate-guide-to-ballb-admission-in-ip-university.php">BA LLB admission</a> and <a href="/comprehensive-guide-to-bballb-admission-in-ip-university.php">BBA LLB admission in IP University</a>. For all categories, see <a href="/ipu-ba-llb-cutoff.php">IPU BA LLB cutoff</a>.</p>'],
  ],
  'faqs' => [
    ['question' => 'What is the USLLS CLAT cutoff for BA LLB?', 'answer' => 'In 2026, USLLS BA LLB closed at CLAT rank 3,431 in round 1 and 4,267 in round 3 for Delhi general students. For students from outside Delhi it closed at 2,194.'],
    ['question' => 'Is CLAT compulsory for IPU law admission?', 'answer' => 'CLAT comes first for BA LLB and BBA LLB. CUET UG is used only for seats left vacant. There is no GGSIPU CET for the five-year courses; it is only for the three-year LLB.'],
    ['question' => 'Which is easier to get in IPU, BA LLB or BBA LLB?', 'answer' => 'At USLLS, VIPS-TC, MSI and MAIMS, BBA LLB closed at a later rank than BA LLB in 2026, so it was a little easier to get.'],
    ['question' => 'Where is the 2025 cutoff?', 'answer' => ('GGSIPU keeps the 2025-26 lists on its admission site, ipu.admissions.nic.in. This page shows the newer 2026-27 lists, which are the better guide for ' . ADM_YEAR . '.')],
  ],
  'end' => ['Need help reading the law cutoff?', 'Rank check, college choice and choice filling', 'Call about law cutoff'],
  'related' => [
      ['title' => 'IPU Law Admission', 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and LLB'],
      ['title' => 'Top Law Colleges in IPU', 'url' => '/top-law-colleges-ipu.php', 'desc' => 'Compare the leading colleges'],
      ['title' => 'BA LLB Management Quota', 'url' => '/ballb-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
      ['title' => 'USLS Admission', 'url' => '/usls-admission.php', 'desc' => 'The university law school'],
    ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>