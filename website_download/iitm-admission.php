<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IITM Delhi Admission <?= ADM_YEAR ?> | IPU B.Com, BCA, BBA</title>
<meta name="description" content="IITM Janakpuri, Delhi admission <?= ADM_YEAR ?> under IPU: BBA 360 seats, BCA 240, BJMC 180 and B.Com 120. Fees, closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/iitm-admission.php">
<meta property="og:title" content="IITM Delhi Admission <?= ADM_YEAR ?> | IPU B.Com, BCA, BBA">
<meta property="og:description" content="IITM Janakpuri, Delhi admission <?= ADM_YEAR ?> under IPU: BBA 360 seats, BCA 240, BJMC 180 and B.Com 120. Fees, closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/iitm-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IITM Delhi Admission <?= ADM_YEAR ?> | IPU B.Com, BCA, BBA">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['IITM Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("IITM Delhi Admission " . ADM_YEAR . " – B.Com, BCA &amp; BBA Courses");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['IITM', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about IITM';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BBA',
  'answer'  => 'IITM (Institute of Information Technology and Management), Janakpuri, is a private college under GGSIPU. It has 360 BBA seats, 240 BCA seats, 180 BJMC seats and 120 B.Com (Hons) seats, plus MBA and MCA. Undergraduate admission is by GGSIPU CET rank. Tuition is Rs. 1,07,800 to Rs. 1,13,200 a year in the 2025-26 fee order.',
  'intro'   => '<p>Two colleges in Janakpuri have nearly the same name. This page is about the Institute of Information Technology and Management, at D-29, Institutional Area. The <a href="/iintm-admission.php">Institute of Innovation in Technology and Management</a>, also called IITM, is a separate college next to it. Check the full name on the portal when you fill your choices.</p>',
  'sections' => college_sections([
    'key' => 'iitm', 'name' => 'IITM', 'exam' => 'cet',
    'process' => '<h3>BBA, BCA, B.Com and BJMC</h3>
<p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12 with a pass in English. BCA also needs Maths or a computer subject.</p>
<h3>MBA and MCA</h3>
<p>MBA seats go to CAT, then CMAT, then GGSIPU CET, then CUET PG candidates. For MCA, the tests are NIMCET and the GGSIPU CET.</p>
<h3>Steps</h3>
<ol>
<li>Take the entrance test for your course.</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill IITM and your other choices in your true order of preference. First and second shift are separate choices.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>',
    'placements' => '<p>We could not verify an average package for IITM from a dated college document, so we do not quote one. Ask the placement cell for last year\'s list for your course: students registered, students placed and the median offer.</p>',
    'quota' => ['/bba-management-quota-ipu.php', 'BBA management quota in IPU'],
    'campus' => '<p>IITM is at D-29, Institutional Area, Janakpuri, in west Delhi, with metro and bus links to Dwarka, Tilak Nagar and Uttam Nagar. The college has computer labs, a library, seminar rooms and student clubs.</p>',
    'similar' => [
      ['/msi-admission.php', 'MSI, Janakpuri', 'lower tuition and earlier closing ranks in BBA, B.Com and BCA'],
      ['/meri-admission.php', 'MERI, Janakpuri', 'BBA, BCA, B.Com, BJMC and MBA with lower tuition'],
      ['/maims-admission.php', 'MAIMS, Rohini', 'a similar course list, plus law'],
      ['/tips-admission.php', 'TIPS (Trinity), Dwarka', 'BBA, BCA, B.Com, BJMC and BA LLB in Dwarka'],
    ],
  ]),
  'faqs' => [
    ['question' => 'Is IITM affiliated to IP University?', 'answer' => 'Yes. The Institute of Information Technology and Management, Janakpuri, is affiliated to Guru Gobind Singh Indraprastha University (GGSIPU).'],
    ['question' => 'What courses does IITM Delhi offer?', 'answer' => 'BBA, BCA, B.Com (Hons), BA (JMC), MBA and MCA. The undergraduate courses are four years long.'],
    ['question' => 'What is the BBA cutoff at IITM?', 'answer' => 'In 2026, IITM BBA (first shift) closed at GGSIPU CET rank 2,510 in round 1 and 5,273 in round 3 for Delhi general students. For students from outside Delhi it closed at 1,445 and 3,396.'],
    ['question' => 'What is the fee at IITM Janakpuri?', 'answer' => 'In the 2025-26 fee order, yearly tuition is Rs. 1,13,200 for BBA and BJMC, Rs. 1,11,100 for BCA, Rs. 1,07,800 for B.Com, and Rs. 1,85,200 for MBA and MCA. University charges add Rs. 24,500 a year.'],
    ['question' => 'How do I get admission in IITM?', 'answer' => 'Take the GGSIPU CET for your course, register for GGSIPU counselling and add IITM to your choices. Seats are allotted by rank. A few seats are filled through the management quota on a merit list.'],
    ['question' => 'Are there two IITM colleges in Janakpuri?', 'answer' => 'Yes. The Institute of Information Technology and Management is at D-29, and the Institute of Innovation in Technology and Management is at D-27/28. Both are called IITM. They are separate colleges with their own seats and cutoffs.'],
    ['question' => ('When does IITM admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates or the CET 2027 dates. Last year the brochure came out on 28 January.'],
  ],
  'end' => ['Need help with IITM admission?', 'Course choice, cutoff check, choice filling and management quota', 'Call about IITM'],
  'related' => [
    ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BJMC Admission in IPU', 'url' => '/guide-to-bjmc-colleges-under-ip-university.php', 'desc' => 'Colleges, fees and cutoff'],
    ['title' => 'MSI Janakpuri', 'url' => '/msi-admission.php', 'desc' => 'BBA, B.Com, BCA, MBA and law'],
    ['title' => 'BBA Management Quota', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'IPU BCA Admission', 'url' => '/bca-admission-ipu.php', 'desc' => 'Eligibility, fees and colleges'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Institute of Information Technology and Management (IITM)",
  "alternateName": "IITM",
  "url": "https://ipu.co.in/iitm-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Janakpuri",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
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
