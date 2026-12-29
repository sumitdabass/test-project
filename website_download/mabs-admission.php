<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>MABS Admission <?= ADM_YEAR ?> | Maharaja Agrasen PGDM, Rohini</title>
<meta name="description" content="MABS Rohini (Maharaja Agrasen Business School) admission <?= ADM_YEAR ?>: AICTE-approved PGDM. Eligibility, process and free guidance. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/mabs-admission.php">
<meta property="og:title" content="MABS Admission <?= ADM_YEAR ?> | Maharaja Agrasen PGDM, Rohini">
<meta property="og:description" content="MABS Rohini (Maharaja Agrasen Business School) admission <?= ADM_YEAR ?>: AICTE-approved PGDM. Eligibility, process and free guidance. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/mabs-admission.php">
<meta property="og:type" content="article">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="MABS Admission <?= ADM_YEAR ?> | Maharaja Agrasen PGDM, Rohini">
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MABS Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("MABS Admission " . ADM_YEAR . " – Maharaja Agrasen Business School PGDM");
$hero_breadcrumbs = [['Home', '/'], ['Colleges', '/ipu-colleges-list.php'], ['MABS', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-04-06';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
<!-- AI Summary -->
<section id="ai-summary" style="display:none">
<p>Maharaja Agrasen Business School (MABS) is a PGDM-focused business school located in PSP Area, Rohini, New Delhi. Part of the Maharaja Agrasen Education Society that also runs MAIT and MAIMS, MABS offers an AICTE-approved PGDM programme equivalent to MBA. The school focuses on developing business management professionals through industry-integrated learning. For free admission counselling, call 9899991342.</p>
</section>
<h2>About MABS &ndash; Maharaja Agrasen Business School</h2>

<p>Maharaja Agrasen Business School (MABS) is a dedicated business management institution located in PSP Area, Rohini, New Delhi. MABS is part of the Maharaja Agrasen Education Society &mdash; the same prestigious trust that manages Maharaja Agrasen Institute of Technology (MAIT) and Maharaja Agrasen Institute of Management Studies (MAIMS). This strong institutional backing gives MABS access to shared resources, industry connections, and academic expertise across the group.</p>

<p>MABS offers an AICTE-approved Post Graduate Diploma in Management (PGDM), which is equivalent to an MBA for all employment and higher education purposes. The programme is designed to develop business leaders with a strong foundation in management theory and practical business skills. The curriculum is regularly updated in consultation with industry experts to ensure graduates are equipped with relevant knowledge and competencies.</p>

<p>For students seeking a focused business school experience in Delhi with the credibility of the Maharaja Agrasen group, MABS provides an excellent option. The PGDM programme at MABS combines classroom learning with live projects, industry internships, and corporate interactions. Call 9899991342 for free admission guidance.</p>

<hr>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>MABS Location &amp; Campus</h2>

<p>MABS is located in PSP Area, Rohini, New Delhi &mdash; a well-connected locality in North-West Delhi. The campus is accessible via metro and bus routes that serve the Rohini area. Being part of the Maharaja Agrasen group, the school benefits from proximity to MAIT and MAIMS, allowing inter-institutional activities and shared campus events.</p>

<p>The MABS campus features modern classrooms equipped with smart boards and audio-visual aids, a business library with management journals and case study databases, computer labs, and conference rooms. The environment is designed to simulate a professional business school atmosphere that prepares students for corporate life.</p>

<hr>

<h2>PGDM Programme at MABS</h2>

<table class="table table-bordered table-striped">
<thead><tr><th>Programme</th><th>Duration</th><th>Eligibility</th><th>Approval</th></tr></thead>
<tbody>
<tr><td>PGDM (Post Graduate Diploma in Management)</td><td>2 Years</td><td>CAT / MAT / XAT / CMAT / ATMA</td><td>AICTE Approved</td></tr>
</tbody>
</table>

<h3>PGDM Specialisations Available</h3>
<ul>
<li>Marketing Management</li>
<li>Financial Management</li>
<li>Human Resource Management</li>
<li>International Business</li>
<li>Operations Management</li>
<li>Business Analytics</li>
</ul>

<p><strong>Note:</strong> The PGDM at MABS is equivalent to MBA and is recognised by the Association of Indian Universities (AIU) for employment and further studies in India and abroad.</p>

<hr>

<h2>MABS Admission Process <?= ADM_YEAR ?></h2>

<p>Admission to the PGDM programme at MABS is conducted through the institute's own admission process, which is independent of the IPU counselling system. Candidates must have valid scores in any of the accepted national-level entrance exams: CAT, MAT, XAT, CMAT, or ATMA.</p>

<p>The admission process typically involves the following stages:</p>
<ol>
<li>Online application through the MABS website or in-person</li>
<li>Shortlisting based on entrance exam scores and academic record</li>
<li>Written Ability Test (WAT) or essay writing</li>
<li>Group Discussion (GD)</li>
<li>Personal Interview (PI)</li>
</ol>

<p>Final selection is based on a composite score that considers entrance exam performance, academic profile, work experience (if any), and performance in GD-PI. Early application is recommended as seats fill quickly. For detailed admission support, call 9899991342.</p>

<hr>

<h2>MABS Placements Overview</h2>

<p>MABS has a dedicated Placement Cell that works year-round to connect students with recruiters from diverse industry sectors. The school organises campus placement drives, industry interaction sessions, and pre-placement training programmes that include aptitude workshops, business communication sessions, and mock interviews.</p>

<p>PGDM graduates from MABS are placed in roles spanning marketing, finance, HR, operations, and business development across sectors such as banking, IT, consulting, e-commerce, and FMCG. The Maharaja Agrasen group's reputation in Delhi's education landscape adds value to the MABS degree and opens doors with employers who are familiar with the group's track record.</p>

<hr>

<h2>Campus Facilities at MABS</h2>

<ul>
<li>Smart classrooms with projectors and digital tools</li>
<li>Business library with management journals and case study resources</li>
<li>Computer lab with internet connectivity</li>
<li>Conference rooms for presentations and group work</li>
<li>Cafeteria and common areas</li>
<li>Access to inter-institutional events with MAIT and MAIMS</li>
<li>Industry mentorship programmes and corporate tie-ups</li>
<li>Active student committees for various business domains</li>
</ul>
  </div>

</div>

<?php $cta_heading = "Need Help with MABS Admission?"; include 'include/components/cta-strip.php'; ?>

<?php
$faqs = [
  ['question' => 'Is MABS PGDM equivalent to MBA?', 'answer' => 'Yes, the PGDM programme at MABS is AICTE-approved and recognised by AIU as equivalent to an MBA. It is valid for employment and higher education purposes.'],
  ['question' => 'Is MABS part of the Maharaja Agrasen group?', 'answer' => 'Yes, MABS is run by the Maharaja Agrasen Education Society, the same trust that manages MAIT (engineering) and MAIMS (management studies) in Rohini.'],
  ['question' => ('How to apply for MABS admission ' . ADM_YEAR . '?'), 'answer' => 'Apply directly to MABS with valid CAT/MAT/XAT/CMAT scores. The process includes WAT, GD, and PI rounds. Call 9899991342 for complete admission guidance.'],
  ['question' => 'What are the placements like at MABS?', 'answer' => 'MABS has a dedicated placement cell with recruiters from banking, IT, consulting, and FMCG sectors. Graduates are placed in marketing, finance, HR, and business development roles.'],
  ['question' => 'Where is MABS located?', 'answer' => 'MABS is located in PSP Area, Rohini, New Delhi, close to the other Maharaja Agrasen group institutions in the Rohini area.'],
];
include 'include/components/faq-section.php';
?>

<?php
$related_pages = [
  ['title' => 'MAIMS College Profile', 'url' => '/maims-admission.php', 'desc' => 'BBA, law and media courses at MAIMS Rohini'],
  ['title' => 'JIMS College Profile', 'url' => '/jims-admission.php', 'desc' => 'BBA, BCA & PGDM at JIMS Rohini'],
  ['title' => 'DIAS College Profile', 'url' => '/dias-admission.php', 'desc' => 'NAAC-accredited MBA, BBA & BCA in Rohini'],
];
include 'include/components/related-pages.php';
?>

<!-- CollegeOrUniversity Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollegeOrUniversity",
  "name": "Maharaja Agrasen Business School (MABS)",
  "alternateName": "MABS",
  "url": "https://ipu.co.in/mabs-admission.php",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "PSP Area, Rohini",
    "addressLocality": "New Delhi",
    "addressRegion": "Delhi",
    "postalCode": "110086",
    "addressCountry": "IN"
  },
  "telephone": "+919899991342",
  "parentOrganization": {
    "@type": "Organization",
    "name": "Maharaja Agrasen Education Society"
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
