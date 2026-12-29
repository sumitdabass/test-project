<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MSI Janakpuri Admission <?= ADM_YEAR ?> | BBA, BCA, B.Com Fees &amp; Cutoff – IPU</title>
<meta name="description" content="MSI Janakpuri admission <?= ADM_YEAR ?> under IPU: BBA, BCA, B.Com, MBA, BA LLB and BBA LLB. Seats, fees, closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/msi-admission.php">
<meta property="og:title" content="MSI Janakpuri Admission <?= ADM_YEAR ?> | BBA, BCA, B.Com Fees &amp; Cutoff – IPU">
<meta property="og:description" content="MSI Janakpuri admission <?= ADM_YEAR ?> under IPU: BBA, BCA, B.Com, MBA, BA LLB and BBA LLB. Seats, fees, closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/msi-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MSI Janakpuri Admission <?= ADM_YEAR ?> | BBA, BCA, B.Com Fees &amp; Cutoff – IPU">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MSI Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("MSI Janakpuri Admission " . ADM_YEAR . " – Commerce, BBA &amp; Humanities");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['MSI', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MSI';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-auto-pf.php';
$pf = college_auto_pf('msi-admission', [
    'short_name' => 'MSI', 'address' => 'C-4, Janakpuri, New Delhi-110058',
    'about_text' => '<p>Maharaja Surajmal Institute (MSI) shares the Janakpuri campus area with <a href="/msit-admission.php">MSIT</a>, which runs only B.Tech. The two belong to the same trust but have separate seats and choice codes. MSI does not run BA Economics or BA English, though many older lists say so.</p><p>Janakpuri West is the nearest metro station.</p>',
    'campus_life' => ["Computer laboratories", "Library and seminar halls", "Common auditorium"],
    'related_pages' => [
      ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
      ['title' => 'IPU Law Admission', 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and LLB'],
      ['title' => 'MSIT Admission', 'url' => '/msit-admission.php', 'desc' => 'B.Tech at the sister college'],
      ['title' => 'IPU MBA Admission', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Exams, fees, dates and colleges'],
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
  "name": "Maharaja Surajmal Institute (MSI)",
  "alternateName": "MSI",
  "url": "https://ipu.co.in/msi-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "C-4, Janakpuri",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110058",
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
