<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>GTBIT Admission <?= ADM_YEAR ?> | IPU B.Tech College, Rajouri Garden</title>
<meta name="description" content="GTBIT Rajouri Garden admission <?= ADM_YEAR ?> under IPU: B.Tech seats, fees, JEE Main cutoff and admission process. Call 9899991342 for free guidance.">
<link rel="canonical" href="https://ipu.co.in/gtbit-admission.php">
<meta property="og:title" content="GTBIT Admission <?= ADM_YEAR ?> | IPU B.Tech College, Rajouri Garden">
<meta property="og:description" content="GTBIT Rajouri Garden admission <?= ADM_YEAR ?> under IPU: B.Tech seats, fees, JEE Main cutoff and admission process. Call 9899991342 for free guidance.">
<meta property="og:url" content="https://ipu.co.in/gtbit-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="GTBIT Admission <?= ADM_YEAR ?> | IPU B.Tech College, Rajouri Garden">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['GTBIT Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("GTBIT Admission " . ADM_YEAR . " &ndash; IPU B.Tech College");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['GTBIT', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about GTBIT';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-auto-pf.php';
$pf = college_auto_pf('gtbit-admission', [
    'short_name' => 'GTBIT', 'address' => 'Rajouri Garden, New Delhi',
    'about_text' => '<p>Guru Tegh Bahadur Institute of Technology (GTBIT) is run by the Delhi Sikh Gurdwara Management Committee. It is a Sikh minority college, so part of its seats are kept for Sikh candidates and it has no management quota.</p><p>Its tuition is set by the same fee order as the private colleges and is about the same as BPIT and BVCOE. Rajouri Garden is the nearest metro station, on the Blue and Pink Lines.</p>',
    'campus_life' => [],
    'related_pages' => [
      ['title' => 'IPU B.Tech Admission', 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU B.Tech Cutoff', 'url' => '/ipu-btech-cutoff-2025.php', 'desc' => 'Round-wise JEE Main ranks'],
      ['title' => 'MSIT Admission', 'url' => '/msit-admission.php', 'desc' => 'B.Tech in Janakpuri'],
      ['title' => 'BVP Admission', 'url' => '/BVP.php', 'desc' => 'B.Tech at Paschim Vihar'],
      ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
    ],
]);
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Guru Tegh Bahadur Institute of Technology (GTBIT)",
  "alternateName": "GTBIT",
  "url": "https://ipu.co.in/gtbit-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Rajouri Garden",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110027",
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
