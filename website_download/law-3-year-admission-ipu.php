<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU Law (3-Year) Admission <?= ADM_YEAR ?> | LLB Code 238, Fees, IPU CET</title>

<meta name="description" content="IPU 3-year LLB admission <?= ADM_YEAR ?> (Programme Code 238) via IPU CET: graduation with 50%, USLLS tuition Rs. 1,45,200 (2026-27), colleges. Call 9899991342.">

<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/law-3-year-admission-ipu.php" />

</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ('IPU Law (3-Year) Admission ' . ADM_YEAR . ' — Programme Code 238 Guide');
$hero_show_form = false;
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['Admissions', 'ipu-admission-guide.php'], ['Law (3-Year) Admission', '']];
$hero_show_enquire = true;
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/IPU-Law-Admission-2025.jpg', 'IPU Law (3-Year) Admission - Programme Code 238 - graduate-entry LLB at GGSIPU', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note(''); ?>
<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>The Law (3-Year) Programme at GGSIPU (<strong>Programme Code 238</strong>) is a 3-year LLB course for candidates who have already completed graduation. Per the GGSIPU UG Admission Brochure 2026-27 (Chapter 2, Sr. No. 35, page 63), admission is conducted exclusively through the <strong>GGSIPU Common Entrance Test (CET)</strong> — CUET is NOT accepted for this programme, and there is no National Level Test pathway. Eligibility: graduation in any discipline with <strong>50% marks</strong> from a recognized University, with reserved-category relaxation per the brochure. CET pattern: Language &amp; Comprehension 25% + General Knowledge &amp; Current Affairs 25% + Basic Understanding of Law and Legal Reasoning 50%. USLLS USS tuition for 2026-27 is <strong>Rs. 1,45,200 per annum</strong> (Year 1 total Rs. 1,80,700 incl. university charges and one-time alumni/security per Chapter 14). Affiliated colleges follow the 6th SFRC notification F.No. DHE.18(1)/6th SFRC/2023/3205-15 dated 14th July 2025. BCI bar applies: Open School candidates without basic qualification are not eligible (BCI Letter BCI:D:1823/2010 dated 31.11.2010). Helpline 9899991342 for free admission guidance.</p>
</section>

<h2>How Admission Works for Law (3-Year) at IPU: <?= ADM_YEAR ?> Admission</h2>

<p>
Per Section 1.1 ("At a Glance — Details of Graduation Programmes offered and applicable Entrance Test") of the GGSIPU UG Admission Brochure 2026-27, the Law (3-Year) Programme — listed at Sr. No. 35, <strong>Programme Code 238</strong> — has a <strong>single admission pathway</strong>:
</p>

<ul>
<li><strong>GGSIPU CET</strong> — the Common Entrance Test conducted by Guru Gobind Singh Indraprastha University. This is the <strong>only</strong> route. Per Chapter 2 of the brochure: <em>"Admissions in this programme will be held on the basis of Common Merit Rank (CML) obtained in the Common Entrance Test (CET) to be conducted by the University."</em></li>
</ul>

<p style="font-size:13px;background:#fff8e6;padding:12px 16px;border-left:4px solid #f59e0b;border-radius:4px;color:#7c5410">
<strong>Important:</strong> CUET is <strong>NOT</strong> accepted for Programme Code 238. The "Domain Specific Subjects under CUET 2026" column in Chapter 2 is blank for this programme. There is also no National Level Test pathway. Candidates who have only a CUET or CLAT score (and not the GGSIPU CET) are not admissible to the 3-year LLB at IPU.
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility for Law (3-Year) Admission at IPU (Programme Code 238)</h2>

<p>Per Chapter 2 of the brochure (page 63):</p>

<ul>
<li>The candidate <strong>must have passed graduation in any discipline</strong> with <strong>50% marks</strong> from a recognized University or Institutions recognized by University / UGC / Governments.</li>
<li>Reserved categories (SC/ST/defence/PwD): relaxation in percentage of marks as per the provisions of the Undergraduate Admission Brochure 2026-27.</li>
<li>Course Duration: <strong>3 Years</strong>.</li>
<li>Marks are <strong>not rounded off</strong> for the eligibility threshold.</li>
</ul>

<p style="font-size:13px;background:#fee2e2;padding:12px 16px;border-left:4px solid #dc2626;border-radius:4px;color:#7f1d1d">
<strong>BCI Bar (Critical):</strong> Per Chapter 2 of the brochure quoting BCI Letter <strong>BCI:D:1823/2010 (LE) dated 31.11.2010</strong>: <em>"The applicants who have obtained 10+2 or graduation/post graduation through Open Universities system directly without having any basic qualification for prosecuting such students are not eligible for admission in the law courses."</em> If your graduation was through an Open University without a regular pre-qualification (regular Class 12), you cannot be admitted to Law (3-Year) at IPU — CET score notwithstanding.
</p>

<hr>

<h2>GGSIPU CET 2026 Test Pattern for Programme Code 238</h2>

<p>Per the "Subjects of Entrance Test (CET)" column in Chapter 2 of the brochure for Programme Code 238, the GGSIPU CET 2026 paper for the 3-year LLB has three sections:</p>

<ul>
<li><strong>Language &amp; Comprehension &mdash; 25%</strong></li>
<li><strong>General Knowledge &amp; Current Affairs &mdash; 25%</strong></li>
<li><strong>Basic Understanding of Law and Legal Reasoning &mdash; 50%</strong></li>
</ul>

<p>
The Law &amp; Legal Reasoning section carries the highest weight. The paper is set both in English and Hindi (except sections that are inherently English-medium). The Common Merit Rank (CML) drawn from this CET is the sole basis of admission.
</p>

<hr>

<h2>Top Colleges Offering Law (3-Year) Under IPU</h2>

<p>Four colleges had the 3-year LLB in 2026-27, with 210 seats in all. One is the university's own law school and three are affiliated colleges.</p>

<div style="overflow-x:auto">
<table style="width:100%;border-collapse:collapse;margin:16px 0">
<thead><tr style="background:#0d1b6e;color:#fff"><th style="padding:10px 14px;text-align:left">College</th><th style="padding:10px 14px;text-align:left">Seats 2026-27</th><th style="padding:10px 14px;text-align:left">Management quota seats</th></tr></thead>
<tbody>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px"><strong>USLLS</strong>, University School of Law &amp; Legal Studies, Dwarka</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">None</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px"><a href="gibs-admission.php"><strong>GIBS</strong></a>, Rohini</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">6</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px"><a href="cpj-admission.php"><strong>CPJ College</strong></a>, Narela</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">6</td></tr>
<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px"><a href="vips-admission.php"><strong>VIPS-TC</strong></a>, Pitampura</td><td style="padding:10px 14px">30</td><td style="padding:10px 14px">3</td></tr>
</tbody>
</table>
</div>

<p style="font-size:13px;color:#666">Source: <a href="https://www.ipu.ac.in/Pubinfo2026/nt140720260252.pdf" target="_blank" rel="noopener">GGSIPU sanctioned intake and management-quota seats 2026-27</a>, LLB notice of 25.06.2026. The 2027-28 seats are not out yet, so check the new notice before you fill choices.</p>

<p>
 Comparison of all law colleges: <a href="top-law-colleges-ipu.php"><strong>Top Law Colleges Under IP University</strong></a>
</p>

<hr>

<h2>Management Quota Through CET — Law (3-Year)</h2>

<p>
Per Chapter 12 of the brochure, every unaided affiliated Law college reserves <strong>10% of its total seats</strong> as Management Quota. For Programme Code 238 candidates, a valid <strong>GGSIPU CET</strong> score is the qualifier:
</p>

<ul>
<li><strong>Eligibility:</strong> Graduation in any discipline with 50% aggregate <em>plus</em> a valid GGSIPU CET (Programme Code 238) score (Important Instruction #21 + Chapter 12).</li>
<li><strong>BCI bar still applies</strong> &mdash; Open School candidates without basic qualification cannot apply, even via management quota.</li>
<li><strong>Application:</strong> Apply directly to the affiliated college during the 18-day window advertised in 2 newspapers (Hindi + English).</li>
<li><strong>Registration fee cap:</strong> Rs. 2,500 per the Admission Regulatory Committee.</li>
<li><strong>Last date:</strong> 9 calendar days after the regular reporting date of the last GGSIPU counselling round.</li>
<li><strong>USLLS (USS) is NOT open to management quota</strong> &mdash; only affiliated colleges.</li>
</ul>

<hr>

<h2>Fee Structure 2026-27 — Law (3-Year)</h2>

<p>Per <strong>Chapter 14, Section 14.1 (F)</strong> of the GGSIPU PG Admission Brochure 2026-27 (which carries the USS fee table for the Three Years LLB programme):</p>

<ul>
<li><strong>USLLS (USS) — Three Years LLB:</strong>
    <ul>
        <li>Tuition Fee: <strong>Rs. 1,45,200 per annum</strong> (A.Y. 2026-27). A.Y. 2027-28: Rs. 1,59,720; A.Y. 2028-29: Rs. 1,75,692.</li>
        <li>University Charges: Rs. 20,000 per annum.</li>
        <li>Examination Fee: Rs. 3,000 per annum. Innovation &amp; Incubation Fee: Rs. 500 per annum. Development &amp; Infrastructural Charges: Rs. 10,000 per annum.</li>
        <li>One-time payments: Alumni Contribution Fund Rs. 2,000.</li>
        <li><strong>Total Year 1: Rs. 1,80,700</strong>. Year 2: Rs. 1,93,220. Year 3: Rs. 2,09,192.</li>
    </ul>
</li>
<li><strong>Affiliated Law colleges in Delhi:</strong> Tuition fee per <strong>F.No. DHE.18(1)/6th SFRC/2023/3205-15 dated 14th July 2025</strong> (6th SFRC notification, Appendix 13(i) of the brochure). Plus University Charges Rs. 20,000/year, Security Deposit Rs. 10,000 (one-time refundable), Alumni Fund Rs. 2,000 one-time, Examination Fee Rs. 3,000/year, Innovation &amp; Incubation Fee Rs. 500/year, Student Welfare Activity Fee Rs. 1,000/year (non-refundable).</li>
<li><strong>Capitation fee in any form is illegal</strong> under the Delhi Professional Colleges Act, 2007 (Section 6).</li>
</ul>

<hr>

<h2>Step-by-Step: Get Law (3-Year) Admission at IPU</h2>

<ol>
<li><strong>Confirm graduation eligibility</strong> &mdash; minimum 50% in any discipline from a recognized University. If your Class 12 or graduation was through Open Schooling without a regular pre-qualification, the BCI bar applies.</li>
<li><strong>Register for GGSIPU CET <?= ADM_YEAR ?></strong> at <a href="https://ipu.admissions.nic.in" target="_blank" rel="noopener">ipu.admissions.nic.in</a> &mdash; select Programme Code <strong>238</strong> (LLB Three Years Programme).</li>
<li>Appear in the GGSIPU CET <?= ADM_YEAR ?> on the scheduled date. Test pattern: Language &amp; Comprehension 25% + GK &amp; Current Affairs 25% + Law &amp; Legal Reasoning 50%.</li>
<li>Wait for the result and the GGSIPU Common Merit Rank (CML).</li>
<li><strong>Register for centralized online counselling</strong> on ipu.admissions.nic.in, fill college choices in order of preference, lock preferences.</li>
<li>If allotted, pay the Part Academic Fee, complete online document verification, report to the allotted college.</li>
<li><strong>Parallel track &mdash; Management Quota:</strong> Apply directly during each affiliated college's advertised 18-day management-quota window with graduation marksheet, CET scorecard, ID and photo. Note: USLLS is NOT in management quota.</li>
</ol>

<hr>

<h2>Need Free Law (3-Year) IPU Admission Help?</h2>

<p>
We help graduates check their eligibility, compare the four colleges that offer the 3-year LLB, and understand the counselling and management-quota steps. The first call is free.
</p>

<p>
<strong>Call our team for free 1-on-1 guidance:</strong><br>
<b><?php include("include/phone.php"); ?></b><br>
<em>Mon&ndash;Sat, 9 AM &ndash; 7 PM</em>
</p>
  </div>

</div>

<!-- FAQ Section (sourced from GGSIPU UG Admission Brochure 2026-27 + PG Brochure Ch 14) -->
<?php
$faqs = [
  ['question' => 'What is Programme Code 238 at GGSIPU?', 'answer' => 'Programme Code <strong>238</strong> is the <strong>LLB (Three Years) Programme</strong> at GGSIPU — a 3-year Bachelor of Laws degree for candidates who have already completed graduation. Per the GGSIPU UG Admission Brochure 2026-27 (Chapter 2, Sr. No. 35), admission is exclusively through the GGSIPU CET. CUET is NOT accepted for this programme.'],
  ['question' => 'Who is eligible for Law (3-Year) admission at IPU?', 'answer' => 'Per Chapter 2 of the brochure: <em>"The candidate must have passed graduation in any discipline with 50% marks from a recognized University or Institutions recognized by University/UGC/Governments."</em> Reserved categories (SC/ST/defence/PwD) get relaxation per the brochure. Marks are not rounded off. Open School candidates without a basic qualification are barred per BCI Letter BCI:D:1823/2010 dated 31.11.2010.'],
  ['question' => 'Which entrance test is required for Programme Code 238?', 'answer' => 'Only the <strong>GGSIPU CET</strong> conducted by Guru Gobind Singh Indraprastha University. The CET paper has three sections: Language &amp; Comprehension 25%, General Knowledge &amp; Current Affairs 25%, Basic Understanding of Law and Legal Reasoning 50%. Admission is on the basis of Common Merit Rank (CML) drawn from this CET.'],
  ['question' => 'Is CUET accepted for the 3-year LLB at IPU?', 'answer' => '<strong>No.</strong> Per Section 1.1 and Chapter 2 of the GGSIPU UG Admission Brochure 2026-27, the "Domain Specific Subjects under CUET 2026" column is blank for Programme Code 238. CUET, CLAT and other national-level law tests do NOT apply to the 3-year LLB at IPU. The only pathway is the GGSIPU CET.'],
  ['question' => 'What is the fee structure for IPU Law (3-Year) 2026-27?', 'answer' => 'Per Chapter 14 (Section 14.1 (F)) of the GGSIPU PG Admission Brochure 2026-27: USLLS USS tuition for 3-year LLB is <strong>Rs. 1,45,200 per annum</strong> for A.Y. 2026-27 (Total Year 1: Rs. 1,80,700 including university charges, exam fee, alumni and infrastructure components). Year 2 total: Rs. 1,93,220. Year 3 total: Rs. 2,09,192. Affiliated colleges charge as per the 6th SFRC notification F.No. DHE.18(1)/6th SFRC/2023/3205-15 dated 14th July 2025, plus university and welfare charges.'],
  ['question' => 'Which colleges offer the 3-year LLB under IPU?', 'answer' => 'Four colleges, with 210 seats in 2026-27: USLLS on the Dwarka campus (60), GIBS Rohini (60), CPJ Narela (60) and VIPS-TC Pitampura (30). MAIMS, DME, Fairfield and Ideal offer five-year law courses, not the 3-year LLB. The 2027-28 seats will come in a new GGSIPU notice.'],
  ['question' => 'How is the 3-year LLB different from the 5-year Integrated BA-LLB / BBA-LLB?', 'answer' => '<strong>Code 238 (3-year LLB)</strong> is a graduate-entry programme: requires bachelor degree + 50%, admission only via GGSIPU CET, duration 3 years. <strong>Code 121 (5-year Integrated BA-LLB / BBA-LLB)</strong> is a Class-12-entry programme: requires 10+2 with 50% (best of 4 incl. English), admission via CLAT (primary) + CUET (vacant-seat), duration 5 years. Both lead to BCI-recognised LLB enrolment subject to BCI rules.']
];
$faqs = array_merge($faqs ?? [], [
  ['question' => 'What are IPU 3-year LLB fees?', 'answer' => 'At USLLS (the university school), 3-year LLB tuition is Rs. 1,45,200 in year 1, Rs. 1,59,720 in year 2 and Rs. 1,75,692 in year 3, about Rs. 4.81 lakh in all (PG Brochure 2026-27, Section 14.1(F)). With university charges the yearly totals are Rs. 1,80,700, Rs. 1,93,220 and Rs. 2,09,192, about Rs. 5.83 lakh. Affiliated colleges have their own SFRC-regulated fees. See the <a href="/ipu-fees-structure.php#llb-fees">IPU fee structure</a>.']
]);
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => ('IPU Law Admission ' . ADM_YEAR . ' (Integrated)'), 'url' => '/IPU-Law-Admission.php', 'desc' => '5-year BA-LLB / BBA-LLB admission guide via CLAT'],
    ['title' => 'CUET Law Admission (Code 121)', 'url' => '/cuet-law-admission-ipu.php', 'desc' => 'CUET vacant-seat round for 5-year Integrated Law'],
    ['title' => 'BBA-LLB Comprehensive Guide', 'url' => '/comprehensive-guide-to-bballb-admission-in-ip-university.php', 'desc' => 'BBA-LLB programme details, top colleges, fees'],
    ['title' => 'Top Law Colleges IPU', 'url' => '/top-law-colleges-ipu.php', 'desc' => 'Comparison of all IPU-affiliated Law colleges'],
    ['title' => 'BA-LLB Management Quota', 'url' => '/ballb-management-quota-ipu.php', 'desc' => '10% management quota path (Integrated Law)'],
    ['title' => 'IPU Helpline 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission guidance — Mon–Sat 9 AM–7 PM'],
];
include 'include/components/related-pages.php';
?>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Law (3-Year) at GGSIPU — Programme Code 238",
  "description": "3-year Bachelor of Laws (LLB) programme at Guru Gobind Singh Indraprastha University for graduate-entry candidates. Programme Code 238. Admission exclusively through GGSIPU CET per the 2026-27 admission brochure. CUET is not accepted for this programme.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "courseCode": "238",
  "educationalCredentialAwarded": "LLB (Bachelor of Laws, 3-Year)",
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "Onsite",
    "courseWorkload": "P3Y",
    "location": {"@type": "Place", "name": "Delhi NCR"}
  },
  "offers": {
    "@type": "Offer",
    "category": "Tuition",
    "priceCurrency": "INR",
    "priceSpecification": {"@type": "PriceSpecification", "price": "145200", "priceCurrency": "INR", "description": "USLLS Three Years LLB tuition per annum 2026-27 (Programme Code 238)"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>

<!-- Article Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Article",
"headline":"IPU Law (3-Year) Admission <?= ADM_YEAR ?> | LLB Code 238, Fees, IPU CET",
"datePublished":"2026-05-06",
"dateModified":"2026-12-27",
"publisher":{"@type":"Organization","name":"ipu.co.in"},
"mainEntityOfPage":{"@type":"WebPage","@id":"https://ipu.co.in/law-3-year-admission-ipu.php"}
}
</script>

<!-- Breadcrumb Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"BreadcrumbList",
"itemListElement":[
{"@type":"ListItem","position":1,"name":"Home","item":"https://ipu.co.in/"},
{"@type":"ListItem","position":2,"name":"Admissions","item":"https://ipu.co.in/ipu-admission-guide.php"},
{"@type":"ListItem","position":3,"name":"Law (3-Year) Admission","item":"https://ipu.co.in/law-3-year-admission-ipu.php"}
]
}
</script>

</body>
</html>
