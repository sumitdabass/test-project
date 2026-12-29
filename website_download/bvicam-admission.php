<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>BVICAM Paschim Vihar Admission <?= ADM_YEAR ?> | BJMC, MCA Fees &amp; Seats – IPU</title>
<meta name="description" content="BVICAM Paschim Vihar admission <?= ADM_YEAR ?> under IPU: BA (JMC) 240 seats and MCA 120 seats, with fees, cutoff and admission process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/bvicam-admission.php">
<meta property="og:title" content="BVICAM Paschim Vihar Admission <?= ADM_YEAR ?> | BJMC, MCA Fees &amp; Seats – IPU">
<meta property="og:description" content="BVICAM Paschim Vihar admission <?= ADM_YEAR ?> under IPU: BA (JMC) 240 seats and MCA 120 seats, with fees, cutoff and admission process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/bvicam-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="BVICAM Paschim Vihar Admission <?= ADM_YEAR ?> | BJMC, MCA Fees &amp; Seats – IPU">
<?php
$breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['BVICAM Paschim Vihar', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("BVICAM Paschim Vihar Admission " . ADM_YEAR . " – BA(JMC) &amp; MCA at IPU");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['BVICAM', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about BVICAM';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-auto-pf.php';
$pf = college_auto_pf('bvicam-admission', [
    'short_name' => 'BVICAM', 'address' => 'A-4, Paschim Vihar, Rohtak Road, New Delhi-110063',
    'about_text' => '<p>Bharati Vidyapeeth\'s Institute of Computer Applications and Management (BVICAM) runs journalism and computer applications courses. It shares its Paschim Vihar address with <a href="/BVP.php">BVCOE (BVP)</a>, the Bharati Vidyapeeth engineering college.</p><p>Paschim Vihar East and West are the nearest metro stations, on the Green Line.</p>',
    'campus_life' => ["Media studio for BJMC students", "Computer laboratories", "Library"],
    'related_pages' => [
      ['title' => 'BJMC Admission in IPU', 'url' => '/guide-to-bjmc-colleges-under-ip-university.php', 'desc' => 'Colleges, fees and cutoff'],
      ['title' => 'BVP Admission', 'url' => '/BVP.php', 'desc' => 'B.Tech at Paschim Vihar'],
      ['title' => 'MCA Admission in IPU', 'url' => '/mca-admission-ipu.php', 'desc' => 'Eligibility, exam and colleges'],
      ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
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
  "name": "Bharati Vidyapeeth's Institute of Computer Applications & Management (BVICAM)",
  "alternateName": ["BVICAM", "BVICAM Paschim Vihar"],
  "url": "https://ipu.co.in/bvicam-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "A4, Paschim Vihar, Rohtak Road",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110063",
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
