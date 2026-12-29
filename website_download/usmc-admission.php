<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>USMC IPU Admission <?= ADM_YEAR ?> | BJMC Seats, Cutoff &amp; Fees</title>
<meta name="description" content="USMC IPU admission <?= ADM_YEAR ?>: BA (JMC) with 60 seats at IP University's own media school. Fees, 2026 closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/usmc-admission.php">
<meta property="og:title" content="USMC IPU Admission <?= ADM_YEAR ?> | BJMC Seats, Cutoff &amp; Fees">
<meta property="og:description" content="USMC IPU admission <?= ADM_YEAR ?>: BA (JMC) with 60 seats at IP University's own media school. Fees, 2026 closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/usmc-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="USMC IPU Admission <?= ADM_YEAR ?> | BJMC Seats, Cutoff &amp; Fees">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USMC Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("USMC IPU Admission " . ADM_YEAR . " – BJMC Course, Cutoff &amp; Fees");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['USMC', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about USMC';
$last_updated = '2026-12-28';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BJMC',
  'answer'  => 'USMC (University School of Mass Communication) is GGSIPU\'s own media school, on the East Delhi campus in Surajmal Vihar. It has 60 BA (JMC) seats, filled by GGSIPU CET rank. First-year fee is Rs. 1,56,500, including Rs. 1,21,000 tuition. In 2026, it closed at rank 229 in round 1 for Delhi students.',
  'intro'   => '<p>BA (JMC) is the official name for BJMC in IP University. The school began in 2006 as a centre for media studies and became a full University School in 2010. It also runs an MA in Mass Communication and a PhD.</p>',
  'sections' => college_sections([
    'key' => 'usmc', 'name' => 'USMC', 'exam' => 'cet',
    'courses_note' => '<p>The MA in Mass Communication has 60 seats and four specialisations: journalism, advertising and corporate communication, new media, and video production. For every BJMC college, see <a href="/guide-to-bjmc-colleges-under-ip-university.php">BJMC admission in IP University</a>.</p>',
    'process' => '<h3>BA (JMC)</h3>
<p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12, in any stream, with a pass in English.</p>
<h3>Steps</h3>
<ol>
<li>Fill the GGSIPU application form and take the CET for your course.</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill USMC and your other choices in your true order of preference.</li>
<li>Pay the part fee when a seat is allotted, then report to the school with your documents.</li>
</ol>
<p>Confused at any step? <a href="tel:+919899991342">Call 9899991342</a> for free guidance.</p>',
    'cutoff_note' => '<p>Compare every college on the <a href="/ipu-bjmc-cutoff-2025.php">IPU BJMC cutoff</a> page.</p>',
    'placements' => '<p>USMC\'s <a href="https://www.ipu.ac.in/Pubinfo2025/usmsplcrp25210825.pdf" target="_blank" rel="noopener">2025 placement report</a> names ANI, Dentsu, Burson, The Statesman and News X among the organisations in its 2025 placements. The report does not give an average package, so we do not quote one.</p>',
    'quota' => ['/IP-University-management-quota-admission-eligibility-criteria.php', 'Management quota admission in IP University'],
    'campus' => '<p>USMC is on the GGSIPU East Delhi campus, Surajmal Vihar, Delhi 110032. It is not on the main Dwarka campus, so check the travel time before you fill your choices. The East Delhi campus has separate hostels for boys and girls.</p>',
    'similar' => [
      ['/vips-admission.php', 'VIPS-TC, Pitampura', '300 BJMC seats; round 1 closed at rank 251 for Delhi students'],
      ['/maims-admission.php', 'MAIMS, Rohini', 'round 1 closed at rank 373 for Delhi students'],
      ['/jims-vasant-kunj-admission.php', 'JIMS Vasant Kunj', 'round 1 closed at rank 604 for Delhi students'],
      ['/iitm-admission.php', 'IITM, Janakpuri', '180 BJMC seats over two shifts'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What is USMC in IP University?', 'answer' => 'USMC is the University School of Mass Communication, GGSIPU\'s own media school. It runs BA (JMC), MA in Mass Communication and a PhD.'],
    ['question' => 'How many BJMC seats does USMC have?', 'answer' => '60 seats in BA (JMC), as listed in the GGSIPU 2026-27 brochure.'],
    ['question' => 'What is the USMC BJMC cutoff?', 'answer' => 'In 2026, BA (JMC) at USMC closed at GGSIPU CET rank 229 in round 1 and 1,178 in round 3 for Delhi general students. For students from outside Delhi it closed at 52 and 241.'],
    ['question' => 'What is the fee at USMC?', 'answer' => 'For the 2026-27 batch, tuition is Rs. 1,21,000 and the first-year total with university charges is Rs. 1,56,500.'],
    ['question' => 'How do I get admission in USMC?', 'answer' => 'Take the GGSIPU CET for BA (JMC), register for counselling and add USMC to your choices. Seats are allotted by rank, separately for Delhi and outside Delhi students.'],
    ['question' => 'Where is USMC located?', 'answer' => 'On the GGSIPU East Delhi campus in Surajmal Vihar, Delhi 110032.'],
    ['question' => 'Does USMC have a management quota?', 'answer' => 'No. University Schools fill all their seats through counselling. Private BJMC colleges such as VIPS-TC, BVICAM and IITM have management-quota seats.'],
    ['question' => ('When does USMC admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates or the CET 2027 dates. Last year the brochure came out on 28 January.'],
  ],
  'end' => ['Need help with USMC admission?', 'Course choice, CET rank check and choice filling', 'Call about USMC'],
  'related' => [
    ['title' => 'BJMC Admission in IPU', 'url' => '/guide-to-bjmc-colleges-under-ip-university.php', 'desc' => 'Colleges, fees and cutoff'],
    ['title' => 'IPU BJMC Cutoff', 'url' => '/ipu-bjmc-cutoff-2025.php', 'desc' => 'Closing ranks for every college'],
    ['title' => 'BJMC through CUET', 'url' => '/cuet-bjmc-admission-ipu.php', 'desc' => 'How vacant seats are filled'],
    ['title' => 'VIPS-TC', 'url' => '/vips-admission.php', 'desc' => 'BJMC, law, BBA and B.Tech'],
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, start to finish'],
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
  "name": "University School of Mass Communication (USMC)",
  "alternateName": "USMC",
  "url": "https://ipu.co.in/usmc-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "East Delhi Campus, Surajmal Vihar",
    "addressLocality": "Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110032",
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
