<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU MCA Admission <?= ADM_YEAR ?> | Programme Code 105, NIMCET, Fees, Colleges</title>
<meta name="description" content="IPU MCA admission <?= ADM_YEAR ?> (Programme Code 105): NIMCET, then CET, then CUET PG. USICT tuition Rs. 1,45,200 (2026-27) and colleges. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/mca-admission-ipu.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU MCA Admission <?= ADM_YEAR ?> | Programme Code 105, NIMCET, Fees, Colleges">
<meta property="og:description" content="IPU MCA admission <?= ADM_YEAR ?> (Programme Code 105): NIMCET, then CET, then CUET PG. USICT tuition Rs. 1,45,200 (2026-27) and colleges. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/mca-admission-ipu.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU MCA Admission <?= ADM_YEAR ?> | Programme Code 105, NIMCET, Fees, Colleges">
<meta name="twitter:description" content="IPU MCA admission <?= ADM_YEAR ?> (Programme Code 105): NIMCET, then CET, then CUET PG. USICT tuition Rs. 1,45,200 (2026-27) and colleges. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU MCA Admission <?= ADM_YEAR ?> | Programme Code 105, NIMCET, Fees, Colleges",
  "description": "Complete guide to MCA admission at Guru Gobind Singh Indraprastha University <?= ADM_YEAR ?> including Programme Code 105 eligibility, NIMCET/CET entrance, top colleges and fee structure.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-04-07",
  "dateModified": "2026-12-27"
}
</script>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "MCA at IPU (Programme Code 105)",
  "description": "Master of Computer Applications, a 2-year postgraduate programme offered under GGSIPU at USICT and 12+ affiliated colleges across Delhi NCR.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University",
    "sameAs": "https://www.ipu.ac.in"
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['MCA Admission IPU', '']];
include 'include/components/breadcrumb-schema.php';
?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("MCA Admission IPU " . ADM_YEAR . " (Programme Code 105)");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['MCA Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<!-- Content -->
<div class="ipu-body">

  <div class="ipu-body__intro">
<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note(''); ?>
  <!-- AI Summary -->
  <section id="ai-summary" style="background:#f0f7ff;border-left:4px solid #1a3a9c;padding:20px 24px;border-radius:0 8px 8px 0;margin-bottom:32px">
    <p style="font-weight:700;color:#0d1b6e;margin-bottom:8px">AI Summary</p>
    <p style="margin:0;color:#4a5568;font-size:15px">MCA admission at IPU (<strong>Programme Code 105</strong>, MCA / MCA Software Engineering) is a 2-year postgraduate course at USICT (Dwarka) and 12+ affiliated colleges. Per Chapter 2 of the GGSIPU PG Admission Brochure 2026-27 (page 33), eligibility requires either (i) BCA / B.Sc (CS) / B.Sc (IT) / B.Voc (Software Development) or equivalent OR (ii) at least 3-year Bachelor's degree with Mathematics / Business Statistics / Operation Research or equivalent at 10+2 or graduation level — minimum 50% (45% for reserved categories). Admission priority per Section 1.1: (1) NIMCET, (2) GGSIPU CET, (3) CUET PG. Per Chapter 14 Section 14.1(G), USICT USS tuition is <strong>Rs. 1,45,200 per annum</strong> (Total Year 1: Rs. 1,80,700). Affiliated colleges follow the 6th SFRC notification dated 14.07.2025. Note: A separate Rs. 1,30,000 C-DAC fee structure applies only to MCA at C-DAC Greater Noida (Ch 14 page 161), not to USICT or other affiliated colleges. Call 9899991342.</p>
  </section>
  <h2>MCA Admission IPU <?= ADM_YEAR ?> &ndash; Programme Code 105 Complete Guide</h2>

  <p>The Master of Computer Applications (MCA) at Guru Gobind Singh Indraprastha University (GGSIPU) is one of the most sought-after postgraduate IT programmes in Delhi NCR. Offered under <strong>Programme Code 105</strong>, this 2-year course prepares graduates for careers in software development, data engineering, cloud, cybersecurity and IT consulting. MCA at IPU is delivered both at the flagship University School of Information &amp; Communication Technology (USICT) and at 12+ affiliated colleges spread across Delhi NCR.</p>

  <p>Want to secure an MCA seat at IPU in 2026? Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free expert guidance on NIMCET preparation, college selection and the IPU counselling process.</p>
  <p style="margin-top:12px">First-timer to GGSIPU admissions? Read the <a href="/GGSIPU-counselling-for-B-Tech-admission.php">IPU PG Counselling Process</a> for the full round-wise walkthrough.</p>

  
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>About MCA at IPU</h2>
  <p>The MCA programme at IPU is a 2-year (4 semester) full-time master's degree designed to develop skilled IT professionals. The curriculum covers advanced programming, software engineering, DBMS, data structures &amp; algorithms, computer networks, machine learning and a final-semester industry project. With both government and self-financed options available under GGSIPU, students get strong academic exposure plus solid placement support across Delhi NCR's IT industry.</p>

  <h2>Eligibility Criteria (Programme Code 105 — MCA / MCA Software Engineering)</h2>

  <p>Per <strong>Chapter 2 of the PG Brochure 2026-27 (page 33)</strong>:</p>

  <blockquote style="border-left:4px solid #1a3a9c;padding:8px 16px;margin:16px 0;background:#f0f7ff;color:#0d1b6e;font-style:italic">"1. (i) Passed BCA/B.Sc. (Computer Science)/B.Sc.(Information Technology)/B.Voc.(Software Development) or equivalent OR (ii) Passed at least 03 years Bachelors Degree with Mathematics/Business Statistics/Operation Research or equivalent etc. at 10+2 level or graduation level. 2. The applicant must have obtained at least 50% marks (45% marks in case of candidates belonging to reserved category) in the qualifying examination."</blockquote>

  <ul>
    <li>Path A: <strong>BCA / B.Sc (Computer Science) / B.Sc (Information Technology) / B.Voc (Software Development)</strong> or equivalent.</li>
    <li>Path B: At least <strong>3-year Bachelor's degree</strong> with Mathematics / Business Statistics / Operation Research or equivalent at 10+2 level or graduation level.</li>
    <li>Minimum marks: <strong>50% in the qualifying examination</strong> (45% for reserved categories per Chapter 6).</li>
    <li>Final-year students may apply provisionally subject to clearing the qualifying degree before admission.</li>
    <li>Equivalence (where required) is determined by a committee constituted by the Dean, USICT.</li>
  </ul>

  <h2>Entrance Tests for MCA Admission IPU <?= ADM_YEAR ?> (per PG Brochure Section 1.1)</h2>

  <p>Per Section 1.1 of the GGSIPU PG Admission Brochure 2026-27, MCA / MCA(SE) (Programme Code 105) admission follows a 3-tier merit list. The exam years below are for <?= ADM_YEAR ?>:</p>

  <ol>
    <li><strong>NIMCET <?= ADM_YEAR ?></strong> &mdash; National Level Test (NIT MCA Common Entrance Test). <em>Highest priority.</em></li>
    <li><strong>GGSIPU CET <?= ADM_YEAR ?></strong> &mdash; the University's own Common Entrance Test. Used to fill seats remaining vacant after NIMCET counselling. CET subjects: Mathematics (25%), English Language &amp; Comprehension (25%), Computer Awareness (25%), Logical &amp; Analytical Ability (25%).</li>
    <li><strong>CUET PG <?= ADM_YEAR ?> #</strong> &mdash; CUET PG paper SCQP09 fills any seats still vacant after CET counselling.</li>
  </ol>

  <p style="font-size:13px;color:#666"><em>Bridge courses: per Chapter 2 note, MCA/MCA(SE) admits may be required to study additional bridge courses as per University norms.</em></p>

  <h2>MCA Specialisations / Variations Offered</h2>
  <ul>
    <li><strong>MCA (Regular):</strong> 2-year programme, 60&ndash;180 seats per institute depending on intake.</li>
    <li><strong>MCA (Software Engineering) at USICT:</strong> 120 seats &mdash; the flagship MCA SE programme of GGSIPU.</li>
    <li><strong>MCA (Lateral Entry / 2nd Shift):</strong> Available at multiple affiliated institutes for working/eligible candidates.</li>
  </ul>

  <h2>Top MCA Colleges Under IPU <?= ADM_YEAR ?></h2>
  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:560px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">College</th>
        <th style="padding:10px 14px;text-align:left">Seats</th>
        <th style="padding:10px 14px;text-align:left">Type</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">USICT (University School of Info &amp; Comm Tech)</td><td style="padding:10px 14px">120 (MCA SE)</td><td style="padding:10px 14px">Govt</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">VIPS Pitampura</td><td style="padding:10px 14px">180</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Bharati Vidyapeeth ICAM (Paschim Vihar)</td><td style="padding:10px 14px">120</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">C-DAC Noida</td><td style="padding:10px 14px">120</td><td style="padding:10px 14px">Govt</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">JIMS Rohini</td><td style="padding:10px 14px">120 + 45 (2nd Shift)</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Don Bosco Institute (Okhla)</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Echelon Institute (Faridabad)</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Guru Nanak Institute of Management</td><td style="padding:10px 14px">60 + 60</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">IITM (D-29 Janakpuri)</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Tecnia Institute of Advanced Studies</td><td style="padding:10px 14px">30 + 30</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Banarsidas Chandiwala IIT</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Shri Balwant Institute of Technology</td><td style="padding:10px 14px">10</td><td style="padding:10px 14px">Affiliated</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">HMR Institute</td><td style="padding:10px 14px">60</td><td style="padding:10px 14px">Affiliated</td></tr>
    </tbody>
  </table>
  </div>

  <p>Confused about which MCA college matches your NIMCET/CET rank? Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for personalised college recommendations.</p>

  <h2>MCA Fee Structure 2026-27</h2>

  <p>Per <strong>Chapter 14, Section 14.1(G)</strong> of the GGSIPU PG Admission Brochure 2026-27 (page 164):</p>

  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">Fee Component</th>
        <th style="padding:10px 14px;text-align:left">A.Y. 2026-27 (Rs.)</th>
        <th style="padding:10px 14px;text-align:left">A.Y. 2027-28 (Rs.)</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px"><strong>Tuition Fee per annum</strong></td><td style="padding:10px 14px"><strong>1,45,200</strong></td><td style="padding:10px 14px">1,59,720</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">University Charges / Share per annum</td><td style="padding:10px 14px">20,000</td><td style="padding:10px 14px">20,000</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Alumni Contribution Fund (one-time)</td><td style="padding:10px 14px">2,000</td><td style="padding:10px 14px">0</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Examination Fee per annum</td><td style="padding:10px 14px">3,000</td><td style="padding:10px 14px">3,000</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Innovation &amp; Incubation Fee per annum</td><td style="padding:10px 14px">500</td><td style="padding:10px 14px">500</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Development &amp; Infrastructural Charges</td><td style="padding:10px 14px">10,000</td><td style="padding:10px 14px">10,000</td></tr>
      <tr style="border-bottom:2px solid #0d1b6e;background:#fffaeb"><td style="padding:10px 14px"><strong>Total per year</strong></td><td style="padding:10px 14px"><strong>1,80,700</strong></td><td style="padding:10px 14px"><strong>1,93,220</strong></td></tr>
    </tbody>
  </table>
  </div>

  <p style="font-size:13px;background:#fff8e6;padding:12px 16px;border-left:4px solid #f59e0b;border-radius:4px;color:#7c5410"><strong>C-DAC Greater Noida MCA</strong> uses a separate fee structure of <strong>Rs. 1,30,000/yr (CDAC Fee + University Share &amp; other Charges)</strong> per Ch 14 page 161. This is distinct from USICT and other GGSIPU-affiliated MCA colleges.</p>

  <p style="font-size:13px;background:#fff8e6;padding:12px 16px;border-left:4px solid #f59e0b;border-radius:4px;color:#7c5410"><strong>Affiliated Colleges in Delhi</strong> (VIPS, Bharati Vidyapeeth ICAM, JIMS Rohini, IITM Janakpuri, Tecnia, Banarsidas Chandiwala, HMR etc.): tuition fee per <strong>F.No. DHE.18(1)/6th SFRC/2023/3205-15 dated 14th July 2025</strong> (6th SFRC notification, Appendix 13(i) of the brochure). Plus University Charges Rs. 20,000/year, Security Deposit Rs. 10,000 (one-time refundable), Alumni Fund Rs. 2,000, Examination Fee Rs. 3,000/year, Innovation &amp; Incubation Fee Rs. 500/year, Student Welfare Activity Fee Rs. 1,000/year. Capitation fee in any form is illegal under the Delhi Professional Colleges Act, 2007 (Section 6).</p>

  <h2>Admission Process <?= ADM_YEAR ?> &ndash; Step by Step</h2>
  <ol>
    <li>Appear in <strong>NIMCET <?= ADM_YEAR ?></strong> or <strong>IPU CET PG <?= ADM_YEAR ?></strong>.</li>
    <li>Register on the official IPU portal (<a href="https://www.ipu.ac.in" target="_blank" rel="noopener">ipu.ac.in</a>).</li>
    <li>Counselling registration in July 2026.</li>
    <li>Choice filling &mdash; preference order of colleges.</li>
    <li>Seat allotment based on rank and reservation category.</li>
    <li>Document verification and fee payment at the allotted institute.</li>
  </ol>

  <h2>Important Dates 2026-27</h2>
  <p>These are last cycle's dates. GGSIPU has not published the 2027-28 dates yet.</p>
  <ul>
    <li><strong>IPU CET registration closed:</strong> 11 April 2026, with no further extension (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/04/202604101558809269.pdf" target="_blank" rel="noopener">GGSIPU Notification 11/2026</a>)</li>
    <li><strong>IPU CET for MCA:</strong> scheduled for 25 April 2026 (<a href="https://www.freepressjournal.in/education/ipu-cet-2026-exam-schedule-released-tests-to-be-held-from-april-25-to-may-23" target="_blank" rel="noopener">Free Press Journal, 17.04.2026</a>)</li>
    <li><strong>NIMCET 2026:</strong> 6 June 2026 (<a href="https://cdnbbsr.s3waas.gov.in/s33e6260b81898beacda3d16db379ed329/uploads/2026/02/202602271304076377.pdf" target="_blank" rel="noopener">NIMCET 2026 brochure</a>)</li>
    <li><strong>Round 1:</strong> enrolment 3 to 9 July, choices 6 to 9 July (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/20260701265979150.pdf" target="_blank" rel="noopener">notice</a>); result announced for 20 July (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607171654634562.pdf" target="_blank" rel="noopener">notice</a>)</li>
    <li><strong>Round 2:</strong> registration and choices 28 to 30 July (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/07/202607241288095205.pdf" target="_blank" rel="noopener">notice</a>)</li>
    <li><strong>Round 3:</strong> registration and choices 4 to 5 August (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/08/20260803178336857.pdf" target="_blank" rel="noopener">notice</a>)</li>
    <li><strong>Offline spot round:</strong> notified on 27 August for the seats still vacant (<a href="https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/08/202608271873149132.pdf" target="_blank" rel="noopener">notice</a>)</li>
  </ul>

  <h2>Refund Policy</h2>
<?php $refund_brochure = 'pg'; include __DIR__ . '/include/components/refund-rules.php'; ?>

  <p>For end-to-end guidance on MCA admission IPU <?= ADM_YEAR ?> &mdash; from NIMCET strategy to final seat allotment &mdash; call <a href="tel:+919899991342"><strong>9899991342</strong></a>.</p>

  <p style="font-size:13px;color:#64748b;margin-top:32px;font-style:italic">Source: Official GGSIPU PG Admission Brochure 2026-27.</p>
  </div>

</div>

<!-- CTA Strip -->
<?php $cta_heading = "Need Help With MCA Admission at IPU?"; $cta_subtext = ("Get free expert counselling on NIMCET, IPU CET PG and college selection for MCA " . ADM_YEAR); include 'include/components/cta-strip.php'; ?>

<!-- FAQ Section -->
<?php
$faqs = [
  ['question' => 'What is the eligibility for MCA at IPU?', 'answer' => 'Per Chapter 2 of the PG Brochure 2026-27 (page 33) for Programme Code 105: Path A — BCA / B.Sc (Computer Science) / B.Sc (Information Technology) / B.Voc (Software Development) or equivalent. OR Path B — at least 3-year Bachelor\'s degree with Mathematics / Business Statistics / Operation Research or equivalent at 10+2 or graduation level. Minimum 50% (45% for reserved categories). For free eligibility assessment call 9899991342.'],
  ['question' => ('Which entrance exam is required for MCA admission at IPU ' . ADM_YEAR . '?'), 'answer' => 'Per Section 1.1 of the PG Brochure 2026-27, MCA / MCA(SE) admission priority is: (1) NIMCET 2026, (2) GGSIPU CET 2026 (used after NIMCET counselling), (3) CUET PG 2026 (paper SCQP09, used to fill seats vacant after CET). The IPU CET pattern: Mathematics 25% + English Language & Comprehension 25% + Computer Awareness 25% + Logical & Analytical Ability 25%. Call 9899991342 for entrance preparation guidance.'],
  ['question' => 'Which colleges offer MCA under IPU?', 'answer' => 'USICT (Dwarka, MCA SE 120 seats), VIPS Pitampura, Bharati Vidyapeeth ICAM, C-DAC Greater Noida (separate fee structure), JIMS Rohini, Don Bosco Okhla, Echelon Faridabad, IITM Janakpuri, Tecnia, Banarsidas Chandiwala, HMR and others offer MCA under GGSIPU. Final 2026-27 intake per college appears in Chapter 13 of the brochure. Call 9899991342 for college recommendations.'],
  ['question' => 'What is the MCA fee at IPU?', 'answer' => 'Per Chapter 14 Section 14.1(G) of the PG Brochure 2026-27, USICT USS MCA tuition is <strong>Rs. 1,45,200 per annum</strong> for A.Y. 2026-27 (Total Year 1: Rs. 1,80,700 incl. university charges Rs. 20,000, exam fee Rs. 3,000, innovation fee Rs. 500, development charges Rs. 10,000, plus one-time alumni Rs. 2,000). C-DAC Greater Noida has a separate Rs. 1,30,000/yr fee structure (CDAC Fee + University Share + other Charges per Ch 14 page 161) — distinct from USICT. Affiliated colleges follow the 6th SFRC notification dated 14.07.2025. Call 9899991342 for the latest fee details.'],
  ['question' => 'Can I get MCA admission without NIMCET?', 'answer' => 'Yes. If NIMCET seats are exhausted, IPU fills remaining MCA seats through GGSIPU CET (priority 2) and then CUET PG (priority 3) per Section 1.1 of the brochure. Call 9899991342 to plan an alternate entrance strategy.']
];
include 'include/components/faq-section.php';
?>

<!-- Related Pages -->
<?php
$related_pages = [
  ['title' => 'BCA Admission Guide IPU', 'url' => '/bca-admission-ipu.php', 'desc' => 'BCA admission process, CUET, top colleges and fees at GGSIPU'],
  ['title' => 'MBA Admission IPU (Code 101)', 'url' => '/mba-admission-ip-university.php', 'desc' => 'MBA admission via CAT/CMAT/CET — companion 2-year PG path'],
  ['title' => 'LL.M. Admission (Code 112)', 'url' => '/llm-admission-ipu.php', 'desc' => '1-year master of law via CLAT-PG at USLLS Dwarka'],
  ['title' => ('M.Tech Admission IPU ' . ADM_YEAR), 'url' => '/mtech-admission-ipu.php', 'desc' => 'M.Tech specialisations, GATE eligibility and fee structure at GGSIPU'],
  ['title' => ('IPU Admission Guide ' . ADM_YEAR), 'url' => '/ipu-admission-guide.php', 'desc' => ('Master guide for all IPU UG and PG courses ' . ADM_YEAR)]
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
