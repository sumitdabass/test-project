<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MAIMS Delhi Admission <?= ADM_YEAR ?> | BBA, Law Fees &amp; Cutoff – IPU</title>
<meta name="description" content="MAIMS Rohini, Delhi admission <?= ADM_YEAR ?> under IPU: BBA 420 seats, B.Com 240, BA LLB 180, BBA LLB, BCA and BJMC. Fees, cutoff, process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/maims-admission.php">
<meta property="og:title" content="MAIMS Delhi Admission <?= ADM_YEAR ?> | BBA, Law Fees &amp; Cutoff – IPU">
<meta property="og:description" content="MAIMS Rohini, Delhi admission <?= ADM_YEAR ?> under IPU: BBA 420 seats, B.Com 240, BA LLB 180, BBA LLB, BCA and BJMC. Fees, cutoff, process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/maims-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MAIMS Delhi Admission <?= ADM_YEAR ?> | BBA, Law Fees &amp; Cutoff – IPU">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MAIMS Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("MAIMS Admission " . ADM_YEAR . " – Management, Law &amp; Media Courses");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['MAIMS', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MAIMS';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BBA',
  'answer'  => 'MAIMS (Maharaja Agrasen Institute of Management Studies), Rohini, is a private college under GGSIPU for management, law, commerce, media and computer courses. BBA has 420 seats, BA LLB 180 and B.Com (Hons) 240. Tuition is Rs. 1,07,800 to Rs. 1,15,000 a year in the 2025-26 fee order. Most courses use the GGSIPU CET; law uses CLAT.',
  'intro'   => '<p>MAIMS is run by the same Maharaja Agrasen group as <a href="/mait-admission.php">MAIT</a>, on the same Rohini campus. MAIMS does not offer an MBA or B.Tech: for those, look at MAIT.</p>',
  'sections' => college_sections([
    'key' => 'maims', 'name' => 'MAIMS', 'facts' => 'maims', 'exam' => 'cet',
    'process' => '<h3>BBA, B.Com, BCA, BJMC and BA Economics</h3>
<p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12 with a pass in English. BCA also needs Maths or a computer subject.</p>
<h3>BA LLB and BBA LLB</h3>
<p>Seats go to CLAT candidates first, then CUET. There is no GGSIPU CET for the five-year law courses. See <a href="/ultimate-guide-to-ballb-admission-in-ip-university.php">BA LLB admission in IP University</a>.</p>
<h3>Steps</h3>
<ol>
<li>Take the entrance test for your course.</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill MAIMS and your other choices in your true order of preference.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>',
    'cutoff_note' => '<p>How the BBA ranks compare across colleges: <a href="/ipu-bba-cutoff.php">IPU BBA cutoff</a>.</p>',
    'placements' => '<p>MAIMS does not publish an average package that we could verify, so we do not quote one. Before you pay the fee, ask the college for last year\'s list for your course: how many students registered, how many were placed, and the median offer. Law students should ask about internships and bar results instead.</p>',
    'quota' => ['/bba-management-quota-ipu.php', 'BBA management quota in IPU'],
    'campus' => '<p>MAIMS is in Sector 22, Rohini, in north-west Delhi, near the Red Line metro. The campus has a moot court for law students, a media lab, computer labs, a library and an auditorium. The college reports a NAAC A++ grade and Bar Council of India recognition (<a href="https://maims.ac.in/" target="_blank" rel="noopener">maims.ac.in</a>).</p>',
    'similar' => [
      ['/vips-admission.php', 'VIPS-TC, Pitampura', 'BBA, law, B.Com and BJMC, with earlier closing ranks in most courses'],
      ['/msi-admission.php', 'MSI, Janakpuri', 'BBA, B.Com and law with lower tuition'],
      ['/rdias-admission.php', 'RDIAS, Rohini', 'BBA, B.Com and MBA in Rohini'],
      ['/gibs-admission.php', 'GIBS, Rohini', 'BBA, MBA and law in Rohini'],
      ['/mait-admission.php', 'MAIT, Rohini', 'the sister college for B.Tech and MBA'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What courses does MAIMS offer?', 'answer' => 'MAIMS offers BBA, B.Com (Hons), BCA, BA (JMC), BA (Hons) Economics, BA LLB, BBA LLB, LLM and a five-year BBA-MBA. It does not offer a separate MBA or B.Tech.'],
    ['question' => 'What is the BBA cutoff at MAIMS?', 'answer' => 'In 2026, MAIMS BBA (first shift) closed at GGSIPU CET rank 897 in round 1 and 1,944 in round 3 for Delhi general students. For students from outside Delhi it closed at 505 and 1,085.'],
    ['question' => 'What is the fee at MAIMS?', 'answer' => 'In the 2025-26 fee order, yearly tuition is Rs. 1,13,200 for BBA and BJMC, Rs. 1,07,800 for B.Com and BA Economics, Rs. 1,11,100 for BCA, and Rs. 1,15,000 for BA LLB and BBA LLB. University charges add Rs. 24,500 a year.'],
    ['question' => 'How do I get admission in MAIMS?', 'answer' => 'Take the GGSIPU CET for BBA, B.Com, BCA, BJMC or BA Economics, or CLAT for law. Then register for GGSIPU counselling and add MAIMS to your choices. MAIMS also has management-quota seats, filled on merit.'],
    ['question' => 'Is MAIMS good for BBA under IPU?', 'answer' => 'It has the largest BBA intake in IP University, with 420 seats, and its first shift was among the first private colleges to close in 2026. Compare it with VIPS-TC, MSI and RDIAS on fee and travel time.'],
    ['question' => 'Is MAIMS related to MAIT?', 'answer' => 'Yes. Both belong to the Maharaja Agrasen group and share the Sector 22, Rohini campus. MAIT runs B.Tech, MBA and BBA. MAIMS runs management, law, commerce and media courses.'],
    ['question' => ('When does MAIMS admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates. Last year the brochure came out on 28 January. For law, the CLAT 2027 score from December 2026 is the one that counts.'],
  ],
  'end' => ['Need help with MAIMS admission?', 'Course choice, cutoff check, choice filling and management quota', 'Call about MAIMS'],
  'related' => [
    ['title' => 'MAIT Admission', 'url' => '/mait-admission.php', 'desc' => 'B.Tech, MBA and BBA at the sister college'],
    ['title' => 'BBA Management Quota', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'IPU Law Admission', 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and LLB in IP University'],
    ['title' => 'BBA Admission in IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BPIT Rohini', 'url' => '/BPIT.php', 'desc' => 'B.Tech, BBA and MBA in Rohini'],
    ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Maharaja Agrasen Institute of Management Studies (MAIMS)",
  "alternateName": "MAIMS",
  "url": "https://ipu.co.in/maims-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sector-22, Rohini",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110086",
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
