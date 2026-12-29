<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MSIT Janakpuri Admission <?= ADM_YEAR ?> | B.Tech Fees, Cutoff, Placements – IPU</title>
<meta name="description" content="MSIT Janakpuri admission <?= ADM_YEAR ?> under IPU: 780 B.Tech seats, tuition Rs. 1,23,600 (2025-26 order), JEE Main closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/msit-admission.php">

<!-- Open Graph -->
<meta property="og:title" content="MSIT Janakpuri Admission <?= ADM_YEAR ?> | B.Tech Fees, Cutoff, Placements – IPU">
<meta property="og:description" content="MSIT Janakpuri admission <?= ADM_YEAR ?> under IPU: 780 B.Tech seats, tuition Rs. 1,23,600 (2025-26 order), JEE Main closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/msit-admission.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MSIT Janakpuri Admission <?= ADM_YEAR ?> | B.Tech Fees, Cutoff, Placements – IPU">
<meta name="twitter:description" content="MSIT Janakpuri admission <?= ADM_YEAR ?> under IPU: 780 B.Tech seats, tuition Rs. 1,23,600 (2025-26 order), JEE Main closing ranks and process. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "MSIT Janakpuri Admission <?= ADM_YEAR ?> | B.Tech Fees, Cutoff, Placements – IPU",
  "description": "MSIT, Janakpuri: B.Tech seats, fees, 2026 JEE Main cutoff, management quota and published placement figures.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-03-24",
  "dateModified": "2026-12-27"
}
</script>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "B.Tech at MSIT",
  "description": "Bachelor of Technology programmes at Maharaja Surajmal Institute of Technology under GGSIPU Delhi",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "Maharaja Surajmal Institute of Technology (MSIT)",
    "parentOrganization": {"@type": "CollegeOrUniversity", "name": "Guru Gobind Singh Indraprastha University"}
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MSIT Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>

<?php
$college = [
  'name'          => 'Maharaja Surajmal Institute of Technology',
  'short_name'    => 'MSIT',
  'url'           => 'https://ipu.co.in/msit-admission.php',
  'address'       => 'C-4, Janakpuri, West Delhi',
  'founded'       => '2001',
  'accreditation' => 'NAAC, AICTE',
  'courses'       => [
    'B.Tech Computer Science Engineering',
    'B.Tech Information Technology',
    'B.Tech Electronics & Communication Engineering',
    'B.Tech Electrical & Electronics Engineering',
  ],
  // total_seats omitted – no aggregate figure stated on page
];
include 'include/components/college-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("MSIT Admission " . ADM_YEAR . " – Courses, Cutoff &amp; Placements");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MSIT Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MSIT';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'MSIT (Maharaja Surajmal Institute of Technology), Janakpuri, is a private engineering college under GGSIPU with 780 B.Tech seats in 2026-27. Admission is on JEE Main rank through IP University counselling. Tuition is Rs. 1,23,600 a year in the 2025-26 fee order, lower than MAIT or BPIT. In 2026, CSE closed at rank 1,30,100 for Delhi students.',
  'intro'   => '<p>MSIT opened in 2001 and runs only B.Tech. Its neighbour <a href="/msi-admission.php">MSI</a> (Maharaja Surajmal Institute) belongs to the same trust and runs BBA, B.Com, BCA, MBA and law. The two names are easy to mix up when you fill choices.</p>',
  'sections' => college_sections([
    'key' => 'msit', 'name' => 'MSIT', 'facts' => 'msit', 'exam' => 'jee',
    'process' => '<ol>
<li>Appear for JEE Main Paper 1. You need 55% in Physics, Chemistry and Maths in Class 12, and a pass in English.</li>
<li>Register for GGSIPU counselling on the official admission portal.</li>
<li>Fill your choices. First and second shift are separate choices at MSIT, and the second shift closes later. Add both if you want the college.</li>
<li>Seats are allotted on JEE Main rank, separately for Delhi and outside Delhi students.</li>
<li>Pay the part fee online, then report to MSIT with your documents.</li>
</ol>
<p>Seats left after the JEE Main rounds go to CUET candidates. The full process is in <a href="/IPU-B-Tech-admission-2026.php">IPU B.Tech admission</a>.</p>',
    'cutoff_note' => '<p>For all categories and the 2025 ranks, see the <a href="/msit-cutoff.php">MSIT cutoff page</a>.</p>',
    'quota' => ['/btech-management-quota-ipu.php', 'B.Tech management quota in IPU'],
    'campus' => '<p>MSIT is in C-4, Janakpuri, west Delhi, close to Janakpuri West metro station (Blue and Magenta lines). The college reports an 8-acre campus, a NAAC A grade and NBA accreditation for CSE, IT, ECE and EEE (<a href="https://msit.in/about" target="_blank" rel="noopener">msit.in</a>).</p>',
    'similar' => [
      ['/mait-admission.php', 'MAIT, Rohini', 'earlier closing ranks and higher tuition (Rs. 1,53,500)'],
      ['/BPIT.php', 'BPIT, Rohini', 'later closing ranks in CSE and IT'],
      ['/BVP.php', 'BVCOE (BVP), Paschim Vihar', 'more seats, with AI and data science branches'],
      ['/usict-admission.php', 'USICT, Dwarka', 'the university\'s own engineering school'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What is the JEE Main cutoff for MSIT CSE?', 'answer' => 'In 2026, MSIT CSE (first shift) closed at JEE Main rank 97,863 in round 1 and 1,30,100 in round 3 for Delhi general students. For students from outside Delhi it closed at 56,389 and 69,493. The second shift closed at 1,37,864 for Delhi students.'],
    ['question' => 'What is the fee for B.Tech at MSIT?', 'answer' => 'Tuition is Rs. 1,23,600 a year in the 2025-26 government fee order. University charges add Rs. 24,500 a year. The fee rises each year, so ask for the 2027-28 figure before you pay.'],
    ['question' => 'How are placements at MSIT Janakpuri?', 'answer' => 'MSIT publishes an average package of Rs. 7.1 lakh a year and a highest package of Rs. 50 lakh for its 2025 placements, across all branches. The average was Rs. 7.5 lakh in 2024 and Rs. 8.5 lakh in 2023.'],
    ['question' => 'Does MSIT have management quota seats?', 'answer' => 'Yes. MSIT has 78 management-quota seats in 2026-27: 30 in CSE, 24 in IT, 18 in ECE and 6 in EEE, counting both shifts. They are filled on a merit list.'],
    ['question' => 'Is MSIT better than BPIT or BVP?', 'answer' => 'On 2026 cutoffs, MSIT CSE closed first (rank 1,30,100 for Delhi general students in round 3), then BVCOE CSE (1,72,267) and BPIT CSE (1,89,382). MSIT also has the lowest tuition of the three.'],
    ['question' => 'What is the difference between MSIT and MSI?', 'answer' => 'MSIT runs B.Tech. MSI runs BBA, B.Com, BCA, MBA, B.Ed and law. Both are in Janakpuri and belong to the Maharaja Surajmal trust, but they are separate colleges with separate choice codes.'],
    ['question' => ('When does MSIT admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates. JEE Main 2027 Session 1 is from 20 to 28 January 2027, and Session 2 is in April. Counselling opens after that.'],
  ],
  'end' => ['Need help with MSIT admission?', 'Branch and shift choice, cutoff check and management quota', 'Call about MSIT'],
  'related' => [
    ['title' => 'MSIT Cutoff', 'url' => '/msit-cutoff.php', 'desc' => 'Branch-wise and category-wise closing ranks'],
    ['title' => 'B.Tech Management Quota', 'url' => '/btech-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'MAIT Admission', 'url' => '/mait-admission.php', 'desc' => 'Courses, seats, fees and cutoff at MAIT Rohini'],
    ['title' => 'IPU B.Tech Admission', 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare IPU engineering colleges'],
    ['title' => 'BPIT Rohini', 'url' => '/BPIT.php', 'desc' => 'B.Tech, BBA and MBA in Rohini'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
