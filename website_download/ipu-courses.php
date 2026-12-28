<?php session_cache_limiter('public'); session_cache_expire(30); session_start(); ob_start(); include_once("include/form-handler.php"); ?>
<?php include_once("include/base-head.php"); ?>
<title>IPU Courses 2027: Admission, Cutoff &amp; Colleges | GGSIPU</title>
<meta name="description" content="All main IP University (GGSIPU) courses for 2027: MBA, BBA, B.Com, BJMC, law, B.Tech and BA, with entrance exam, cutoff and college links. Call 9899991342.">
<link rel="canonical" href="https://ipu.co.in/ipu-courses.php">

<meta property="og:title" content="IPU Courses 2027: Admission, Cutoff &amp; Colleges | GGSIPU">
<meta property="og:description" content="All main IP University (GGSIPU) courses for 2027, with entrance exam, cutoff and college links.">
<meta property="og:url" content="https://ipu.co.in/ipu-courses.php">
<meta property="og:type" content="website">
<meta property="og:site_name" content="IPU Admission Guide">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="IPU Courses 2027: Admission, Cutoff &amp; Colleges | GGSIPU">
<?php
require_once 'include/components/official-tables.php';
$breadcrumbs = [['Home', '/'], ['Courses', '']];
include 'include/components/breadcrumb-schema.php';

// Exam order and length come from off_courses(), the same source the course pages use. 'btech' etc. are its keys.
$quota = '/IP-University-management-quota-admission-eligibility-criteria.php';
$courses = [
  ['mba', 'MBA', 101, '/mba-admission-ip-university.php', '/ipu-mba-cutoff-2025.php', '/mba-management-quota-ipu.php', '/top-mba-colleges-ipu.php'],
  ['bba', 'BBA', 125, '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php', '/ipu-bba-cutoff.php', '/bba-management-quota-ipu.php', '/top-bba-colleges-ipu.php'],
  ['bcom', 'B.Com (Hons)', 146, '/bcom-admission-ipu.php', '/ipu-bcom-cutoff-2025.php', $quota, '/top-bcom-colleges-ipu.php'],
  ['jmc', 'BJMC', 126, '/guide-to-bjmc-colleges-under-ip-university.php', '/ipu-bjmc-cutoff-2025.php', $quota, '/guide-to-bjmc-colleges-under-ip-university.php#colleges'],
  ['ballb', 'BA LLB', 121, '/ultimate-guide-to-ballb-admission-in-ip-university.php', '/ipu-ba-llb-cutoff.php', '/ballb-management-quota-ipu.php', '/top-law-colleges-ipu.php'],
  ['bballb', 'BBA LLB', 121, '/comprehensive-guide-to-bballb-admission-in-ip-university.php', '/ipu-law-cutoff-2025.php', '/ballb-management-quota-ipu.php', '/top-law-colleges-ipu.php'],
  ['btech', 'B.Tech', 131, '/IPU-B-Tech-admission-2026.php', '/ipu-btech-cutoff-2025.php', '/btech-management-quota-ipu.php', '/best-btech-colleges-ipu.php'],
  ['eng', 'BA English', 184, '/ba-english-admission-ipu.php', '/ba-english-admission-ipu.php#cutoff', $quota, '/ba-english-admission-ipu.php#colleges'],
  ['eco', 'BA Economics', 197, '/ba-economics-admission-ipu.php', '/ipu-ba-economics-cutoff-2025.php', $quota, '/ba-economics-admission-ipu.php#colleges'],
];
?>
<script type="application/ld+json">
<?= json_encode(['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Courses in IP University (GGSIPU)',
    'itemListElement' => array_map(fn($i, $c) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[1], 'url' => 'https://ipu.co.in' . $c[3]], array_keys($courses), $courses)],
    JSON_UNESCAPED_SLASHES) ?>

</script>
<?php include 'include/components/article-frame-css.php'; ?>
<style>
.ipu-courses{display:grid;grid-template-columns:1fr;gap:16px;margin-bottom:24px}
@media(min-width:600px){.ipu-courses{grid-template-columns:1fr 1fr}}
.ipu-course{border:1px solid var(--ipu-rule);border-radius:12px;padding:18px;background:#fff;display:flex;flex-direction:column}
.ipu-frame .ipu-body__rest .ipu-course h3{margin:0 0 6px;font-size:19px}
.ipu-course h3 a{color:#0d1b6e;text-decoration:none}
.ipu-course p{margin:0 0 12px;font-size:14px;line-height:1.6;color:#4a5568}
.ipu-course ul{list-style:none;margin:auto 0 0;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:8px}
.ipu-course li{margin:0}
.ipu-frame .ipu-body__rest .ipu-course li>a{display:flex;align-items:center;justify-content:center;min-height:44px;padding:4px 8px;text-align:center;border:1px solid #c5d0ee;border-radius:8px;color:#1a3a9c;font-size:14px;font-weight:600;line-height:1.3;text-decoration:none}
.ipu-frame .ipu-body__rest .ipu-course li>a:hover{background:#f0f4ff}
</style>
</head>
<body>
<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'Courses in IP University (GGSIPU)';
$hero_intro = 'Pick your course to see admission, cutoff, management quota and colleges';
$hero_breadcrumbs = $breadcrumbs;
$hero_call_label = 'Call about your course';
$hero_show_form = false;
$hero_show_enquire = true;
$show_trust_bar = false;
include __DIR__ . '/include/components/page-hero.php';

$cards = function () use ($courses) {
    echo '<div class="ipu-courses">';
    foreach ($courses as [$key, $name, $code, $adm, $cut, $mq, $col]) {
        [, $years, $exam] = off_courses()[$key];
        echo '<div class="ipu-course"><h3><a href="' . $adm . '">' . $name . '</a></h3>'
           . "<p><strong>Entrance:</strong> $exam<br><strong>Length:</strong> $years years &middot; <strong>Code:</strong> $code</p><ul>";
        foreach (['Admission' => $adm, 'Cutoff' => $cut, 'Management quota' => $mq, 'Colleges' => $col] as $label => $url)
            echo '<li><a href="' . $url . '" aria-label="' . $name . ' ' . strtolower($label) . '">' . $label . '</a></li>';
        echo "</ul></div>\n";
    }
    echo '</div>';
};

$pf = [
  'answer'  => 'IP University (GGSIPU), Delhi offers MBA, BBA, B.Com, BJMC, BA LLB, BBA LLB, B.Tech, BA English and BA Economics through its own schools and affiliated colleges. B.Tech uses JEE Main and five-year law uses CLAT. BBA, B.Com, BJMC and BA use the GGSIPU CET. MBA uses CAT first.',
  'intro'   => '<p>New to the process? Start with the <a href="/ipu-admission-guide.php">IP University admission guide</a>, or see the <a href="/ipu-colleges-list.php">full list of IPU colleges</a>.</p>',
  'enquiry' => '',
  'sections' => [
    ['main-courses', 'Main courses', 'Main IPU courses and their entrance exams', $cards],
    ['strip', 'Not sure which course fits you?', 'Tell us your marks and exam scores. The first call is free.', 'Call Now'],
    ['other-courses', 'Other courses', 'Other courses in IP University', '<ul>
<li><a href="/bca-admission-ipu.php">BCA admission</a></li>
<li><a href="/mca-admission-ipu.php">MCA admission</a></li>
<li><a href="/law-3-year-admission-ipu.php">3-year LLB admission</a></li>
<li><a href="/llm-admission-ipu.php">LLM admission</a></li>
<li><a href="/barch-admission-ipu.php">B.Arch admission</a></li>
<li><a href="/mtech-admission-ipu.php">M.Tech admission</a></li>
<li><a href="/med-admission-ipu.php">M.Ed admission</a></li>
</ul>'],
    ['next-steps', 'Cutoffs and counselling', 'Cutoffs, fees and counselling for all courses', '<ul>
<li><a href="/ipu-cutoff-analysis.php">IPU cutoff for every course</a></li>
<li><a href="/ipu-fees-structure.php">IPU fee structure</a></li>
<li><a href="/ipu-counselling.php">IPU counselling process</a></li>
<li><a href="' . $quota . '">IPU management quota admission</a></li>
</ul>'],
  ],
  'faqs' => [
    ['question' => 'Which entrance exam do I need for each IPU course?', 'answer' => 'B.Tech uses JEE Main. BA LLB and BBA LLB use CLAT. BBA, B.Com, BJMC, BA English and BA Economics use the GGSIPU CET. CUET UG fills the seats left vacant in all of these. MBA uses CAT, then CMAT, GGSIPU CET and CUET PG.'],
    ['question' => 'How long are IPU undergraduate courses?', 'answer' => 'BBA, B.Com (Hons), BJMC, BA English, BA Economics and B.Tech at affiliated colleges take four years. BA LLB and BBA LLB take five years.'],
    ['question' => 'Do all IPU colleges offer every course?', 'answer' => 'No. Each college runs its own set of courses. The Colleges link on each course card shows which ones offer it.'],
  ],
  'end'     => ['Need help choosing a course?', 'Our experts can compare courses and colleges for your rank.', 'Call Now'],
  'related' => [
    ['title' => 'IP University Admission Guide', 'url' => '/ipu-admission-guide.php', 'desc' => 'Eligibility, exams, counselling and documents'],
    ['title' => 'IPU Colleges List', 'url' => '/ipu-colleges-list.php', 'desc' => 'All IPU colleges with courses and fees'],
    ['title' => 'IPU Cutoff', 'url' => '/ipu-cutoff-analysis.php', 'desc' => 'Closing ranks for every course'],
  ],
];
include 'include/templates/page-frame.php';
?>

<?php include_once("include/base-footer.php"); ?>
</body>
</html>
