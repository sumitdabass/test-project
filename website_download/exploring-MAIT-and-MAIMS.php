<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
$page_title = ("MAIT & MAIMS Rohini " . ADM_YEAR . " | B.Tech, BBA, Law Admission & Courses");
$page_description = ("MAIT and MAIMS Rohini for " . ADM_YEAR . " admission: B.Tech and MBA at MAIT, BBA, law and BJMC at MAIMS. Seats, fees, cutoff and process. Call 9899991342.");
$page_canonical = "https://ipu.co.in/exploring-MAIT-and-MAIMS.php";
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<title><?php echo htmlspecialchars($page_title); ?></title>

<meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
<link rel="canonical" href="<?php echo $page_canonical; ?>" />

<!-- Open Graph Tags -->
<meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
<meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>" />
<meta property="og:url" content="<?php echo $page_canonical; ?>" />
<meta property="og:type" content="article" />
<meta property="og:image" content="https://ipu.co.in/assets/images/exploring-MAIT-and-MAIMS.jpg" />

<!-- EducationalOrganization Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "Maharaja Agrasen Institute of Technology (MAIT)",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sector 22",
    "addressLocality": "Rohini",
    "addressRegion": "Delhi",
    "addressCountry": "IN"
  },
  "url": "https://ipu.co.in/exploring-MAIT-and-MAIMS.php",
  "description": "MAIT is a top private engineering college affiliated with Guru Gobind Singh Indraprastha University (GGSIPU), offering B.Tech in CSE, IT, ECE, AI, ML, Data Science and more."
}
</script>


<?php include 'include/components/article-frame-css.php'; ?>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[
    {"@type":"ListItem","position":1,"name":"Home","item":"https://ipu.co.in/"},
    {"@type":"ListItem","position":2,"name":"MAIT and MAIMS","item":"https://ipu.co.in/exploring-MAIT-and-MAIMS.php"}
]}
</script>
</head>

<body>

<?php include_once("include/base-nav.php") ?>

<!-- BANNER -->
<?php
$hero_h1 = ('MAIT &amp; MAIMS Rohini – Complete Admission Guide ' . ADM_YEAR);
$hero_intro = 'Courses &bull; B.Tech Branches &bull; Management Quota &bull; Placement &bull; GGSIPU Affiliation';
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['IPU Admission Guide', 'ipu-admission-guide.php'], ['MAIT & MAIMS Rohini', '']];
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about MAIT or MAIMS';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'MAIT and MAIMS are two colleges of the Maharaja Agrasen group on the same Rohini campus, both under IP University (GGSIPU). MAIT runs B.Tech (1,440 seats), MBA and BBA. MAIMS runs BBA, B.Com, BCA, BJMC, BA Economics and law. B.Tech uses JEE Main, law uses CLAT, and most other courses use the GGSIPU CET.',
  'intro'   => '<p>For full details, see <a href="/mait-admission.php">MAIT admission</a> or <a href="/maims-admission.php">MAIMS admission</a>.</p>',
  'sections' => [
    ['courses', 'Courses', 'Courses and seats at MAIT and MAIMS', function () { ?>
<h3>MAIT</h3>
<?php off_seats('mait'); ?>
<h3>MAIMS</h3>
<?php off_seats('maims'); }],
    ['strip', 'MAIT or MAIMS?', 'Tell us your course and rank, and we will tell you which one fits', 'Call about MAIT and MAIMS'],
    ['cutoff', 'Cutoff', 'MAIT and MAIMS cutoff 2026', function () { ?>
<h3>MAIT</h3>
<?php off_cutoff_college('mait'); ?>
<h3>MAIMS</h3>
<?php off_cutoff_college('maims'); }],
    ['fees', 'Fees', 'MAIT and MAIMS fees', function () { off_table(['College', 'Course', 'Tuition a year (2025-26 order)'], [['MAIT', 'MBA', 'Rs. 1,88,700'], ['MAIT', 'B.Tech', 'Rs. 1,53,500'], ['MAIT', 'BBA', 'Rs. 1,15,300'], ['MAIMS', 'BA LLB and BBA LLB', 'Rs. 1,15,000'], ['MAIMS', 'BBA and BJMC', 'Rs. 1,13,200'], ['MAIMS', 'BCA', 'Rs. 1,11,100'], ['MAIMS', 'B.Com (Hons) and BA Economics', 'Rs. 1,07,800']], 'Fees at MAIT and MAIMS'); off_fee_note(); off_src('fee'); }],
    ['quota', 'Management quota', 'Management quota at MAIT and MAIMS', '<p>In the 2026-27 notice, MAIT has 144 management-quota seats for B.Tech and 18 for MBA. MAIMS has 24 for B.Com, 18 for BA LLB, and 12 each for BBA LLB, BCA, BJMC and BA Economics. You still need a valid entrance score, and tuition is the same as for a counselling seat. The rules are in <a href="/IP-University-management-quota-admission-eligibility-criteria.php">management quota admission in IP University</a>.</p>'],
    ['strip', 'Not sure where your rank fits?', 'We will check it against the 2026 lists for both colleges', 'Call about MAIT and MAIMS'],
  ],
  'faqs' => [
    ['question' => 'Is MAIT good for B.Tech under IP University?', 'answer' => 'By closing rank, yes. In 2026 its CSE seats filled at earlier ranks than at any other affiliated college of the university.'],
    ['question' => 'Does MAIMS offer management and law courses?', 'answer' => 'Yes. MAIMS offers BBA, BA LLB and BBA LLB, along with B.Com, BCA, BJMC and BA Economics. The MBA of the Maharaja Agrasen group runs at MAIT, not MAIMS.'],
    ['question' => 'Is management quota available in MAIT?', 'answer' => 'Yes. MAIT has 144 management-quota seats for B.Tech and 18 for MBA in the 2026-27 notice. You still need an entrance score.'],
    ['question' => 'Where is MAIT located?', 'answer' => 'In Sector 22, Rohini, north-west Delhi. Rithala, on the Red Line, is the usual metro station.'],
    ['question' => 'Do MAIT and MAIMS use the same cutoff?', 'answer' => 'No. MAIT B.Tech goes by JEE Main rank, MAIMS law by CLAT rank, and BBA at both by GGSIPU CET rank. The tables above give each one.'],
  ],
  'end' => ['Need help with MAIT or MAIMS admission?', 'Rank check, choice filling and management quota', 'Call about MAIT and MAIMS'],
  'related' => [
    ['title' => 'MAIT Admission', 'url' => '/mait-admission.php', 'desc' => 'B.Tech, MBA and BBA'],
    ['title' => 'MAIMS Admission', 'url' => '/maims-admission.php', 'desc' => 'BBA, B.Com, BJMC and law'],
    ['title' => 'MAIT Cutoff', 'url' => '/mait-cutoff.php', 'desc' => 'Closing ranks by branch'],
    ['title' => 'MSIT and MSI Janakpuri', 'url' => '/explore-MSIT-and-MSI-janakpuri.php', 'desc' => 'The other pair with similar names'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php") ?>

</body>
</html>