<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>DSPSR Rohini Admission <?= ADM_YEAR ?> | BBA, BCom (Hons.), BCA Fees &amp; Seats – IPU</title>
<meta name="description" content="DSPSR Rohini admission <?= ADM_YEAR ?> under IPU: BBA 140 seats, BCA 100 and B.Com (Hons) 53, with fees, closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/dspsr-admission.php">
<meta property="og:title" content="DSPSR Rohini Admission <?= ADM_YEAR ?> | BBA, BCom (Hons.), BCA Fees &amp; Seats – IPU">
<meta property="og:description" content="DSPSR Rohini admission <?= ADM_YEAR ?> under IPU: BBA 140 seats, BCA 100 and B.Com (Hons) 53, with fees, closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/dspsr-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="DSPSR Rohini Admission <?= ADM_YEAR ?> | BBA, BCom (Hons.), BCA Fees &amp; Seats – IPU">
<?php
$breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['DSPSR Rohini', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("DSPSR Rohini Admission " . ADM_YEAR . " – BBA, BCom (Hons.) &amp; BCA at IPU");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['DSPSR', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about DSPSR';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-auto-pf.php';
$pf = college_auto_pf('dspsr-admission', [
    'short_name' => 'DSPSR', 'address' => '9, Institutional Area, Sector 25, Rohini Phase III, Delhi-110085',
    'about_text' => '<p>Delhi School of Professional Studies and Research (DSPSR) is a small college for BBA, B.Com and BCA, next to DIAS and Sirifort in Sector 25, Rohini.</p>',
    'campus_life' => [],
    'related_pages' => [
      ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU BCA Admission', 'url' => '/bca-admission-ipu.php', 'desc' => 'Eligibility, fees and colleges'],
      ['title' => 'DIAS Rohini', 'url' => '/dias-admission.php', 'desc' => 'BBA, B.Com and MBA'],
      ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
    ],
]);
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Delhi School of Professional Studies and Research (DSPSR)",
  "alternateName": ["DSPSR", "DSPSR Rohini"],
  "url": "https://ipu.co.in/dspsr-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "9, Institutional Area, Sector-25, Rohini Phase-III",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110085",
    "addressCountry": "IN"
  },
  "telephone": "+919899991342",
  "parentOrganization": {
    "@type": "Organization",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)"
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
