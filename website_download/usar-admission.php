<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>USAR IPU Delhi <?= ADM_YEAR ?> – Admission, Cutoff & Placements</title>
<meta name="description" content="USAR IPU Delhi: dual-degree B.Tech/M.Tech in AI&DS, AI&ML, IIOT and A&R with 132 seats each. Cutoff, placements and admission process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/usar-admission.php">

<!-- Open Graph -->
<meta property="og:title" content="USAR IPU Admission <?= ADM_YEAR ?> – Automation & Design Dual-Degree Courses">
<meta property="og:description" content="University School of Automation & Design (USAR) — IPU's dual-degree (B.Tech/M.Tech) programmes in AI&DS, AI&ML, IIOT, A&R. Per UG Brochure 2026-27 Ch 13 SN 14.">
<meta property="og:url" content="https://ipu.co.in/usar-admission.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="USAR IPU Admission <?= ADM_YEAR ?> – Automation & Design Dual-Degree Courses">
<meta name="twitter:description" content="University School of Automation & Design (USAR) — IPU's 4 dual-degree programmes per UG Brochure 2026-27 Ch 13.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "USAR IPU Admission <?= ADM_YEAR ?> – Automation & Design Dual-Degree Courses",
  "description": "Complete guide to USAR (University School of Automation & Design) admission under IPU including the four B.Tech/M.Tech Dual-Degree programmes (AI&DS, AI&ML, IIOT, A&R) per UG Brochure 2026-27 Ch 13 SN 14.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-03-24",
  "dateModified": "2026-03-24"
}
</script>

<!-- Course Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "B.Tech/M.Tech Dual-Degree at USAR, IPU",
  "description": "Five-year B.Tech/M.Tech Dual-Degree programmes (AI&DS, AI&ML, IIOT, A&R) at USAR (University School of Automation & Design) under GGSIPU Delhi, per UG Brochure 2026-27 Ch 13 SN 14",
  "provider": {
    "@type": "EducationalOrganization",
    "name": "University School of Automation & Design (USAR)",
    "parentOrganization": {"@type": "CollegeOrUniversity", "name": "Guru Gobind Singh Indraprastha University"}
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USAR Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = ("USAR IPU Admission " . ADM_YEAR . " – Courses, Cutoff & Placements");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['USAR Admission', '']];
$hero_call_label = 'Call about USAR admission';
$hero_show_form = false;
$hero_show_enquire = true;
$show_trust_bar = false;
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">

  <!-- AI Summary -->
  <section id="ai-summary" style="background:#f0f7ff;border-left:4px solid #1a3a9c;padding:20px 24px;border-radius:0 8px 8px 0;margin-bottom:32px">
    <p style="font-weight:700;color:#0d1b6e;margin-bottom:8px">AI Summary</p>
    <p style="margin:0;color:#4a5568;font-size:15px">USAR (University School of Automation & Design) is a constituent school of GGSIPU per UG Brochure 2026-27 Ch 13 SN 14. It offers four <strong>B.Tech/M.Tech Dual-Degree programmes</strong> (132 seats each) — AI & Data Science, AI & Machine Learning, Industrial IoT (IIOT), and Automation & Robotics — plus a PG Diploma in Cyber Security, Cyber Disaster & Block-Chain Technology (60 seats). Admission to the dual-degrees is through <strong>JEE Main Paper-I</strong> per Programme Code 131 in Table 1.1. USAR is known for specialised robotics labs and growing industry partnerships.</p>
  </section>
  <?php $last_updated = '2026-12-27'; include 'include/components/last-updated.php'; ?>

  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
  <h2>USAR IPU Admission <?= ADM_YEAR ?> – Complete Guide</h2>

  <p>The University School of Automation & Design (USAR) is one of the specialised constituent schools of Guru Gobind Singh Indraprastha University, listed at Sr. No. 14 in UG Brochure 2026-27 Ch 13. Located on the GGSIPU East Delhi campus (Surajmal Vihar), USAR focuses on emerging fields like AI, machine learning, IoT, robotics and automation through 5-year B.Tech/M.Tech Dual-Degree programmes — disciplines in high demand across technology, manufacturing and defence sectors. For personalised admission advice, call <a href="tel:+919899991342">9899991342</a> for free guidance.</p>

  <h2>About USAR – IPU's Automation & Design School</h2>
  <p>USAR was established to meet the growing industry demand for engineers skilled in AI, data science, IoT, robotics and automation. As a university school, it benefits from direct IPU management, access to campus infrastructure, and competitive tuition fees compared to private colleges. The 5-year B.Tech/M.Tech Dual-Degree format gives students an automatic master's qualification, valued highly in research and PSU roles.</p>
  <p>The school is equipped with dedicated robotics labs, PLC/SCADA training setups, industrial automation labs, and IoT research facilities. Faculty members are actively involved in research funded by DST, AICTE, and other government bodies.</p>

  <h2>Courses Offered at USAR</h2>
  <div class="ipu-tablewrap" style="margin-bottom:24px">
  <table style="width:100%;border-collapse:collapse">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">Programme</th>
        <th style="padding:10px 14px;text-align:left">Duration</th>
        <th style="padding:10px 14px;text-align:left">Seats (Approx)</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">B.Tech/M.Tech Dual-Degree (AI &amp; Data Science)</td><td style="padding:10px 14px">5 Years (DD)</td><td style="padding:10px 14px">132</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">B.Tech/M.Tech Dual-Degree (AI &amp; Machine Learning)</td><td style="padding:10px 14px">5 Years (DD)</td><td style="padding:10px 14px">132</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">B.Tech/M.Tech Dual-Degree (Industrial IoT — IIOT)</td><td style="padding:10px 14px">5 Years (DD)</td><td style="padding:10px 14px">132</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">B.Tech/M.Tech Dual-Degree (Automation &amp; Robotics — A&amp;R)</td><td style="padding:10px 14px">5 Years (DD)</td><td style="padding:10px 14px">132</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">PG Diploma in Cyber Security, Cyber Disaster &amp; Block-Chain Technology</td><td style="padding:10px 14px">1 Year</td><td style="padding:10px 14px">60</td></tr>
    </tbody>
  </table>
  </div>

  <h2>USAR Admission Process <?= ADM_YEAR ?></h2>
  <p>The four B.Tech/M.Tech Dual-Degree programmes at USAR follow the standard GGSIPU counselling process based on <strong>JEE Main Paper-I scores</strong> per UG Brochure 2026-27 Table 1.1 (Programme Code 131). CUET (UG) is the second-priority pathway for vacant seats per Important Instruction #37. Step-by-step:</p>
  <ol>
    <li><strong>Appear for JEE Main <?= ADM_YEAR ?> (Paper-I)</strong> – NTA conducts JEE Main in January and April sessions.</li>
    <li><strong>Register for IPU Counselling</strong> – Complete online registration at ipu.ac.in after JEE results.</li>
    <li><strong>Fill Choices</strong> – Select USAR Dual-Degree streams in order of preference during the choice-filling window.</li>
    <li><strong>Seat Allotment</strong> – Allotment is based on JEE Main rank, category, and preferences. Vacant seats fill from CUET merit (Important Instruction #37).</li>
    <li><strong>Report to USAR</strong> – Complete document verification and fee payment on campus.</li>
  </ol>
  <p>The PG Diploma in Cyber Security/Disaster/Block-Chain follows a separate admission process (CET / merit-based) per the brochure. Confused about whether to choose USAR or USICT? Call <a href="tel:+919899991342">9899991342</a> for free counselling.</p>

  <h2>USAR JEE Main Cutoff 2026: Closing Ranks</h2>
  <p>GGSIPU publishes JEE Main ranks, not percentiles. These are the last ranks that got a general category seat in the 2026-27 counselling. A lower number is a better rank.</p>
<?php require_once __DIR__ . '/include/components/official-tables.php'; $usar_cut = off_cut()['btech']['usar']; uasort($usar_cut, fn($a, $b) => $a['d'][2][1] <=> $b['d'][2][1]); ?>
  <div style="overflow-x:auto">
  <table class="usar-cut" aria-label="USAR closing JEE Main ranks, 2026-27" style="width:100%;border-collapse:collapse;margin:16px 0;font-size:14px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
<?php foreach (['Branch', 'Delhi, round 1', 'Delhi, round 3', 'Outside Delhi, round 1', 'Outside Delhi, round 3'] as $th): ?>
        <th scope="col" style="padding:10px 8px;text-align:left"><?= $th ?></th>
<?php endforeach; ?>
      </tr>
    </thead>
    <tbody>
<?php foreach ($usar_cut as $branch => $e): ?>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 8px"><?= htmlspecialchars($branch) ?></td><?php foreach ([$e['d'][0], $e['d'][2], $e['o'][0], $e['o'][2]] as $c): ?><td style="padding:10px 8px"><?= off_inr($c[1]) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <p>OBC, SC, ST, EWS and defence seats close at different ranks, given in the same lists. Last year's ranks do not promise a seat in <?= ADM_YEAR ?>. Source: GGSIPU B.Tech cutoff lists 2026-27, <?= off_cut_src('btech') ?>.</p>

  <h2>Placements at USAR</h2>
  <p>The university's placement report for 2025-26 lists 252 USAR students placed with 30 companies. Infosys took 105 students and Accenture took 50. Other names on the list include Nagarro, Capgemini, OSTTRA, IBM Consulting and L&amp;T. Packages on the list run from Rs. 3.6 lakh to Rs. 11 lakh a year, and the highest is from Infosys. The report gives no overall average, so we do not quote one. Source: <a href="https://www.ipu.ac.in/Pubinfo2026/USARPlacrep2526.pdf" target="_blank" rel="noopener">GGSIPU report of placement 2025-26</a>.</p>

  <h2>Labs & Facilities</h2>
  <ul>
    <li>Dedicated Robotics Lab with industrial and mobile robots</li>
    <li>PLC/SCADA and Industrial Automation Lab</li>
    <li>IoT and Embedded Systems Lab</li>
    <li>Access to IPU central library and digital resources</li>
    <li>Hostel facilities on the main IPU campus</li>
    <li>Sports complex, cafeteria, and medical centre</li>
    <li>Active technical clubs and Robocon participation</li>
  </ul>

  <p>USAR is an excellent choice for students passionate about robotics and automation. For admission guidance, call <a href="tel:+919899991342">9899991342</a> today.</p>

<!-- CTA Strip -->
<?php $cta_card = true; $cta_heading = "Need Help with USAR Admission?"; $cta_subtext = "Get free expert counselling on JEE Main cutoffs and USAR courses"; include 'include/components/cta-strip.php'; ?>

<!-- FAQ Section -->
<?php
$faqs = [
  ['question' => 'What courses does USAR IPU offer?', 'answer' => 'USAR (University School of Automation & Design) offers four 5-year B.Tech/M.Tech Dual-Degree programmes (132 seats each) per UG Brochure 2026-27 Ch 13 SN 14: (1) AI & Data Science, (2) AI & Machine Learning, (3) Industrial IoT (IIOT), (4) Automation & Robotics. It also offers a 1-year PG Diploma in Cyber Security, Cyber Disaster & Block-Chain Technology (60 seats).'],
  ['question' => 'What is the admission process for USAR?', 'answer' => 'Dual-Degree admission at USAR is through JEE Main Paper-I (Programme Code 131) per UG Brochure 2026-27 Table 1.1. CUET (UG) fills vacant seats per Important Instruction #37. Register on ipu.ac.in after JEE results, fill choices, and wait for seat allotment. Call 9899991342 for help.'],
  ['question' => 'What is the JEE Main cutoff for USAR?', 'answer' => 'GGSIPU publishes ranks, not percentiles. In round 3 of 2026, the general category closing JEE Main ranks for Delhi candidates were 1,45,022 for AI & Machine Learning, 1,53,574 for AI & Data Science, 2,29,858 for Industrial IoT and 2,31,186 for Automation & Robotics. For candidates from outside Delhi they were 77,234, 82,167, 1,02,273 and 99,699 in the same order.'],
  ['question' => 'How are placements at USAR IPU?', 'answer' => 'The university report for 2025-26 lists 252 USAR students placed with 30 companies, with packages from Rs. 3.6 lakh to Rs. 11 lakh a year. Infosys took 105 students and Accenture took 50. The report gives no overall average. The Dual-Degree (5-yr B.Tech + M.Tech) format gives students an automatic master\'s qualification valued highly in research roles.'],
  ['question' => 'Is USAR located on the main IPU campus?', 'answer' => 'USAR is a constituent school located on the GGSIPU East Delhi campus (Surajmal Vihar), separate from the main Dwarka Sec 16C campus where USICT is.']
];
include 'include/components/faq-details.php';

// B.Tech round-wise cutoff table (2025-26 GGSIPU counselling)
$cutoff_institute = 'University School of Automation & Design';
include 'include/components/btech-cutoff-rounds-table.php';
?>
  </div>

</div>

<!-- Related Pages -->
<?php
$related_pages = [
  ['title' => ('USICT IPU Admission ' . ADM_YEAR), 'url' => '/usict-admission.php', 'desc' => 'Admission guide for IPU\'s flagship engineering school USICT'],
  ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'Complete B.Tech admission guide with eligibility and counselling dates'],
  ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare top engineering colleges under IPU in Delhi']
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
