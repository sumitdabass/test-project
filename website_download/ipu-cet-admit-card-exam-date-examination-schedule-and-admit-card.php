<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU CET 2027 – Exam Date Updates, Admit Card, Syllabus &amp; Pattern</title>

<meta name="description" content="IPU CET 2027: exam dates are not out yet. See the 2026 schedule, admit card steps, syllabus, exam pattern and CET-based courses. Call 9899991342.">

<meta name="keywords" content="IPU CET 2026, IPU CET Courses, BBA CET IPU, BCA CET IPU, BJMC CET IPU, IPU CET Admit Card">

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
$hero_h1 = 'IPU CET 2027 – Exam Date, Admit Card &amp; CET-Based Courses';
$hero_intro = 'BBA • BCA • B.Com • BJMC | Application • Result • Counselling';
$hero_show_form = false;
$hero_show_enquire = true;
include __DIR__ . '/include/components/page-hero.php';
?>


<!-- ================= CONTENT ================= -->

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/ipu-cet-2025-exam-dates-and-admit-card.jpg', 'IPU CET Exam Guide', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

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
The table below lists all UG and PG programmes at GGSIPU along with their official Programme Codes and the relevant entrance test for 2026-27 admission.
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
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MBA</td><td style="padding:10px 14px">101</td><td style="padding:10px 14px">NLT (CAT 2025), CMAT 2026, CET 2026</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MCA</td><td style="padding:10px 14px">105</td><td style="padding:10px 14px">NIMCET 2026, CET 2026, CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MA Mass Communication</td><td style="padding:10px 14px">106</td><td style="padding:10px 14px">CET, CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MPT (Master of Physiotherapy)</td><td style="padding:10px 14px">107</td><td style="padding:10px 14px">CET / CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MOT (Master of Occupational Therapy)</td><td style="padding:10px 14px">108</td><td style="padding:10px 14px">CET only</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MPO (Prosthetics &amp; Orthotics)</td><td style="padding:10px 14px">109</td><td style="padding:10px 14px">CET only</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">LLM</td><td style="padding:10px 14px">112</td><td style="padding:10px 14px">CLAT PG 2026, CET PG 2026, CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">MA English</td><td style="padding:10px 14px">113</td><td style="padding:10px 14px">CET, CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">M.Ed</td><td style="padding:10px 14px">120</td><td style="padding:10px 14px">CET, CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">BCA</td><td style="padding:10px 14px">114</td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BBA</td><td style="padding:10px 14px">125</td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">B.Tech</td><td style="padding:10px 14px">131</td><td style="padding:10px 14px">JEE Main + IPU Counselling</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">B.Com</td><td style="padding:10px 14px">146</td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">BJMC</td><td style="padding:10px 14px">126</td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BA Economics</td><td style="padding:10px 14px">197</td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">BA English</td><td style="padding:10px 14px">184</td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BA-LLB / BBA-LLB</td><td style="padding:10px 14px">121</td><td style="padding:10px 14px">CLAT UG 2026</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">LLB (3-year)</td><td style="padding:10px 14px">238</td><td style="padding:10px 14px">IPU CET</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">B.Arch</td><td style="padding:10px 14px">100</td><td style="padding:10px 14px">NATA / JEE Main Paper 2</td></tr>
</tbody>
</table>
</div>

<h3>Universal Tentative Dates 2026-27</h3>

<ul>
<li><strong>Registration:</strong> April&ndash;May 2026</li>
<li><strong>CET Exam:</strong> June 2026</li>
<li><strong>Counselling:</strong> July&ndash;August 2026</li>
<li><strong>Classes Commence:</strong> August 2026</li>
</ul>

<p style="font-size:13px;color:#666;margin-top:8px"><em>Source: Official GGSIPU PG Admission Brochure 2026-27. Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free entrance test &amp; admission guidance.</em></p>

<hr>

<!-- ================= TIMELINE ================= -->

<h2>IPU CET 2026 Expected Timeline</h2>

<table class="table table-bordered">
<tr><th>Event</th><th>Expected Timeline</th></tr>
<tr><td>Application Start</td><td>February 2026</td></tr>
<tr><td>Last Date</td><td>March 2026</td></tr>
<tr><td>Admit Card</td><td>April 2026</td></tr>
<tr><td>Exam Date</td><td>April – May 2026</td></tr>
<tr><td>Result</td><td>May 2026</td></tr>
<tr><td>Counselling</td><td>June – July 2026</td></tr>
</table>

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
    ['title' => 'IPU Admission Guide 2027', 'url' => '/ipu-admission-guide.php', 'desc' => 'Complete guide to all IPU courses, eligibility & admission process'],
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