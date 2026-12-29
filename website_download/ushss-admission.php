<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>USHSS IPU Admission <?= ADM_YEAR ?> | BA Economics &amp; English</title>
<meta name="description" content="USHSS IPU admission <?= ADM_YEAR ?>: BA Economics (60 seats) and BA English (120) at the Dwarka campus. Fees, 2026 closing ranks and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/ushss-admission.php">
<meta property="og:title" content="USHSS IPU Admission <?= ADM_YEAR ?> | BA Economics &amp; English">
<meta property="og:description" content="USHSS IPU admission <?= ADM_YEAR ?>: BA Economics (60 seats) and BA English (120) at the Dwarka campus. Fees, 2026 closing ranks and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/ushss-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="USHSS IPU Admission <?= ADM_YEAR ?> | BA Economics &amp; English">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USHSS Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("USHSS IPU Admission " . ADM_YEAR . " – BA Economics &amp; BA English");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['USHSS', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about USHSS';
$last_updated = '2026-12-28';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/templates/college-sections.php';
$pf = [
  'enquiry' => 'BA Economics',
  'answer'  => 'USHSS (University School of Humanities and Social Sciences) is GGSIPU\'s own arts school on the Dwarka campus. It has 60 BA Economics and 120 BA English seats, filled by GGSIPU CET rank. First-year fee is Rs. 1,56,500 for Economics and Rs. 1,14,150 for English. In 2026, round 3 closed at rank 250 for Economics and 665 for English for Delhi students.',
  'intro'   => '<p>Both are four-year degrees inside a five-year BA-MA scheme. In 2026, USHSS closed ahead of every affiliated college in BA Economics. The school also runs an MA and PhD in both subjects.</p>',
  'sections' => college_sections([
    'key' => 'ushss', 'name' => 'USHSS', 'exam' => 'cet',
    'courses_note' => '<p>For 2025-26 the brochure lists 120 seats in MA English and 60 in MA Economics. More on each course: <a href="/ba-economics-admission-ipu.php">BA Economics admission in IPU</a> and <a href="/ba-english-admission-ipu.php">BA English admission in IPU</a>.</p>',
    'process' => '<h3>BA Economics and BA English</h3>
<p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12 with a pass in English. Each course has its own CET rank list.</p>
<h3>Steps</h3>
<ol>
<li>Fill the GGSIPU application form and take the CET for your course.</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill USHSS and your other choices in your true order of preference.</li>
<li>Pay the part fee when a seat is allotted, then report to the Dwarka campus with your documents.</li>
</ol>
<p>Confused at any step? <a href="tel:+919899991342">Call 9899991342</a> for free guidance.</p>',
    'cutoff_note' => '<p>Compare every college on the <a href="/ipu-ba-economics-cutoff-2025.php">IPU BA Economics cutoff</a> page.</p>',
    'placements' => '<p>The school says its economics department has its own placement cell and trains students on statistical software such as STATA and R (<a href="https://www.ipu.ac.in/ushss/index.php" target="_blank" rel="noopener">GGSIPU, USHSS page</a>). It does not publish an average package for the BA courses, so we do not quote one. Many graduates of these subjects go on to an MA or MBA.</p>',
    'quota' => ['/IP-University-management-quota-admission-eligibility-criteria.php', 'Management quota admission in IP University'],
    'campus' => '<p>USHSS is on the main GGSIPU campus in Sector 16C, Dwarka, New Delhi 110078. The English department runs Literati, a literary society with workshops, film screenings and book discussions. The economics department has a student society called Encore.</p>',
    'similar' => [
      ['/vips-admission.php', 'VIPS-TC, Pitampura', '240 BA Economics and 120 BA English seats'],
      ['/maims-admission.php', 'MAIMS, Rohini', '120 BA Economics seats; round 3 closed at rank 727 for Delhi students'],
      ['/jims-admission.php', 'JIMS, Rohini', '120 BA Economics seats; round 3 closed at rank 976 for Delhi students'],
      ['/fairfield-admission.php', 'Fairfield, Kapashera', '30 BA English seats over two shifts'],
    ],
  ]),
  'faqs' => [
    ['question' => 'What courses does USHSS offer?', 'answer' => 'BA Economics (60 seats) and BA English (120 seats) after Class 12, plus MA and PhD in both subjects.'],
    ['question' => 'What is the USHSS BA Economics cutoff?', 'answer' => 'In 2026, BA Economics closed at GGSIPU CET rank 54 in round 1 and 250 in round 3 for Delhi general students. For students from outside Delhi it closed at 113 and 323.'],
    ['question' => 'What is the USHSS BA English cutoff?', 'answer' => 'In 2026, BA English closed at GGSIPU CET rank 107 in round 1 and 665 in round 3 for Delhi general students. For students from outside Delhi it closed at 134 and 433.'],
    ['question' => 'What is the fee at USHSS?', 'answer' => 'For the 2026-27 batch, tuition is Rs. 1,21,000 for BA Economics and Rs. 78,650 for BA English. The first-year totals with university charges are Rs. 1,56,500 and Rs. 1,14,150.'],
    ['question' => 'How do I get admission in USHSS?', 'answer' => 'Take the GGSIPU CET for your course, register for counselling and add USHSS to your choices. Seats are allotted by rank, separately for Delhi and outside Delhi students.'],
    ['question' => 'Does USHSS have a management quota?', 'answer' => 'No. University Schools fill all their seats through counselling. Private colleges such as VIPS-TC, MAIMS and JIMS Rohini have management-quota seats in BA Economics.'],
    ['question' => ('When does USHSS admission ' . ADM_YEAR . ' start?'), 'answer' => 'GGSIPU has not announced the 2027-28 dates or the CET 2027 dates. Last year the brochure came out on 28 January.'],
  ],
  'end' => ['Need help with USHSS admission?', 'Course choice, CET rank check and choice filling', 'Call about USHSS'],
  'related' => [
    ['title' => 'BA Economics in IPU', 'url' => '/ba-economics-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BA English in IPU', 'url' => '/ba-english-admission-ipu.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BA Economics Cutoff', 'url' => '/ipu-ba-economics-cutoff-2025.php', 'desc' => 'Closing ranks for every college'],
    ['title' => 'IPU Colleges in Dwarka', 'url' => '/ipu-colleges-in-dwarka.php', 'desc' => 'University schools and private colleges'],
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
  "name": "University School of Humanities and Social Sciences (USHSS)",
  "alternateName": "USHSS",
  "url": "https://ipu.co.in/ushss-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "GGSIPU Campus, Sector 16C, Dwarka",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110078",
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
