<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU BCA Admission <?= ADM_YEAR ?> | CET Eligibility, Fees, Colleges List</title>
<meta name="description" content="IP University BCA admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET for vacant seats. 50% in Class 12, fees, colleges and process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/bca-admission-ipu.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU BCA Admission <?= ADM_YEAR ?> | CET Eligibility, Fees, Colleges List">
<meta property="og:description" content="IP University BCA admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET for vacant seats. 50% in Class 12, fees, colleges and process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/bca-admission-ipu.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU BCA Admission <?= ADM_YEAR ?> | CET Eligibility, Fees, Colleges List">
<meta name="twitter:description" content="IP University BCA admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET for vacant seats. 50% in Class 12, fees, colleges and process. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU BCA Admission <?= ADM_YEAR ?> | CET Eligibility, Fees, Colleges List",
  "description": "Complete guide to BCA admission at Guru Gobind Singh Indraprastha University including CUET process, top colleges, fees and career scope.",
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
  "name": "BCA at IPU",
  "description": "Bachelor of Computer Applications programme at colleges affiliated to Guru Gobind Singh Indraprastha University Delhi",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University"
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['BCA Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("BCA Admission in IP University " . ADM_YEAR);
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['BCA Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-05-05';
include __DIR__ . '/include/components/page-hero.php';
?>

<!-- Content -->
<div class="ipu-body">

  <div class="ipu-body__intro">
<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note('cet'); ?>
  <!-- AI Summary -->
  <section id="ai-summary" style="background:#f0f7ff;border-left:4px solid #1a3a9c;padding:20px 24px;border-radius:0 8px 8px 0;margin-bottom:32px">
    <p style="font-weight:700;color:#0d1b6e;margin-bottom:8px">AI Summary</p>
    <p style="margin:0;color:#4a5568;font-size:15px">BCA (Bachelor of Computer Applications) at IPU is a 4-year undergraduate programme (Programme Code 114, NEP 2020 four-year UG framework) focused on computer science and software development. Admission priority per UG Brochure 2026-27 Table 1.1: <strong>1. GGSIPU CET</strong> / <strong>2. CUET#</strong> (CUET fills vacant seats per Important Instruction #37), followed by IPU centralised counselling. Top BCA colleges under IPU include JIMS Rohini, MAIMS Rohini, and IITM Janakpuri. The programme prepares students for IT careers or higher studies like MCA.</p>
  </section>
  <!-- AI Summary (sourced from GGSIPU UG Admission Brochure 2026-27) -->
  <section id="ai-summary" style="display:none">
  <p>BCA admission at Guru Gobind Singh Indraprastha University (GGSIPU / IP University) is offered for 2026-27 at 30+ affiliated colleges in Delhi NCR with a combined intake of approximately 3,500+ seats; BCA is not offered at any on-campus University School of Studies. The largest single-college intake is at VIPS-TC Pitampura (300 seats — 180 Shift 1 + 120 Shift 2), followed by Maharaja Surajmal Institute Janakpuri (240) and IITM Innovation Janakpuri (240). Admission priority is <strong>1. GGSIPU CET</strong> / <strong>2. CUET#</strong> (per UG Brochure 2026-27 Table 1.1; CUET fills vacant seats per Important Instruction #37), followed by centralised online counselling at ipu.ac.in. Affiliated colleges charge Rs. 70,000-1,20,000/year tuition per the 6th SFRC Delhi Gazette Notification dated 14.07.2025. Eligibility: Class 12 pass with Mathematics OR Computer Science OR any subject related to Computer Science, min 50% aggregate with English pass (45% reserved). The BCA programme is 4 years (Code 114) under NEP 2020. For free admission counselling call 9899991342.</p>
  </section>

  <h2>BCA Admission in IP University <?= ADM_YEAR ?> &ndash; Complete Guide</h2>

  <p>The Bachelor of Computer Applications (BCA) is one of the most popular undergraduate programmes at Guru Gobind Singh Indraprastha University (GGSIPU). This <strong>4-year degree programme (Programme Code 114, NEP 2020 four-year UG framework)</strong> is ideal for students who want to build a career in information technology, software development, or data science without pursuing a B.Tech. IPU BCA admission priority per the UG Brochure 2026-27 is <strong>1. GGSIPU CET</strong> followed by <strong>2. CUET#</strong> (which fills vacant seats per Important Instruction #37), then centralised IPU counselling.</p>

  <p>If you are planning to apply for BCA at IPU, call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free expert guidance on college selection and the admission process.</p>
  <p style="margin-top:12px">First-timer to GGSIPU admissions? Read the <a href="/GGSIPU-counselling-for-B-Tech-admission.php">IPU Counselling &mdash; Step by Step</a> for the full round-wise walkthrough.</p>

  
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Why Choose BCA at IPU?</h2>
  <p>IPU's BCA programme stands out for several reasons:</p>
  <ul>
    <li><strong>Industry-relevant curriculum:</strong> The syllabus covers programming languages (C, C++, Java, Python), database management, web development, data structures, operating systems, and emerging technologies like AI and cloud computing.</li>
    <li><strong>Affordable fees:</strong> Compared to private universities, IPU-affiliated colleges offer BCA at competitive fee structures while maintaining high academic standards.</li>
    <li><strong>Strong placement support:</strong> Top IPU BCA colleges have dedicated placement cells with connections to IT companies across Delhi NCR.</li>
    <li><strong>Gateway to MCA:</strong> A BCA degree from IPU is an excellent foundation for pursuing MCA (Master of Computer Applications) at top universities.</li>
  </ul>

  <h2>BCA Eligibility Criteria at IPU <?= ADM_YEAR ?></h2>
  <p>To be eligible for BCA admission at IPU, candidates must meet the following requirements:</p>
  <ul>
    <li><strong>Educational qualification:</strong> 10+2 pass from a recognised board with Mathematics OR Computer Science OR any subject related to Computer Science (e.g. Informatics Practices) as one of the subjects.</li>
    <li><strong>Minimum marks:</strong> 50% aggregate in Class 12 with English pass (45% for reserved categories) — per UG Brochure 2026-27 Ch 2 p.35.</li>
    <li><strong>Entrance exam:</strong> Valid GGSIPU CET (BCA) score (primary) or CUET (UG) score for the vacant-seat round.</li>
    <li><strong>Age limit:</strong> No upper age limit for BCA admission at IPU.</li>
  </ul>

  <h2>Detailed Eligibility (Programme Code 114)</h2>
  <ul>
    <li>Class 12 with <strong>Mathematics OR Computer Science OR Information Technology</strong> as one subject &mdash; minimum 50% aggregate (45% for SC/ST)</li>
    <li>No upper age limit</li>
    <li>Final year Class 12 students appearing for board exams are eligible (provisional admission)</li>
  </ul>

  <h2>Entrance Test &mdash; GGSIPU CET (Primary) / CUET (Vacant-Seat Fallback)</h2>
  <p>BCA admission priority per UG Brochure 2026-27 Table 1.1 is <strong>1. GGSIPU CET</strong> (primary) followed by <strong>2. CUET#</strong> (vacant-seat fallback per Important Instruction #37). The GGSIPU CET (BCA) paper structure: English Language &amp; Comprehension (15%), Mathematics (30%), Computer Awareness (30%), General Knowledge — IT &amp; Science Related (25%). For CUET-qualified candidates, the recommended CUET subject combination is:</p>
  <ul>
    <li>Section IA: English (Code 101)</li>
    <li>Section II: Mathematics / Applied Mathematics (Code 319)</li>
    <li>Section III: General Aptitude Test (Code 501)</li>
  </ul>

  <h2>Fee Structure 2026-27 (Affiliated Colleges)</h2>
  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">Fee Component</th>
        <th style="padding:10px 14px;text-align:left">Amount (Rs.)</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Annual Tuition Fee Range</td><td style="padding:10px 14px">80,000 &ndash; 1,50,000</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">University Charges per year</td><td style="padding:10px 14px">20,000</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Examination Fee per year</td><td style="padding:10px 14px">3,000</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px"><strong>Total Year 1 (approx)</strong></td><td style="padding:10px 14px"><strong>1,03,000 &ndash; 1,73,000</strong></td></tr>
    </tbody>
  </table>
  </div>

  <h2>Refund Policy (UGC Norms)</h2>
<?php $refund_brochure = 'ug'; include __DIR__ . '/include/components/refund-rules.php'; ?>

  <p style="font-size:13px;color:#666;margin-top:8px"><em>Source: Official GGSIPU UG Admission Brochure 2026-27 (Ch 2 p.35 eligibility, Table 1.1 entrance priority, Ch 14 fee structure). Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free BCA admission guidance.</em></p>

  <h2>BCA Admission Process at IPU <?= ADM_YEAR ?></h2>
  <p>The BCA admission process at IPU follows these steps:</p>
  <ol>
    <li><strong>Appear for GGSIPU CET (primary):</strong> Register and appear for the GGSIPU CET (BCA) conducted by the University. CUET (UG) is also accepted as the second-priority pathway for the vacant-seat round.</li>
    <li><strong>Register on IPU portal:</strong> After CET / CUET results are declared, register on the official IPU website (ipu.ac.in) for centralised counselling.</li>
    <li><strong>Fill college preferences:</strong> List your preferred BCA colleges in order of priority during the choice-filling window.</li>
    <li><strong>Seat allotment:</strong> IPU allocates seats based on your CET / CUET score, preferences, and seat availability through multiple counselling rounds.</li>
    <li><strong>Report to college:</strong> Pay the admission fee and complete document verification at the allotted college.</li>
  </ol>

  <h2>Top BCA Colleges Under IPU <?= ADM_YEAR ?></h2>
  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">College Name</th>
        <th style="padding:10px 14px;text-align:left">Location</th>
        <th style="padding:10px 14px;text-align:left">Highlights</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0">
        <td style="padding:10px 14px"><a href="/ipu-colleges-list.php#jims">JIMS (Jagan Institute of Management Studies)</a></td>
        <td style="padding:10px 14px">Rohini</td>
        <td style="padding:10px 14px">Strong IT placements, modern labs, industry collaborations</td>
      </tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff">
        <td style="padding:10px 14px"><a href="/ipu-colleges-list.php#maims">MAIMS (Maharaja Agrasen Institute of Management Studies)</a></td>
        <td style="padding:10px 14px">Rohini</td>
        <td style="padding:10px 14px">Well-established campus, good faculty, active coding culture</td>
      </tr>
      <tr style="border-bottom:1px solid #e2e8f0">
        <td style="padding:10px 14px"><a href="/ipu-colleges-list.php#iitm">IITM (Institute of Information Technology &amp; Management)</a></td>
        <td style="padding:10px 14px">Janakpuri</td>
        <td style="padding:10px 14px">Practical-oriented approach, decent placement record</td>
      </tr>
    </tbody>
  </table>
  </div>

  <p>Not sure which BCA college is right for you? Call <a href="tel:+919899991342"><strong>9899991342</strong></a> &mdash; our experts will recommend the best college based on your CUET score and preferences.</p>

  <h2>BCA Curriculum at IPU &ndash; What You Will Study</h2>
  <p>The 4-year BCA programme at IPU is divided into 8 semesters under the NEP 2020 four-year UG framework with multiple exit options. The curriculum covers:</p>
  <ul>
    <li><strong>Core subjects:</strong> Programming in C, C++, Java, Python, Data Structures, DBMS, Operating Systems, Computer Networks, Software Engineering.</li>
    <li><strong>Web &amp; application development:</strong> HTML, CSS, JavaScript, PHP, Android development.</li>
    <li><strong>Mathematics:</strong> Discrete Mathematics, Statistics, Numerical Methods.</li>
    <li><strong>Emerging technologies:</strong> Cloud Computing, AI basics, Cyber Security fundamentals.</li>
    <li><strong>Project work:</strong> Final semester includes a major project and industrial training.</li>
  </ul>

  <h2>Career Scope After BCA from IPU</h2>
  <p>BCA graduates from IPU have multiple career paths:</p>
  <ul>
    <li><strong>Software development:</strong> Roles as junior developer, web developer, or application developer at IT firms.</li>
    <li><strong>Higher studies:</strong> Pursue MCA from top universities or MBA in IT management.</li>
    <li><strong>Government jobs:</strong> Eligible for SSC, bank, and other competitive exams that require a graduation degree.</li>
    <li><strong>Freelancing &amp; startups:</strong> Use your programming skills to freelance or build your own tech product.</li>
    <li><strong>Salary:</strong> we could not find a dated GGSIPU figure for BCA, so we do not quote one. Ask each college for last year's list of students placed and the median offer.</li>
  </ul>

  <p>The BCA programme at IPU gives you a solid foundation in computer science without the rigour of a 4-year B.Tech. If you are good at coding and interested in IT, this is an excellent choice. For personalised admission guidance, call <a href="tel:+919899991342"><strong>9899991342</strong></a>.</p>
  </div>

</div>

<!-- CTA Strip -->
<?php $cta_heading = "Need Help With BCA Admission at IPU?"; $cta_subtext = "Get free expert counselling on BCA colleges, CUET preparation and admission strategy"; include 'include/components/cta-strip.php'; ?>

<!-- FAQ Section (sourced from GGSIPU UG Admission Brochure 2026-27) -->
<?php
$faqs = [
  ['question' => 'Which colleges offer BCA under IPU 2026-27?', 'answer' => 'Per the GGSIPU UG Admission Brochure 2026-27 (Chapter 13), <strong>30+ affiliated colleges</strong> offer BCA — including <a href="vips-admission.php">VIPS Pitampura</a> (180+120), Maharaja Surajmal Institute Janakpuri (120+120), <a href="bcips-admission.php">Banarsidas Chandiwala (BCIPS)</a> (60), Tecnia Rohini (120+120), JIMS Rohini, JIMS Kalkaji, JIMS Vasant Kunj, IITM Janakpuri (120+120), IITM Innovation Janakpuri (120+120), <a href="maims-admission.php">MAIMS Rohini</a> (60), <a href="dspsr-admission.php">DSPSR Rohini</a> (50), Trinity Dwarka (60+60), KCC Greater Noida (120), MERI Janakpuri (60+60), Don Bosco Okhla (120), MBS College Dwarka (60), Echelon Faridabad (120), Sirifort Rohini (90+60), Lingayas Mandi, Kasturi Ram Narela, Kalka Institute Alaknanda, Ideal Karkardooma, Bharatiya Vidya Bhavan, Fairfield Bijwasan, Chanderprabhu Jain Narela (60+60), and more.'],
  ['question' => 'How many BCA seats does IPU offer in total?', 'answer' => 'The 2026-27 brochure shows roughly <strong>3,500+ BCA seats</strong> across affiliated IPU colleges (Shift 1 + Shift 2 combined). VIPS Pitampura is the single largest with 300 seats, followed by Maharaja Surajmal Institute (240) and IITM Janakpuri Innovation (240). Final sanctioned intake for 2026-27 is notified on ipu.ac.in before counselling.'],
  ['question' => 'What is the BCA fee at IPU colleges 2026-27?', 'answer' => 'BCA is offered <strong>only at affiliated colleges</strong> (not at the IPU campus). Per the 6th SFRC Delhi Gazette Notification (14.07.2025) referenced in Chapter 14 of the brochure, BCA tuition typically ranges from <strong>Rs. 70,000 to Rs. 1,20,000 per year</strong>, plus university charges (Rs. 20,000), exam fee (Rs. 3,000), innovation fee (Rs. 500), one-time alumni contribution (Rs. 2,000), and student welfare fee (Rs. 1,000) — adding ~Rs. 25,000-30,000 per year.'],
  ['question' => ('What is the eligibility & entrance for IPU BCA ' . ADM_YEAR . '?'), 'answer' => 'Class 12 (10+2) pass with <strong>Mathematics OR Computer Science OR any subject related to Computer Science</strong> (e.g. Informatics Practices) as one subject and minimum 50% aggregate with English pass (45% for SC/ST/defence/PwD) per UG Brochure 2026-27 Ch 2 p.35. The programme is 4 years (Code 114) under NEP 2020. Admission priority: <strong>1. GGSIPU CET</strong> / <strong>2. CUET#</strong> (Table 1.1) — CUET fills vacant seats per Important Instruction #37, followed by centralised online counselling at ipu.ac.in. Marks are not rounded off (Important Instruction #28).'],
  ['question' => 'Does IPU itself offer BCA at the university campus?', 'answer' => 'No — BCA is not offered at any University School of Studies (USS) on the GGSIPU Dwarka or East Delhi campus. It runs only at affiliated colleges. The on-campus equivalent is the integrated B.Tech/M.Tech (CSE/IT) at USIC&T (USICT) which requires JEE Main.'],
  ['question' => 'Which is the most affordable BCA college under IPU?', 'answer' => 'Kalka Institute, Kamal Institute and DIST have the lowest BCA tuition in the 2025-26 fee order, Rs. 67,300 a year. MSI, MERI, DSPSR and Kasturi Ram charge Rs. 86,400. Most other colleges charge Rs. 1,11,100 to Rs. 1,13,200. Call 9899991342 for college-wise fee comparisons updated to the 2026-27 SFRC notification.']
];
include 'include/components/faq-section.php';
?>

<!-- Related Pages -->
<?php
$related_pages = [
  ['title' => ('IPU Colleges List ' . ADM_YEAR), 'url' => '/ipu-colleges-list.php', 'desc' => 'Complete list of all 60+ colleges affiliated to GGSIPU'],
  ['title' => 'B.Com Admission at IPU', 'url' => '/bcom-admission-ipu.php', 'desc' => 'B.Com admission process, colleges and CUET cutoff at IPU'],
  ['title' => ('IPU BBA Admission ' . ADM_YEAR), 'url' => '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', 'desc' => 'BBA admission process, colleges and fees at GGSIPU'],
  ['title' => ('IPU Admission Guide ' . ADM_YEAR), 'url' => '/ipu-admission-guide.php', 'desc' => 'Master guide for all IPU courses and admission process']
];
include 'include/components/related-pages.php';
?>

<!-- Course Schema (BCA at GGSIPU) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Bachelor of Computer Applications (BCA) at Guru Gobind Singh Indraprastha University",
  "description": "4-year BCA programme offered at 30+ affiliated colleges under GGSIPU with combined intake of 3,500+ seats per the 2026-27 brochure (BCA is not offered at any on-campus University School of Studies). Admission via CUET (UG).",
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
    "priceSpecification": {"@type": "PriceSpecification", "price": "100000", "priceCurrency": "INR", "description": "Affiliated college tuition per annum 2026-27 (range Rs. 70,000-1,20,000)"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>