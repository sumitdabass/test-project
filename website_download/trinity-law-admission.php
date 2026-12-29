<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>Trinity Law College Admission <?= ADM_YEAR ?> | IPU BA LLB</title>
<meta name="description" content="Trinity Institute (TIPS) Dwarka law admission <?= ADM_YEAR ?>: BA LLB under IPU at the Sector-9 Dwarka college, through CLAT. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/trinity-law-admission.php">
<meta property="og:title" content="Trinity Law College Admission <?= ADM_YEAR ?> | IPU BA LLB">
<meta property="og:description" content="Trinity Institute (TIPS) Dwarka law admission <?= ADM_YEAR ?>: BA LLB under IPU at the Sector-9 Dwarka college, through CLAT. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/trinity-law-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Trinity Law College Admission <?= ADM_YEAR ?> | IPU BA LLB">
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("Trinity Institute Law Admission " . ADM_YEAR . " – BA LLB");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['Trinity Law', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note('clat'); ?>
<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>Trinity Institute of Professional Studies is an IPU-affiliated law college located in Sector-9, Dwarka, New Delhi. The institute offers BA LLB and BBA LLB integrated law programmes under Guru Gobind Singh Indraprastha University. Known for its dedicated law faculty and moot court facilities, Trinity provides a focused environment for legal education. For free admission counselling, call 9899991342.</p>
</section>

<h2>About Trinity Institute of Professional Studies &ndash; Law College</h2>

<p>Trinity Institute of Professional Studies is a well-known IPU-affiliated institution offering integrated law programmes from its campus in Sector-9, Dwarka, New Delhi. The institute provides BA LLB and BBA LLB courses under Guru Gobind Singh Indraprastha University (GGSIPU), catering to students who wish to pursue a career in law combined with a strong foundation in either arts or business administration.</p>

<p>The law department at Trinity is supported by experienced faculty members who bring both academic expertise and practical legal knowledge to the classroom. The institute emphasises a teaching methodology that goes beyond textbook learning, incorporating moot court sessions, legal aid clinics, court visits, and seminars by practising advocates and judges. This hands-on approach helps students develop the advocacy skills and legal reasoning needed for a successful career in law.</p>

<p>The Dwarka location is a significant advantage for students residing in South-West Delhi and the surrounding areas of Gurgaon and Palam. With growing demand for law professionals in India, Trinity offers a structured pathway to entering the legal profession through the IPU system. Call 9899991342 for free admission guidance.</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Trinity Institute Location &amp; Campus</h2>

<p>Trinity Institute is situated in Sector-9, Dwarka, New Delhi-110075, one of the most well-planned sub-cities in Delhi. The Dwarka Sector 9 Metro Station on the Blue Line is within close proximity, making the campus easily accessible from all parts of Delhi and NCR. The Dwarka area provides a clean, safe, and student-friendly environment.</p>

<p>The campus features dedicated classrooms for law students, a moot court hall for simulated court proceedings, a law library stocked with legal texts, journals, and case law databases, and seminar rooms for workshops and guest lectures. The institute also provides general facilities including a computer lab, cafeteria, and outdoor spaces for student activities.</p>

<hr>

<h2>Law Courses Offered at Trinity (IPU Affiliated)</h2>

<table class="table table-bordered table-striped">
<thead><tr><th>Programme</th><th>Duration</th><th>Eligibility</th><th>Approved By</th></tr></thead>
<tbody>
<tr><td>BA LLB (Integrated)</td><td>5 Years</td><td>CLAT UG, then CUET + 10+2 passed</td><td>BCI &amp; GGSIPU</td></tr>
<tr><td>BBA LLB (Integrated)</td><td>5 Years</td><td>CLAT UG, then CUET + 10+2 passed</td><td>BCI &amp; GGSIPU</td></tr>
</tbody>
</table>

<h3>What You Study in BA LLB</h3>
<p>The BA LLB programme combines humanities subjects (Political Science, History, Economics, Sociology) with core law papers including Constitutional Law, Criminal Law, Contract Law, Family Law, Property Law, and Administrative Law. Students graduate with both a BA and LLB degree, qualifying them to enrol with the Bar Council and practise law.</p>

<h3>What You Study in BBA LLB</h3>
<p>The BBA LLB programme integrates business management subjects (Accounting, Marketing, HR, Finance) with the same core law curriculum. This combination is particularly suited for students interested in corporate law, business litigation, intellectual property, and commercial law practice.</p>

<hr>

<h2>Trinity Law Admission Process <?= ADM_YEAR ?></h2>

<p>Admission to the BA LLB and BBA LLB programmes at Trinity Institute is conducted through the centralised GGSIPU counselling process. Candidates must appear for CLAT UG and register on the GGSIPU counselling portal. Seats left vacant after CLAT are filled on CUET scores. Seat allotment is based on entrance exam rank, category, and the preference order submitted during counselling.</p>

<p>The minimum eligibility is a pass in 10+2 (any stream) from a recognised board. There is no specific subject requirement for law programmes, making them accessible to students from all academic backgrounds. Management quota seats may also be available for eligible candidates. For complete admission support, call 9899991342.</p>

<hr>

<h2>Career Prospects After Law at Trinity</h2>

<p>Graduates of the BA LLB and BBA LLB programmes at Trinity can pursue diverse career paths in the legal profession:</p>

<ul>
<li><strong>Litigation practice:</strong> Enrol with the Bar Council and practise in courts across India</li>
<li><strong>Corporate law:</strong> Join law firms or corporate legal departments handling contracts, compliance, and mergers</li>
<li><strong>Judicial services:</strong> Prepare for state judicial services examinations</li>
<li><strong>Legal advisory:</strong> Work as in-house counsel for companies, banks, and financial institutions</li>
<li><strong>Civil services:</strong> Law graduates have a strong advantage in UPSC and state civil services</li>
<li><strong>Legal journalism &amp; academics:</strong> Pursue writing, research, or teaching in law</li>
</ul>

<p>Trinity Institute's placement cell assists students in securing internships with law firms, corporate houses, and courts during the programme, building practical experience alongside academic learning.</p>

<hr>

<h2>Campus Facilities at Trinity</h2>

<ul>
<li>Dedicated moot court hall for simulated legal proceedings</li>
<li>Law library with legal texts, journals, and online databases</li>
<li>Smart classrooms with digital teaching aids</li>
<li>Computer lab with legal research software access</li>
<li>Seminar rooms for workshops and guest lectures</li>
<li>Cafeteria and student activity areas</li>
<li>Regular court visits and legal aid clinic participation</li>
<li>Tie-ups with law firms for internship placements</li>
</ul>
  </div>

</div>

<?php $cta_heading = "Need Help with Trinity Law Admission?"; include 'include/components/cta-strip.php'; ?>

<?php
$faqs = [
  ['question' => 'Is Trinity Institute good for law under IPU?', 'answer' => 'Yes, Trinity Institute is a recognised IPU-affiliated law college in Dwarka with BCI approval, experienced faculty, moot court facilities, and a structured approach to legal education.'],
  ['question' => 'What law courses does Trinity offer?', 'answer' => 'Trinity offers two integrated law programmes under IPU: BA LLB (5 years) and BBA LLB (5 years), both approved by the Bar Council of India.'],
  ['question' => ('How to get admission in Trinity law college ' . ADM_YEAR . '?'), 'answer' => 'Appear for CLAT UG (CUET is used for seats left vacant), then register for GGSIPU counselling and fill Trinity in your preference list. Call 9899991342 for step-by-step admission guidance.'],
  ['question' => 'Can I practise law after BA LLB from Trinity?', 'answer' => 'Yes. After completing the BA LLB or BBA LLB programme, you can enrol with the Bar Council of India and practise as an advocate in any court in India.'],
  ['question' => 'Where is Trinity Institute located?', 'answer' => 'Trinity Institute is located in Sector-9, Dwarka, New Delhi-110075, near the Dwarka Sector 9 Metro Station on the Blue Line.'],
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
    ['title' => 'IPU BA LLB Cutoff', 'url' => '/ipu-ba-llb-cutoff.php', 'desc' => 'Closing CLAT ranks for BA LLB and BBA LLB, college by college'],
  ['title' => ('IPU Law Admission ' . ADM_YEAR), 'url' => '/IPU-Law-Admission.php', 'desc' => 'Complete guide to BA LLB and BBA LLB admission at GGSIPU'],
  ['title' => 'BA LLB Management Quota', 'url' => '/ballb-management-quota-ipu.php', 'desc' => 'Management quota options for law admission in IPU'],
  ['title' => 'MAIMS College Profile', 'url' => '/maims-admission.php', 'desc' => 'BA LLB and other courses at MAIMS Rohini'],
];
include 'include/components/related-pages.php';
?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Trinity Institute of Professional Studies",
  "alternateName": "Trinity Law College",
  "url": "https://ipu.co.in/trinity-law-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Sector-9, Dwarka",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110075",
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
