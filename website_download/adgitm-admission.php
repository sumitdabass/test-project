<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>ADGIPS Delhi (formerly ADGITM) Admission <?= ADM_YEAR ?> – Fees, Cutoff & Courses</title>
<meta name="description" content="ADGIPS Delhi (formerly ADGITM) under IPU: B.Tech, BBA, MBA, BA LLB and BBA LLB courses, fees and cutoff. Free admission guidance at 9899991342.">
<link rel="canonical" href="https://ipu.co.in/adgitm-admission.php">
<meta property="og:title" content="ADGITM Admission <?= ADM_YEAR ?> | IPU B.Tech, BBA, MBA, Law Courses">
<meta property="og:description" content="ADGITM admission <?= ADM_YEAR ?> under IPU. B.Tech, BBA, MBA and law courses, placements & fees. Call 9899991342 for free guidance.">
<meta property="og:url" content="https://ipu.co.in/adgitm-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ADGITM Admission <?= ADM_YEAR ?> | IPU B.Tech, BBA, MBA, Law Courses">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['ADGITM Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
<style>
.ipu-body .ipu-tablewrap{margin:0 0 16px}
.ipu-body .ipu-tablewrap table{width:100%;border-collapse:collapse;font-size:15px}
.ipu-body .ipu-tablewrap th{background:#0d1b6e;color:#fff;text-align:left}
.ipu-body .ipu-tablewrap th,.ipu-body .ipu-tablewrap td{padding:10px 14px}
.ipu-body .ipu-tablewrap tbody tr{border-bottom:1px solid var(--ipu-rule)}
.ipu-body .ipu-src{font-size:13px;color:#4a5568;margin:0 0 20px}
.ipu-body .ipu-src a{display:inline}
.ipu-body__rest h2:not(:first-child){margin-top:32px}
</style>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("ADGITM Admission " . ADM_YEAR . " &ndash; Courses, Fees &amp; Placements");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['ADGITM', '']];
$hero_call_label = 'Call about ADGIPS admission';
$hero_show_form = false;
$hero_show_enquire = true;
$show_trust_bar = false;
include __DIR__ . '/include/components/page-hero.php';
require_once __DIR__ . '/include/components/official-tables.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">

<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>Dr. Akhilesh Das Gupta Institute of Technology &amp; Management (ADGITM) is a well-known engineering and management college in Shastri Park, New Delhi, affiliated to GGSIPU and approved by AICTE. The institute offers B.Tech in nine branches, BBA, MBA, BA LLB and BBA LLB. ADGITM is recognized for its modern infrastructure and strong placement record. For free admission guidance, call 9899991342.</p>
</section>
<?php $last_updated = '2026-04-06'; include 'include/components/last-updated.php'; ?>

<h2>About ADGITM &ndash; Dr. Akhilesh Das Gupta Institute of Technology &amp; Management</h2>

<p>Dr. Akhilesh Das Gupta Institute of Technology &amp; Management (ADGITM), formerly known as Northern India Engineering College (NIEC), is a prominent engineering and management institution located at FC-26, Shastri Park, New Delhi. The college is affiliated to Guru Gobind Singh Indraprastha University (GGSIPU) and holds approval from the All India Council for Technical Education (AICTE).</p>

<p>ADGITM has established itself as one of the reliable IPU-affiliated colleges offering a range of undergraduate and postgraduate programmes. The institute focuses on delivering quality education with a blend of theoretical knowledge and practical training. Over the years, it has earned recognition for its well-equipped laboratories, experienced faculty, and a campus designed to support holistic student development.</p>

<p>The college also maintains active ties with industry partners, ensuring students gain exposure to real-world challenges through internships, workshops, and guest lectures from professionals. If you are exploring B.Tech, BBA, MBA or law options under IP University, ADGITM deserves serious consideration. Call 9899991342 for free admission guidance and counselling support.</p>

  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<h2>ADGITM Location &amp; Campus Details</h2>

<p>ADGITM is situated at FC-26, Shastri Park, New Delhi-110053, which is well-connected by road and metro. The Shastri Park Metro Station on the Red Line is within walking distance, making daily commute convenient for students. The campus features modern classrooms, computer labs with high-speed internet, a well-stocked library, seminar halls, and dedicated spaces for co-curricular activities.</p>

<p>Sports facilities, a cafeteria, and a medical room are also available on campus. The location in North-East Delhi provides easy access to major commercial hubs and residential areas.</p>

<h2>Courses Offered at ADGITM (IPU Affiliated)</h2>

<p>The college is now called Dr. Akhilesh Das Gupta Institute of Professional Studies (ADGIPS). It runs the courses below, and also the two-year MBA.</p>

<?php off_seats('adgips'); ?>

<h2>ADGITM Admission Process <?= ADM_YEAR ?></h2>

<p>Admission to B.Tech programmes at ADGITM is conducted through the centralised IPU counselling process. Candidates must appear for JEE Main and register for GGSIPU counselling. Seats are allotted based on JEE Main rank, category, and preference order during the counselling rounds.</p>

<p>MBA admission uses CAT first, then CMAT, GGSIPU CET and CUET PG. BBA uses the GGSIPU CET, and BA LLB and BBA LLB use CLAT. CUET fills the seats left vacant in the undergraduate courses. Management quota seats may also be available for eligible candidates. To understand the complete admission procedure and get step-by-step support, call 9899991342 today.</p>

<h2>ADGITM Placements Overview</h2>

<p>ADGITM has a dedicated Training and Placement Cell that works year-round to connect students with reputed employers. The placement cell organises campus drives, pre-placement training sessions, aptitude workshops, and mock interview rounds to prepare students for the hiring process.</p>

<p>Top recruiting companies visiting ADGITM include names from the IT, consulting, and manufacturing sectors. CSE and IT branches typically see the highest placement rates, with students being offered roles in software development, data analytics, and system administration. Average placement packages have shown steady improvement over recent years.</p>

<h2>Campus Facilities at ADGITM</h2>

<ul>
<li>Well-equipped engineering and computer laboratories</li>
<li>Central library with digital and print resources</li>
<li>Wi-Fi enabled campus</li>
<li>Seminar halls and conference rooms</li>
<li>Sports grounds and indoor games</li>
<li>Cafeteria and medical facility</li>
<li>Active student clubs for technical and cultural events</li>
</ul>

<h2>ADGIPS Fees 2026-27</h2>

<div class="ipu-tablewrap"><table aria-label="First-year fees at ADGIPS, 2026-27">
<thead><tr><th scope="col">Course</th><th scope="col">First-year fee, 2026-27</th></tr></thead>
<tbody>
<tr><td>B.Tech, all branches</td><td>Rs. 1,60,100 (year 1)</td></tr>
<tr><td>BBA</td><td>Rs. 1,24,900 (year 1)</td></tr>
<tr><td>MBA</td><td>Rs. 1,74,000 (year 1)</td></tr>
<tr><td>BA LLB and BBA LLB</td><td>Rs. 1,28,500 (year 1)</td></tr>
</tbody></table></div>
<p class="ipu-src">Source: <a href="https://adgips.ac.in/" target="_blank" rel="noopener">ADGIPS website</a>, as of 30 September 2026. Ask the college for its 2027-28 fee before you pay.</p>

<?php $cta_card = true; $cta_heading = "Need Help with ADGITM Admission?"; include 'include/components/cta-strip.php'; ?>

<?php
$faqs = [
  ['question' => 'Is ADGITM a good college under IPU?', 'answer' => 'Yes, ADGITM is an AICTE-approved college affiliated to GGSIPU with good infrastructure, experienced faculty, and a consistent placement record, especially for CSE and IT branches.'],
  ['question' => 'What courses does ADGITM offer?', 'answer' => 'ADGIPS (formerly ADGITM) offers B.Tech in nine branches (CSE, AI and Machine Learning, AI and Data Science, IT, Computer Science, Computer Science and Technology, ECE, Civil and Mechanical), BBA, MBA, BA LLB and BBA LLB under IP University.'],
  ['question' => ('How can I get admission in ADGITM ' . ADM_YEAR . '?'), 'answer' => 'B.Tech admission requires JEE Main score and registration in IPU counselling. MBA uses CAT first, then CMAT, GGSIPU CET and CUET PG. BBA uses the GGSIPU CET, and BA LLB and BBA LLB use CLAT. Call 9899991342 for detailed guidance.'],
  ['question' => 'What is the placement record at ADGITM?', 'answer' => 'ADGITM has a dedicated placement cell that invites companies from IT, consulting, and manufacturing sectors. CSE and IT students generally receive the best placement offers.'],
  ['question' => 'Where is ADGITM located?', 'answer' => 'ADGITM is located at FC-26, Shastri Park, New Delhi-110053, close to Shastri Park Metro Station on the Red Line.'],
];
$facts_key = 'adgitm'; include 'include/components/college-facts-faq.php';
include 'include/components/faq-details.php';

// B.Tech round-wise cutoff table (2025-26 GGSIPU counselling)
$cutoff_institute = 'Dr. Akhilesh Das Gupta Institute of Professional Studies';
include 'include/components/btech-cutoff-rounds-table.php';
?>
  </div>

</div>

<?php
$related_pages = [
  ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Complete guide to B.Tech admission process at IP University'],
  ['title' => 'Best B.Tech Colleges in IPU', 'url' => '/best-btech-colleges-ipu.php', 'desc' => 'Compare top engineering colleges under GGSIPU'],
  ['title' => 'BPIT College Profile', 'url' => '/BPIT.php', 'desc' => 'Explore Bhagwan Parshuram Institute of Technology'],
];
include 'include/components/related-pages.php';
?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Dr. Akhilesh Das Gupta Institute of Technology & Management (ADGITM)",
  "alternateName": "ADGITM",
  "url": "https://ipu.co.in/adgitm-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "FC-26, Shastri Park",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110053",
    "addressCountry": "IN"
  },
  "telephone": "+919899991342",
  "parentOrganization": {
    "@type": "Organization",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)"
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
