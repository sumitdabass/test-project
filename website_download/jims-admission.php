<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>JIMS Rohini Admission <?= ADM_YEAR ?> | IPU BBA, BCA, PGDM</title>
<meta name="description" content="JIMS Rohini admission <?= ADM_YEAR ?>: BBA, BCA, BA Economics and MCA under IPU, plus PGDM. Seats, fees, closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/jims-admission.php">
<meta property="og:title" content="JIMS Rohini Admission <?= ADM_YEAR ?> | IPU BBA, BCA, PGDM">
<meta property="og:description" content="JIMS Rohini admission <?= ADM_YEAR ?>: BBA, BCA, BA Economics and MCA under IPU, plus PGDM. Seats, fees, closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/jims-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="JIMS Rohini Admission <?= ADM_YEAR ?> | IPU BBA, BCA, PGDM">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['JIMS Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("JIMS Rohini Admission " . ADM_YEAR . " – BBA, BCA &amp; PGDM");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['JIMS', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about JIMS';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BBA',
  'answer'  => 'JIMS Rohini (Jagan Institute of Management Studies, Sector 5) is a private college under GGSIPU with BBA, BCA, BA Economics and MCA. Undergraduate admission is by GGSIPU CET rank. BBA tuition is Rs. 1,13,200 a year in the 2025-26 fee order. JIMS also runs a PGDM, which is separate from IP University and admits directly.',
  'intro'   => '<p>JIMS is used by three IPU colleges in Delhi. This page is about JIMS Rohini. For the others, see <a href="/jims-kalkaji-admission.php">JIMS Kalkaji</a> (BBA, B.Com) and <a href="/jims-vasant-kunj-admission.php">JIMS Vasant Kunj</a> (BBA, BCA, BJMC). JIMS does not offer an IPU MBA.</p>',
  'sections' => college_sections([
    'key' => 'jims', 'name' => 'JIMS Rohini', 'exam' => 'cet',
    'courses_note' => '<p>The PGDM is an AICTE-approved diploma, not a GGSIPU degree, so it is not in the table. To compare it with an MBA, read <a href="/mba-vs-pgdm.php">MBA vs PGDM</a>.</p>',
    'process' => '<h3>BBA, BCA and BA Economics</h3>
<p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12 with a pass in English. BCA also needs Maths or a computer subject. Register for GGSIPU counselling, add JIMS Rohini to your choices, and pay the part fee when a seat is allotted.</p>
<h3>MCA</h3>
<p>The entrance tests are NIMCET and the GGSIPU CET, followed by GGSIPU counselling.</p>
<h3>PGDM</h3>
<p>Apply to JIMS itself with a CAT, MAT, XAT or GMAT score. JIMS holds its own selection process.</p>',
    'fees_note' => '<p>These fees are for the GGSIPU courses. JIMS sets the PGDM fee itself, so ask the college for it.</p>',
    'placements' => '<p>We could not verify an average package for the GGSIPU courses at JIMS Rohini from a dated college document, so we do not quote one. PGDM and BBA placements are different, so ask for the BBA or BCA figures on their own.</p>',
    'quota' => ['/bba-management-quota-ipu.php', 'BBA management quota in IPU'],
    'campus' => '<p>JIMS Rohini is at 3, Institutional Area, Sector 5, Rohini, near the Rajiv Gandhi Cancer Institute, in north-west Delhi. The nearest metro line is the Red Line. The campus has computer labs, a library, seminar halls and student committees.</p>',
    'similar' => [
      ['/maims-admission.php', 'MAIMS, Rohini', 'more BBA seats and slightly earlier closing ranks'],
      ['/rdias-admission.php', 'RDIAS, Rohini', 'BBA, B.Com and MBA'],
      ['/dias-admission.php', 'DIAS, Rohini', 'BBA, B.Com and MBA with lower tuition'],
      ['/vips-admission.php', 'VIPS-TC, Pitampura', 'BBA, BCA and BA Economics, with earlier closing ranks'],
      ['/top-mba-colleges-ipu.php', 'MBA colleges under IPU', 'if you want a degree instead of a PGDM'],
    ],
  ]),
  'faqs' => [
    ['question' => 'Does JIMS Rohini offer an MBA?', 'answer' => 'No. JIMS Rohini offers a PGDM, an AICTE-approved diploma with direct admission through JIMS. It is not an IPU MBA degree and is not part of GGSIPU counselling.'],
    ['question' => 'What is the BBA cutoff at JIMS Rohini?', 'answer' => 'In 2026, JIMS Rohini BBA (first shift) closed at GGSIPU CET rank 1,204 in round 1 and 2,721 in round 3 for Delhi general students. For students from outside Delhi it closed at 745 and 1,479.'],
    ['question' => 'What is the fee at JIMS Rohini?', 'answer' => 'In the 2025-26 fee order, yearly tuition is Rs. 1,13,200 for BBA, Rs. 1,11,100 for BCA, Rs. 1,07,800 for BA Economics and Rs. 1,85,200 for MCA. University charges add Rs. 24,500 a year. The PGDM fee is separate.'],
    ['question' => 'How do I get admission in JIMS?', 'answer' => 'For BBA, BCA and BA Economics, take the GGSIPU CET and register for GGSIPU counselling. For the PGDM, apply directly to JIMS with a CAT, MAT, XAT or GMAT score.'],
    ['question' => 'Does JIMS have multiple campuses?', 'answer' => 'Yes. JIMS Rohini, JIMS Kalkaji and JIMS Vasant Kunj are listed as separate colleges by GGSIPU, each with its own seats and cutoff. JEMTEC in Greater Noida is also from the JIMS group.'],
    ['question' => 'Is JIMS Rohini a good college under IPU?', 'answer' => 'By 2026 BBA cutoff it closed after VIPS-TC, MSI and MAIMS and ahead of IITM and RDIAS. Compare the fee, the shift and your travel time too.'],
    ['question' => ('When does JIMS admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates for BBA, BCA and BA Economics. For the PGDM, JIMS sets its own dates.'],
  ],
  'end' => ['Need help with JIMS admission?', 'BBA or PGDM, cutoff check, choice filling and management quota', 'Call about JIMS'],
  'related' => [
    ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'JIMS Vasant Kunj', 'url' => '/jims-vasant-kunj-admission.php', 'desc' => 'BBA, BCA and BJMC'],
    ['title' => 'JIMS Kalkaji', 'url' => '/jims-kalkaji-admission.php', 'desc' => 'BBA and B.Com'],
    ['title' => 'MBA vs PGDM', 'url' => '/mba-vs-pgdm.php', 'desc' => 'Which one suits you'],
    ['title' => 'BBA Management Quota', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'MAIMS Admission', 'url' => '/maims-admission.php', 'desc' => 'BBA, law, B.Com and BJMC in Rohini'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Jagan Institute of Management Studies (JIMS)",
  "alternateName": "JIMS",
  "url": "https://ipu.co.in/jims-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sector-5, Rohini",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110085",
    "addressCountry": "IN"
  },
  "parentOrganization": {
    "@type": "Organization",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)"
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
