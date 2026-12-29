<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>B.Arch Admission in IP University <?= ADM_YEAR ?> | NATA, Eligibility &amp; Colleges</title>
<meta name="description" content="B.Arch admission in IPU <?= ADM_YEAR ?> through NATA (Programme Code 100): eligibility, colleges, fees and the admission process. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/barch-admission-ipu.php">

<!-- Open Graph -->
<meta property="og:title" content="B.Arch Admission in IP University <?= ADM_YEAR ?> | NATA, Eligibility &amp; Colleges">
<meta property="og:description" content="B.Arch admission in IPU <?= ADM_YEAR ?> through NATA (Programme Code 100): eligibility, colleges, fees and the admission process. Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/barch-admission-ipu.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="B.Arch Admission in IP University <?= ADM_YEAR ?> | NATA, Eligibility &amp; Colleges">
<meta name="twitter:description" content="B.Arch admission in IPU <?= ADM_YEAR ?> through NATA (Programme Code 100): eligibility, colleges, fees and the admission process. Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "B.Arch Admission in IP University <?= ADM_YEAR ?> | NATA, Eligibility & Colleges",
  "description": "Complete guide to B.Arch admission at Guru Gobind Singh Indraprastha University (Programme Code 100) via NATA only — the University does not conduct its own CET for B.Arch. Eligibility (Physics + Mathematics + one of Chemistry/Biology/Tech-Vocational/CS/IT/IP/Engineering Graphics/Business Studies at 45% aggregate), colleges and career scope.",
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
  "name": "B.Arch at IPU",
  "description": "Bachelor of Architecture programme at colleges affiliated to Guru Gobind Singh Indraprastha University Delhi",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University"
  }
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['B.Arch Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("B.Arch Admission in IP University " . ADM_YEAR);
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['B.Arch Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-04-06';
include __DIR__ . '/include/components/page-hero.php';
?>

<!-- Content -->
<div class="ipu-body">

  <div class="ipu-body__intro">
<?php require_once __DIR__ . '/include/components/official-tables.php'; off_session_note(''); ?>
  <!-- AI Summary -->
  <section id="ai-summary" style="background:#f0f7ff;border-left:4px solid #1a3a9c;padding:20px 24px;border-radius:0 8px 8px 0;margin-bottom:32px">
    <p style="font-weight:700;color:#0d1b6e;margin-bottom:8px">AI Summary</p>
    <p style="margin:0;color:#4a5568;font-size:15px">B.Arch (Bachelor of Architecture) at IPU is a 5-year professional degree programme (Programme Code 100). Admission is based on NATA (National Aptitude Test in Architecture) only &mdash; per UG Brochure 2026-27 Ch 2 p.31, &ldquo;there shall be no CET conducted by the University for Admissions to B.Arch Programme.&rdquo; NATA is followed by IPU centralised counselling. The programme covers architectural design, structural engineering, building construction, urban planning, and sustainability. Graduates can register with the Council of Architecture and practise as licensed architects.</p>
  </section>
  <h2>B.Arch Admission in IP University <?= ADM_YEAR ?> &ndash; Complete Guide</h2>

  <p>The Bachelor of Architecture (B.Arch) at Guru Gobind Singh Indraprastha University (GGSIPU) is a 5-year professional degree programme (Programme Code 100) that prepares students for careers in architecture, urban design, and construction. B.Arch admission is based on <strong>NATA (National Aptitude Test in Architecture)</strong> only — the University does NOT conduct its own CET for B.Arch (UG Brochure 2026-27 Ch 2 p.31). NATA is followed by centralised IPU counselling.</p>

  <p>Thinking about pursuing B.Arch at IPU? Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free expert guidance on the admission process, NATA preparation, and college selection.</p>

  
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php $cta_card = true; include 'include/components/cta-strip.php'; ?>
<h2>Why Choose B.Arch at IPU?</h2>
  <p>Studying architecture at an IPU-affiliated college offers several advantages:</p>
  <ul>
    <li><strong>Council of Architecture approved:</strong> IPU B.Arch programmes are approved by the Council of Architecture (CoA), making graduates eligible for professional registration and practice.</li>
    <li><strong>Location advantage:</strong> Studying in Delhi provides exposure to diverse architectural styles &mdash; from Mughal heritage monuments to modern sustainable buildings and smart city projects.</li>
    <li><strong>Affordable education:</strong> Compared to private architecture colleges, IPU-affiliated institutions offer competitive fee structures.</li>
    <li><strong>Industry exposure:</strong> Proximity to leading architecture firms, construction companies, and government planning bodies in Delhi NCR provides excellent internship and placement opportunities.</li>
    <li><strong>Comprehensive curriculum:</strong> The 5-year programme blends design thinking, engineering principles, environmental sustainability, and professional practice.</li>
  </ul>

  <h2>B.Arch Eligibility Criteria at IPU <?= ADM_YEAR ?></h2>
  <p>To be eligible for B.Arch admission at IPU, candidates must meet the following requirements:</p>
  <ul>
    <li><strong>Educational qualification:</strong> 10+2 pass with Physics, Chemistry, and Mathematics from a recognised board.</li>
    <li><strong>Minimum marks:</strong> 45% aggregate in Class 12 with Physics + Mathematics compulsory plus one of Chemistry / Biology / Biotechnology / Technical Vocational / Computer Science / IT / Informatics Practices / Engineering Graphics / Business Studies (per UG Brochure 2026-27 Ch 2 p.31). 10+3 diploma route also accepted with Mathematics at 45%.</li>
    <li><strong>Entrance exam:</strong> Valid NATA <?= ADM_YEAR ?> score (sole entrance — no IPU CET, no JEE Main Paper 2 for IPU B.Arch).</li>
    <li><strong>Age requirement:</strong> Minimum 17 years of age as on 31st December of the admission year.</li>
    <li><strong>Diploma holders:</strong> Candidates with a 10+3 Diploma (with Mathematics) recognised by AICTE/State Board are also eligible.</li>
  </ul>

  <h2>Detailed Eligibility (Programme Code 100)</h2>
  <ul>
    <li>Class 12 with Physics + Math + 1-of-{Chem/Bio/Tech-Voc/CS/IT/IP/Engg-Graphics/Bus-Studies} &mdash; minimum <strong>45% aggregate</strong></li>
    <li>OR a 10+3 Diploma with Mathematics with minimum 45%</li>
    <li><strong>Council of Architecture (CoA) registration</strong> is mandatory after admission</li>
    <li>Minimum age: 17 years</li>
  </ul>

  <h2>Entrance Test &mdash; NATA (Sole Entrance)</h2>
  <p>Admission is based on a valid <strong>NATA <?= ADM_YEAR ?></strong> score. GGSIPU does not accept JEE Main Paper 2 for B.Arch.</p>

  <h2>Affiliated B.Arch Colleges (3 under IPU)</h2>
  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">College</th>
        <th style="padding:10px 14px;text-align:left">Location</th>
        <th style="padding:10px 14px;text-align:left">Seats</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">MBS School of Planning &amp; Architecture</td><td style="padding:10px 14px">Sec-9, Dwarka</td><td style="padding:10px 14px">120</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Vastu Kala Academy</td><td style="padding:10px 14px">9/1 Aruna Asaf Ali Marg, New Delhi</td><td style="padding:10px 14px">60</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">University School of Architecture &amp; Planning (USAP)</td><td style="padding:10px 14px">East Delhi Campus, Surajmal Vihar</td><td style="padding:10px 14px">120</td></tr>
    </tbody>
  </table>
  </div>

  <h2>Fee Structure 2026-27 (USAP B.Arch &mdash; 5 year)</h2>
  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">Year</th>
        <th style="padding:10px 14px;text-align:left">Tuition Fee (Rs.)</th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Year 1</td><td style="padding:10px 14px">1,69,400</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Year 2</td><td style="padding:10px 14px">1,86,340</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Year 3</td><td style="padding:10px 14px">2,04,974</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 14px">Year 4</td><td style="padding:10px 14px">2,25,471</td></tr>
      <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 14px">Year 5</td><td style="padding:10px 14px">~2,48,019</td></tr>
    </tbody>
  </table>
  </div>

  <p>Plus University Charges of Rs. 20,000/year and other charges (Examination, Innovation &amp; Incubation, Development &amp; Infrastructure). <strong>Total Year 1 (approx):</strong> Rs. 2,04,900.</p>

  <h2>Refund Policy (UGC Norms)</h2>
<?php $refund_brochure = 'ug'; include __DIR__ . '/include/components/refund-rules.php'; ?>

  <p style="font-size:13px;color:#666;margin-top:8px"><em>Source: Official GGSIPU UG Admission Brochure 2026-27 (Ch 2 p.31, Ch 14 fee structure). Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free B.Arch admission guidance.</em></p>

  <h2>B.Arch Admission Process at IPU <?= ADM_YEAR ?></h2>
  <p>The B.Arch admission process at IPU follows these steps:</p>
  <ol>
    <li><strong>Appear for NATA <?= ADM_YEAR ?>:</strong> Register for and appear in NATA (conducted by the Council of Architecture). NATA tests drawing, aesthetic sensitivity, observation skills and architectural awareness. NATA is the sole entrance accepted by GGSIPU for B.Arch admission.</li>
    <li><strong>Register on IPU portal:</strong> After results are declared, register on the official IPU website (ipu.ac.in) for centralised counselling.</li>
    <li><strong>Document verification:</strong> Upload your Class 12 marksheet, NATA/JEE scorecard, and other required documents.</li>
    <li><strong>Fill college preferences:</strong> Select your preferred B.Arch college during the choice-filling window.</li>
    <li><strong>Seat allotment &amp; reporting:</strong> IPU allocates seats based on your NATA/JEE score, preferences, and reservation category through multiple counselling rounds. Report to the allotted college with original documents and fee payment.</li>
  </ol>

  <h2>About NATA <?= ADM_YEAR ?></h2>
  <p>NATA is the sole entrance accepted by GGSIPU for B.Arch admission. Per the UG Brochure 2026-27 Ch 2 p.31, &ldquo;there shall be no CET conducted by the University for Admissions to B.Arch Programme&rdquo;; JEE Main Paper 2 is NOT accepted by IPU for B.Arch even though some other universities accept it.</p>
  <div style="overflow-x:auto">
  <table style="width:100%;border-collapse:collapse;margin:16px 0;min-width:500px">
    <thead>
      <tr style="background:#0d1b6e;color:#fff">
        <th style="padding:10px 14px;text-align:left">Feature</th>
        <th style="padding:10px 14px;text-align:left">NATA <?= ADM_YEAR ?></th>
      </tr>
    </thead>
    <tbody>
      <tr style="border-bottom:1px solid #e2e8f0">
        <td style="padding:10px 14px">Conducting body</td>
        <td style="padding:10px 14px">Council of Architecture (CoA)</td>
      </tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff">
        <td style="padding:10px 14px">Focus areas</td>
        <td style="padding:10px 14px">Drawing, aesthetic sensitivity, observation, architectural awareness</td>
      </tr>
      <tr style="border-bottom:1px solid #e2e8f0">
        <td style="padding:10px 14px">Attempts per year</td>
        <td style="padding:10px 14px">2 attempts (best score considered)</td>
      </tr>
      <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff">
        <td style="padding:10px 14px">Accepted at IPU?</td>
        <td style="padding:10px 14px">Yes — sole entrance for IPU B.Arch (Code 100)</td>
      </tr>
    </tbody>
  </table>
  </div>

  <p><strong>Tip:</strong> Register for NATA early and prepare both attempts to maximise your best score. Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for guidance on NATA preparation and IPU counselling.</p>

  <h2>B.Arch Curriculum at IPU &ndash; What You Will Study</h2>
  <p>The 5-year B.Arch programme at IPU is divided into 10 semesters. The curriculum covers:</p>
  <ul>
    <li><strong>Architectural Design:</strong> The core of the programme &mdash; design studios where you develop projects from concept to detailed drawings, progressing from small structures to complex buildings and urban spaces.</li>
    <li><strong>Building Construction &amp; Materials:</strong> Study construction techniques, building materials, structural systems, plumbing, electrical systems, and sustainable construction practices.</li>
    <li><strong>Structural Engineering:</strong> Mechanics, structural analysis, and design of RCC, steel, and timber structures.</li>
    <li><strong>History of Architecture:</strong> Study architectural heritage from ancient civilisations to modern movements including Indian, Islamic, Gothic, Renaissance, and contemporary architecture.</li>
    <li><strong>Urban Planning &amp; Landscape:</strong> Town planning, urban design, landscape architecture, and housing.</li>
    <li><strong>Building Services:</strong> HVAC, acoustics, lighting, fire safety, and green building technologies.</li>
    <li><strong>Computer-Aided Design:</strong> AutoCAD, Revit, SketchUp, 3ds Max, and BIM (Building Information Modelling).</li>
    <li><strong>Professional Practice:</strong> Architectural firm management, contracts, building bylaws, and professional ethics.</li>
    <li><strong>Thesis &amp; internship:</strong> Final year includes a thesis project and mandatory practical training at an architecture firm.</li>
  </ul>

  <h2>Career Scope After B.Arch from IPU</h2>
  <p>B.Arch graduates from IPU have diverse career opportunities:</p>
  <ul>
    <li><strong>Licensed architect:</strong> Register with the Council of Architecture and practise as a professional architect &mdash; design buildings, homes, offices, and public spaces.</li>
    <li><strong>Urban planner:</strong> Work with municipal corporations, smart city projects, and urban development authorities on city planning and infrastructure.</li>
    <li><strong>Interior designer:</strong> Specialise in interior design for residential, commercial, or hospitality projects.</li>
    <li><strong>Construction management:</strong> Oversee building projects as a project manager at construction firms and real estate companies.</li>
    <li><strong>Landscape architect:</strong> Design outdoor spaces, parks, gardens, and campus landscapes.</li>
    <li><strong>Higher studies:</strong> Pursue M.Arch, M.Plan, or MBA in Construction Management from top universities in India or abroad.</li>
    <li><strong>Government jobs:</strong> Roles in CPWD, state PWDs, NBCC, DDA, and other government agencies.</li>
    <li><strong>Salary:</strong> we could not find a dated GGSIPU figure for B.Arch, so we do not quote one. Ask each college for last year's list of students placed and the median offer.</li>
  </ul>

  <p>B.Arch at IPU gives you a Council of Architecture-approved degree in the national capital, with excellent exposure to both heritage and contemporary architecture. For personalised admission guidance, call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free expert counselling.</p>
  </div>

</div>

<!-- CTA Strip -->
<?php $cta_heading = "Need Help With B.Arch Admission at IPU?"; $cta_subtext = "Get free expert counselling on NATA preparation, college selection and admission strategy"; include 'include/components/cta-strip.php'; ?>

<!-- FAQ Section -->
<?php
$faqs = [
  ['question' => 'What entrance exam is required for B.Arch admission at IPU?', 'answer' => 'B.Arch admission at IPU (Programme Code 100) is based on NATA (National Aptitude Test in Architecture) only. Per UG Brochure 2026-27 Ch 2 p.31, GGSIPU does NOT conduct its own CET for B.Arch and does NOT accept JEE Main Paper 2 — NATA is the sole entrance.'],
  ['question' => 'What is the eligibility for B.Arch at IPU?', 'answer' => ('You need 10+2 pass with Physics + Mathematics compulsory plus one of Chemistry / Biology / Biotechnology / Technical Vocational / Computer Science / IT / Informatics Practices / Engineering Graphics / Business Studies at minimum 45% aggregate (or 10+3 diploma with Mathematics at 45%). You also need a valid NATA ' . ADM_YEAR . ' score and minimum age 17 years as on 31st December of the admission year. Source: UG Brochure 2026-27 Ch 2 p.31.')],
  ['question' => 'What is the duration of B.Arch at IPU?', 'answer' => 'B.Arch at IPU is a 5-year (10 semesters) full-time professional degree programme approved by the Council of Architecture. It includes mandatory practical training at an architecture firm.'],
  ['question' => 'Can I practise as an architect after B.Arch from IPU?', 'answer' => 'Yes. B.Arch from IPU-affiliated colleges is approved by the Council of Architecture. After completing your degree, you can register with CoA and practise as a licensed architect in India.'],
  ['question' => 'What is the fee for B.Arch at IPU colleges?', 'answer' => 'B.Arch fees vary by college. IPU-affiliated architecture colleges typically charge between Rs 1-2 lakh per year. Call 9899991342 for the latest fee details and college-specific information.']
];
include 'include/components/faq-section.php';
?>

<!-- Related Pages -->
<?php
$related_pages = [
  ['title' => 'MBS College Dwarka Admission', 'url' => '/mbs-college-admission.php', 'desc' => 'B.Arch, B.Tech, BBA, BCA and B.Com Hons at MBS College, Dwarka'],
  ['title' => ('IPU Colleges List ' . ADM_YEAR), 'url' => '/ipu-colleges-list.php', 'desc' => 'Complete list of all 60+ colleges affiliated to GGSIPU'],
  ['title' => ('IPU B.Tech Admission ' . ADM_YEAR), 'url' => '/IPU-B-Tech-admission-2026.php', 'desc' => 'B.Tech admission process via JEE Main at GGSIPU'],
  ['title' => 'Top B.Tech Colleges in Delhi', 'url' => '/top-btech-colleges-delhi.php', 'desc' => 'Compare the best engineering colleges under IPU in Delhi'],
  ['title' => ('IPU Admission Guide ' . ADM_YEAR), 'url' => '/ipu-admission-guide.php', 'desc' => 'Master guide for all IPU courses and admission process']
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>