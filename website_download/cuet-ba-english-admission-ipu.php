<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU BA English Admission Through CUET (UG) — Eligibility, Subjects, Colleges</title>

<meta name="description" content="GGSIPU BA English (Hons) via CUET — English Language + General Aptitude papers only, vacant-seat counselling after IPU CET, management quota route. Free guidance: 9899991342.">

<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/cuet-ba-english-admission-ipu.php" />

</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'IPU BA English Admission Through CUET (UG): Eligibility, Subjects &amp; College List';
$hero_show_form = false;
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['CUET Admission', 'cuet-admission-ipu.php'], ['BA English via CUET', '']];
$hero_show_enquire = true;
$last_updated = '2026-06-24';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php webp_img('assets/images/BA-ENGLISH.jpg', 'BA English Hons admission through CUET at GGSIPU — subject papers and eligible colleges', 'main-img', false, ['fetchpriority'=>'high','decoding'=>'async']); ?>

<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>BA English (Hons) admission at GGSIPU (Programme Code 184) is granted on the merit of <strong>IPU CET</strong>. Per Important Instruction #37 of the 2026-27 brochure, vacant BA English seats remaining after IPU CET counselling are filled on the merit of <strong>CUET (UG)</strong>. CUET-qualified candidates also become eligible for the 10% management quota seats at every unaided affiliated BA English college (Important Instruction #21 + Chapter 12). Eligibility: Class 12 with 50% aggregate (best 4 subjects including English), pass in English. CUET subject papers: Section IA English Language (Code 101) + Section III General Aptitude Test (Code 501) — no domain-specific subject required. Free admission counselling: 9899991342.</p>
</section>

<h2>How CUET Works for IPU BA English: <?= ADM_YEAR ?> Admission</h2>

<p>
Per Section 1.1 ("At a Glance") of the GGSIPU UG Admission Brochure 2026-27, BA English (Hons) admission at IP University (Programme Code <strong>184</strong>) is structured as a <strong>two-tier merit list</strong>:
</p>

<ol>
<li><strong>First preference:</strong> <strong>GGSIPU CET</strong> conducted by the University.</li>
<li><strong>Second pathway:</strong> <strong>CUET (UG) #</strong> &mdash; used to fill vacant seats remaining after IPU CET counselling rounds (Important Instruction #37).</li>
</ol><p>This order is from the 2026-27 brochure. The 2027-28 brochure is not out yet.</p>

<p>
A BA English aspirant who only has a CUET score (and not IPU CET) is still admissible &mdash; through the CUET vacant-seat round and through the management quota route at IPU's affiliated colleges offering BA English.
</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Eligibility for BA English via CUET (Programme Code 184)</h2>

<p>Per Chapter 2 of the brochure:</p>

<ul>
<li>Pass in <strong>Class 12 (10+2)</strong> of CBSE or equivalent with a minimum <strong>50% marks in aggregate</strong>* (best 4 subjects including English).</li>
<li>The candidate must also have passed <strong>English (core / elective / functional)</strong> as a subject in the qualifying examination.</li>
<li>Marks are <strong>not rounded off</strong> &mdash; 49.99% will not become 50% (Important Instruction #28).</li>
<li>SC, ST, defence and PwD candidates get a 5% relaxation. The brochure does not give it to OBC candidates.</li>
</ul>

<p style="font-size:13px;color:#666"><em>* "Aggregate of 50% marks in the 12th class for the purpose of eligibility will be taken as the aggregate of the best four subjects (unless otherwise specified) including English and compulsory subject(s), if any" — Chapter 2, "For Graduation Programmes" footnote.</em></p>

<hr>

<h2>CUET (UG) Subject Papers Required for IPU BA English</h2>

<p>Per Chapter 2, Programme Code 184 (Domain Specific Subjects column), candidates appearing in CUET (UG) for IPU BA English should attempt:</p>

<ul>
<li><strong>Section IA &mdash; English Language (Code 101)</strong> &mdash; the language paper, directly aligned with the English Honours programme.</li>
<li><strong>Section III &mdash; General Aptitude Test (Code 501)</strong></li>
</ul>

<p>
<strong>No domain-specific subject (Section II) is required for BA English via CUET at IPU.</strong> The combination of English Language (101) + General Aptitude Test (501) is sufficient per the brochure's subject mapping for Programme Code 184. This is one of the simplest CUET paper combinations among all IPU UG programmes.
</p>

<p style="font-size:13px;color:#666"><em>Per Section 1.2 of the brochure: <em>"during the Academic Session 2026-27, the methodology for conduct of CUET may be as per the notification to be issued by the University in due course of time"</em>. Final paper-mapping will be confirmed by GGSIPU on ipu.ac.in before counselling.</em></p>

<hr>

<h2>BA English Programme at IPU</h2>

<p>Programme Code 184 covers <strong>BA English (Honours)</strong>, a 4-year undergraduate programme under NEP 2020:</p>

<ul>
<li>BA English (Hons) &mdash; 4-year programme with exit options at Year 2 / Year 3 per NEP</li>
<li>Covers: English Literature (Prose, Poetry, Drama), Language &amp; Linguistics, Creative Writing, Literary Theory &amp; Criticism, Communication Skills</li>
<li>Offered at USSHSS (University School of Humanities &amp; Social Sciences), Dwarka, and select affiliated colleges</li>
</ul>

<hr>

<h2>Top IPU BA English Colleges That Accept CUET (Vacant Seat Round)</h2>

<ul>
<li><strong>USSHSS (University School of Humanities &amp; Social Sciences)</strong> &mdash; Dwarka campus (USS; no management quota)</li>
<li>Select affiliated colleges offering BA English &mdash; see <a href="ipu-colleges-list.php">full IPU college list</a> for current availability</li>
</ul>

<p>
 Full list: <a href="ipu-colleges-list.php"><strong>All IPU Affiliated Colleges</strong></a>
</p>

<hr>

<h2>Management Quota Through CUET — BA English</h2>

<p>
Per Chapter 12 of the brochure, every unaided affiliated college reserves <strong>10% of its total seats</strong> as Management Quota. A valid CUET (UG) score is one of the three accepted qualifiers:
</p>

<ul>
<li><strong>Eligibility:</strong> Class 12 with 50% aggregate (best 4 including English) <em>plus</em> a valid <strong>IPU CET / CUET</strong> score (Instruction #21 + Chapter 12 Note 2).</li>
<li><strong>Application:</strong> Apply directly to the college during the 18-day window advertised in 2 newspapers (Hindi + English).</li>
<li><strong>Registration fee cap:</strong> Rs. 2,500 per the Admission Regulatory Committee.</li>
<li><strong>Last date:</strong> 9 calendar days after the regular reporting date of the last GGSIPU counselling round.</li>
</ul>

<p>
 Detailed guide: <a href="IP-University-management-quota-admission-eligibility-criteria.php"><strong>IPU Management Quota Admission</strong></a>
</p>

<hr>

<h2>Fee Structure 2026-27 (CUET-Admitted BA English Students)</h2>

<ul>
<li><strong>USSHSS (USS) BA English:</strong> USS fee structure 2026-27 as per Chapter 14 of the brochure; check ipu.ac.in for the current fee notification (USS is not open to management quota).</li>
<li><strong>Affiliated colleges:</strong> Tuition per the 6th SFRC Delhi Gazette Notification dated 14.07.2025, plus university charges, exam fee, alumni and welfare contributions.</li>
<li><strong>Management quota seats</strong> follow the same regulated tuition. Capitation fee is illegal under the Delhi Professional Colleges Act, 2007.</li>
</ul>

<hr>

<h2>Step-by-Step: Get BA English Admission via CUET</h2>

<ol>
<li><strong>Register for CUET (UG) <?= ADM_YEAR ?></strong> at cuet.nta.nic.in. Choose Section IA English Language (101) and Section III General Aptitude Test (501).</li>
<li>Appear in CUET (UG) <?= ADM_YEAR ?> on the scheduled date.</li>
<li><strong>Wait for GGSIPU notification</strong> announcing the CUET-based counselling round. This typically opens after IPU CET vacancies are reported.</li>
<li><strong>Register on ipu.admissions.nic.in</strong> using your CUET roll number, fill college choices in order of preference, lock preferences.</li>
<li>If allotted, pay the Part Academic Fee, complete online document verification, report to the allotted college.</li>
<li><strong>Parallel track &mdash; Management Quota:</strong> Apply directly during each college's advertised 18-day management-quota window with Class 12 marksheet, CUET scorecard, ID and photo.</li>
</ol>

<hr>

<h2>Need Free CUET-to-IPU BA English Admission Help?</h2>

<p>
We help you check your eligibility, compare the colleges that offer BA English under IPU, and understand the CUET vacant-seat and management-quota steps. The first call is free.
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
  ['question' => 'Can I get BA English admission at IPU only with a CUET score?', 'answer' => 'Yes, through two routes. <strong>(1) Vacant-seat round</strong>: per Important Instruction #37, GGSIPU runs IPU CET counselling first; whatever BA English seats remain unfilled are then offered on CUET merit. <strong>(2) Management Quota</strong>: per Important Instruction #21 + Chapter 12, every unaided affiliated college reserves 10% seats as management quota where a valid CUET score is one of the accepted qualifiers. The candidate must still meet the Class 12 50% aggregate eligibility (best 4 including English).'],
  ['question' => 'Which CUET (UG) subject papers should I attempt for IPU BA English?', 'answer' => 'Per Chapter 2, Programme Code 184 of the 2026-27 brochure: <strong>Section IA — English Language (Code 101)</strong> and <strong>Section III — General Aptitude Test (Code 501)</strong>. <strong>No Section II domain subject is required</strong> — this is one of the simplest CUET paper combinations among all IPU programmes. Both English Language and General Aptitude Test together form the complete CUET subject requirement for BA English (Hons) at IPU.'],
  ['question' => ('What is the eligibility for BA English admission at IPU ' . ADM_YEAR . '?'), 'answer' => 'Pass in Class 12 of CBSE or equivalent with a minimum aggregate of <strong>50% marks</strong> (best 4 subjects including English). Must have passed English (core/elective/functional) as a subject. Reserved category candidates get a 5% relaxation per university policy. Marks are not rounded off (Instruction #28). These are the 2026-27 brochure rules; the 2027-28 brochure is not out yet.'],
  ['question' => 'Is there any domain-specific CUET paper required for BA English at IPU?', 'answer' => 'No. Per Chapter 2, Programme Code 184, the CUET subject requirement for IPU BA English is <strong>only Section IA English Language (Code 101) + Section III General Aptitude Test (Code 501)</strong>. No Section II domain subject (like Literature in English, History etc.) is listed in the brochure for this programme. This differs from most other IPU humanities programmes and makes BA English one of the simplest CUET combinations at IPU.'],
  ['question' => 'Which colleges offer BA English (Hons) at IPU?', 'answer' => 'USSHSS (University School of Humanities &amp; Social Sciences) at Dwarka is IPU\'s own school for BA English. A limited number of affiliated colleges also offer BA English under Programme Code 184. Check ipu.ac.in for the current year\'s participating college list.'],
  ['question' => 'Will GGSIPU notify a separate CUET counselling schedule for BA English?', 'answer' => 'Yes. Per Section 1.2 of the brochure, CUET-based admissions are carried out after exhausting the IPU CET merit list. GGSIPU will publish a separate notification for CUET vacant-seat counselling. Watch ipu.ac.in and ipu.admissions.nic.in after the IPU CET result.']
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => 'CUET Admission Hub', 'url' => '/cuet-admission-ipu.php', 'desc' => 'Complete CUET-to-IPU guide for all 8 programmes'],
    ['title' => 'IPU BA Economics Admission Through CUET', 'url' => '/cuet-ba-economics-admission-ipu.php', 'desc' => 'BA Economics Hons via CUET — Economics + Maths papers'],
    ['title' => 'IPU B.Com Admission Through CUET', 'url' => '/cuet-bcom-admission-ipu.php', 'desc' => 'B.Com Hons via CUET — Accountancy subject paper'],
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
  "name": "Bachelor of Arts in English (Honours) at GGSIPU — Admission Through CUET (UG)",
  "description": "4-year BA English (Hons) programme at Guru Gobind Singh Indraprastha University admitting through GGSIPU CET (primary) and CUET (UG) for vacant-seat filling and management quota qualification, per the 2026-27 admission brochure.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Arts in English (Honours)",
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "Onsite",
    "courseWorkload": "P4Y",
    "location": {"@type": "Place", "name": "Delhi NCR"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>

<!-- Article Schema -->
<script type="application/ld+json">
{
"@context":"https://schema.org",
"@type":"Article",
"headline":"IPU BA English Admission Through CUET (UG) — Eligibility, Subjects & College List",
"publisher":{"@type":"Organization","name":"ipu.co.in"},
"mainEntityOfPage":{"@type":"WebPage","@id":"https://ipu.co.in/cuet-ba-english-admission-ipu.php"}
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
{"@type":"ListItem","position":3,"name":"BA English via CUET","item":"https://ipu.co.in/cuet-ba-english-admission-ipu.php"}
]
}
</script>

</body>
</html>
