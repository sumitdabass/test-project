<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->
<title>IPU Management Seat &amp; Management Quota <?= ADM_YEAR ?> | IP University Admission</title>
<meta name="description" content="IPU management quota <?= ADM_YEAR ?> for B.Tech, BBA, Law and MBA: who can apply, entrance score needed, seats by college, fees and process. Call 9899991342.">
<meta name="keywords" content="ipu management seat, ipu management quota, ip university management seat, ggsipu management quota, management seat in ipu, management quota ipu btech, ipu direct admission, management seat delhi">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/IP-University-management-quota-admission-eligibility-criteria.php">


<!-- Breadcrumb Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem","position": 1,"name": "Home","item": "https://ipu.co.in/"},
    {"@type": "ListItem","position": 2,"name": "IPU Admission Guide","item": "https://ipu.co.in/ipu-admission-guide.php"},
    {"@type": "ListItem","position": 3,"name": "Management Quota Admission","item": "https://ipu.co.in/IP-University-management-quota-admission-eligibility-criteria.php"}
  ]
}
</script>

<!-- Page-specific styles -->
<style>
.college-card {
  display: block;
  border: 1px solid #e0e0e0;
  border-radius: 10px;
  padding: 16px;
  text-decoration: none;
  color: inherit;
  transition: box-shadow 0.2s, transform 0.2s;
  height: 100%;
}
.college-card:hover {
  box-shadow: 0 4px 16px rgba(0,0,0,0.10);
  transform: translateY(-3px);
  text-decoration: none;
  color: inherit;
}
.college-tag {
  font-size: 11px;
  background: #f0f4ff;
  color: #3a5bd9;
  padding: 2px 8px;
  border-radius: 20px;
  font-weight: 600;
  display: inline-block;
}
.college-card h4 { margin: 8px 0 4px; font-size: 16px; font-weight: 700; }
.college-card p  { margin: 0; font-size: 13px; color: #666; }
.college-card.no-link { cursor: default; }
.college-card.no-link:hover { transform: none; box-shadow: none; }

.course-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; }
.course-pill {
  display: inline-block;
  background: #f5f7ff;
  border: 1px solid #d0d8ff;
  color: #2d4ecf;
  padding: 7px 16px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
  text-decoration: none;
  transition: background 0.2s;
}
.course-pill:hover { background: #e0e8ff; color: #1a3abf; text-decoration: none; }

.steps-wrapper { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 16px; }
.step { display: flex; align-items: flex-start; gap: 12px; flex: 1 1 180px; }
.step-num {
  min-width: 32px; height: 32px;
  background: #3a5bd9; color: #fff;
  border-radius: 50%; display: flex;
  align-items: center; justify-content: center;
  font-weight: 700; font-size: 14px; flex-shrink: 0;
}
.step-text { font-size: 13px; line-height: 1.6; }

.guide-links { display: flex; flex-direction: column; gap: 10px; margin-top: 12px; }
.guide-link-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 16px;
  border: 1px solid #e8edf8;
  border-radius: 8px;
  text-decoration: none;
  color: #2d4ecf;
  font-size: 14px;
  font-weight: 500;
  transition: background 0.2s;
}
.guide-link-item:hover { background: #f0f4ff; text-decoration: none; }
.guide-link-item::before { content: "\2192"; font-size: 16px; }

.cta-box {
  background: linear-gradient(135deg, #3a5bd9, #5b7fff);
  color: #fff;
  padding: 32px;
  border-radius: 12px;
  text-align: center;
  margin-top: 24px;
}
.cta-box h3 { color: #fff; margin-bottom: 8px; }
.cta-box p  { opacity: 0.9; margin-bottom: 16px; }
.btn-cta {
  display: inline-block;
  background: #fff;
  color: #3a5bd9;
  padding: 10px 28px;
  border-radius: 6px;
  font-weight: 700;
  text-decoration: none;
}
.btn-cta:hover { background: #f0f0f0; color: #2d4ecf; }

.info-box {
  background: #fff8e1;
  border-left: 4px solid #f59e0b;
  border-radius: 6px;
  padding: 14px 18px;
  margin-bottom: 1rem;
  font-size: 14px;
}

.ipu-body__intro h2, .ipu-body__rest h2 {
  border-left: 4px solid #3a5bd9;
  padding-left: 10px;
  margin-bottom: 16px;
  margin-top: 0;
}
.arrow-link { color: #3a5bd9; font-weight: 600; text-decoration: none; }
.arrow-link:hover { text-decoration: underline; }
.section-block { margin-bottom: 2rem; }

.trust-strip { display: flex; flex-wrap: wrap; justify-content: center; gap: 32px; padding: 40px 0; }
.trust-item { text-align: center; color: #fff; }
.trust-item .trust-num { font-size: 36px; font-weight: 800; display: block; }
.trust-item .trust-label { font-size: 13px; opacity: 0.85; }
</style>

<?php include 'include/components/article-frame-css.php'; ?>
</head>
<body>

<?php include_once("include/base-nav.php"); ?>

<!-- BANNER -->
<?php
$hero_h1 = ('IPU Management Seat / Management Quota Admission ' . ADM_YEAR);
$hero_intro = 'IP University (GGSIPU) &bull; Eligibility &bull; Direct Admission Process &bull; Top Colleges';
$hero_breadcrumbs = [['Home', 'https://ipu.co.in/'], ['IPU Admission Guide', 'ipu-admission-guide.php'], ['Management Seat & Quota Admission', '']];
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about management quota';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'B.Tech',
  'answer'  => 'Management quota, also called management seats, is up to 10% of the seats in private colleges under IP University (GGSIPU). The college fills them on a merit list, outside the regular counselling rounds. You must meet the course eligibility and hold a valid entrance score. Tuition is the same as for a counselling seat, and capitation fees are not allowed.',
  'intro'   => '<p>"Management seat" and "management quota" mean the same thing. University Schools such as USICT and USMS, government colleges and minority colleges such as GTBIT do not have these seats.</p>',
  'sections' => [
    ['courses', 'By course', 'Management quota by course', function () { off_table(['Course', 'Entrance score you need', 'Colleges with the most management seats, 2026-27', 'Full list'], [['B.Tech', 'JEE Main, or CUET UG', 'MAIT 144; BVCOE 96; VIPS-TC 90; MSIT 78; BPIT 66', '<a href="/btech-management-quota-ipu.php">B.Tech management quota</a>'], ['MBA', 'CAT, CMAT, GGSIPU CET or CUET PG', 'MAIT and RDIAS 18; GIBS, MERI and MSI 12', '<a href="/mba-management-quota-ipu.php">MBA management quota</a>'], ['BBA', 'GGSIPU CET, or CUET UG', 'Up to 10% at each private college', '<a href="/bba-management-quota-ipu.php">BBA management quota</a>'], ['BA LLB', 'CLAT, or CUET UG', 'VIPS-TC 30; Fairfield 20; MAIMS, CPJ and DME 18', '<a href="/ballb-management-quota-ipu.php">BA LLB management quota</a>'], ['BBA LLB', 'CLAT, or CUET UG', 'VIPS-TC 24; MAIMS, GIBS, DME and Fairfield 12', '<a href="/ballb-management-quota-ipu.php">Law management quota</a>'], ['B.Com (Hons)', 'GGSIPU CET, or CUET UG', 'MAIMS 24; VIPS-TC 24; IITM, Institute of Innovation in Technology and Management (IITM), MSI and RDIAS 12', '<a href="/bcom-admission-ipu.php">B.Com admission</a>'], ['BJMC', 'GGSIPU CET, or CUET UG', 'VIPS-TC 30; BVICAM 24; IITM 18; MAIMS, MERI, Tecnia and TIPS 12', '<a href="/guide-to-bjmc-colleges-under-ip-university.php">BJMC admission</a>']], 'Management quota by course'); off_src('seats'); }],
    ['strip', 'Which management seats are open?', 'Tell us your course, score and budget, and we will tell you where to apply', 'Call about management quota'],
    ['eligibility', 'Eligibility', 'Eligibility for management quota', '<ul>
<li>The same marks as for a counselling seat: 55% in Physics, Chemistry and Maths for B.Tech, 50% in Class 12 for BBA, B.Com, BJMC and law, and 50% in graduation for MBA.</li>
<li>SC, ST, defence and PwD candidates get a 5% relaxation. The brochure does not give it to OBC candidates.</li>
<li>A valid score in the entrance test for the course. The college cannot waive it.</li>
</ul>'],
    ['process', 'How to apply', 'How management quota admission works', '<ol>
<li>Register for GGSIPU counselling as well, and try for a counselling seat first.</li>
<li>Watch for the college\'s management-quota notice, on its website and in the newspapers.</li>
<li>Apply on the college\'s portal with your score card and marksheets. The registration fee is capped at Rs. 2,500.</li>
<li>Check the merit list that the college publishes, and attend its counselling on the given date.</li>
<li>Pay the fee, get a receipt and submit your documents. GGSIPU checks and confirms the admission.</li>
</ol>
<p class="ipu-src">Source: GGSIPU admission brochure for 2026-27, Chapter 12. The 2027-28 brochure is not out yet. We checked on 27 December 2026.</p>'],
    ['fees', 'Fees', 'Management quota fees', '<p>Tuition is the same as for a counselling seat, because the government fee order covers both. For example, B.Tech is Rs. 1,53,500 a year at MAIT and MBA is Rs. 1,85,200 at GIBS in the 2025-26 order. University charges of about Rs. 24,500 a year are extra.</p>
<p>If anyone asks for a donation or capitation fee, do not pay it. The law does not allow it. Take a receipt for every payment.</p>'],
    ['strip', 'Not sure if you need a management seat?', 'Tell us your rank first. Many students get a counselling seat they did not expect', 'Call about IPU admission'],
  ],
  'faqs' => [
    ['question' => 'What is management quota in IP University?', 'answer' => 'It is a share of seats, up to 10%, that a private affiliated college fills itself on a merit list, outside the regular GGSIPU counselling rounds.'],
    ['question' => 'Is management seat the same as management quota in IPU?', 'answer' => 'Yes. Both names mean the same seats and the same rules.'],
    ['question' => 'Do I need JEE Main for management quota in IPU?', 'answer' => 'For B.Tech you need a valid JEE Main score, or a CUET UG score. The college cannot waive the entrance test.'],
    ['question' => 'Which IPU colleges offer management quota seats?', 'answer' => 'Private unaided colleges such as MAIT, MSIT, BPIT, BVCOE (BVP), VIPS-TC, MAIMS, GIBS and RDIAS. USICT, USMS, USLLS and the other University Schools have none, and neither does GTBIT, a minority college.'],
    ['question' => 'Is management quota admission legal in IP University?', 'answer' => 'Yes. It is allowed under the Delhi Professional Colleges Act, 2007, and explained in Chapter 12 of the admission brochure. GGSIPU must confirm the admission.'],
    ['question' => 'Is the management quota fee higher?', 'answer' => 'No. Tuition is the same as for a counselling seat, and capitation fees are not allowed.'],
  ],
  'end' => ['Need help with a management seat?', 'Eligibility, open seats, dates and documents', 'Call about management quota'],
  'related' => [
    ['title' => 'B.Tech Management Quota', 'url' => '/btech-management-quota-ipu.php', 'desc' => 'Seats college by college'],
    ['title' => 'MBA Management Quota', 'url' => '/mba-management-quota-ipu.php', 'desc' => 'Seats college by college'],
    ['title' => 'BBA Management Quota', 'url' => '/bba-management-quota-ipu.php', 'desc' => 'Rules, colleges and fees'],
    ['title' => 'BA LLB Management Quota', 'url' => '/ballb-management-quota-ipu.php', 'desc' => 'BA LLB and BBA LLB seats'],
    ['title' => 'IPU Counselling', 'url' => '/ipu-counselling.php', 'desc' => 'Rounds, choice filling and documents'],
    ['title' => 'GIBS Rohini', 'url' => '/gibs-admission.php', 'desc' => 'MBA, BBA and law'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>