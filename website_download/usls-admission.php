<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>USLS (USLLS) Admission <?= ADM_YEAR ?> | IPU Law School – CLAT Cutoff &amp; Fees</title>
<meta name="description" content="USLS (USLLS) Dwarka admission <?= ADM_YEAR ?>: BA LLB 120 seats, BBA LLB 60, LLB and LLM at the IPU campus. CLAT closing ranks and fees. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/usls-admission.php">

<!-- Open Graph -->
<meta property="og:title" content="USLS (USLLS) Admission <?= ADM_YEAR ?> | IPU Law School – CLAT Cutoff &amp; Fees">
<meta property="og:description" content="USLS (USLLS) Dwarka admission <?= ADM_YEAR ?>: BA LLB 120 seats, BBA LLB 60, LLB and LLM at the IPU campus. CLAT closing ranks and fees. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/usls-admission.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="USLS (USLLS) Admission <?= ADM_YEAR ?> | IPU Law School – CLAT Cutoff &amp; Fees">
<meta name="twitter:description" content="USLS (USLLS) Dwarka admission <?= ADM_YEAR ?>: BA LLB 120 seats, BBA LLB 60, LLB and LLM at the IPU campus. CLAT closing ranks and fees. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "USLS (USLLS) Admission <?= ADM_YEAR ?> | IPU Law School – CLAT Cutoff & Fees",
  "description": "USLS (USLLS), Dwarka: BA LLB, BBA LLB, LLB and LLM seats, fees and 2026 CLAT cutoff.",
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
  "name": "LLB at USLS, IPU",
  "description": "Law programmes at University School of Law & Legal Studies under GGSIPU Delhi",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "University School of Law & Legal Studies (USLS)",
    "parentOrganization": {"@type": "CollegeOrUniversity", "name": "Guru Gobind Singh Indraprastha University"}
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USLS Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("USLS IPU Admission " . ADM_YEAR . " – Law Courses, Cutoff &amp; Career");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USLS Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about USLS';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BA LLB',
  'answer'  => 'USLS, officially USLLS (University School of Law and Legal Studies), is GGSIPU\'s own law school on the Dwarka campus. It has 120 BA LLB and 60 BBA LLB seats, filled on CLAT rank through IP University counselling. Total first-year fee is Rs. 1,80,700. In 2026, BA LLB closed at CLAT rank 4,267 for Delhi students.',
  'intro'   => '<p>USLS, USLLS and "IPU law school" are the same place. Besides the five-year courses, it runs a three-year LLB and an LLM in four specialisations.</p>',
  'sections' => college_sections([
    'key' => 'uslls', 'name' => 'USLS', 'exam' => 'clat',
    'courses_note' => '<p>The LLM has 30 seats each in Corporate Law, Criminal Justice System, Intellectual Property Rights and Alternative Dispute Resolution. More on the LLM: <a href="/llm-admission-ipu.php">LLM admission in IPU</a>.</p>',
    'process' => '<h3>BA LLB and BBA LLB</h3>
<ol>
<li>Take CLAT UG. You need 50% in Class 12 with English. Candidates who passed Class 12 from an open school are not eligible, under a Bar Council of India rule.</li>
<li>Register for counselling on the GGSIPU admission portal with your CLAT scorecard.</li>
<li>Fill USLLS first, then the affiliated law colleges you would accept.</li>
<li>Pay the part fee when a seat is allotted, then report to the Dwarka campus with your documents.</li>
</ol>
<p>CUET scores are used only if seats stay vacant after the CLAT list.</p>
<h3>Three-year LLB</h3>
<p>This course is for graduates, and seats are filled only through the GGSIPU CET. See <a href="/law-3-year-admission-ipu.php">3-year LLB admission in IPU</a>.</p>',
    'cutoff_note' => '<p>Compare all the law colleges on <a href="/ultimate-guide-to-ballb-admission-in-ip-university.php">BA LLB admission in IP University</a>.</p>',
    'placements' => '<p>We could not find a published average package for USLLS that states the year and the number of students, so we do not quote one. For a law school, ask about internships, moot court results and how many graduates cleared the judiciary exam, joined firms or began practice.</p>',
    'quota' => ['/ballb-management-quota-ipu.php', 'BA LLB management quota in IPU'],
    'campus' => '<p>USLLS is on the main GGSIPU campus in Sector 16C, Dwarka, New Delhi. It has a moot court hall and a legal aid clinic, and students use the university library and hostels. The Supreme Court, the Delhi High Court and the Dwarka courts are all within reach for internships.</p>',
    'similar' => [
      ['/vips-admission.php', 'VIPS-TC, Pitampura', 'the first private law college to close, with 540 seats'],
      ['/msi-admission.php', 'MSI, Janakpuri', 'lower tuition (Rs. 92,000) and close to MAIMS on cutoff'],
      ['/maims-admission.php', 'MAIMS, Rohini', '180 BA LLB and 120 BBA LLB seats'],
      ['/gibs-admission.php', 'GIBS, Rohini', '120 seats in each five-year course'],
      ['/top-law-colleges-ipu.php', 'Top law colleges in IPU', 'compare them side by side'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What is the CLAT cutoff for USLS?', 'answer' => 'In 2026, BA LLB closed at CLAT rank 3,431 in round 1 and 4,267 in round 3 for Delhi general students. For students from outside Delhi it closed at 2,194. BBA LLB closed at 5,091 for Delhi and 2,720 for outside Delhi in round 3.'],
    ['question' => 'What is the fee structure at USLS IPU?', 'answer' => 'For the 2026-27 batch, tuition is Rs. 1,45,200 in year 1 and the total with all university charges is Rs. 1,80,700. Tuition goes up each year, to Rs. 1,59,720 in year 2 and Rs. 2,12,587 in year 5.'],
    ['question' => 'What is the admission process for USLS IPU?', 'answer' => 'Take CLAT UG, register for GGSIPU counselling, and add USLLS to your choices. Seats are allotted on CLAT rank, separately for Delhi and outside Delhi students.'],
    ['question' => 'Is USLS the same as USLLS?', 'answer' => 'Yes. The full name is University School of Law and Legal Studies, shortened to USLLS by the university and often written as USLS.'],
    ['question' => 'Does USLS offer a three-year LLB?', 'answer' => 'Yes. GGSIPU\'s 2026-27 seat notice lists 60 LLB seats at USLLS. Admission is through the GGSIPU CET, not CLAT.'],
    ['question' => 'Is there a management quota at USLS?', 'answer' => 'No. University Schools have no management quota. Private law colleges such as VIPS-TC, MAIMS and CPJ do.'],
    ['question' => ('Which CLAT is valid for USLS admission ' . ADM_YEAR . '?'), 'answer' => 'CLAT 2027, held on 6 December 2026, is the test for the 2027-28 session. GGSIPU will give the counselling dates in its new brochure.'],
  ],
  'end' => ['Need help with USLS admission?', 'CLAT rank check, college choice and choice filling', 'Call about USLS'],
  'related' => [
    ['title' => 'IPU Law Admission', 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and LLB in IP University'],
    ['title' => 'BA LLB Admission in IPU', 'url' => '/ultimate-guide-to-ballb-admission-in-ip-university.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BBA LLB Admission in IPU', 'url' => '/comprehensive-guide-to-bballb-admission-in-ip-university.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => '3-Year LLB in IPU', 'url' => '/law-3-year-admission-ipu.php', 'desc' => 'For graduates, through the GGSIPU CET'],
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, start to finish'],
    ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
