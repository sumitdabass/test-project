<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MAIT Delhi Admission <?= ADM_YEAR ?> | Fees, Cutoff, Govt/Private, Placements – IPU</title>
<meta name="description" content="MAIT Rohini, Delhi admission <?= ADM_YEAR ?>: private IPU college with 1,440 B.Tech seats. Fees, CSE closing rank 97,331 in 2026, and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/mait-admission.php">

<!-- Open Graph -->
<meta property="og:title" content="MAIT Delhi Admission <?= ADM_YEAR ?> | Fees, Cutoff, Govt/Private, Placements – IPU">
<meta property="og:description" content="MAIT Rohini, Delhi admission <?= ADM_YEAR ?>: private IPU college with 1,440 B.Tech seats. Fees, CSE closing rank 97,331 in 2026, and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/mait-admission.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MAIT Delhi Admission <?= ADM_YEAR ?> | Fees, Cutoff, Govt/Private, Placements – IPU">
<meta name="twitter:description" content="MAIT Rohini, Delhi admission <?= ADM_YEAR ?>: private IPU college with 1,440 B.Tech seats. Fees, CSE closing rank 97,331 in 2026, and process. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "MAIT Delhi Admission <?= ADM_YEAR ?> | Fees, Cutoff, Govt/Private, Placements – IPU",
  "description": "MAIT, Rohini: courses, seats, fees, 2026 JEE Main cutoff, management quota and published placement figures.",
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
  "name": "B.Tech at MAIT",
  "description": "Bachelor of Technology programmes at Maharaja Agrasen Institute of Technology under GGSIPU Delhi",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "Maharaja Agrasen Institute of Technology (MAIT)",
    "parentOrganization": {"@type": "CollegeOrUniversity", "name": "Guru Gobind Singh Indraprastha University"}
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MAIT Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>

<?php
$college = [
  'name'          => 'Maharaja Agrasen Institute of Technology',
  'short_name'    => 'MAIT',
  'url'           => 'https://ipu.co.in/mait-admission.php',
  'address'       => 'Sector 22, Rohini, Delhi',
  'founded'       => '1999',
  'accreditation' => 'NAAC, AICTE',
  'courses'       => [
    'B.Tech Computer Science Engineering',
    'B.Tech Information Technology',
    'B.Tech Electronics & Communication Engineering',
    'B.Tech Electrical & Electronics Engineering',
    'B.Tech Mechanical Engineering',
    'B.Tech Computer Science & Technology',
    'B.Tech CSE (AI & ML)',
    'B.Tech CSE (AI)',
    'B.Tech CSE (Data Science)',
    'B.Tech Electronics Engineering (VLSI Design & Technology)',
    'B.Tech ECE (Advanced Communication Technology)',
    'BBA',
    'MBA',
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
$hero_h1 = ("MAIT Admission " . ADM_YEAR . " – Courses, Cutoff &amp; Placements");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MAIT Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MAIT';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'MAIT (Maharaja Agrasen Institute of Technology), Rohini, is a private college under GGSIPU. It has 1,440 B.Tech seats in 2026-27, filled on JEE Main rank through IP University counselling. Tuition is Rs. 1,53,500 a year in the 2025-26 fee order. In 2026, CSE closed at JEE Main rank 97,331 for Delhi students and 58,737 for students from outside Delhi.',
  'intro'   => '<p>MAIT opened in 1999 and is run by the Maharaja Agrasen Technical Education Society. Besides B.Tech it runs an MBA, a BBA and a five-year BBA-MBA. It does not run BJMC, law or B.Com: those are at its sister college, <a href="/maims-admission.php">MAIMS</a>, on the same Rohini campus.</p>',
  'sections' => college_sections([
    'key' => 'mait', 'name' => 'MAIT', 'facts' => 'mait', 'exam' => 'jee',
    'courses_note' => '<p>MAIT also runs a five-year integrated BBA-MBA, which has its own line in the official 2026 cutoff list. The college lists 60 seats for it.</p>',
    'process' => '<h3>B.Tech</h3>
<ol>
<li>Appear for JEE Main Paper 1. You need 55% in Physics, Chemistry and Maths in Class 12, and a pass in English.</li>
<li>Register for GGSIPU counselling on the official admission portal and pay the counselling fee.</li>
<li>Fill your choices. List every MAIT branch you would accept, in your true order of preference.</li>
<li>Seats are allotted on JEE Main rank, separately for Delhi and outside Delhi students.</li>
<li>Pay the part fee online, then report to MAIT with your documents.</li>
</ol>
<p>Seats left after the JEE Main rounds go to CUET candidates. See <a href="/IPU-B-Tech-admission-2026.php">IPU B.Tech admission</a> for the full process and <a href="/GGSIPU-counselling-for-B-Tech-admission.php">GGSIPU B.Tech counselling</a> for each round.</p>
<h3>MBA and BBA</h3>
<p>MBA seats go first to CAT, then CMAT, then GGSIPU CET, then CUET PG candidates: see <a href="/mba-admission-ip-university.php">IPU MBA admission</a>. BBA seats go to GGSIPU CET candidates first, then CUET: see <a href="/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php">BBA admission in IP University</a>.</p>',
    'cutoff_note' => '<p>For all categories and the 2025 ranks, see the <a href="/mait-cutoff.php">MAIT cutoff page</a>.</p>',
    'placements' => '<p>Ask the college for the branch-wise count of students placed before you choose between two branches.</p>',
    'quota' => ['/btech-management-quota-ipu.php', 'B.Tech management quota in IPU'],
    'campus' => '<p>MAIT is in Sector 22, Rohini, in north-west Delhi. Rithala, on the Red Line, is the usual metro station for the campus. The college has computer and engineering labs, a central library, an auditorium, sports grounds and student technical clubs.</p>',
    'similar' => [
      ['/msit-admission.php', 'MSIT, Janakpuri', 'the nearest in cutoff, with lower tuition (Rs. 1,23,600 in the same order)'],
      ['/BPIT.php', 'BPIT, Rohini', 'also in Rohini, with later closing ranks'],
      ['/BVP.php', 'BVCOE (BVP), Paschim Vihar', '960 B.Tech seats in west Delhi'],
      ['/usict-admission.php', 'USICT, Dwarka', 'the university\'s own engineering school, with much earlier closing ranks'],
      ['/top-btech-colleges-delhi.php', 'Top B.Tech colleges in Delhi', 'compare them side by side'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What is the JEE Main cutoff for MAIT CSE?', 'answer' => 'In 2026, MAIT CSE closed at JEE Main rank 71,153 in round 1 and 97,331 in round 3 for Delhi general students. For students from outside Delhi it closed at 44,869 in round 1 and 58,737 in round 3. These are from the official GGSIPU lists.'],
    ['question' => 'What is the fee for B.Tech at MAIT?', 'answer' => 'MAIT\'s B.Tech tuition is Rs. 1,53,500 a year in the 2025-26 government fee order. University charges add Rs. 24,500 a year. Tuition rises each year under the same order, so ask for the 2027-28 figure before you pay.'],
    ['question' => 'How are placements at MAIT?', 'answer' => 'MAIT publishes a highest package of Rs. 130 lakh a year for its 2025 B.Tech batch, and lists 1,375 offers across 159 companies and drives. It does not publish one average for all branches, so ask for the numbers of your branch.'],
    ['question' => 'Does MAIT offer B.Tech in AI and ML?', 'answer' => 'Yes. MAIT has 180 seats in B.Tech CSE (AI and ML) for 2026-27. In round 3 of 2026 it closed at JEE Main rank 1,10,947 for Delhi general students and 61,322 for students from outside Delhi.'],
    ['question' => 'Is MAIT a government or private college?', 'answer' => 'MAIT is a private, self-financed college affiliated to Guru Gobind Singh Indraprastha University. Its fees are fixed by a Delhi government fee committee, and 90% of its seats are filled through university counselling.'],
    ['question' => 'Is MAIT better than MSIT or BPIT?', 'answer' => 'On 2026 cutoffs, MAIT CSE closed first (rank 97,331 for Delhi general students in round 3), then MSIT CSE (1,30,100), then BPIT CSE (1,89,382). MSIT has the lowest tuition of the three. Compare your branch, the fee and the travel before you decide.'],
    ['question' => ('When does MAIT admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates yet. JEE Main 2027 Session 1 is from 20 to 28 January 2027 and Session 2 is in April. Counselling registration opens after that on the GGSIPU admission portal.'],
  ],
  'end' => ['Need help with MAIT admission?', 'Branch choice, cutoff check, choice filling and management quota', 'Call about MAIT'],
  'related' => [
    ['title' => 'MAIT Cutoff', 'url' => '/mait-cutoff.php', 'desc' => 'Branch-wise and category-wise closing ranks'],
    ['title' => 'B.Tech Management Quota', 'url' => '/btech-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'MSIT Admission', 'url' => '/msit-admission.php', 'desc' => 'Courses, seats, fees and cutoff at MSIT Janakpuri'],
    ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare IPU engineering colleges'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'MBA closing ranks, including MAIT'],
    ['title' => 'MBA Management Quota', 'url' => '/mba-management-quota-ipu.php', 'desc' => 'Management seats in IPU MBA colleges'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
