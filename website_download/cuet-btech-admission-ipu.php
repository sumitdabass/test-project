<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU B.Tech Admission Through CUET (UG) — Eligibility, Subjects, Colleges</title>

<meta name="description" content="GGSIPU B.Tech via CUET (UG) — PCM domain papers, vacant-seat counselling after JEE Main, management quota qualifier, college list. Free guidance: 9899991342.">

<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/cuet-btech-admission-ipu.php" />

</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'IPU B.Tech Admission Through CUET (UG): Eligibility, Subjects &amp; College List';
$hero_show_form = false;
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['CUET Admission', 'cuet-admission-ipu.php'], ['B.Tech via CUET', '']];
$hero_show_enquire = true;
$last_updated = '2026-06-24';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/IP-University-b-tech-admission.jpg', 'IPU B.Tech Admission Through CUET (UG)', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>B.Tech admission at GGSIPU (Programme Code 131) is granted on the merit of <strong>JEE Main Paper-I</strong> (the University does not conduct its own engineering CET). Per Important Instruction #37 of the 2026-27 brochure, vacant B.Tech seats remaining after JEE Main counselling are then filled on the merit of <strong>CUET (UG)</strong>. CUET-qualified candidates also become eligible for the 10% management quota seats reserved at every unaided affiliated IPU engineering college (Important Instruction #21 + Chapter 12). Eligibility: Class 12 with PCM, minimum 55% aggregate (50% for SC/ST/defence/PwD), pass in each subject including English. CUET subject papers required: Physics (322), Mathematics/Applied Mathematics (319), and either Chemistry (306) or Computer Science/Informatics Practices (308). USS tuition Rs. 1,69,400 per annum 2026-27; affiliated colleges Rs. 1,23,600 to Rs. 1,53,500 per annum in the 2025-26 fee order. Top colleges accepting B.Tech via CUET include MAIT, MSIT, BPIT, GTBIT, BVP, ADGITM and Echelon Faridabad. Free admission counselling: 9899991342.</p>
</section>

<h2>How CUET Works for IPU B.Tech: <?= ADM_YEAR ?> Admission</h2>

<p>
Per the GGSIPU UG Admission Brochure 2026-27 (Section 1.1, "At a Glance"), B.Tech admission at IP University is structured as a <strong>two-tier merit list</strong>:
</p>

<ol>
<li><strong>First preference:</strong> National Level Test &mdash; <strong>JEE Main Paper-I</strong>. The University does not conduct a separate engineering CET; it directly uses JEE Main NTA merit.</li>
<li><strong>Second pathway:</strong> <strong>CUET (UG) #</strong> &mdash; used to fill vacant seats remaining after JEE Main counselling rounds (Important Instruction #37).</li>
</ol><p>This order is from the 2026-27 brochure. The 2027-28 brochure is not out yet.</p>

<p>
This means a B.Tech aspirant who only has a CUET score (and not JEE Main) is still eligible for IPU admission &mdash; through the CUET vacant-seat round and through the management quota route at affiliated colleges.
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility for B.Tech via CUET (Programme Code 131)</h2>

<p>Per Chapter 2 (Eligibility Criteria &amp; Admission Criteria) of the brochure:</p>

<ul>
<li>Pass in <strong>Class 12 (10+2)</strong> of CBSE or equivalent with a minimum aggregate of <strong>55% in Physics, Chemistry &amp; Mathematics</strong> (PCM), provided the candidate has passed in each subject separately.</li>
<li>The candidate must additionally have passed <strong>English</strong> as a subject of study (core / elective / functional) in the qualifying examination.</li>
<li>Marks are <strong>not rounded off</strong> &mdash; 54.99% will not be treated as 55% (Important Instruction #28).</li>
<li>For SC, ST, defence and PwD candidates, the minimum is 50%. The brochure does not give this relaxation to OBC candidates.</li>
<li><strong>Blind (including colour blind), deaf or dumb candidates are not eligible</strong> for B.Tech (per Chapter 2 footnote).</li>
</ul>

<p>
For B.Tech Biotechnology (Code 130) the same 55% applies but in PCB / PC-Biotech as an alternative; CUET is also the secondary path (Section 1.1 row 16).
</p>

<hr>

<h2>CUET (UG) Subject Papers Required for IPU B.Tech</h2>

<p>Per Chapter 2, Programme Code 131 (Domain Specific Subjects column), candidates appearing in CUET (UG) for IPU B.Tech should attempt:</p>

<ul>
<li><strong>Section II &mdash; Physics (Code 322)</strong></li>
<li><strong>Section II &mdash; Chemistry (Code 306)</strong> <em>or</em> <strong>Computer Science / Informatics Practices (Code 308)</strong> (for CSE/IT/AI/DS major disciplines)</li>
<li><strong>Section II &mdash; Mathematics / Applied Mathematics (Code 319)</strong></li>
</ul>

<p>
Section IA English (Code 101) is recommended as the language paper since English is a compulsory eligibility subject.
</p>

<p style="font-size:13px;color:#666"><em>Per Section 1.2 of the brochure: <em>"during the Academic Session 2026-27, the methodology for conduct of CUET may be as per the notification to be issued by the University in due course of time"</em>. Final paper-mapping will be confirmed by GGSIPU on ipu.ac.in before counselling.</em></p>

<hr>

<h2>B.Tech Specialisations Available Under CUET Counselling</h2>

<p>
Per Chapter 13 (Programme-wise Seat Intake) of the brochure, IPU offers <strong>33 distinct B.Tech specialisations</strong> across USS and affiliated colleges. These are accessible via JEE Main first and via CUET in the vacant-seat round:
</p>

<ul>
<li>Computer Science &amp; Engineering (CSE), CSE &mdash; Cyber Security, CSE-AI, CSE-DS, CSE-AIML, CSE Applied Mathematics</li>
<li>Information Technology (IT), Information Technology &amp; Engineering</li>
<li>Electronics &amp; Communication (ECE), ECE-Advance Communication Technology, Electronics Engineering &mdash; VLSI Design</li>
<li>Electrical &amp; Electronics Engineering (EEE), Electrical Engineering, Instrumentation &amp; Control</li>
<li>Mechanical Engineering, Civil Engineering, Industrial Chemistry, Energy Engineering</li>
<li>Artificial Intelligence &amp; Machine Learning, Artificial Intelligence &amp; Data Science, Industrial Internet of Things (IIoT)</li>
<li>B.Tech / M.Tech Dual Degree (USS) &mdash; Chemical Engg, IT, CSE, ECE, AIML, AI&amp;DS, IIoT, Automation &amp; Robotics</li>
</ul>

<hr>

<h2>Top IPU B.Tech Colleges That Accept CUET (Vacant Seat Round)</h2>

<ul>
<li><a href="mait-admission.php"><strong>MAIT Rohini</strong></a> &mdash; ~900 seats across 14 specialisations</li>
<li><a href="msit-admission.php"><strong>MSIT Janakpuri</strong></a> &mdash; CSE / IT / ECE / AI&amp;ML</li>
<li><a href="BPIT.php"><strong>BPIT Rohini</strong></a> &mdash; CSE / IT / ECE / EEE</li>
<li><a href="BVP.php"><strong>BVP Paschim Vihar</strong></a> &mdash; CSE / IT / ECE / ME</li>
<li><a href="adgitm-admission.php"><strong>ADGITM Shastri Park</strong></a></li>
<li><a href="gtbit-admission.php"><strong>GTBIT Rajouri Garden</strong></a></li>
<li><a href="gtb4cec-admission.php"><strong>GTB 4th Centenary Engineering College</strong></a></li>
<li><a href="hmr-admission.php"><strong>HMR IT&amp;M</strong></a></li>
<li><a href="bharati-vidyapeeth-engineering-college-delhi-admission-courses-placement.php"><strong>Bharati Vidyapeeth College of Engineering</strong></a></li>
<li><a href="dist-admission.php"><strong>DIST</strong></a>, Echelon Faridabad (~1,000 seats), JEMTEC Greater Noida</li>
<li><a href="vips-admission.php"><strong>VIPS-TC Pitampura</strong></a> &mdash; B.Tech CSE/IT/AI</li>
</ul>

<p>
 Compare colleges &amp; cutoffs: <a href="b-tech-colleges-under-IP-university.php"><strong>IPU B.Tech College Comparison &amp; Cutoffs</strong></a>
</p>

<p style="font-size:13px;color:#666"><em>Note: Vacant-seat availability via CUET varies by college and year. Most CUET seats appear at Tier-2 / Tier-3 colleges since top USS &amp; MAIT-tier seats fill in the JEE Main rounds.</em></p>

<hr>

<h2>Management Quota Through CUET — B.Tech</h2>

<p>
Per Chapter 12 (Management Quota Admissions) of the brochure, every unaided affiliated B.Tech college reserves <strong>10% of its total seats</strong> as Management Quota seats. A valid CUET (UG) score is one of the three accepted qualifiers:
</p>

<ul>
<li><strong>Eligibility (Important Instruction #21 + Chapter 12 Note 2):</strong> The candidate must have qualified <em>JEE Main / GGSIPU CET / <strong>CUET</strong></em>, plus meet the Class 12 PCM 55% rule.</li>
<li><strong>Application:</strong> Each college runs its own management-quota counselling. Apply directly to the college during the 18-day window advertised in 2 newspapers (1 Hindi + 1 English).</li>
<li><strong>Registration fee cap:</strong> Rs. 2,500 (Admission Regulatory Committee).</li>
<li><strong>Timing:</strong> Last date is 9 calendar days after the regular reporting date of the last GGSIPU online round.</li>
<li><strong>Admission is provisional</strong> until ratified by GGSIPU as the designated agency.</li>
</ul>

<p>
 Detailed guide: <a href="btech-management-quota-ipu.php"><strong>B.Tech Management Quota Admission</strong></a>
</p>

<hr>

<h2>Fee Structure 2026-27 (CUET-Admitted B.Tech Students)</h2>

<p>The fee structure does not change based on entrance route &mdash; CUET-admitted and JEE-Main-admitted students pay the same. Per Chapter 14 (Part E):</p>

<ul>
<li><strong>USS (USIC&amp;T / USAR / USCT):</strong> Tuition Rs. 1,69,400 + university charges Rs. 20,000 + exam Rs. 3,000 + innovation Rs. 500 + infrastructure Rs. 10,000 + alumni one-time Rs. 2,000 = <strong>Rs. 2,04,900 (Year 1 total)</strong></li>
<li><strong>Affiliated colleges (MAIT/MSIT/BPIT/GTBIT/BVP etc.):</strong> tuition <strong>Rs. 1,23,600 to Rs. 1,53,500 a year</strong> in the government fee order of 14.07.2025, depending on the college. BPIT and BVCOE announced Rs. 1,65,770 for 2026-27, and ADGIPS a first-year fee of Rs. 1,60,100. University charges of about Rs. 24,500 a year are extra</li>
<li><strong>Management quota seats</strong> at the same colleges typically charge the same regulated tuition fee (the 6th SFRC capped fee applies to all seats including management quota). Watch out for over-quotation by college agents.</li>
</ul>

<hr>

<h2>Step-by-Step: Get B.Tech Admission via CUET</h2>

<ol>
<li><strong>Register for CUET (UG) <?= ADM_YEAR ?></strong> at cuet.nta.nic.in. Choose Section II Physics (322), Mathematics (319) and Chemistry (306) or Computer Science (308). Add Section IA English (101).</li>
<li>Appear in CUET (UG) <?= ADM_YEAR ?> on the scheduled date. NTA declares the result on its website.</li>
<li><strong>Wait for GGSIPU notification</strong> on ipu.ac.in announcing the CUET-based counselling round. This typically opens after JEE Main vacancies are reported.</li>
<li><strong>Register on ipu.admissions.nic.in</strong> using your CUET roll number, fill choices and lock preferences.</li>
<li>If allotted, pay the Part Academic Fee, complete online document verification, and report to the allotted college.</li>
<li><strong>Parallel track &mdash; Management Quota:</strong> Apply directly to the colleges of your choice during their advertised management-quota window. Submit Class 12 marksheet + CUET scorecard + ID + photo.</li>
</ol>

<hr>

<h2>Need Free CUET-to-IPU B.Tech Admission Help?</h2>

<p>
We help you check your eligibility, compare the B.Tech colleges and branches under IPU, and understand the CUET vacant-seat and management-quota steps. The first call is free.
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
  ['question' => 'Can I get B.Tech admission at IPU only with a CUET score (without JEE Main)?', 'answer' => 'Yes, through two routes. <strong>(1) Vacant-seat round</strong>: per Important Instruction #37, GGSIPU runs JEE Main counselling first; whatever B.Tech seats remain unfilled are then offered on CUET merit through additional rounds. <strong>(2) Management Quota</strong>: per Important Instruction #21 + Chapter 12, every unaided affiliated B.Tech college (MAIT/MSIT/BPIT/GTBIT/BVP/ADGITM/Echelon etc.) reserves 10% seats as management quota where a valid CUET score is one of the accepted qualifiers. The candidate must still meet the Class 12 PCM 55% eligibility.'],
  ['question' => 'Which CUET (UG) subject papers should I attempt for IPU B.Tech?', 'answer' => 'Per Chapter 2, Programme Code 131 of the 2026-27 brochure, attempt: <strong>Section II — Physics (Code 322)</strong>, <strong>Section II — Mathematics / Applied Mathematics (Code 319)</strong>, and <strong>Section II — Chemistry (Code 306)</strong> or <strong>Computer Science / Informatics Practices (Code 308)</strong> for CSE/IT/AI majors. Add <strong>Section IA — English (Code 101)</strong> as the language paper. Final paper-mapping is notified by GGSIPU before counselling per Section 1.2 of the brochure.'],
  ['question' => ('Will GGSIPU conduct its own engineering CET for ' . ADM_YEAR . '?'), 'answer' => 'The 2026-27 brochure says no, and the 2027-28 one is not out yet. Per Chapter 2, Programme Code 131: <em>"All applicants are required to appear in Joint Entrance Exam (JEE) Main Paper 1 Conducted by National Testing Agency (NTA). The University shall not conduct its own CET for admissions, but shall be utilizing the merit of JEE Main Paper 1 for its admissions."</em> CUET (UG) is the secondary admission pathway used only to fill seats remaining vacant after JEE Main counselling.'],
  ['question' => ('What is the eligibility for B.Tech admission at IPU ' . ADM_YEAR . '?'), 'answer' => 'Pass in Class 12 of CBSE or equivalent with a minimum aggregate of <strong>55% in Physics, Chemistry &amp; Mathematics</strong> (PCM), provided the candidate has passed in each subject separately. The candidate must additionally have passed English as a subject (core/elective/functional). SC, ST, defence and PwD candidates get a 5% relaxation to 50%. Marks are not rounded off (Instruction #28). Blind, deaf or dumb candidates are not eligible for B.Tech per the Chapter 2 footnote. These are the 2026-27 brochure rules; the 2027-28 brochure is not out yet.'],
  ['question' => 'Which IPU colleges are most likely to have CUET vacant seats for B.Tech?', 'answer' => 'Vacant-seat availability changes year to year, but Tier-2 and Tier-3 affiliated colleges historically have more seats remaining after the JEE Main rounds. Watch for openings at <a href="bharati-vidyapeeth-engineering-college-delhi-admission-courses-placement.php">BVP Paschim Vihar</a>, <a href="dist-admission.php">DIST</a>, Echelon Faridabad, JEMTEC Greater Noida, GTBIT specialisations beyond CSE, and HMR IT&amp;M. Top USS (USICT/USAR) and MAIT-tier seats usually fill in JEE Main rounds, so plan with realistic college-rank targets.'],
  ['question' => 'Is the B.Tech fee different for CUET-admitted students?', 'answer' => 'No. The fee is identical regardless of admission route. Per Chapter 14, USS B.Tech fee 2026-27 is Rs. 2,04,900 in Year 1 (tuition Rs. 1,69,400 + Rs. 35,500 university/exam/infra/alumni charges). At affiliated colleges, tuition is Rs. 1,23,600 to Rs. 1,53,500 a year in the 2025-26 government fee order, depending on the college. BPIT and BVCOE announced Rs. 1,65,770 for 2026-27, and ADGIPS a first-year fee of Rs. 1,60,100. Management quota seats at the same colleges follow the same regulated fee — be cautious of any agent quoting higher.']
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Full B.Tech admission guide — JEE Main route, fees, top colleges'],
    ['title' => 'GGSIPU Counselling Process', 'url' => '/GGSIPU-counselling-for-B-Tech-admission.php', 'desc' => 'Step-by-step online counselling walkthrough'],
    ['title' => 'B.Tech Management Quota Admission', 'url' => '/btech-management-quota-ipu.php', 'desc' => 'Direct admission via 10% management quota at IPU colleges'],
    ['title' => 'IPU B.Tech College Comparison', 'url' => '/b-tech-colleges-under-IP-university.php', 'desc' => 'MAIT vs MSIT vs BPIT vs GTBIT — placements, fees, cutoffs'],
    ['title' => 'CUET Admission Hub', 'url' => '/cuet-admission-ipu.php', 'desc' => 'Complete CUET-to-IPU guide for all 4 major courses'],
    ['title' => 'IPU Helpline 9899991342', 'url' => '/ipu-helpline-contact-number.php', 'desc' => 'Free admission guidance — Mon–Sat 9 AM–7 PM'],
];
include 'include/components/related-pages.php';
?>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Bachelor of Technology (B.Tech) at GGSIPU — Admission Through CUET (UG)",
  "description": "4-year B.Tech programme at Guru Gobind Singh Indraprastha University admitting through JEE Main Paper-I (primary) and CUET (UG) for vacant-seat filling and management quota qualification, per the 2026-27 admission brochure.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Technology (B.Tech)",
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
    "priceSpecification": {"@type": "PriceSpecification", "price": "169400", "priceCurrency": "INR", "description": "USS tuition per annum 2026-27"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>

<!-- Article Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Article",
"headline":"IPU B.Tech Admission Through CUET (UG) — Eligibility, Subjects &amp; College List",
"publisher":{"@type":"Organization","name":"ipu.co.in"},
"mainEntityOfPage":{"@type":"WebPage","@id":"https://ipu.co.in/cuet-btech-admission-ipu.php"}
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
{"@type":"ListItem","position":3,"name":"B.Tech via CUET","item":"https://ipu.co.in/cuet-btech-admission-ipu.php"}
]
}
</script>

</body>
</html>
