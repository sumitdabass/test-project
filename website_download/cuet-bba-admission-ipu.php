<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU BBA Admission Through CUET (UG) — Eligibility, Subjects, Colleges</title>

<meta name="description" content="GGSIPU BBA via CUET (UG) — Business Studies + General Aptitude papers, vacant-seat counselling after IPU CET, management quota route. Free guidance: 9899991342.">

<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/cuet-bba-admission-ipu.php" />

</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'IPU BBA Admission Through CUET (UG): Eligibility, Subjects &amp; College List';
$hero_show_form = false;
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['CUET Admission', 'cuet-admission-ipu.php'], ['BBA via CUET', '']];
$hero_show_enquire = true;
$last_updated = '2026-06-24';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/BBA.jpg', 'IPU BBA Admission Through CUET (UG)', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>BBA admission at GGSIPU (Programme Code 125 — BBA &amp; Allied Programmes / 5-year BBA-MBA Integrated) is granted on the merit of <strong>IPU CET</strong>. Per Important Instruction #37 of the 2026-27 brochure, vacant BBA seats remaining after the IPU CET counselling are filled on the merit of <strong>CUET (UG)</strong>. CUET-qualified candidates also become eligible for the 10% management quota seats at every unaided affiliated BBA college (Important Instruction #21 + Chapter 12). Eligibility: Class 12 with 50% aggregate (best 4 subjects including English), pass in English. CUET subject papers required: at least one of Business Studies (Code 305) or General Aptitude Test (Code 501); Section IA English (Code 101) recommended. BBA tuition at USMS is Rs. 1,21,000 per year 2026-27; affiliated colleges per the 6th SFRC. Top colleges accepting BBA via CUET include VIPS-TC, MAIMS, JIMS Rohini, BVIMR, FairField, JIMS Vasant Kunj. Free admission counselling: 9899991342.</p>
</section>

<h2>How CUET Works for IPU BBA: <?= ADM_YEAR ?> Admission</h2>

<p>
Per Section 1.1 ("At a Glance") of the GGSIPU UG Admission Brochure 2026-27, BBA admission at IP University (Programme Code <strong>125</strong> &mdash; BBA &amp; Allied Programmes / 5-year BBA-MBA Integrated) is structured as a <strong>two-tier merit list</strong>:
</p>

<ol>
<li><strong>First preference:</strong> <strong>GGSIPU CET</strong> conducted by the University.</li>
<li><strong>Second pathway:</strong> <strong>CUET (UG) #</strong> &mdash; used to fill vacant seats remaining after IPU CET counselling rounds (Important Instruction #37).</li>
</ol><p>This order is from the 2026-27 brochure. The 2027-28 brochure is not out yet.</p>

<p>
A BBA aspirant who only has a CUET score (and not IPU CET) is still admissible &mdash; through the CUET vacant-seat round and through the management quota route at IPU's affiliated BBA colleges.
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility for BBA via CUET (Programme Code 125)</h2>

<p>Per Chapter 2 of the brochure:</p>

<ul>
<li>Pass in <strong>Class 12 (10+2)</strong> of CBSE or equivalent with a minimum <strong>50% marks in aggregate</strong>* (best 4 subjects including English).</li>
<li>The candidate must also have passed <strong>English (core / elective / functional)</strong> as a subject in the qualifying examination.</li>
<li>Marks are <strong>not rounded off</strong> &mdash; 49.99% will not become 50% (Important Instruction #28).</li>
<li>SC, ST, defence and PwD candidates get a 5% relaxation. The brochure does not give it to OBC candidates.</li>
</ul>

<p style="font-size:13px;color:#666"><em>* "Aggregate of 50% marks in the 12th class for the purpose of eligibility will be taken as the aggregate of the best four subjects (unless otherwise specified) including English and compulsory subject(s), if any" — Chapter 2, "For Graduation Programmes" footnote.</em></p>

<hr>

<h2>CUET (UG) Subject Papers Required for IPU BBA</h2>

<p>Per Chapter 2, Programme Code 125 (Domain Specific Subjects column), candidates appearing in CUET (UG) for IPU BBA should attempt <strong>at least one</strong> of the following:</p>

<ul>
<li><strong>Section IA &mdash; English (Code 101)</strong> &mdash; recommended language paper since English is a compulsory eligibility subject.</li>
<li><strong>Section II &mdash; Business Studies (Code 305)</strong></li>
<li><strong>Section III &mdash; General Aptitude Test (Code 501)</strong></li>
</ul>

<p>
Combining all three (English + Business Studies + General Aptitude) gives the strongest profile for the IPU CUET vacant-seat round and for management-quota applications. Candidates without Business Studies in Class 12 can rely on English + General Aptitude Test.
</p>

<p style="font-size:13px;color:#666"><em>Per Section 1.2 of the brochure: <em>"during the Academic Session 2026-27, the methodology for conduct of CUET may be as per the notification to be issued by the University in due course of time"</em>. Final paper-mapping will be confirmed by GGSIPU on ipu.ac.in before counselling.</em></p>

<hr>

<h2>BBA Specialisations Available at IPU</h2>

<p>Programme Code 125 covers <strong>BBA &amp; allied programmes</strong> &mdash; including the 5-year BBA-MBA integrated programme and BBA specialisations offered by various affiliated colleges:</p>

<ul>
<li>BBA (General)</li>
<li>BBA &mdash; Banking &amp; Insurance / Financial Investment Analysis (FIA)</li>
<li>BBA &mdash; Marketing &amp; Sales Management (MOM)</li>
<li>BBA &mdash; Tourism &amp; Travel Management (TTM) / B.Voc.</li>
<li>BBA &mdash; Computer Aided Management (CAM) / IT</li>
<li>5-year BBA-MBA Integrated (USMS Dwarka)</li>
<li>BMS (Bachelor of Management Studies, Code 142) &mdash; separate but parallel CUET track</li>
</ul>

<hr>

<h2>Top IPU BBA Colleges That Accept CUET (Vacant Seat Round)</h2>

<ul>
<li><a href="vips-admission.php"><strong>VIPS-TC Pitampura</strong></a> &mdash; BBA / BBA-FIA / BBA-MOM / BBA-Banking &amp; Insurance</li>
<li><a href="comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php">MAIMS Rohini</a> &mdash; BBA / BBA &amp; B.Com</li>
<li>JIMS Rohini &mdash; BBA general &amp; BBA specialisations</li>
<li>JIMS Kalkaji &mdash; BBA</li>
<li><a href="dspsr-admission.php"><strong>DSPSR Dwarka</strong></a> &mdash; BBA in Banking &amp; Insurance</li>
<li><a href="bcips-admission.php"><strong>BCIPS</strong></a> &mdash; BBA / BBA-FIA</li>
<li><a href="cpj-admission.php"><strong>CPJ College Narela</strong></a></li>
<li><a href="dme-admission.php"><strong>DME Noida</strong></a></li>
<li><a href="fairfield-admission.php"><strong>Fairfield Institute</strong></a></li>
<li><a href="ideal-admission.php"><strong>Ideal Institute</strong></a></li>
<li><a href="sirifort-admission.php">Sirifort Institute</a>, <a href="dist-admission.php">DIST</a>, <a href="dtc-admission.php">DTC</a>, <a href="don-bosco-admission.php">Don Bosco</a></li>
<li>USMS (University School of Management Studies) &mdash; 5-year BBA-MBA Integrated only (no management quota; USS is excluded from MQ)</li>
</ul>

<p>
 Compare colleges &amp; placements: <a href="comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php"><strong>Top 10 BBA Colleges Under IPU</strong></a>
</p>

<hr>

<h2>Management Quota Through CUET — BBA</h2>

<p>
Per Chapter 12 of the brochure, every unaided affiliated BBA college reserves <strong>10% of its total seats</strong> as Management Quota. A valid CUET (UG) score is one of the three accepted qualifiers:
</p>

<ul>
<li><strong>Eligibility:</strong> Class 12 with 50% aggregate (best 4 including English) <em>plus</em> a valid <strong>IPU CET / JEE Main / CUET</strong> score (Instruction #21 + Chapter 12 Note 2).</li>
<li><strong>Application:</strong> Apply directly to the college during the 18-day window advertised in 2 newspapers (Hindi + English).</li>
<li><strong>Registration fee cap:</strong> Rs. 2,500 per the Admission Regulatory Committee.</li>
<li><strong>Last date:</strong> 9 calendar days after the regular reporting date of the last GGSIPU counselling round.</li>
<li><strong>Aggregate calculation:</strong> "For programmes like BBA, BHMCT, BCA &amp; BA(JMC) for calculating aggregate marks obtained in the qualifying examination, aggregate marks of <strong>best 4 subjects</strong> should be taken which includes English" (Chapter 12).</li>
</ul>

<p>
 Detailed guide: <a href="bba-management-quota-ipu.php"><strong>BBA Management Quota Admission</strong></a>
</p>

<hr>

<h2>Fee Structure 2026-27 (CUET-Admitted BBA Students)</h2>

<ul>
<li><strong>USMS (USS) BBA-MBA Integrated:</strong> Tuition Rs. 1,21,000 per annum 2026-27 + university charges + exam fee &asymp; Rs. 1,55,000-1,60,000 Year 1 total (USS is not open to management quota).</li>
<li><strong>Affiliated BBA colleges:</strong> Tuition typically Rs. 1,15,000-1,40,000 per year per the 6th SFRC Delhi Gazette Notification dated 14.07.2025, plus university charges, exam fee, alumni and welfare contributions.</li>
<li><strong>Management quota seats</strong> follow the same regulated tuition. Be cautious of any agent quoting "lakhs in cash" — capitation fee is illegal under the Delhi Professional Colleges Act, 2007.</li>
</ul>

<hr>

<h2>Step-by-Step: Get BBA Admission via CUET</h2>

<ol>
<li><strong>Register for CUET (UG) <?= ADM_YEAR ?></strong> at cuet.nta.nic.in. Choose Section IA English (101), Section II Business Studies (305), Section III General Aptitude Test (501).</li>
<li>Appear in CUET (UG) <?= ADM_YEAR ?> on the scheduled date.</li>
<li><strong>Wait for GGSIPU notification</strong> announcing the CUET-based counselling round. This typically opens after IPU CET vacancies are reported.</li>
<li><strong>Register on ipu.admissions.nic.in</strong> using your CUET roll number, fill college choices in order of preference, lock preferences.</li>
<li>If allotted, pay the Part Academic Fee, complete online document verification, report to the allotted college.</li>
<li><strong>Parallel track &mdash; Management Quota:</strong> Apply directly during each college's advertised 18-day management-quota window with Class 12 marksheet, CUET scorecard, ID and photo.</li>
</ol>

<hr>

<h2>Need Free CUET-to-IPU BBA Admission Help?</h2>

<p>
We help you check your eligibility, compare the BBA colleges under IPU, and understand the CUET vacant-seat and management-quota steps. The first call is free.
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
  ['question' => 'Can I get BBA admission at IPU only with a CUET score?', 'answer' => 'Yes, through two routes. <strong>(1) Vacant-seat round</strong>: per Important Instruction #37, GGSIPU runs IPU CET counselling first; whatever BBA seats remain unfilled are then offered on CUET merit. <strong>(2) Management Quota</strong>: per Important Instruction #21 + Chapter 12, every unaided affiliated BBA college (VIPS-TC, MAIMS, JIMS, BCIPS, CPJ etc.) reserves 10% seats as management quota where a valid CUET score is one of the accepted qualifiers. The candidate must still meet the Class 12 50% aggregate eligibility (best 4 including English).'],
  ['question' => 'Which CUET (UG) subject papers should I attempt for IPU BBA?', 'answer' => 'Per Chapter 2, Programme Code 125 of the 2026-27 brochure, attempt <strong>at least one</strong> of: <strong>Section IA — English (Code 101)</strong>, <strong>Section II — Business Studies (Code 305)</strong>, <strong>Section III — General Aptitude Test (Code 501)</strong>. The strongest combination is all three. Candidates without Business Studies in Class 12 can use English + General Aptitude Test.'],
  ['question' => ('What is the eligibility for BBA admission at IPU ' . ADM_YEAR . '?'), 'answer' => 'Pass in Class 12 of CBSE or equivalent with a minimum aggregate of <strong>50% marks</strong> (best 4 subjects including English). Must have passed English (core/elective/functional) as a subject. Reserved category candidates get a 5% relaxation per university policy. Marks are not rounded off (Instruction #28). These are the 2026-27 brochure rules; the 2027-28 brochure is not out yet.'],
  ['question' => 'Which IPU BBA colleges are most likely to have CUET vacant seats?', 'answer' => 'Vacant-seat availability changes year to year. Tier-2 colleges historically have more BBA seats remaining after IPU CET rounds — watch for <a href="cpj-admission.php">CPJ College</a>, <a href="dist-admission.php">DIST</a>, <a href="fairfield-admission.php">Fairfield</a>, <a href="ideal-admission.php">Ideal Institute</a>, <a href="dme-admission.php">DME Noida</a>, JIMS Greater Noida and Tier-2 BBA-FIA / BBA-MOM specialisations at <a href="vips-admission.php">VIPS-TC</a>. Top colleges (USMS, MAIMS general BBA) usually fill in IPU CET rounds.'],
  ['question' => 'How is the BBA aggregate calculated for management quota under CUET?', 'answer' => 'Per Chapter 12 of the brochure: <em>"for programmes like BBA, BHMCT, BCA &amp; BA(JMC) for calculating aggregate marks obtained in the qualifying examination, aggregate marks of <strong>best 4 subjects</strong> should be taken which includes English."</em> So for BBA management quota, the merit list is built on best-4 Class 12 marks (including English). The candidate must additionally have a valid IPU CET / JEE Main / CUET score per Instruction #21 — but the rank ordering uses Class 12 marks, not the entrance score.'],
  ['question' => 'Is the BBA fee different for CUET-admitted students?', 'answer' => 'No — the fee is identical regardless of admission route. Per Chapter 14, USMS BBA-MBA Integrated tuition 2026-27 is Rs. 1,21,000 per annum (USS is not open to management quota). Affiliated BBA colleges typically charge Rs. 1,15,000-1,40,000 per year tuition per the 6th SFRC notification dated 14.07.2025, plus university and welfare charges. Management quota seats follow the same regulated fee — capitation fee is illegal under the Delhi Professional Colleges Act, 2007.']
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => 'Top 10 BBA Colleges Under IPU', 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'Compare placements, fees and specialisations'],
    ['title' => 'BBA Management Quota Admission', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'Direct admission via 10% management quota'],
    ['title' => 'Top BBA Colleges in IPU (Quick List)', 'url' => '/top-bba-colleges-ipu.php', 'desc' => 'Ranked list with cutoffs and placement data'],
    ['title' => 'CUET Admission Hub', 'url' => '/cuet-admission-ipu.php', 'desc' => 'Complete CUET-to-IPU guide for all 4 major courses'],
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
  "name": "Bachelor of Business Administration (BBA) at GGSIPU — Admission Through CUET (UG)",
  "description": "4-year BBA programme at Guru Gobind Singh Indraprastha University admitting through GGSIPU CET (primary) and CUET (UG) for vacant-seat filling and management quota qualification, per the 2026-27 admission brochure.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Business Administration (BBA)",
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
    "priceSpecification": {"@type": "PriceSpecification", "price": "121000", "priceCurrency": "INR", "description": "USMS BBA-MBA tuition per annum 2026-27"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>

<!-- Article Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Article",
"headline":"IPU BBA Admission Through CUET (UG) — Eligibility, Subjects &amp; College List",
"publisher":{"@type":"Organization","name":"ipu.co.in"},
"mainEntityOfPage":{"@type":"WebPage","@id":"https://ipu.co.in/cuet-bba-admission-ipu.php"}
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
{"@type":"ListItem","position":3,"name":"BBA via CUET","item":"https://ipu.co.in/cuet-bba-admission-ipu.php"}
]
}
</script>

</body>
</html>
