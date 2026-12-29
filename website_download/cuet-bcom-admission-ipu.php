<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU B.Com (Hons) Admission Through CUET (UG) — Eligibility, Subjects, Colleges</title>

<meta name="description" content="GGSIPU B.Com Hons via CUET (UG) — Accountancy + General Aptitude papers, vacant-seat counselling after IPU CET, management quota route. Free guidance: 9899991342.">

<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/cuet-bcom-admission-ipu.php" />

</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'IPU B.Com (Hons) Admission Through CUET (UG): Eligibility, Subjects &amp; College List';
$hero_show_form = false;
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['CUET Admission', 'cuet-admission-ipu.php'], ['B.Com via CUET', '']];
$hero_show_enquire = true;
$last_updated = '2026-06-24';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/Bcom.jpg', 'IPU B.Com (Hons) Admission Through CUET (UG)', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>B.Com (Honours) admission at GGSIPU (Programme Code 146) is a 4-year programme granted on the merit of <strong>IPU CET</strong>. Per Important Instruction #37 of the 2026-27 brochure, vacant B.Com seats remaining after the IPU CET counselling are filled on the merit of <strong>CUET (UG)</strong>. CUET-qualified candidates also become eligible for the 10% management quota seats at every unaided affiliated B.Com college (Important Instruction #21 + Chapter 12). Eligibility: Class 12 with 50% aggregate (one language + four electives), pass in five subjects. CUET subject papers: at least one of Section IA English (Code 101), Section II Accountancy/Book Keeping (Code 301), Section III General Aptitude Test (Code 501). USMS B.Com Hons tuition Rs. 1,21,000 per annum 2026-27; affiliated colleges per the 6th SFRC. Top colleges accepting B.Com via CUET include VIPS-TC, BCIPS, MAIMS, JIMS Vasant Kunj, FairField. Free admission counselling: 9899991342.</p>
</section>

<h2>How CUET Works for IPU B.Com (Hons): <?= ADM_YEAR ?> Admission</h2>

<p>
Per Section 1.1 ("At a Glance") of the GGSIPU UG Admission Brochure 2026-27, B.Com Honours admission at IP University (Programme Code <strong>146</strong>) is structured as a <strong>two-tier merit list</strong>:
</p>

<ol>
<li><strong>First preference:</strong> <strong>GGSIPU CET</strong> conducted by the University.</li>
<li><strong>Second pathway:</strong> <strong>CUET (UG) #</strong> &mdash; used to fill vacant seats remaining after IPU CET counselling rounds (Important Instruction #37).</li>
</ol><p>This order is from the 2026-27 brochure. The 2027-28 brochure is not out yet.</p>

<p>
A B.Com aspirant who only has a CUET score (and not IPU CET) is still admissible &mdash; through the CUET vacant-seat round and through the management quota route at IPU's affiliated B.Com colleges.
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility for B.Com (Hons) via CUET (Programme Code 146)</h2>

<p>Per Chapter 2 of the brochure:</p>

<ul>
<li><strong>50% in aggregate in 10+2 / Senior School Certificate Examination of CBSE</strong> as minimum marks for admission to B.Com, with pass in <strong>five subjects (one language and four elective subjects)</strong>; or an examination recognized as equivalent to that.</li>
<li>Other accepted qualifications (per Chapter 2):
<ul>
<li>Pre-University Examination (Two years after ten years of schooling) of an Indian school / college.</li>
<li>Intermediate Examination of an Indian University / Board (Pass in five written subjects).</li>
<li>Indian School Certificate Examination (12 years) conducted by the Council for the Indian School Certificate Examination, New Delhi (Pass in five written subjects).</li>
<li>Examination of a foreign University / Board recognized as equivalent to 10+2 CBSE / Indian University.</li>
</ul></li>
<li>SC, ST, defence and PwD candidates get a 5% relaxation. The brochure does not give it to OBC candidates.</li>
<li>Marks are <strong>not rounded off</strong> &mdash; 49.99% will not become 50% (Important Instruction #28).</li>
</ul>

<hr>

<h2>CUET (UG) Subject Papers Required for IPU B.Com (Hons)</h2>

<p>Per Chapter 2, Programme Code 146 (Domain Specific Subjects column), candidates appearing in CUET (UG) for IPU B.Com Honours should attempt <strong>at least one</strong> of the following:</p>

<ul>
<li><strong>Section IA &mdash; English (Code 101)</strong></li>
<li><strong>Section II &mdash; Accountancy / Book Keeping (Code 301)</strong></li>
<li><strong>Section III &mdash; General Aptitude Test (Code 501)</strong></li>
</ul>

<p>
The strongest combination is all three (English + Accountancy + General Aptitude). Commerce-stream students should definitely attempt Accountancy. Non-Commerce stream students who cleared 5 subjects in Class 12 (one language + 4 electives) can rely on English + General Aptitude Test.
</p>

<p style="font-size:13px;color:#666"><em>Per Section 1.2 of the brochure: <em>"during the Academic Session 2026-27, the methodology for conduct of CUET may be as per the notification to be issued by the University in due course of time"</em>. Final paper-mapping will be confirmed by GGSIPU on ipu.ac.in before counselling.</em></p>

<hr>

<h2>IPU CET Subject Pattern (For Reference)</h2>

<p>
The IPU CET paper for B.Com Honours covered these parts in 2026 (Chapter 2):
</p>

<ul>
<li>General English &mdash; 25%</li>
<li>Logical Reasoning &mdash; 25%</li>
<li>Data Interpretation &mdash; 35%</li>
<li>General Awareness &mdash; 15%</li>
</ul>

<p>
The CUET (UG) papers above (Accountancy, English, General Aptitude) cover overlapping ground &mdash; preparing for IPU CET strengthens your CUET attempt and vice versa.
</p>

<hr>

<h2>Top IPU B.Com (Hons) Colleges That Accept CUET (Vacant Seat Round)</h2>

<ul>
<li><a href="vips-admission.php"><strong>VIPS-TC Pitampura</strong></a> &mdash; B.Com Hons</li>
<li>USMS (University School of Management Studies) Dwarka &mdash; B.Com Hons (USS is excluded from MQ)</li>
<li><a href="bcips-admission.php"><strong>BCIPS</strong></a> &mdash; B.Com Hons</li>
<li>MAIMS Rohini &mdash; B.Com Hons</li>
<li>JIMS Rohini, JIMS Vasant Kunj, JIMS Greater Noida &mdash; B.Com Hons</li>
<li><a href="dspsr-admission.php"><strong>DSPSR Dwarka</strong></a></li>
<li><a href="cpj-admission.php"><strong>CPJ College Narela</strong></a></li>
<li><a href="dme-admission.php"><strong>DME Noida</strong></a></li>
<li><a href="fairfield-admission.php"><strong>Fairfield Institute</strong></a></li>
<li><a href="ideal-admission.php"><strong>Ideal Institute</strong></a></li>
<li><a href="bvicam-admission.php"><strong>BVICAM</strong></a> (where offered)</li>
<li>Lingaya's Lalita Devi Institute, <a href="don-bosco-admission.php">Don Bosco Institute</a>, <a href="dist-admission.php">DIST</a>, <a href="dtc-admission.php">DTC</a></li>
</ul>

<p>
 Compare colleges &amp; placements: <a href="bcom-admission-ipu.php"><strong>IPU B.Com Admission Guide</strong></a>
</p>

<hr>

<h2>Management Quota Through CUET — B.Com (Hons)</h2>

<p>
Per Chapter 12 of the brochure, every unaided affiliated B.Com college reserves <strong>10% of its total seats</strong> as Management Quota. A valid CUET (UG) score is one of the three accepted qualifiers:
</p>

<ul>
<li><strong>Eligibility:</strong> Class 12 with 50% aggregate (pass in 5 subjects) <em>plus</em> a valid <strong>IPU CET / JEE Main / CUET</strong> score (Instruction #21 + Chapter 12 Note 2).</li>
<li><strong>Application:</strong> Apply directly to the college during the 18-day window advertised in 2 newspapers (Hindi + English).</li>
<li><strong>Registration fee cap:</strong> Rs. 2,500 per the Admission Regulatory Committee.</li>
<li><strong>Last date:</strong> 9 calendar days after the regular reporting date of the last GGSIPU counselling round.</li>
<li><strong>Aggregate calculation:</strong> "For most of the UG Programme calculating aggregate marks obtained in the qualifying examination aggregate marks of <strong>best 5 subjects</strong> should be taken which includes English and the mandatory subjects" (Chapter 12).</li>
</ul>

<hr>

<h2>Fee Structure 2026-27 (CUET-Admitted B.Com Students)</h2>

<ul>
<li><strong>USMS (USS) B.Com Hons:</strong> Tuition Rs. 1,21,000 per annum 2026-27 + university charges + exam fee &asymp; Rs. 1,55,000-1,60,000 Year 1 total (USS excluded from management quota).</li>
<li><strong>Affiliated B.Com colleges:</strong> Tuition typically Rs. 1,15,000-1,40,000 per year per the 6th SFRC Delhi Gazette Notification dated 14.07.2025, plus university charges, exam fee, alumni and welfare contributions.</li>
<li><strong>Management quota seats</strong> follow the same regulated tuition. Capitation fee in any form is illegal under the Delhi Professional Colleges Act, 2007.</li>
</ul>

<hr>

<h2>Step-by-Step: Get B.Com Admission via CUET</h2>

<ol>
<li><strong>Register for CUET (UG) <?= ADM_YEAR ?></strong> at cuet.nta.nic.in. Choose Section IA English (101), Section II Accountancy / Book Keeping (301), Section III General Aptitude Test (501).</li>
<li>Appear in CUET (UG) <?= ADM_YEAR ?> on the scheduled date.</li>
<li><strong>Wait for GGSIPU notification</strong> announcing the CUET-based counselling round &mdash; this typically opens after IPU CET vacancies are reported.</li>
<li><strong>Register on ipu.admissions.nic.in</strong> using your CUET roll number, fill college choices in order of preference, lock preferences.</li>
<li>If allotted, pay the Part Academic Fee, complete online document verification, report to the allotted college.</li>
<li><strong>Parallel track &mdash; Management Quota:</strong> Apply directly during each college's advertised 18-day management-quota window with Class 12 marksheet, CUET scorecard, ID and photo.</li>
</ol>

<hr>

<h2>Need Free CUET-to-IPU B.Com Admission Help?</h2>

<p>
We help you check your eligibility, compare the B.Com (Hons) colleges under IPU, and understand the CUET vacant-seat and management-quota steps. The first call is free.
</p>

<p>
<strong>Call our team for free 1-on-1 guidance:</strong><br>
<b><?php include("include/phone.php"); ?></b><br>
<em>Mon&ndash;Sat, 9 AM &ndash; 7 PM</em>
</p>
  </div>

</div>

<!-- FAQ Section (sourced from GGSIPU UG Admission Brochure 2026-27) -->
<?php
$faqs = [
  ['question' => 'Can I get B.Com (Hons) admission at IPU only with a CUET score?', 'answer' => 'Yes, through two routes. <strong>(1) Vacant-seat round</strong>: per Important Instruction #37, GGSIPU runs IPU CET counselling first; whatever B.Com seats remain unfilled are then offered on CUET merit. <strong>(2) Management Quota</strong>: per Important Instruction #21 + Chapter 12, every unaided affiliated B.Com college reserves 10% seats as management quota where a valid CUET score is one of the accepted qualifiers. The candidate must still meet the Class 12 50% aggregate eligibility (pass in 5 subjects).'],
  ['question' => 'Which CUET (UG) subject papers should I attempt for IPU B.Com Hons?', 'answer' => 'Per Chapter 2, Programme Code 146 of the 2026-27 brochure, attempt <strong>at least one</strong> of: <strong>Section IA — English (Code 101)</strong>, <strong>Section II — Accountancy / Book Keeping (Code 301)</strong>, <strong>Section III — General Aptitude Test (Code 501)</strong>. Commerce-stream students should attempt Accountancy. The strongest combination is all three.'],
  ['question' => ('What is the eligibility for B.Com (Hons) admission at IPU ' . ADM_YEAR . '?'), 'answer' => 'Per Chapter 2: <strong>50% in aggregate in 10+2 / Senior School Certificate Exam of CBSE</strong> as minimum marks, with pass in <strong>five subjects (one language and four elective subjects)</strong>, or equivalent. Other accepted qualifications include Pre-University Exam (Indian school/college), Intermediate Exam of Indian University/Board, ISC, or recognized foreign equivalent. Reserved categories get 5% relaxation. Marks are not rounded off. These are the 2026-27 brochure rules; the 2027-28 brochure is not out yet.'],
  ['question' => 'Is B.Com Honours at IPU a 3-year or 4-year programme?', 'answer' => 'Per Chapter 2 of the 2026-27 brochure, B.Com (H) at GGSIPU is a <strong>4-year programme</strong> (Programme Code 146) under the new NEP 2020 four-year UG framework. Students earn an Honours degree at the end of Year 4, with multiple-exit options (Certificate after Year 1, Diploma after Year 2, Degree after Year 3) per UGC norms.'],
  ['question' => 'Which IPU B.Com colleges are most likely to have CUET vacant seats?', 'answer' => 'Tier-2 colleges historically have more B.Com Hons seats remaining after IPU CET rounds. Watch for <a href="cpj-admission.php">CPJ College Narela</a>, <a href="dist-admission.php">DIST</a>, <a href="fairfield-admission.php">Fairfield Institute</a>, <a href="ideal-admission.php">Ideal Institute</a>, <a href="dme-admission.php">DME Noida</a>, <a href="don-bosco-admission.php">Don Bosco</a> and B.Com Hons sections at JIMS Greater Noida / Rohini. <a href="vips-admission.php">VIPS-TC</a>, MAIMS and USMS top sections usually fill in IPU CET rounds.'],
  ['question' => 'Is the B.Com Hons fee different for CUET-admitted students?', 'answer' => 'No — the fee is identical regardless of admission route. Per Chapter 14, USMS B.Com Hons tuition 2026-27 is Rs. 1,21,000 per annum (USS is not open to management quota). Affiliated B.Com colleges typically charge Rs. 1,15,000-1,40,000 per year tuition per the 6th SFRC notification dated 14.07.2025, plus university and welfare charges. Management quota seats follow the same regulated fee — capitation fee is illegal.']
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => 'IPU B.Com Admission Guide', 'url' => '/bcom-admission-ipu.php', 'desc' => 'Full B.Com Hons admission guide — IPU CET route, fees, top colleges'],
    ['title' => 'IPU B.Com Cutoff', 'url' => '/ipu-bcom-cutoff-2025.php', 'desc' => 'Recent IPU CET cutoff trends for B.Com Hons'],
    ['title' => 'CUET Admission Hub', 'url' => '/cuet-admission-ipu.php', 'desc' => 'Complete CUET-to-IPU guide for all 4 major courses'],
    ['title' => 'IPU Management Quota Admission', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Direct admission via 10% management quota'],
    ['title' => 'IPU Helpline 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission guidance — Mon–Sat 9 AM–7 PM'],
    ['title' => 'All IPU Colleges List', 'url' => '/ipu-colleges-list.php', 'desc' => '60+ IPU affiliated colleges in Delhi NCR'],
];
include 'include/components/related-pages.php';
?>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Bachelor of Commerce (Honours) at GGSIPU — Admission Through CUET (UG)",
  "description": "4-year B.Com (Honours) programme at Guru Gobind Singh Indraprastha University admitting through GGSIPU CET (primary) and CUET (UG) for vacant-seat filling and management quota qualification, per the 2026-27 admission brochure.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Commerce (Honours)",
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "Onsite",
    "courseWorkload": "P4Y",
    "location": {"@type": "Place", "name": "Delhi NCR"}
  },
  "offers": {
    "@type": "Offer",
    "category": "Tuition",
    "priceCurrency": "INR",
    "priceSpecification": {"@type": "PriceSpecification", "price": "121000", "priceCurrency": "INR", "description": "USMS B.Com Hons tuition per annum 2026-27"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>

<!-- Article Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Article",
"headline":"IPU B.Com (Hons) Admission Through CUET (UG) — Eligibility, Subjects &amp; College List",
"publisher":{"@type":"Organization","name":"ipu.co.in"},
"mainEntityOfPage":{"@type":"WebPage","@id":"https://ipu.co.in/cuet-bcom-admission-ipu.php"}
}
</script>

<!-- Breadcrumb Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"BreadcrumbList",
"itemListElement":[
{"@type":"ListItem","position":1,"name":"Home","item":"https://ipu.co.in/"},
{"@type":"ListItem","position":2,"name":"CUET Admission","item":"https://ipu.co.in/cuet-admission-ipu.php"},
{"@type":"ListItem","position":3,"name":"B.Com via CUET","item":"https://ipu.co.in/cuet-bcom-admission-ipu.php"}
]
}
</script>

</body>
</html>
