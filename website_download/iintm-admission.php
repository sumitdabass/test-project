<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>Institute of Innovation in Technology &amp; Management (IITM)</title>
<meta name="description" content="Institute of Innovation in Technology and Management (IITM) admission <?= ADM_YEAR ?>: BBA, BCA and B.Com seats, fees and 2026 cutoff. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/iintm-admission.php">
<meta property="og:title" content="Institute of Innovation in Technology &amp; Management (IITM)">
<meta property="og:description" content="Institute of Innovation in Technology and Management (IITM) admission <?= ADM_YEAR ?>: BBA, BCA and B.Com seats, fees and 2026 cutoff. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/iintm-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Institute of Innovation in Technology &amp; Management (IITM)">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['IITM Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("Institute of Innovation in Technology and Management (IITM) Admission " . ADM_YEAR);
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['IITM', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about IITM';
$last_updated = '2026-12-28';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BBA',
  'answer'  => 'Institute of Innovation in Technology and Management (IITM), Janakpuri, is a private college under GGSIPU. It has 360 BBA, 240 BCA and 120 B.Com (Hons) seats over two shifts, filled by GGSIPU CET rank. Tuition is Rs. 1,09,800 to Rs. 1,15,300 a year in the 2025-26 fee order. In 2026, BBA closed at rank 8,075 in round 3 for Delhi students.',
  'intro'   => '<p>Two colleges in Janakpuri use the short name IITM. This page is about the Institute of Innovation in Technology and Management, at D-27/28, Institutional Area. The <a href="/iitm-admission.php">Institute of Information Technology and Management</a> next door, at D-29, is a separate college. Check the full name on the portal when you fill your choices.</p>',
  'sections' => college_sections([
    'key' => 'iintm', 'name' => 'IITM', 'exam' => 'cet',
    'courses_note' => '<p>More on each course: <a href="/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php">BBA admission in IP University</a>, <a href="/bcom-admission-ipu.php">B.Com admission in IPU</a> and <a href="/bca-admission-ipu.php">BCA admission in IPU</a>.</p>',
    'process' => '<h3>BBA, BCA and B.Com (Hons)</h3>
<p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12 with a pass in English. BCA also needs Maths or a computer subject.</p>
<h3>Steps</h3>
<ol>
<li>Fill the GGSIPU application form and take the CET for your course.</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill IITM and your other choices in your true order of preference. First and second shift are separate choices.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>
<p>Confused at any step? <a href="tel:+919899991342">Call 9899991342</a> for free guidance.</p>',
    'cutoff_note' => '<p>Compare every college on the <a href="/ipu-bba-cutoff.php">IPU BBA cutoff</a> and <a href="/ipu-bcom-cutoff-2025.php">IPU B.Com cutoff</a> pages.</p>',
    'placements' => '<p>We could not verify an average package for IITM from a dated college document, so we do not quote one. Ask the placement cell for last year\'s list for your course: students registered, students placed and the median offer.</p>',
    'quota' => ['/bba-management-quota-ipu.php', 'BBA management quota in IPU'],
    'campus' => '<p>IITM is at D-27/28, Institutional Area, Janakpuri, New Delhi 110058, in west Delhi. The college describes air-conditioned lecture rooms, computer labs, a library and Wi-Fi on campus. Its website gives a NAAC A grade.</p>',
    'similar' => [
      ['/iitm-admission.php', 'Institute of Information Technology and Management, Janakpuri', 'the college next door, with 360 BBA seats plus BJMC, MBA and MCA'],
      ['/msi-admission.php', 'MSI, Janakpuri', 'lower tuition and earlier closing ranks in BBA, B.Com and BCA'],
      ['/meri-admission.php', 'MERI, Janakpuri', 'BBA, BCA, B.Com, BJMC and MBA with lower tuition'],
      ['/tips-admission.php', 'TIPS (Trinity), Dwarka', 'BBA, BCA, B.Com, BJMC and BA LLB in Dwarka'],
    ],
  ]),
  'faqs' => [
    ['question' => 'Are there two IITM colleges in Janakpuri?', 'answer' => 'Yes. The Institute of Innovation in Technology and Management is at D-27/28, and the Institute of Information Technology and Management is at D-29. Both are called IITM. They are separate GGSIPU colleges with their own seats and cutoffs.'],
    ['question' => 'What courses does the Institute of Innovation in Technology and Management offer?', 'answer' => 'BBA (360 seats), BCA (240) and B.Com (Hons) (120), counting both shifts. All are four-year courses.'],
    ['question' => 'What is the BBA cutoff at the Institute of Innovation in Technology and Management?', 'answer' => 'In 2026, BBA (first shift) closed at GGSIPU CET rank 3,579 in round 1 and 8,075 in round 3 for Delhi general students. For students from outside Delhi it closed at 2,057 and 5,011.'],
    ['question' => 'What is the fee at the Institute of Innovation in Technology and Management?', 'answer' => 'In the 2025-26 fee order, yearly tuition is Rs. 1,15,300 for BBA, Rs. 1,13,200 for BCA and Rs. 1,09,800 for B.Com (Hons). University charges add Rs. 24,500 a year.'],
    ['question' => 'How do I get admission in the Institute of Innovation in Technology and Management?', 'answer' => 'Take the GGSIPU CET for your course, register for GGSIPU counselling and add the Institute of Innovation in Technology and Management to your choices. Seats are allotted by rank.'],
    ['question' => 'Does the Institute of Innovation in Technology and Management have management quota seats?', 'answer' => 'Yes. GGSIPU\'s 2026-27 notice lists 24 management-quota seats in BCA and 12 in B.Com (Hons). The notice does not give a number for BBA. They are filled on a merit list.'],
    ['question' => ('When does admission ' . ADM_YEAR . ' start at the Institute of Innovation in Technology and Management?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates or the CET 2027 dates. Last year the brochure came out on 28 January.'],
  ],
  'end' => ['Need help with IITM admission?', 'Course choice, cutoff check, choice filling and management quota', 'Call about IITM'],
  'related' => [
    ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'IPU B.Com Admission', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'IPU BCA Admission', 'url' => '/bca-admission-ipu.php', 'desc' => 'Eligibility, fees and colleges'],
    ['title' => 'BBA Management Quota', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'Institute of Information Technology and Management', 'url' => '/iitm-admission.php', 'desc' => 'The separate college next door, at D-29'],
    ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Institute of Innovation in Technology and Management (IITM)",
  "alternateName": "IITM",
  "url": "https://ipu.co.in/iintm-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "D-27/28, Institutional Area, Janakpuri",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110058",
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
