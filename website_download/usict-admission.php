<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>USICT Admission <?= ADM_YEAR ?>: B.Tech Courses, Cutoff &amp; Placements</title>
<meta name="description" content="USICT Dwarka admission <?= ADM_YEAR ?>: 540 B.Tech seats and MCA at the IPU campus. Fees, JEE Main closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/usict-admission.php">

<!-- Open Graph -->
<meta property="og:title" content="USICT Admission <?= ADM_YEAR ?>: B.Tech Courses, Cutoff &amp; Placements">
<meta property="og:description" content="USICT Dwarka admission <?= ADM_YEAR ?>: 540 B.Tech seats and MCA at the IPU campus. Fees, JEE Main closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/usict-admission.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="USICT Admission <?= ADM_YEAR ?>: B.Tech Courses, Cutoff &amp; Placements">
<meta name="twitter:description" content="USICT Dwarka admission <?= ADM_YEAR ?>: 540 B.Tech seats and MCA at the IPU campus. Fees, JEE Main closing ranks and process. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "USICT Admission <?= ADM_YEAR ?>: B.Tech Courses, Cutoff & Placements",
  "description": "USICT, Dwarka: B.Tech seats, fees and 2026 JEE Main cutoff at the GGSIPU campus.",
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
  "name": "B.Tech at USICT, IPU",
  "description": "Bachelor of Technology programmes at University School of ICT under GGSIPU Delhi",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "University School of Information, Communication & Technology (USICT)",
    "parentOrganization": {"@type": "CollegeOrUniversity", "name": "Guru Gobind Singh Indraprastha University"}
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USICT Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("USICT Admission " . ADM_YEAR . " – Courses, Cutoff &amp; Placements");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USICT Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about USICT';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'USICT (University School of Information, Communication and Technology) is GGSIPU\'s own engineering school on the Dwarka campus. It has 540 B.Tech seats in 2026-27 in CSE, IT, ECE, CSE-AI and CSE-Data Science, all filled on JEE Main rank. Total first-year fee is Rs. 2,04,900. In 2026, CSE closed at rank 60,416 for Delhi students.',
  'intro'   => '<p>The course is a B.Tech and M.Tech dual degree: four years of B.Tech, then one year for the M.Tech. USICT also runs MCA (Software Engineering), M.Tech and PhD programmes.</p>',
  'sections' => college_sections([
    'key' => 'usict', 'name' => 'USICT', 'exam' => 'jee',
    'courses_note' => '<p>M.Tech seats are filled mainly on GATE scores. The current M.Tech list and seats are in the GGSIPU PG brochure for the year.</p>',
    'process' => '<ol>
<li>Appear for JEE Main Paper 1. You need 55% in Physics, Chemistry and Maths in Class 12, and a pass in English.</li>
<li>Register for GGSIPU counselling on the official admission portal.</li>
<li>Fill your choices. Put USICT branches first if you want the university campus, then <a href="/usar-admission.php">USAR</a> and the affiliated colleges.</li>
<li>Seats are allotted on JEE Main rank, separately for Delhi and outside Delhi students.</li>
<li>Pay the part fee online and report to the Dwarka campus with your documents.</li>
</ol>
<p>For the MCA, the entrance tests are NIMCET and the GGSIPU CET. Full steps for B.Tech are in <a href="/IPU-B-Tech-admission-2026.php">IPU B.Tech admission</a>.</p>',
    'cutoff_note' => '<p>USICT closed before every affiliated college in CSE in 2026. Compare the rest on the <a href="/ipu-btech-cutoff-2025.php">IPU B.Tech cutoff</a> page.</p>',
    'placements' => '<p>GGSIPU runs placements through the university placement cell. We could not find a published average package for USICT that states the year and the number of students, so we do not quote one. Ask the cell for the branch-wise list of the last batch.</p>',
    'quota' => ['/btech-management-quota-ipu.php', 'B.Tech management quota in IPU'],
    'campus' => '<p>USICT is on the main GGSIPU campus in Sector 16C, Dwarka, New Delhi. Students use the university\'s central library, computer labs, sports grounds and medical centre. The campus has separate hostels for boys and girls; seats are limited, so apply early.</p>',
    'similar' => [
      ['/usar-admission.php', 'USAR, East Delhi campus', 'the university\'s school for AI, data science, robotics and IoT'],
      ['/mait-admission.php', 'MAIT, Rohini', 'the first affiliated college to close in CSE'],
      ['/msit-admission.php', 'MSIT, Janakpuri', 'the lowest tuition among the well-known B.Tech colleges'],
      ['/BVP.php', 'BVCOE (BVP), Paschim Vihar', '960 B.Tech seats in west Delhi'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What is the JEE Main cutoff for USICT CSE?', 'answer' => 'In 2026, USICT CSE closed at JEE Main rank 35,314 in round 1 and 60,416 in round 3 for Delhi general students. For students from outside Delhi it closed at 28,126 and 34,946.'],
    ['question' => 'What is the fee at USICT?', 'answer' => 'For the 2026-27 batch, tuition is Rs. 1,69,400 in year 1 and the total with all university charges is Rs. 2,04,900. Tuition in year 2 is Rs. 1,86,340. The fee for the 2027-28 batch is not out yet.'],
    ['question' => 'What courses are offered at USICT?', 'answer' => 'B.Tech/M.Tech dual degree in CSE (180 seats), IT (120), ECE (120), CSE-AI (60) and CSE-Data Science (60), plus MCA (120), M.Tech and PhD.'],
    ['question' => 'Is there a management quota at USICT?', 'answer' => 'No. University Schools have no management quota. Every USICT seat is filled through GGSIPU counselling.'],
    ['question' => 'Does USICT have hostel facilities?', 'answer' => 'Yes. The Dwarka campus has separate hostels for boys and girls. Seats are limited and are allotted by the university after admission.'],
    ['question' => 'Is USICT better than MAIT?', 'answer' => 'By cutoff, yes: USICT CSE closed at rank 60,416 and MAIT CSE at 97,331 for Delhi general students in round 3 of 2026. USICT costs more in the first year in tuition, but it is the university\'s own campus.'],
    ['question' => ('When does USICT admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates. JEE Main 2027 Session 1 is from 20 to 28 January 2027, and Session 2 is in April. Counselling opens after that.'],
  ],
  'end' => ['Need help with USICT admission?', 'Rank check, branch choice and choice filling', 'Call about USICT'],
  'related' => [
    ['title' => 'IPU B.Tech Admission', 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'USAR Admission', 'url' => '/usar-admission.php', 'desc' => 'AI, data science, robotics and IoT'],
    ['title' => 'IPU B.Tech Cutoff', 'url' => '/ipu-btech-cutoff-2025.php', 'desc' => 'Round-wise JEE Main ranks'],
    ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare IPU engineering colleges'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
