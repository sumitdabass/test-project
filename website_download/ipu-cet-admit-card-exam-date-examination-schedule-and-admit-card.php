<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU CET <?= ADM_YEAR ?> – Exam Date Updates, Admit Card, Syllabus &amp; Pattern</title>

<meta name="description" content="IPU CET 2027: exam dates are not out yet. See the 2026 schedule, admit card steps, syllabus, exam pattern and CET-based courses. Call 9899991342.">

<meta name="keywords" content="IPU CET <?= ADM_YEAR ?>, IPU CET Courses, BBA CET IPU, BCA CET IPU, BJMC CET IPU, IPU CET Admit Card">

<meta name="robots" content="index, follow">


<link rel="canonical" href="https://ipu.co.in/ipu-cet-admit-card-exam-date-examination-schedule-and-admit-card.php" />
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[
    {"@type":"ListItem","position":1,"name":"Home","item":"https://ipu.co.in/"},
    {"@type":"ListItem","position":2,"name":"IPU CET Admit Card","item":"https://ipu.co.in/ipu-cet-admit-card-exam-date-examination-schedule-and-admit-card.php"}
]}
</script>
</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<!-- ================= BANNER ================= -->

<?php
$hero_h1 = ('IPU CET ' . ADM_YEAR . ' – Exam Date, Admit Card &amp; CET-Based Courses');
$hero_intro = 'BBA • BCA • B.Com • BJMC | Application • Result • Counselling';
$hero_show_form = false;
$hero_show_enquire = true;
include __DIR__ . '/include/components/page-hero.php';
?>


<!-- ================= CONTENT ================= -->

<div class="ipu-body">

  <div class="ipu-body__intro">
<!-- ================= WHAT IS CET ================= -->

<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note('cet'); ?>
<h2>What is IPU CET?</h2>

<p>
IPU CET (Indraprastha University Common Entrance Test) is conducted by
<strong>Guru Gobind Singh Indraprastha University (GGSIPU)</strong>
for admission into selected undergraduate professional programmes.
</p>

<p>
Unlike B.Tech (JEE Main based) or Law (CLAT based),
IPU CET is conducted only for specific courses as defined
in the official admission brochure.
</p>

<hr>

<!-- ================= CET COURSES ================= -->
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>IPU CET Courses List (UG Programmes)</h2>

<ul>

<li>
<strong>BBA (Bachelor of Business Administration)</strong><br>
 <a href="comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php">
BBA Admission Guide
</a>
</li>

<li>
<strong>BJMC (Bachelor of Journalism & Mass Communication)</strong><br>
 <a href="guide-to-bjmc-colleges-under-ip-university.php">
BJMC Admission Guide
</a>
</li>

<li><strong>BCA (Bachelor of Computer Applications)</strong></li>

<li><strong>B.Com (Bachelor of Commerce)</strong></li>

<li>
<strong>BA Economics (Hons)</strong><br>
 <a href="economics-admission-ip-university.php">
Economics Admission Guide
</a>
</li>

</ul>

<p>
 Read master admission hub:
<a href="ipu-admission-guide.php">
Complete IP University Admission Guide
</a>
</p>

<hr>

<!-- ================= CET PROGRAMME CODES TABLE ================= -->

<h2>Complete List of IPU Programmes with CET Codes 2026-27</h2>

<p>
The table below lists all UG and PG programmes at GGSIPU along with their official Programme Codes and the relevant entrance test in the 2026-27 brochure. The 2027-28 brochure is not out yet.
</p>

<div style="overflow-x:auto">
<table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:600px">
<thead>
<tr style="background:#0d1b6e;color:#fff">
<th style="padding:10px 14px;text-align:left">Programme</th>
<th style="padding:10px 14px;text-align:left">Code</th>
<th style="padding:10px 14px;text-align:left">Entrance</th>
</tr>
</thead>
<tbody>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MBA</td><td style="padding:10px 14px">101</td><td style="padding:10px 14px">1. CAT 2025, 2. CMAT 2026, 3. CET, 4. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MCA</td><td style="padding:10px 14px">105</td><td style="padding:10px 14px">1. NIMCET 2026, 2. CET, 3. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MA Mass Communication</td><td style="padding:10px 14px">106</td><td style="padding:10px 14px">1. CET, 2. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MPT (Master of Physiotherapy)</td><td style="padding:10px 14px">107</td><td style="padding:10px 14px">1. CET, 2. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MOT (Master of Occupational Therapy)</td><td style="padding:10px 14px">108</td><td style="padding:10px 14px">CET only</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MPO (Prosthetics &amp; Orthotics)</td><td style="padding:10px 14px">109</td><td style="padding:10px 14px">CET only</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">LLM</td><td style="padding:10px 14px">112</td><td style="padding:10px 14px">1. CLAT PG 2026, 2. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MA English</td><td style="padding:10px 14px">113</td><td style="padding:10px 14px">1. CET, 2. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">M.Ed</td><td style="padding:10px 14px">120</td><td style="padding:10px 14px">1. CET, 2. CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">BCA</td><td style="padding:10px 14px">114</td><td style="padding:10px 14px">1. CET, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BBA</td><td style="padding:10px 14px">125</td><td style="padding:10px 14px">1. CET, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">B.Tech</td><td style="padding:10px 14px">131</td><td style="padding:10px 14px">1. JEE Main 2026, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">B.Com</td><td style="padding:10px 14px">146</td><td style="padding:10px 14px">1. CET, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">BJMC</td><td style="padding:10px 14px">126</td><td style="padding:10px 14px">1. CET, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BA Economics</td><td style="padding:10px 14px">197</td><td style="padding:10px 14px">1. CET, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">BA English</td><td style="padding:10px 14px">184</td><td style="padding:10px 14px">1. CET, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BA-LLB / BBA-LLB</td><td style="padding:10px 14px">121</td><td style="padding:10px 14px">1. CLAT UG 2026, 2. CUET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">LLB (3-year)</td><td style="padding:10px 14px">238</td><td style="padding:10px 14px">CET only</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">B.Arch</td><td style="padding:10px 14px">100</td><td style="padding:10px 14px">NATA</td></tr>
</tbody>
</table>
</div>

<p style="font-size:13px;color:#666;margin-top:8px"><em>Exams are listed in GGSIPU's order of priority: seats go to the first exam, then to the next one if seats stay vacant. Source: <a href="https://www.ipu.ac.in/adm2026/adm2026br/br280126ugprg/ch01.pdf" target="_blank" rel="noopener">GGSIPU UG Brochure 2026-27, Chapter 1</a> and <a href="https://www.ipu.ac.in/adm2026/adm2026br/br280126pgprg/ch01.pdf" target="_blank" rel="noopener">PG Brochure 2026-27, Chapter 1</a>. Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free entrance test &amp; admission guidance.</em></p>

<hr>

<!-- ================= TIMELINE ================= -->

<h2>IPU CET 2026 Dates</h2>
<p>The 2027 dates are not out yet. These are the 2026 dates, so you know what to expect. CET registration closed on <strong>11 April 2026</strong> with no further extension, so register as soon as GGSIPU opens the 2027 form.</p>
<table class="table table-bordered">
<tr><th>Step</th><th>Date in 2026</th><th>Source</th></tr>
<tr><td>Last date for CET registration</td><td>11 April</td><td><a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/04/202604101558809269.pdf" target="_blank" rel="noopener">GGSIPU Notification 11/2026</a></td></tr>
<tr><td>CET exams</td><td>25 April to 23 May</td><td><a href="https://www.freepressjournal.in/education/ipu-cet-2026-exam-schedule-released-tests-to-be-held-from-april-25-to-may-23" target="_blank" rel="noopener">Free Press Journal, 17.04.2026</a></td></tr>
<tr><td>First M.Ed counselling</td><td>18 June</td><td><a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/06/202606151043679317.pdf" target="_blank" rel="noopener">GGSIPU, 15.06.2026</a></td></tr>
<tr><td>MBA and MCA counselling began</td><td>3 July</td><td><a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607011911227585.pdf" target="_blank" rel="noopener">MBA notice</a>, <a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/20260701265979150.pdf" target="_blank" rel="noopener">MCA notice</a></td></tr>
</table>
<h3>CET 2026 exam date by course</h3>
<table class="table table-bordered">
<tr><th>Date</th><th>Courses</th></tr>
<tr><td>25 April</td><td>MCA, BJMC, MA (Mass Communication), B.Tech (Biotechnology)</td></tr>
<tr><td>26 April</td><td>MA (English), BHMCT, B.Sc Yoga</td></tr>
<tr><td>2 May</td><td>MPT, M.Tech (ECE, Biotech, Chemical), MA Economics, B.Des</td></tr>
<tr><td>3 May</td><td>BA English, BA Liberal Arts, M.Tech (CSE/IT)</td></tr>
<tr><td>9 May</td><td>BBA (morning); MBA and B.Com (Hons) (evening)</td></tr>
<tr><td>10 May</td><td>BCA (morning); B.Ed (evening)</td></tr>
<tr><td>16 May</td><td>BA Economics, lateral entry B.Tech</td></tr>
<tr><td>17 May</td><td>M.Ed, paramedical courses</td></tr>
<tr><td>23 May</td><td>LLB (3-year), B.Pharma, B.Sc-M.Sc dual degree</td></tr>
</table>
<p>This is the schedule GGSIPU announced, as reported by the <a href="https://www.freepressjournal.in/education/ipu-cet-2026-exam-schedule-released-tests-to-be-held-from-april-25-to-may-23" target="_blank" rel="noopener">Free Press Journal, 17.04.2026</a>. It shows the main courses, not every one. Counselling dates differ by course.</p>
<hr>

<!-- ================= ADMIT CARD ================= -->

<h2>IPU CET Admit Card</h2>

<ul>
<li>Candidate details</li>
<li>Exam date & reporting time</li>
<li>Exam centre address</li>
<li>Important instructions</li>
</ul>

<hr>

<!-- ================= COUNSELLING ================= -->

<h2>IPU CET Result & Counselling Process</h2>

<ol>
<li>Online counselling registration</li>
<li>Choice filling</li>
<li>Seat allotment</li>
<li>Document verification</li>
<li>Reporting to college</li>
</ol>

<p>
 Detailed counselling guide:
<a href="GGSIPU-counselling-for-B-Tech-admission.php">
IPU Counselling Process
</a>
</p>

<hr>

<!-- ================= RELATED GUIDES ================= -->

<h2>Related Admission Guides</h2>

<ul>
<li><a href="ipu-b-tech-pillar.php">IPU B.Tech Admission Hub</a></li>
<li><a href="mba-admission-ip-university.php">MBA Admission Guide</a></li>
<li><a href="IP-University-management-quota-admission-eligibility-criteria.php">Management Quota Guide</a></li>
</ul>

<hr>

<h2>Need Help with IPU CET?</h2>

<p>
Call <a href="tel:+919899991342">9899991342</a> for admission guidance.
</p>
  </div>

</div>

<?php
$related_pages = [
    ['title' => ('IPU Admission Guide ' . ADM_YEAR), 'url' => '/ipu-admission-guide.php', 'desc' => 'Complete guide to all IPU courses, eligibility & admission process'],
    ['title' => 'IPU Cutoff Analysis 2026', 'url' => '/ipu-cutoff-analysis.php', 'desc' => 'Course-wise GGSIPU cutoff data for B.Tech, BBA, Law, MBA & more'],
    ['title' => 'IPU Helpline – Call 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission guidance from our expert team. Mon-Sat 9AM-7PM'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>


<!-- ================= FAQ SCHEMA ================= -->

<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"FAQPage",
"mainEntity":[
{
"name":"Which courses are admitted through IPU CET?",
"@type":"Question",
"acceptedAnswer":{"@type":"Answer","text":"IPU CET is conducted for BBA, BCA, B.Com and BJMC programmes under IP University."}
},
{
"name":"Is IPU CET required for B.Tech admission?",
"@type":"Question",
"acceptedAnswer":{"@type":"Answer","text":"No. B.Tech admission under IP University is based on JEE Main."}
}
]
}
</script>

</body>
</html>