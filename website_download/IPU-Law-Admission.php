<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!--====== SEO META ======-->

<title>IPU Law Admission <?= ADM_YEAR ?> | BA LLB, BBA LLB, LLM Fees, CLAT Cutoff Guide</title>

<meta name="description" content="IP University law admission <?= ADM_YEAR ?>: BA LLB and BBA LLB via CLAT <?= ADM_YEAR ?>, then CUET. Colleges, fees, cutoff, LLB and LLM guide. Call 9899991342.">

<meta name="keywords" content="IPU Law Admission <?= ADM_YEAR ?>, GGSIPU Law Eligibility, CLAT for IPU Law, USLLS admission, VIPS Law, MAIMS Law, IPU Counselling Law">
<link rel="canonical" href="https://ipu.co.in/IPU-Law-Admission.php" />

<?php
$breadcrumbs = [['Home', '/'], [('Law Admission ' . ADM_YEAR), '']];
include 'include/components/breadcrumb-schema.php';
?>

<!-- (Schema-only FAQPage removed Phase B Day 4 — had 8 Q/As but no
     matching visible content (Google policy violation). The body FAQ
     section at line 374+ uses faq-section.php component which emits a
     compliant FAQPage with matching visible accordion.) -->
</head>

<body>

<?php include_once("include/base-nav.php") ?>

<!--====== BANNER ======-->

<?php
$hero_h1 = ('IPU Law Admission ' . ADM_YEAR . ' – Eligibility, CLAT, Colleges &amp; Counselling Guide');
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<!--====== BLOG CONTENT ======-->

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note('clat'); ?>
<!-- AI Summary (sourced from GGSIPU UG Admission Brochure 2026-27) -->
<section id="ai-summary" style="display:none">
<p>Integrated 5-year law (BA-LLB and BBA-LLB) admission at Guru Gobind Singh Indraprastha University (GGSIPU / IP University) is offered for 2026-27 at the on-campus University School of Law &amp; Legal Studies (USL&amp;LS — BA-LLB 120 + BBA-LLB 60) and across 12+ affiliated colleges in Delhi NCR. GGSIPU notified 2,750 seats before round 1 of 2026-27 (1,640 BA-LLB and 1,110 BBA-LLB, campus included). The largest single-college intake is at VIPS-TC Pitampura (540 seats — BA-LLB 300 + BBA-LLB 240), followed by Fairfield Bijwasan (320) and Delhi Metropolitan Education Noida (300). USL&amp;LS also offers 3-year LLB (60 seats) and four 1-year LLM specialisations. Admission priority per UG Brochure 2026-27 Table 1.1 (Code 121) is <strong>1. CLAT UG 2026 (primary)</strong> / <strong>2. CUET# (vacant-seat fallback per Important Instruction #37)</strong>, followed by centralised online counselling at ipu.ac.in. USL&amp;LS tuition is Rs. 1,45,200/year (total Rs. 1,80,700/year); affiliated colleges charge Rs. 92,000 to Rs. 1,17,200 a year in tuition under the 2025-26 order (6th SFRC, Delhi Gazette 14.07.2025). Eligibility: Class 12 with min 50% (45% reserved), counted on the best four subjects including English. For free admission counselling call 9899991342.</p>
</section>

<h2>IPU Law Admission <?= ADM_YEAR ?> Overview</h2>

<p>
Guru Gobind Singh Indraprastha University (GGSIPU) offers integrated law programmes like BA LL.B and BBA LL.B through affiliated institutes and university schools. Admission is primarily based on CLAT scores followed by centralized counselling.
</p>

<p>
 Read master guide:
<a href="ipu-admission-guide.php"><strong>Complete IP University Admission Guide</strong></a>
</p>

<p>
If you have already completed your graduation, see the <a href="/law-3-year-admission-ipu.php"><strong>Law (3-Year) admission page</strong></a> for the Programme Code 238 path through GGSIPU CET. For postgraduate law specialisations, see the <a href="/llm-admission-ipu.php"><strong>LL.M. admission page</strong></a> (Programme Code 112, CLAT PG first, then CUET PG).
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility Criteria for IPU Law Admission</h2>

<ul>
<li>Passed Class 12 from a recognised board</li>
<li>Minimum 50% aggregate marks (subject to official notification)</li>
<li>Valid CLAT UG score</li>
<li>Students appearing in Class 12 can also apply</li>
</ul>

<hr>

<!-- ===== DETAILED ELIGIBILITY ===== -->

<h2>Detailed Eligibility (Programme Code 121 &mdash; 5-yr Integrated BA-LLB / BBA-LLB)</h2>

<ul>
<li>Class 12 pass (or appearing) with minimum <strong>50% aggregate</strong> (45% for SC/ST)</li>
<li><strong>English:</strong> you must have passed English (core, elective or functional) in Class 12</li>
<li><strong>How the 50% is counted:</strong> best four subjects, including English</li>
<li><strong>Open school or university:</strong> the brochure quotes a Bar Council rule that applicants who took 10+2 or graduation through the open system directly, without a basic qualification, are not eligible</li>
<li><strong>Age:</strong> the 2026-27 brochure gives no age limit in its eligibility rule for this course</li>
<li><strong>For LLM (1 year &mdash; Programme Code 112):</strong> LL.B. degree with at least 55% marks. The 2026-27 brochure prints no lower mark for reserved categories in this rule</li>
<li><strong>For LLB 3-Year (Programme Code 238):</strong> Bachelor's degree in any discipline with minimum 50% aggregate</li>
</ul>

<hr>

<!-- ===== ENTRANCE TESTS ===== -->

<h2>Entrance Tests Accepted</h2>

<div style="overflow-x:auto">
<table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
<thead>
<tr style="background:#0d1b6e;color:#fff">
<th style="padding:10px 14px;text-align:left">Programme</th>
<th style="padding:10px 14px;text-align:left">Primary Entrance</th>
<th style="padding:10px 14px;text-align:left">Alternate</th>
</tr>
</thead>
<tbody>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">BA-LLB / BBA-LLB</td><td style="padding:10px 14px"><strong>CLAT UG <?= ADM_YEAR ?></strong></td><td style="padding:10px 14px">CUET (UG)</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">LLM (1 year)</td><td style="padding:10px 14px"><strong>CLAT PG <?= ADM_YEAR ?></strong></td><td style="padding:10px 14px">CUET PG</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">LLB (3-Year)</td><td style="padding:10px 14px"><strong>IPU CET</strong></td><td style="padding:10px 14px">&mdash;</td></tr>
</tbody>
</table>
</div>

<p>
 Don't have a CLAT score? See the dedicated guide on
<a href="cuet-law-admission-ipu.php"><strong>IPU Law Admission Through CUET (UG)</strong></a> &mdash; Legal Studies paper, vacant-seat round, management quota and BCI eligibility bar explained.
</p>

<hr>

<!-- ===== FEE STRUCTURE 2026-27 ===== -->

<h2>Fee Structure 2026-27 (USLLS &mdash; University School of Law &amp; Legal Studies)</h2>

<p><strong>BA LLB / BBA LLB Tuition Fee per year:</strong></p>

<div style="overflow-x:auto">
<table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
<thead>
<tr style="background:#0d1b6e;color:#fff">
<th style="padding:10px 14px;text-align:left">Year</th>
<th style="padding:10px 14px;text-align:left">Tuition Fee (Rs.)</th>
</tr>
</thead>
<tbody>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Year 1</td><td style="padding:10px 14px">1,45,200</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Year 2</td><td style="padding:10px 14px">1,59,720</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Year 3</td><td style="padding:10px 14px">1,75,692</td></tr>
<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Year 4</td><td style="padding:10px 14px">1,93,261</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Year 5</td><td style="padding:10px 14px">2,12,587</td></tr>
</tbody>
</table>
</div>

<ul>
<li>University Charges: Rs. 20,000/year</li>
<li><strong>Total Year 1 (approx):</strong> Rs. 1,80,700</li>
<li><strong>LLM Fee:</strong> Rs. 1,45,200 tuition, Rs. 1,80,700 in all (2026-27); see the <a href="/llm-admission-ipu.php">LLM admission guide</a></li>
</ul>

<hr>

<!-- ===== AFFILIATED LAW COLLEGES ===== -->

<h2>Affiliated Law Colleges (14)</h2>

<p>
The following 14 colleges are affiliated to GGSIPU for law programmes:
</p>

<ul>
<li>CPJ College of Higher Studies &amp; School of Law</li>
<li>ADGIPS (ADGITM) &mdash; Dr. Akhilesh Das Gupta Institute of Professional Studies, Shastri Park</li>
<li>DME &mdash; Delhi Metropolitan Education, Noida</li>
<li>GIBS &mdash; Gitarattan International Business School</li>
<li>Fairfield Institute of Management &amp; Technology</li>
<li>Ideal Institute of Management &amp; Technology</li>
<li>JEMTEC &mdash; Jagannath Education &amp; Management</li>
<li>KCC Institute of Legal &amp; Higher Education</li>
<li><a href="exploring-MAIT-and-MAIMS.php">MAIMS Rohini</a></li>
<li>MSI &mdash; Maharaja Surajmal Institute</li>
<li>TIPS Dwarka</li>
<li>TIIPS Greater Noida</li>
<li>USLLS (University School of Law &amp; Legal Studies)</li>
<li><a href="vips-admission.php">VIPS Pitampura</a></li>
</ul>

<hr>

<!-- ===== IMPORTANT DATES ===== -->

<h2>Important Dates for <?= ADM_YEAR ?> Admission</h2>

<ul>
<li><strong>CLAT 2027:</strong> held on 6 December 2026</li>
<li><strong>IPU Counselling:</strong> not announced yet. In 2026, enrolment opened on 10 June and the last offline round was on 14 September</li>
<li><strong>Classes Commence:</strong> to be announced by GGSIPU</li>
</ul>

<hr>

<!-- ===== REFUND POLICY ===== -->

<h2>Refund Policy (UGC Norms)</h2>
<?php $refund_brochure = 'ug'; include __DIR__ . '/include/components/refund-rules.php'; ?>

<p style="font-size:13px;color:#666;margin-top:8px"><em>Source: Official GGSIPU PG Admission Brochure 2026-27. Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free Law admission guidance.</em></p>

<hr>

<h2>Top Law Colleges under IP University</h2>

<ul>
<li>USLLS – University School of Law & Legal Studies (Dwarka)</li>
<li><a href="vips-admission.php">VIPS Pitampura (Law Faculty)</a></li>
<li><a href="exploring-MAIT-and-MAIMS.php">MAIMS Rohini</a></li>
<li>JIMS Rohini (Law)</li>
</ul>

<hr>

<h2>Delhi vs Outside Delhi Category</h2>

<p>
IP University follows separate seat allocation for Delhi region and Outside Delhi candidates.
</p>

<ul>
<li>Delhi Category: Class 12 passed from Delhi school</li>
<li>Outside Delhi Category: Other state candidates</li>
<li>Seats are allocated separately during counselling</li>
</ul>

<hr>

<h2>Quota Categories in IP University Law Admission</h2>

<ul>
<li>General Merit Seats (via CLAT + Counselling)</li>
<li>Management Quota (Self-financing colleges)</li>
<li>Single Girl Child Quota</li>
<li>Sports Quota</li>
</ul>

 Management quota guide:
<a href="IP-University-management-quota-admission-eligibility-criteria.php">
IPU Management Quota Admission
</a>

<hr>

<h2>IPU Law Admission Process (Step-by-Step)</h2>

<ol>
<li>Register on official IPU admission portal</li>
<li>Pay counselling registration fee</li>
<li>Participate in counselling rounds</li>
<li>Fill college preferences based on CLAT rank</li>
<li>Seat allotment & document verification</li>
<li>Report to allotted college</li>
</ol>

 Counselling process explained:
<a href="GGSIPU-counselling-for-B-Tech-admission.php">
IPU Counselling Guide
</a>

<hr>

<h2>Final Advice for Law Aspirants</h2>

<p>
With a good CLAT score and proper counselling strategy,
students can secure admission into top IP University law colleges.
Understanding category-wise cutoffs and college priorities
plays a major role during seat allotment.
</p>

<p>
<strong>Need Admission Guidance?</strong><br>
<b><?php include("include/phone.php"); ?></b>
</p>
  </div>

</div>

<!--====== CTA ======-->

<section class="counter-area pt-60 bg_cover" style="background-image:url(assets/images/counter-bg-2.jpg);">
<div class="container text-center">
<h3>Call Our Helpline <a href="tel:+919899991342">+91-9899991342</a></h3>
</div>
</section>

<!-- FAQ Section (sourced from GGSIPU UG Admission Brochure 2026-27) -->
<?php
$faqs = [
  ['question' => 'Which colleges offer BA-LLB and BBA-LLB under IPU 2026-27?', 'answer' => 'Per the GGSIPU UG Admission Brochure 2026-27 (Chapter 13), integrated 5-year law programmes are offered at the <strong>University School of Law & Legal Studies (USL&LS, on-campus)</strong> and across 12+ affiliated colleges including <a href="vips-admission.php">VIPS-TC Pitampura</a> (BA-LLB 300 + BBA-LLB 240), Fairfield Bijwasan (BA-LLB 200 + BBA-LLB 120), <a href="dme-admission.php">Delhi Metropolitan Education Noida</a> (BA-LLB 180 + BBA-LLB 120), <a href="maims-admission.php">MAIMS Rohini</a> (BA-LLB 180 + BBA-LLB 120), <a href="cpj-admission.php">Chanderprabhu Jain Narela</a> (BA-LLB 180 + BBA-LLB 90), KCC Greater Noida (BA-LLB 120 + BBA-LLB 60), Gitarattan IBS Rohini (120+120), <a href="adgitm-admission.php">ADGITM Shastri Park</a> (60+60), JEMTEC Greater Noida (60+60), <a href="msi-admission.php">Maharaja Surajmal Institute Janakpuri</a> (60+60), <a href="ideal-admission.php">Ideal Karkardooma</a> (BA-LLB 80), Trinity Greater Noida (BA-LLB 60), Trinity Dwarka (BA-LLB 60).'],
  ['question' => 'How many integrated law (BA-LLB / BBA-LLB) seats does IPU offer 2026-27?', 'answer' => 'GGSIPU notified 2,750 seats on 25 June 2026, before round 1: 1,640 in BA-LLB and 1,110 in BBA-LLB. The campus school, USLLS, has 120 BA-LLB and 60 BBA-LLB seats. VIPS-TC Pitampura is the largest with 540 seats (BA-LLB 300, BBA-LLB 240). Ideal Institute was not in that notice and joined from round 2.'],
  ['question' => 'What is the law fee at the IPU campus (USL&LS) 2026-27?', 'answer' => 'Per Part E, Chapter 14 of the brochure, BA-LLB / BBA-LLB at USL&LS for 2026-27 is: tuition Rs. 1,45,200 + university charges Rs. 20,000 + alumni one-time Rs. 2,000 + exam Rs. 3,000 + innovation Rs. 500 + infrastructure Rs. 10,000 = <strong>Rs. 1,80,700 (Year 1 total)</strong>. Year 2: Rs. 1,93,220. Year 3: Rs. 2,09,192. Year 4: Rs. 2,26,761. Year 5: Rs. 2,46,087.'],
  ['question' => 'What is the law fee at IPU affiliated colleges 2026-27?', 'answer' => 'BA-LLB and BBA-LLB tuition at affiliated colleges is Rs. 92,000 to Rs. 1,17,200 a year in the 2025-26 fee order (6th SFRC, Delhi Gazette 14.07.2025). VIPS-TC is at Rs. 1,17,200, and MAIMS, Fairfield, DME, GIBS and CPJ are at Rs. 1,15,000. University charges add Rs. 24,500 a year. The order raises tuition each year, so ask the college for the fee for your batch.'],
  ['question' => 'Does IPU also offer LLB (3-year) and LLM?', 'answer' => 'Yes. The <strong>3-year LLB</strong> had 210 seats in 2026-27: USLLS (60), GIBS Rohini (60), CPJ Narela (60) and VIPS-TC Pitampura (30). Admission is through the GGSIPU CET. The <strong>1-year LLM</strong> is at USLLS (four specialisations, 30 seats each) and at CPJ, DIST, DME, Fairfield, GIBS, MAIMS and VIPS-TC. LLM seats go to CLAT PG candidates first, then CUET PG. The year-1 total at USLLS is Rs. 1,80,700 for either course.'],
  ['question' => ('What is the eligibility for BA-LLB and BBA-LLB at IPU ' . ADM_YEAR . '?'), 'answer' => 'Class 12 (10+2) pass with minimum <strong>50% aggregate</strong> from a recognised board (45% for SC/ST/defence/PwD), with English as a compulsory subject. The 50% is counted on the best four subjects, including English. The 2026-27 brochure gives no age limit in its eligibility rule for this course. Admission is on <strong>CLAT</strong> rank first, then <strong>CUET (UG)</strong> for vacant seats, followed by centralised online counselling at ipu.ac.in. Marks are not rounded off (Important Instruction #28).'],
  ['question' => ('What is the IPU law admission process for ' . ADM_YEAR . '?'), 'answer' => ('5-step process: (1) Appear for CLAT ' . ADM_YEAR . ' (for BA-LLB/BBA-LLB) or graduation completion (for 3-year LLB). (2) Get CLAT rank or apply directly via IPU CET-Law. (3) Register for GGSIPU online counselling once it opens at ipu.admissions.nic.in. (4) Pay counselling fee, fill college and branch choices, lock by deadline. (5) Accept Round 1 seat allotment and report to allotted college with documents and tuition fee within the reporting window. Round 2 and 3 follow for vacant seats. Call 9899991342 for the latest dates.')],
  ['question' => 'Is there management quota for IPU law colleges?', 'answer' => 'Yes. Private law colleges under IPU may fill up to 10% of their seats through the management quota, on a merit list made from Class 12 marks. You still need the entrance test. USLLS has no management quota. Call 9899991342 for current management-quota seat availability.'],
  ['question' => 'Which is the best law college under IPU?', 'answer' => 'USLLS (University School of Law and Legal Studies, the university\'s own on-campus school in Dwarka) is the most reputed law school under GGSIPU. Among private affiliated colleges, <a href="vips-admission.php">VIPS-TC Pitampura</a> and <a href="maims-admission.php">MAIMS Rohini</a> are highly ranked for placements and intake. Fairfield Bijwasan and <a href="ideal-admission.php">Ideal Karkardooma</a> are strong alternatives for mid-rank CLAT scorers. Call 9899991342 for college-fit consultation.']
];
$faqs = array_merge($faqs ?? [], [
  ['question' => 'What are IPU law college fees?', 'answer' => 'At USLLS (the university school), BA LLB / BBA LLB (5-year) tuition is Rs. 1,45,200 - 2,12,587 per year, about Rs. 8.9 lakh in total, and the 3-year LLB is Rs. 1,45,200 in year 1, rising to Rs. 1,75,692 in year 3 (PG Brochure 2026-27, Section 14.1(F)). Affiliated law colleges charge Rs. 92,000 to Rs. 1,17,200 a year for BA LLB and BBA LLB in the 2025-26 fee order. See the <a href="/ipu-fees-structure.php#ballb-fees">IPU fee structure</a>.']
]);
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => 'IPU Management Quota Admission', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Direct admission to B.Tech, BBA, Law & MBA at IPU colleges'],
    ['title' => ('All IPU Colleges List ' . ADM_YEAR), 'url' => '/ipu-colleges-list.php', 'desc' => 'Complete list of 60+ IPU affiliated colleges in Delhi'],
    ['title' => 'IPU Helpline – Call 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission guidance from our expert team. Mon-Sat 9AM-7PM'],
    ['title' => 'IPU BA-LLB Cutoff', 'url' => '/ipu-ba-llb-cutoff.php', 'desc' => 'Round-wise CLAT rank cutoffs for BA-LLB and BBA-LLB at IPU law schools'],
];
include 'include/components/related-pages.php';
?>

<!-- Course Schema (Integrated Law at GGSIPU) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Integrated 5-Year Law (BA-LLB / BBA-LLB Hons.) at Guru Gobind Singh Indraprastha University",
  "description": "5-year integrated law programmes (Programme Code 121) offered at USL&LS (on-campus) and 12+ affiliated colleges with 2,750 seats notified before round 1 of 2026-27. USL&LS also offers 3-year LLB (Code 238) and four 1-year LLM specialisations (Code 112). Admission priority for Code 121: 1. CLAT UG 2026 / 2. CUET#.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "BA-LLB (Hons.) / BBA-LLB (Hons.)",
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "Onsite",
    "courseWorkload": "P5Y",
    "location": {"@type": "Place", "name": "Delhi NCR"}
  },
  "offers": {
    "@type": "Offer",
    "category": "Tuition",
    "priceCurrency": "INR",
    "priceSpecification": {"@type": "PriceSpecification", "price": "145200", "priceCurrency": "INR", "description": "USL&LS tuition per annum 2026-27 (affiliated colleges Rs. 92,000-1,17,200, 2025-26 order)"}
  }
}
</script>

<?php include_once("include/base-footer.php") ?>

<!-- ===== HowTo Schema — Phase B Day 4 ===== -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "HowTo",
  "name": "How to apply for IPU law admission 2026",
  "description": "Step-by-step process for IPU BA-LLB, BBA-LLB, LL.B. and LL.M. admission via GGSIPU counselling <?= ADM_YEAR ?>.",
  "totalTime": "P60D",
  "estimatedCost": {"@type":"MonetaryAmount","currency":"INR","value":"1500"},
  "step": [
    {"@type":"HowToStep","position":1,"name":"Appear for CLAT <?= ADM_YEAR ?> or relevant entrance","text":"For BA-LLB/BBA-LLB (5-year integrated), appear for CLAT <?= ADM_YEAR ?>. For 3-year LL.B., complete graduation. For LL.M., appear for CLAT PG."},
    {"@type":"HowToStep","position":2,"name":"Get entrance result","text":"Wait for CLAT result or IPU CET-Law result. Your rank determines GGSIPU counselling allotment."},
    {"@type":"HowToStep","position":3,"name":"Register for GGSIPU counselling","text":"Visit ipu.admissions.nic.in once counselling registration opens. Create candidate login with CLAT/graduation details."},
    {"@type":"HowToStep","position":4,"name":"Enrol for counselling","text":"Enrol for GGSIPU online counselling on the admission portal. The 2026-27 brochure charges no participation fee for the online rounds."},
    {"@type":"HowToStep","position":5,"name":"Fill college and programme choices","text":"Add preferred law colleges and programmes in priority order. Lock choices before deadline."},
    {"@type":"HowToStep","position":6,"name":"Accept Round 1 allotment","text":"Round 1 allotment published 5-7 days after registration closes. Accept the seat and report to the allotted college with documents and tuition fee within the reporting window."}
  ]
}
</script>
<!-- ===== /HowTo Schema ===== -->

</body>
</html>