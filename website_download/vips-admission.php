<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>VIPS-TC Pitampura Admission <?= ADM_YEAR ?> | BBA, BCA, BCom, BJMC, Law, B.Tech – IPU</title>
<meta name="description" content="VIPS-TC Pitampura admission <?= ADM_YEAR ?> under IPU: B.Tech 900 seats, BBA, BCA, B.Com, BJMC, BA LLB and BBA LLB. Fees, cutoff, process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/vips-admission.php">
<meta property="og:title" content="VIPS-TC Pitampura Admission <?= ADM_YEAR ?> | BBA, BCA, BCom, BJMC, Law, B.Tech – IPU">
<meta property="og:description" content="VIPS-TC Pitampura admission <?= ADM_YEAR ?> under IPU: B.Tech 900 seats, BBA, BCA, B.Com, BJMC, BA LLB and BBA LLB. Fees, cutoff, process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/vips-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="VIPS-TC Pitampura Admission <?= ADM_YEAR ?> | BBA, BCA, BCom, BJMC, Law, B.Tech – IPU">
<?php
$breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['VIPS-TC Pitampura', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("VIPS-TC Pitampura Admission " . ADM_YEAR . " – BBA, BCA, BCom, BJMC, Law &amp; B.Tech");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['VIPS-TC', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about VIPS-TC';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-auto-pf.php';
$pf = college_auto_pf('vips-admission', [
    'short_name' => 'VIPS-TC', 'address' => 'AU Block, Outer Ring Road, Pitampura, New Delhi-110034',
    'about_text' => '<p>Vivekananda Institute of Professional Studies, Technical Campus (VIPS-TC, or VIPS Pitampura) has the widest course list of any IPU college: management, commerce, media, economics, English, law, computer applications and engineering.</p><p>Pitampura and Netaji Subhash Place metro stations are the nearest. VIPS-TC also runs an MA in Mass Communication, Economics and English.</p>',
    'campus_life' => [],
    'related_pages' => [
      ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU Law Admission', 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and LLB'],
      ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'BJMC Admission in IPU', 'url' => '/guide-to-bjmc-colleges-under-ip-university.php', 'desc' => 'Colleges, fees and cutoff'],
      ['title' => 'BA Economics in IPU', 'url' => '/ba-economics-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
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
  "name": "Vivekananda Institute of Professional Studies — Technical Campus (VIPS-TC)",
  "alternateName": ["VIPS-TC", "VIPS Pitampura", "VIPS"],
  "url": "https://ipu.co.in/vips-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "AU Block, Outer Ring Road, Pitampura",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110034",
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
