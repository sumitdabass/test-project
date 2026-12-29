<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU BCA Admission Through CUET (UG) — Eligibility, Subjects, Colleges</title>

<meta name="description" content="GGSIPU BCA via CUET — Maths + Computer Science/Informatics Practices papers, vacant-seat counselling after IPU CET, management quota route. Free guidance: 9899991342.">

<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/cuet-bca-admission-ipu.php" />

</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'IPU BCA Admission Through CUET (UG): Eligibility, Subjects &amp; College List';
$hero_show_form = false;
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['CUET Admission', 'cuet-admission-ipu.php'], ['BCA via CUET', '']];
$hero_show_enquire = true;
$last_updated = '2026-06-24';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/bca.jpg', 'BCA admission through CUET at GGSIPU — subject papers and eligible colleges', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>BCA admission at GGSIPU (Programme Code 114) is granted on the merit of <strong>IPU CET</strong>. Per Important Instruction #37 of the 2026-27 brochure, vacant BCA seats remaining after IPU CET counselling are filled on the merit of <strong>CUET (UG)</strong>. CUET-qualified candidates also become eligible for the 10% management quota seats at every unaided affiliated BCA college (Important Instruction #21 + Chapter 12). Eligibility: Class 12 with 50% aggregate (best 4 subjects including English), pass in English. CUET subject papers required: Section IA English (Code 101), Section II Mathematics / Applied Mathematics (Code 319), Section II Computer Science / Informatics Practices (Code 308), Section III General Aptitude Test (Code 501). Top colleges: BVICAM, USICT (no management quota), JIMS, Fairfield, CPJ. Free admission counselling: 9899991342.</p>
</section>

<h2>How CUET Works for IPU BCA: <?= ADM_YEAR ?> Admission</h2>

<p>
Per Section 1.1 ("At a Glance") of the GGSIPU UG Admission Brochure 2026-27, BCA admission at IP University (Programme Code <strong>114</strong>) is structured as a <strong>two-tier merit list</strong>:
</p>

<ol>
<li><strong>First preference:</strong> <strong>GGSIPU CET</strong> conducted by the University.</li>
<li><strong>Second pathway:</strong> <strong>CUET (UG) #</strong> &mdash; used to fill vacant seats remaining after IPU CET counselling rounds (Important Instruction #37).</li>
</ol><p>This order is from the 2026-27 brochure. The 2027-28 brochure is not out yet.</p>

<p>
A BCA aspirant who only has a CUET score (and not IPU CET) is still admissible &mdash; through the CUET vacant-seat round and through the management quota route at IPU's affiliated BCA colleges.
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility for BCA via CUET (Programme Code 114)</h2>

<p>Per Chapter 2 of the brochure:</p>

<ul>
<li>Pass in <strong>Class 12 (10+2)</strong> of CBSE or equivalent with a minimum <strong>50% marks in aggregate</strong>* (best 4 subjects including English).</li>
<li>The candidate must also have passed <strong>English (core / elective / functional)</strong> as a subject in the qualifying examination.</li>
<li>Marks are <strong>not rounded off</strong> &mdash; 49.99% will not become 50% (Important Instruction #28).</li>
<li>SC, ST, defence and PwD candidates get a 5% relaxation. The brochure does not give it to OBC candidates.</li>
</ul>

<p style="font-size:13px;color:#666"><em>* "Aggregate of 50% marks in the 12th class for the purpose of eligibility will be taken as the aggregate of the best four subjects (unless otherwise specified) including English and compulsory subject(s), if any" — Chapter 2, "For Graduation Programmes" footnote.</em></p>

<hr>

<h2>CUET (UG) Subject Papers Required for IPU BCA</h2>

<p>Per Chapter 2, Programme Code 114 (Domain Specific Subjects column), candidates appearing in CUET (UG) for IPU BCA should attempt <strong>at least one</strong> of the following:</p>

<ul>
<li><strong>Section IA &mdash; English (Code 101)</strong> &mdash; recommended language paper since English is a compulsory eligibility subject.</li>
<li><strong>Section II &mdash; Mathematics / Applied Mathematics (Code 319)</strong></li>
<li><strong>Section II &mdash; Computer Science / Informatics Practices (Code 308)</strong></li>
<li><strong>Section III &mdash; General Aptitude Test (Code 501)</strong></li>
</ul>

<p>
The strongest CUET combination for IPU BCA is all four papers: English + Mathematics + Computer Science/Informatics Practices + General Aptitude Test. Candidates from a non-Mathematics Class 12 background can attempt Computer Science/Informatics Practices (308) + English (101) + General Aptitude (501).
</p>

<p style="font-size:13px;color:#666"><em>Per Section 1.2 of the brochure: <em>"during the Academic Session 2026-27, the methodology for conduct of CUET may be as per the notification to be issued by the University in due course of time"</em>. Final paper-mapping will be confirmed by GGSIPU on ipu.ac.in before counselling.</em></p>

<hr>

<h2>BCA Programme at IPU</h2>

<p>Programme Code 114 covers <strong>Bachelor of Computer Applications (BCA)</strong>, a 4-year undergraduate programme under NEP 2020:</p>

<ul>
<li>BCA (General) &mdash; 4-year programme with exit options at Year 2 / Year 3 per NEP</li>
<li>Covers: Programming (C/C++/Java/Python), DBMS, Web Development, Data Structures, Computer Networks, Software Engineering</li>
<li>Gateway to MCA at IPU and other universities</li>
</ul>

<hr>

<h2>Top IPU BCA Colleges That Accept CUET (Vacant Seat Round)</h2>

<ul>
<li><a href="bvicam-admission.php"><strong>BVICAM (Bharati Vidyapeeth's Institute of Computer Applications &amp; Management)</strong></a> &mdash; BCA</li>
<li><strong>USICT (University School of Information, Communication &amp; Technology)</strong> &mdash; Dwarka (USS; no management quota)</li>
<li>JIMS Rohini &mdash; BCA</li>
<li>JIMS Kalkaji &mdash; BCA</li>
<li><a href="fairfield-admission.php"><strong>Fairfield Institute</strong></a> &mdash; BCA</li>
<li><a href="cpj-admission.php"><strong>CPJ College Narela</strong></a> &mdash; BCA</li>
<li><a href="ideal-admission.php"><strong>Ideal Institute</strong></a> &mdash; BCA</li>
<li><a href="don-bosco-admission.php">Don Bosco Institute</a> &mdash; BCA</li>
</ul>

<p>
 Full list: <a href="ipu-colleges-list.php"><strong>All IPU Affiliated Colleges</strong></a>
</p>

<hr>

<h2>Management Quota Through CUET — BCA</h2>

<p>
Per Chapter 12 of the brochure, every unaided affiliated BCA college reserves <strong>10% of its total seats</strong> as Management Quota. A valid CUET (UG) score is one of the three accepted qualifiers:
</p>

<ul>
<li><strong>Eligibility:</strong> Class 12 with 50% aggregate (best 4 including English) <em>plus</em> a valid <strong>IPU CET / CUET</strong> score (Instruction #21 + Chapter 12 Note 2).</li>
<li><strong>Aggregate calculation for BCA:</strong> Per Chapter 12 — <em>"for programmes like BBA, BHMCT, BCA &amp; BA(JMC) for calculating aggregate marks obtained in the qualifying examination, aggregate marks of <strong>best 4 subjects</strong> should be taken which includes English."</em></li>
<li><strong>Application:</strong> Apply directly to the college during the 18-day window advertised in 2 newspapers (Hindi + English).</li>
<li><strong>Registration fee cap:</strong> Rs. 2,500 per the Admission Regulatory Committee.</li>
<li><strong>Last date:</strong> 9 calendar days after the regular reporting date of the last GGSIPU counselling round.</li>
</ul>

<p>
 Detailed guide: <a href="IP-University-management-quota-admission-eligibility-criteria.php"><strong>IPU Management Quota Admission</strong></a>
</p>

<hr>

<h2>Fee Structure 2026-27 (CUET-Admitted BCA Students)</h2>

<ul>
<li><strong>USICT (USS) BCA:</strong> USS fee structure 2026-27 as per Chapter 14 of the brochure; check ipu.ac.in for the current fee notification (USS is not open to management quota).</li>
<li><strong>Affiliated BCA colleges:</strong> Tuition typically Rs. 1,15,000-1,40,000 per year per the 6th SFRC Delhi Gazette Notification dated 14.07.2025, plus university charges, exam fee, alumni and welfare contributions.</li>
<li><strong>Management quota seats</strong> follow the same regulated tuition. Capitation fee is illegal under the Delhi Professional Colleges Act, 2007.</li>
</ul>

<hr>

<h2>Step-by-Step: Get BCA Admission via CUET</h2>

<ol>
<li><strong>Register for CUET (UG) <?= ADM_YEAR ?></strong> at cuet.nta.nic.in. Choose Section IA English (101), Section II Mathematics/Applied Mathematics (319), Section II Computer Science/Informatics Practices (308), Section III General Aptitude Test (501).</li>
<li>Appear in CUET (UG) <?= ADM_YEAR ?> on the scheduled date.</li>
<li><strong>Wait for GGSIPU notification</strong> announcing the CUET-based counselling round. This typically opens after IPU CET vacancies are reported.</li>
<li><strong>Register on ipu.admissions.nic.in</strong> using your CUET roll number, fill college choices in order of preference, lock preferences.</li>
<li>If allotted, pay the Part Academic Fee, complete online document verification, report to the allotted college.</li>
<li><strong>Parallel track &mdash; Management Quota:</strong> Apply directly during each college's advertised 18-day management-quota window with Class 12 marksheet, CUET scorecard, ID and photo.</li>
</ol>

<hr>

<h2>Need Free CUET-to-IPU BCA Admission Help?</h2>

<p>
We help you check your eligibility, compare the BCA colleges under IPU, and understand the CUET vacant-seat and management-quota steps. The first call is free.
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
  ['question' => 'Can I get BCA admission at IPU only with a CUET score?', 'answer' => 'Yes, through two routes. <strong>(1) Vacant-seat round</strong>: per Important Instruction #37, GGSIPU runs IPU CET counselling first; whatever BCA seats remain unfilled are then offered on CUET merit. <strong>(2) Management Quota</strong>: per Important Instruction #21 + Chapter 12, every unaided affiliated BCA college (BVICAM, JIMS, Fairfield, CPJ, Ideal etc.) reserves 10% seats as management quota where a valid CUET score is one of the accepted qualifiers. The candidate must still meet the Class 12 50% aggregate eligibility (best 4 including English).'],
  ['question' => 'Which CUET (UG) subject papers should I attempt for IPU BCA?', 'answer' => 'Per Chapter 2, Programme Code 114 of the 2026-27 brochure, attempt: <strong>Section IA — English (Code 101)</strong>, <strong>Section II — Mathematics / Applied Mathematics (Code 319)</strong>, <strong>Section II — Computer Science / Informatics Practices (Code 308)</strong>, <strong>Section III — General Aptitude Test (Code 501)</strong>. The strongest profile uses all four papers. Candidates without Maths in Class 12 can use CS/Informatics (308) + English (101) + General Aptitude (501).'],
  ['question' => ('What is the eligibility for BCA admission at IPU ' . ADM_YEAR . '?'), 'answer' => 'Pass in Class 12 of CBSE or equivalent with a minimum aggregate of <strong>50% marks</strong> (best 4 subjects including English). Must have passed English (core/elective/functional) as a subject. Reserved category candidates get a 5% relaxation per university policy. Marks are not rounded off (Instruction #28). These are the 2026-27 brochure rules; the 2027-28 brochure is not out yet.'],
  ['question' => 'Do I need Mathematics in Class 12 for BCA at IPU?', 'answer' => 'No, Mathematics is not a mandatory Class 12 subject for BCA eligibility at IPU. The eligibility requires Class 12 pass with 50% aggregate (best 4 including English) — stream is not restricted. However, attempting both Mathematics (Code 319) and Computer Science/Informatics Practices (Code 308) in CUET (UG) strengthens your CUET profile for IPU BCA admission.'],
  ['question' => 'Which IPU BCA colleges are most likely to have CUET vacant seats?', 'answer' => 'Vacant-seat availability changes year to year. USICT (USS) usually fills in IPU CET rounds. Tier-2 affiliated colleges historically have more seats remaining after CET rounds — watch BVICAM, Fairfield, CPJ College, Ideal Institute and Don Bosco. Apply to multiple colleges to maximise chances.'],
  ['question' => 'What is the Computer Science subject code in CUET for IPU BCA?', 'answer' => '<strong>Computer Science / Informatics Practices is Code 308</strong> under Section II of CUET (UG). Mathematics / Applied Mathematics is Code 319. Both are relevant domain papers for IPU BCA (Programme Code 114). Combining CS/Informatics (308) + Maths (319) + English (101) + General Aptitude (501) gives the strongest CUET profile for BCA vacant-seat and management quota admission at IPU.']
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => 'CUET Admission Hub', 'url' => '/cuet-admission-ipu.php', 'desc' => 'Complete CUET-to-IPU guide for all 8 programmes'],
    ['title' => 'IPU BBA Admission Through CUET', 'url' => '/cuet-bba-admission-ipu.php', 'desc' => 'BBA via CUET — Business Studies subject paper'],
    ['title' => 'IPU BJMC Admission Through CUET', 'url' => '/cuet-bjmc-admission-ipu.php', 'desc' => 'BA(JMC)/BJMC via CUET — Mass Media subject paper'],
    ['title' => 'IPU Management Quota Admission', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => '10% reserved seats at every unaided IPU college'],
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
  "name": "Bachelor of Computer Applications (BCA) at GGSIPU — Admission Through CUET (UG)",
  "description": "4-year BCA programme at Guru Gobind Singh Indraprastha University admitting through GGSIPU CET (primary) and CUET (UG) for vacant-seat filling and management quota qualification, per the 2026-27 admission brochure.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Computer Applications (BCA)",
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
    "priceSpecification": {"@type": "PriceSpecification", "price": "121000", "priceCurrency": "INR", "description": "Affiliated BCA college tuition per annum 2026-27 (approx., per 6th SFRC)"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>

<!-- Article Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Article",
"headline":"IPU BCA Admission Through CUET (UG) — Eligibility, Subjects & College List",
"publisher":{"@type":"Organization","name":"ipu.co.in"},
"mainEntityOfPage":{"@type":"WebPage","@id":"https://ipu.co.in/cuet-bca-admission-ipu.php"}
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
{"@type":"ListItem","position":3,"name":"BCA via CUET","item":"https://ipu.co.in/cuet-bca-admission-ipu.php"}
]
}
</script>

</body>
</html>
