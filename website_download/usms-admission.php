<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>USMS IPU Admission <?= ADM_YEAR ?> – MBA Programme & Placements</title>
<meta name="description" content="USMS IPU admission <?= ADM_YEAR ?>. MBA programme, CAT cutoff, specializations, placements & fees at IPU management school. Call 9899991342 for free guidance.">
<link rel="canonical" href="https://ipu.co.in/usms-admission.php">

<!-- Open Graph -->
<meta property="og:title" content="USMS IPU Admission <?= ADM_YEAR ?> – MBA Programme & Placements">
<meta property="og:description" content="Complete guide to USMS IPU admission. MBA specializations, CAT cutoff and placement details.">
<meta property="og:url" content="https://ipu.co.in/usms-admission.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="USMS IPU Admission <?= ADM_YEAR ?> – MBA Programme & Placements">
<meta name="twitter:description" content="Complete guide to USMS IPU admission. MBA specializations, CAT cutoff and placement details.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "USMS IPU Admission <?= ADM_YEAR ?> – MBA Programme & Placements",
  "description": "USMS, Dwarka: MBA, BBA and B.Com seats, fees, entrance order and 2026 closing ranks.",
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
  "name": "MBA at USMS, IPU",
  "description": "Master of Business Administration programme at University School of Management Studies under GGSIPU Delhi",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "University School of Management Studies (USMS)",
    "parentOrganization": {"@type": "CollegeOrUniversity", "name": "Guru Gobind Singh Indraprastha University"}
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USMS Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("USMS IPU Admission " . ADM_YEAR . " – MBA Programme & Placements");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USMS Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about USMS';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
require_once 'include/components/mba-tables.php';
$pf_sections = college_sections([
    'key' => 'usms', 'name' => 'USMS', 'exam' => 'cat',
    'courses_note' => '<p>The four MBA streams in the brochure are general, Financial Analysis, Analytics and Weekend (for working people). Second-year specialisations in the general MBA include marketing, finance, HR, IT, international business and operations.</p>',
    'process' => '<h3>MBA</h3>
<p>In the 2026 cycle seats went in this order: CAT 2025, CMAT 2026, GGSIPU CET, then CUET PG. The exam years for 2027-28 will be in the new brochure.</p>
<ol>
<li>Appear for CAT or CMAT. Take the GGSIPU CET as a back-up.</li>
<li>Register on the GGSIPU admission portal with your scorecard.</li>
<li>Fill your choices and keep all the USMS streams near the top.</li>
<li>Pay the part fee when a seat is allotted, then report to the Dwarka campus with your documents.</li>
</ol>
<h3>BBA and B.Com (Hons)</h3>
<p>Seats go to GGSIPU CET candidates first, then CUET. USMS closes before every affiliated college, so aim for a very good CET rank. See <a href="/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php">BBA admission</a> and <a href="/bcom-admission-ipu.php">B.Com admission in IP University</a>.</p>',
    'cutoff_note' => '<p>More MBA ranks: <a href="/ipu-mba-cutoff-2025.php">IPU MBA cutoff</a>.</p>',
    'placements' => '<p>We could not find a published average package for USMS that states the year and the number of students, so we do not quote one. Ask the placement cell for the last batch: students registered, students placed and the median offer. A summer internship is part of the MBA.</p>',
    'quota' => ['/mba-management-quota-ipu.php', 'MBA management quota in IPU'],
    'campus' => '<p>USMS is on the main GGSIPU campus in Sector 16C, Dwarka, New Delhi. Students use the university library, computer labs, hostels and sports grounds. Gurugram offices are a short metro or road trip away.</p>',
    'similar' => [
      ['/top-mba-colleges-ipu.php', 'Top MBA colleges in IPU', 'compare the affiliated colleges'],
      ['/mait-admission.php', 'MAIT, Rohini', '180 MBA seats at a private college'],
      ['/msi-admission.php', 'MSI, Janakpuri', 'MBA with lower tuition than most private colleges'],
      ['/rdias-admission.php', 'RDIAS, Rohini', '180 MBA seats over two shifts'],
    ],
]);
// Official 2025 and 2026 seat position, between the cutoff strip and placements.
array_splice($pf_sections, 6, 0, [['seats-left', null, 'USMS MBA seats in 2025 and 2026: official figures', function () { ?>
<p>In 2025, USMS was one of only two MBA institutes on GGSIPU's list with a closing rank:</p>
<?php mba_closing_ranks_2025('USMS'); ?>
<p>In 2026, after all online rounds, GGSIPU's vacancy list showed almost no seats left at USMS:</p>
<?php mba_vacancy_table('University School of Management Studies'); ?>
<p>So plan your CAT or CMAT score and your choice list around the early rounds.</p>
<?php }]]);
$pf = [
  'enquiry' => 'MBA',
  'answer'  => 'USMS (University School of Management Studies) is GGSIPU\'s own management school on the Dwarka campus. The MBA has 240 seats across the general, Financial Analysis and Analytics streams, filled by CAT first, then CMAT, GGSIPU CET and CUET PG. Tuition was Rs. 1,93,600 a year in 2026-27. The 2027-28 fee is not out yet.',
  'intro'   => '<p>USMS also runs a four-year BBA and a four-year B.Com (Hons), with 60 seats each. It has no management quota, so every seat goes through GGSIPU counselling. For the full MBA process across all colleges, read <a href="/mba-admission-ip-university.php">MBA admission in IP University</a>.</p>',
  'sections' => $pf_sections,
  'faqs' => [
    ['question' => 'What entrance exams are accepted for USMS MBA?', 'answer' => 'CAT comes first, then CMAT, then the GGSIPU CET, then CUET PG. That was the order in 2026-27. The 2027-28 brochure will confirm which exam years count.'],
    ['question' => 'What is the fee for MBA at USMS IPU?', 'answer' => 'Tuition was Rs. 1,93,600 a year for the 2026-27 batch, and Rs. 2,29,100 in all for the first year with university charges. GGSIPU will notify the 2027-28 fee in its new brochure.'],
    ['question' => 'What is the CAT cutoff for USMS MBA?', 'answer' => 'GGSIPU publishes ranks in its own CAT merit list, not percentiles. In 2026 the general MBA closed at rank 173 in round 1 and 304 in round 3 for Delhi general students. For students from outside Delhi it closed at 110 and 188.'],
    ['question' => 'What specialisations are available in USMS MBA?', 'answer' => 'Marketing, finance, HR, IT, international business and operations in the general MBA. Financial Analysis and Analytics are separate streams with 60 seats each.'],
    ['question' => 'Is there a management quota at USMS?', 'answer' => 'No. University Schools have no management quota. For a management-quota MBA seat you need an affiliated private college.'],
    ['question' => 'Does USMS offer BBA and B.Com?', 'answer' => 'Yes, with 60 seats each. Both are four-year courses. Seats go to GGSIPU CET candidates first, then CUET.'],
    ['question' => 'Is USMS better than private MBA colleges in Delhi?', 'answer' => 'USMS is the university\'s own school, with the main campus library and hostels, and it filled almost every MBA seat in 2025 and 2026. Its tuition is close to the private colleges: Rs. 1,93,600 against Rs. 1,37,500 to Rs. 1,88,700 a year.'],
  ],
  'end' => ['Need help with USMS admission?', 'CAT or CMAT rank check, stream choice and choice filling', 'Call about USMS'],
  'related' => [
    ['title' => 'IPU MBA Admission', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Exams, fees, dates and colleges'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Closing ranks from the official lists'],
    ['title' => 'MBA Management Quota', 'url' => '/mba-management-quota-ipu.php', 'desc' => 'Seats at the affiliated colleges'],
    ['title' => 'Top MBA Colleges in IPU', 'url' => '/top-mba-colleges-ipu.php', 'desc' => 'Compare the leading colleges'],
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, start to finish'],
    ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
