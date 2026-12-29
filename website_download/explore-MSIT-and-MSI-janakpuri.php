<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");

?>

<?php

include_once("include/form-handler.php");

?>

<!--====== Title ======-->
<title>MSIT &amp; MSI Janakpuri <?= ADM_YEAR ?> | B.Tech, BBA Admission &amp; Cutoff</title>

<meta name="description" content="MSIT and MSI Janakpuri for <?= ADM_YEAR ?> admission: which has B.Tech, BBA or law, with seats, fees, closing ranks and management quota. Call 9899991342.">
<meta name="keywords" content="MSIT B.Tech, MSI Janakpuri, MSIT admission <?= ADM_YEAR ?>, MSIT engineering college, MSI BBA, law program MSIT, MSIT placement data, GGSIPU engineering, MSIT management quota, MSIT JEE Main">

<!-- Canonical URL -->
<link rel="canonical" href="https://ipu.co.in/explore-MSIT-and-MSI-janakpuri.php">

<!-- Open Graph Tags -->
<meta property="og:type" content="article">
<meta property="og:url" content="https://ipu.co.in/explore-MSIT-and-MSI-janakpuri.php">
<meta property="og:title" content="MSIT &amp; MSI Janakpuri <?= ADM_YEAR ?> | B.Tech, BBA Admission &amp; Cutoff">
<meta property="og:description" content="MSIT and MSI Janakpuri for <?= ADM_YEAR ?> admission: which has B.Tech, BBA or law, with seats, fees, closing ranks and management quota. Call 9899991342.">
<meta property="og:image" content="https://ipu.co.in/assets/images/explore-MSIT-and-MSI-janakpuri.jpg">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MSIT &amp; MSI Janakpuri <?= ADM_YEAR ?> | B.Tech, BBA Admission &amp; Cutoff">
<meta name="twitter:description" content="MSIT and MSI Janakpuri for <?= ADM_YEAR ?> admission: which has B.Tech, BBA or law, with seats, fees, closing ranks and management quota. Call 9899991342.">
<meta name="twitter:image" content="https://ipu.co.in/assets/images/explore-MSIT-and-MSI-janakpuri.jpg">

<!-- EducationalOrganization Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "MSIT Janakpuri",
  "alternateName": ["Maharaja Surajmal Institute of Technology", "MSIT"],
  "description": "MSIT Janakpuri is a premier engineering college affiliated with Guru Gobind Singh Indraprastha University (GGSIPU) offering B.Tech in CSE, IT, ECE, EEE with strong placement records.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Janakpuri",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "addressCountry": "IN",
    "postalCode": "110058"
  },
  "url": "https://ipu.co.in/explore-MSIT-and-MSI-janakpuri.php",
  "telephone": "+91-9899991342",
  "email": "admission@ipu.co.in"
}
</script>


<?php include 'include/components/article-frame-css.php'; ?>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[
    {"@type":"ListItem","position":1,"name":"Home","item":"https://ipu.co.in/"},
    {"@type":"ListItem","position":2,"name":"MSIT and MSI Janakpuri","item":"https://ipu.co.in/explore-MSIT-and-MSI-janakpuri.php"}
]}
</script>
</head>

<body>

    <!--====== HEADER PART START ======-->
    <?php include_once("include/base-nav.php") ?>
    <!--====== HEADER PART END ======-->




    <!--====== BANNER PART START ======-->

<?php
$hero_h1 = 'Explore MSIT &amp; MSI Janakpuri: Premier Institutions for Engineering, Management, Law, and More';
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MSIT or MSI';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'MSIT and MSI are two separate colleges of the same trust in Janakpuri, Delhi, both under IP University (GGSIPU). MSIT runs only B.Tech, with 780 seats, on JEE Main rank. MSI runs BBA, B.Com, BCA, MBA and law. MSI uses the GGSIPU CET for the first three, CAT for MBA and CLAT for law.',
  'intro'   => '<p>The names are easy to mix up when you fill choices. For full details, see <a href="/msit-admission.php">MSIT admission</a> or <a href="/msi-admission.php">MSI admission</a>.</p>',
  'sections' => [
    ['courses', 'Courses', 'Courses and seats at MSIT and MSI', function () { ?>
<h3>MSIT</h3>
<?php off_seats('msit'); ?>
<h3>MSI</h3>
<?php off_seats('msi'); }],
    ['strip', 'MSIT or MSI?', 'Tell us your course and rank, and we will tell you which one fits', 'Call about MSIT and MSI'],
    ['cutoff', 'Cutoff', 'MSIT and MSI cutoff 2026', function () { ?>
<h3>MSIT</h3>
<?php off_cutoff_college('msit'); ?>
<h3>MSI</h3>
<?php off_cutoff_college('msi'); }],
    ['fees', 'Fees', 'MSIT and MSI fees', function () { off_table(['College', 'Course', 'Tuition a year (2025-26 order)'], [['MSIT', 'B.Tech', 'Rs. 1,23,600'], ['MSI', 'MBA', 'Rs. 1,37,500'], ['MSI', 'BA LLB and BBA LLB', 'Rs. 92,000'], ['MSI', 'BBA', 'Rs. 88,400'], ['MSI', 'BCA', 'Rs. 86,400'], ['MSI', 'B.Com (Hons)', 'Rs. 80,500']], 'Fees at MSIT and MSI'); off_fee_note(); off_src('fee'); }],
    ['quota', 'Management quota', 'Management quota at MSIT and MSI', '<p>MSIT has 78 management-quota seats in the 2026-27 notice, all for B.Tech. MSI has 24 for BCA, 12 each for MBA and B.Com, and 6 each for BA LLB and BBA LLB. You still need a valid entrance score, and tuition is the same as for a counselling seat. The rules are in <a href="/IP-University-management-quota-admission-eligibility-criteria.php">management quota admission in IP University</a>.</p>'],
    ['strip', 'Not sure where your rank fits?', 'We will check it against the 2026 lists for both colleges', 'Call about MSIT and MSI'],
  ],
  'faqs' => [
    ['question' => 'What is the difference between MSIT and MSI?', 'answer' => 'MSIT runs only B.Tech. MSI runs BBA, B.Com, BCA, MBA and law. They belong to the same trust and are both in Janakpuri, but the seats and choice codes are separate.'],
    ['question' => 'What B.Tech branches does MSIT offer?', 'answer' => 'CSE, IT, Electronics & Communication, and Electrical & Electronics. The first three also run in a second shift.'],
    ['question' => 'Is MSIT or MSI harder to get into?', 'answer' => 'You cannot compare them directly, because they use different entrance tests. In round 3 of 2026, MSIT CSE closed at JEE Main rank 1,30,100 and MSI BBA at GGSIPU CET rank 1,058, both first shift, Delhi general.'],
    ['question' => 'Does MSIT have a management quota?', 'answer' => 'Yes, 78 of its 780 seats in 2026-27, which is 10%. You still need an entrance score.'],
  ],
  'end' => ['Need help with MSIT or MSI admission?', 'Rank check, choice filling and management quota', 'Call about MSIT and MSI'],
  'related' => [
    ['title' => 'MSIT Admission', 'url' => '/msit-admission.php', 'desc' => 'B.Tech seats, cutoff and fees'],
    ['title' => 'MSI Admission', 'url' => '/msi-admission.php', 'desc' => 'BBA, B.Com, BCA, MBA and law'],
    ['title' => 'MSIT Cutoff', 'url' => '/msit-cutoff.php', 'desc' => 'Closing ranks by branch'],
    ['title' => 'MAIT and MAIMS Rohini', 'url' => '/exploring-MAIT-and-MAIMS.php', 'desc' => 'The other pair with similar names'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php") ?>

    <!--====== jquery js ======-->
    <!--====== Bootstrap js ======-->
    <!--====== Slick js ======-->
    <!--====== Isotope js ======-->
    <!--====== Images Loaded js ======-->
    <!--====== nice select js ======-->
    <!--====== Magnific Popup js ======-->
    <!--====== counterup js ======-->
    <!--====== appear js ======-->
    <!--====== waypoints js ======-->
    <!--====== Ajax Contact js ======-->
    <!--====== Main js ======-->
    </body>

</html>