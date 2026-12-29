<?php require_once __DIR__ . '/include/season.php'; session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU B.Com (Hons) Admission <?= ADM_YEAR ?> | Fees, CET Cutoff, Best Colleges</title>
<meta name="description" content="IP University B.Com (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Eligibility, fees and top colleges (VIPS, MSI, MAIMS). Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/bcom-admission-ipu.php">

<!-- Open Graph -->
<meta property="og:title" content="IPU B.Com (Hons) Admission <?= ADM_YEAR ?> | Fees, CET Cutoff, Best Colleges">
<meta property="og:description" content="IP University B.Com (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Eligibility, fees and top colleges (VIPS, MSI, MAIMS). Call 9899991342.">
<meta property="og:url" content="https://ipu.co.in/bcom-admission-ipu.php">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU B.Com (Hons) Admission <?= ADM_YEAR ?> | Fees, CET Cutoff, Best Colleges">
<meta name="twitter:description" content="IP University B.Com (Hons) admission <?= ADM_YEAR ?>: GGSIPU CET first, then CUET. Eligibility, fees and top colleges (VIPS, MSI, MAIMS). Call 9899991342.">

<!-- Article Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "IPU B.Com (Hons) Admission <?= ADM_YEAR ?> | Fees, CET Cutoff, Best Colleges",
  "description": "B.Com (Hons) in GGSIPU: eligibility, GGSIPU CET and CUET, fees, 2026 cutoff and colleges.",
  "author": {"@type": "Organization", "name": "IPU Admission Guide"},
  "publisher": {"@type": "Organization", "name": "IPU Admission Guide", "url": "https://ipu.co.in"},
  "datePublished": "2026-03-24",
  "dateModified": "2026-12-27"
}
</script>

<?php
$breadcrumbs = [['Home', '/'], ['B.Com Admission', '']];
include 'include/components/breadcrumb-schema.php';
?>
<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<!-- Hero -->
<?php
$hero_h1 = ("IPU B.Com Admission " . ADM_YEAR . " – Colleges, Fees &amp; Cutoff");
$hero_breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['B.Com Admission', '']];
$breadcrumbs = $hero_breadcrumbs;
include 'include/components/breadcrumb-schema.php';   // hero-banner.php used to emit this; the guard skips it if already emitted
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about B.Com';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Com',
  'answer'  => 'B.Com (Hons) in IP University (GGSIPU) is a four-year course at USMS, the university\'s own school, and about 26 affiliated colleges, with around 2,100 seats. You need 50% in Class 12, in any stream, with a pass in English. Seats go by GGSIPU CET rank first, then CUET. Tuition is Rs. 60,600 to Rs. 1,09,800 a year at affiliated colleges.',
  'intro'   => '<p>The programme code is 146. You do not need to have taken Commerce in Class 12. The course covers accounting, taxation, business law, economics and finance, and suits students planning CA, CS, CMA or an MBA. First time? Read the <a href="/ipu-admission-guide.php">IP University admission guide</a>.</p>',
  'sections' => [
    ['eligibility', 'Eligibility', 'IPU B.Com eligibility', function () { off_session_note('cet'); ?>
<ul>
<li>50% in Class 12 with a pass in five subjects: one language and four electives.</li>
<li>A pass in English (core, elective or functional).</li>
<li>Any stream: Commerce, Science or Arts.</li>
<li>SC, ST, defence and PwD candidates need 45%. The brochure does not give this relaxation to OBC candidates.</li>
<li>If you are in Class 12 now, you can apply and show your marks later.</li>
</ul>
<?php }],
    ['process', 'Exam and process', 'IPU B.Com entrance exam and admission process', function () { ?>
<p>The merit list of the <strong>GGSIPU CET</strong> comes first. <strong>CUET UG</strong> is used only for the seats left after it. The 2026 CET paper had four parts:</p>
<?php off_table(['Part of the CET paper', 'Weight'], [['Data interpretation', '35%'], ['General English', '25%'], ['Logical reasoning', '25%'], ['General awareness', '15%']], 'GGSIPU CET for B.Com'); ?>
<ol>
<li>Take the CET, and CUET as a back-up (English, Accountancy and the General Test).</li>
<li>Register for counselling on the GGSIPU admission portal.</li>
<li>Fill your college choices in your true order of preference.</li>
<li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li>
</ol>
<p>More detail: <a href="/ipu-counselling.php">IPU counselling</a> and <a href="/cuet-bcom-admission-ipu.php">B.Com admission through CUET</a>.</p>
<?php }],
    ['fees', 'Fees', 'IPU B.Com fees', function () { off_table(['B.Com (Hons) at', 'Tuition a year', 'With yearly university charges'], [
    ['USMS, university campus (2026-27)', 'Rs. 1,21,000', 'Rs. 1,56,500 in year 1'],
    ['VIPS-TC, Institute of Innovation in Technology and Management (IITM)', 'Rs. 1,09,800', 'Rs. 1,34,300'],
    ['MAIMS, IITM, RDIAS, TIPS, JIMS Kalkaji', 'Rs. 1,07,800', 'Rs. 1,32,300'],
    ['MSI, DIAS, DSPSR, MERI', 'Rs. 80,500', 'Rs. 1,05,000'],
    ['Kamal Institute', 'Rs. 60,600', 'Rs. 85,100'],
], 'B.Com fees'); off_fee_note(); off_src('fee', 'uss'); ?>
<p><strong>Refunds:</strong> GGSIPU follows the UGC refund policy, and pays refunds after all counselling rounds are over. You must withdraw online within the dates in the counselling schedule.</p>
<?php }],
    ['strip', 'Questions about B.Com fees?', 'Ask us what each college will cost for all four years', 'Call about B.Com fees'],
    ['cutoff', 'Cutoff', 'IPU B.Com cutoff 2026', function () { off_cutoff_course('bcom', 'CET rank'); ?>
<p>Older rounds: <a href="/ipu-bcom-cutoff-2025.php">IPU B.Com cutoff</a>.</p>
<?php }],
    ['colleges', 'Colleges', 'B.Com colleges under IP University', function () { ?>
<p>VIPS-TC and MAIMS have the most B.Com seats, 240 each over two shifts.</p>
<?php off_colleges('bcom'); ?>
<p>For a ranked comparison, see <a href="/top-bcom-colleges-ipu.php">top B.Com colleges in IPU</a>.</p>
<?php }],
    ['strip', 'Which B.Com college can you get?', 'Tell us your CET rank or Class 12 marks, and we will suggest colleges', 'Call about B.Com'],
    ['management-quota', 'Management quota', 'B.Com management quota in IPU', '<p>Private colleges under IP University may fill up to 10% of their B.Com seats through the management quota, on a merit list made from Class 12 marks. For 2026-27, VIPS-TC and MAIMS have 24 such seats each, and IITM, Institute of Innovation in Technology and Management (IITM), MSI and RDIAS have 12 each. USMS and minority colleges have none, and JIMS Kalkaji has none this session.</p>
<p>Steps and dates: <a href="/IP-University-management-quota-admission-eligibility-criteria.php">management quota admission in IP University</a>.</p>'],
    ['after', null, 'What you can do after B.Com', '<ul>
<li><strong>CA, CS or CMA.</strong> Many students start the foundation level while in college.</li>
<li><strong>MBA.</strong> See <a href="/mba-admission-ip-university.php">MBA admission in IP University</a>.</li>
<li><strong>Jobs</strong> in accounts, audit, taxation, banking and insurance.</li>
<li><strong>M.Com</strong> or a specialised master\'s in finance.</li>
</ul>'],
  ],
  'faqs' => [
    ['question' => 'Is GGSIPU CET or CUET required for B.Com admission?', 'answer' => 'The GGSIPU CET (code 146) comes first. CUET UG scores are used only for seats left vacant after the CET merit list. Take both if you can.'],
    ['question' => 'What is the eligibility for B.Com at IPU?', 'answer' => 'You need 50% in Class 12 with a pass in five subjects, including English. Any stream is allowed. Marks are not rounded off, so 49.99% does not count as 50%.'],
    ['question' => 'What is the B.Com fee at IPU?', 'answer' => 'Affiliated colleges charge Rs. 60,600 to Rs. 1,09,800 a year in tuition under the 2025-26 fee order, plus Rs. 24,500 a year in university charges. USMS charges Rs. 1,21,000 tuition, or Rs. 1,56,500 in all for the first year (2026-27).'],
    ['question' => 'How many B.Com seats does IPU offer in total?', 'answer' => 'About 2,100 seats at 27 colleges in 2026-27, counting both shifts. VIPS-TC and MAIMS have 240 each. USMS has 60.'],
    ['question' => 'Which colleges offer B.Com (Hons) under IPU?', 'answer' => 'USMS on the university campus, and private colleges such as VIPS-TC, MAIMS, MSI, IITM, Institute of Innovation in Technology and Management (IITM), RDIAS, JIMS Kalkaji, DIAS and TIPS. The full list with seats and fees is on this page.'],
    ['question' => 'What was the B.Com cutoff in 2026?', 'answer' => 'For Delhi general students in round 3, USMS closed at CET rank 202, VIPS-TC at 538, MSI at 576 and MAIMS at 982 (first shift). These are from the official GGSIPU list.'],
    ['question' => 'Is IPU B.Com a three-year or four-year course?', 'answer' => 'It is a four-year honours course under the National Education Policy.'],
  ],
  'end' => ['Need help with B.Com admission?', 'College choice, CET preparation plan and choice filling', 'Call about B.Com'],
  'related' => [
    ['title' => 'IPU B.Com Cutoff', 'url' => '/ipu-bcom-cutoff-2025.php', 'desc' => 'Closing ranks by college and round'],
    ['title' => 'Top B.Com Colleges in IPU', 'url' => '/top-bcom-colleges-ipu.php', 'desc' => 'Compare the leading colleges'],
    ['title' => 'Management Quota in IPU', 'url' => '/IP-University-management-quota-admission-eligibility-criteria.php', 'desc' => 'Rules, seats and steps'],
    ['title' => 'BA Economics in IPU', 'url' => '/ba-economics-admission-ipu.php', 'desc' => 'For students who like Maths and data'],
    ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
    ['title' => 'IPU Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'How admission works, start to finish'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<!-- Course Schema (B.Com Hons. at GGSIPU) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Bachelor of Commerce (Hons.) at Guru Gobind Singh Indraprastha University",
  "description": "4-year B.Com (Hons.) programme (Programme Code 146) offered at USMS (on-campus, 60 seats) and 25+ affiliated colleges under GGSIPU with about 2,100 seats in 2026-27. Admission: GGSIPU CET first, then CUET UG for vacant seats.",
  "provider": {
    "@type": "CollegeOrUniversity",
    "name": "Guru Gobind Singh Indraprastha University (GGSIPU)",
    "sameAs": "https://www.ipu.ac.in/"
  },
  "educationalCredentialAwarded": "Bachelor of Commerce (Hons.)",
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
    "priceSpecification": {"@type": "PriceSpecification", "price": "121000", "priceCurrency": "INR", "description": "USMS tuition per annum 2026-27 (affiliated colleges Rs. 60,600-1,09,800, 2025-26 fee order)"}
  }
}
</script>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
