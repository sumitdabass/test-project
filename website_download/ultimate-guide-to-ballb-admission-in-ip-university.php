<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
?>

<!-- SEO META -->

<title>IPU BA LLB Admission <?= ADM_YEAR ?> | Fees, CLAT Cutoff, Top Colleges, Eligibility</title>

<meta name="description" content="IPU BA LLB (Hons) 5-year admission <?= ADM_YEAR ?> through CLAT <?= ADM_YEAR ?>: eligibility, fees, closing ranks and colleges (USLLS, VIPS, MAIMS). Call 9899991342.">

<meta name="robots" content="index, follow">



<link rel="canonical" href="https://ipu.co.in/ultimate-guide-to-ballb-admission-in-ip-university.php" />
<?php
$breadcrumbs = [['Home', '/'], ['Admissions', '/ipu-admission-guide.php'], ['BA LLB Admission', '']];
include 'include/components/breadcrumb-schema.php';
include 'include/components/article-frame-css.php';
?>
</head>

<body>

<?php include_once("include/base-nav.php"); ?>


<!-- ===== Banner ===== -->

<?php
$hero_h1 = ('BA LL.B Admission in IP University (GGSIPU) ' . ADM_YEAR . ' – Complete Guide');
$hero_show_form = false;
$hero_show_enquire = true;
$hero_call_label = 'Call about BA LLB';
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<?php
require_once 'include/components/official-tables.php';
$pf = [
  'enquiry' => 'BA LLB',
  'answer'  => 'BA LLB in IP University (GGSIPU) is a five-year integrated law course at USLLS, the university\'s own law school, and about 12 affiliated colleges, with around 1,640 seats. You need 50% in Class 12 with English. Seats go by CLAT rank first, then CUET. Tuition is Rs. 92,000 to Rs. 1,17,200 a year at affiliated colleges and Rs. 1,45,200 at USLLS.',
  'intro'   => '<p>The programme code is 121, the same as BBA LLB. GGSIPU does not hold its own CET for the five-year law courses. Already a graduate? Look at the <a href="/law-3-year-admission-ipu.php">3-year LLB in IPU</a>, which uses the GGSIPU CET. All the law courses together: <a href="/IPU-Law-Admission.php">IPU law admission</a>.</p>',
  'sections' => [
    ['eligibility', 'Eligibility', 'BA LLB eligibility in IP University', function () { off_session_note('clat'); ?>
<ul>
<li>50% in Class 12, in any stream, with a pass in English (core, elective or functional).</li>
<li>SC, ST, defence and PwD candidates need 45%. The brochure does not give this relaxation to OBC candidates.</li>
<li>Candidates who passed Class 12 from an open school or open university are not eligible, under a Bar Council of India rule.</li>
<li>A CLAT UG score, or a CUET UG score for seats left vacant.</li>
</ul>
<?php }],
    ['process', 'Exam and process', 'CLAT, CUET and the admission process', '<ol>
<li><strong>Take CLAT UG.</strong> Candidates with a CLAT rank fill the seats first.</li>
<li><strong>Keep CUET as a back-up.</strong> Seats left after the CLAT list go to CUET candidates. The papers are English and the General Test, with Legal Studies as the subject. See <a href="/cuet-law-admission-ipu.php">law admission through CUET</a>.</li>
<li><strong>Register</strong> for counselling on the GGSIPU admission portal. CLAT registration alone is not enough.</li>
<li><strong>Fill your choices.</strong> BA LLB and BBA LLB are separate choices. Add both if you would take either.</li>
<li><strong>Pay the part fee</strong> when a seat is allotted, then report to the college with your documents.</li>
</ol>
<p>Each round is explained in the <a href="/ipu-counselling.php">IPU counselling guide</a>.</p>'],
    ['fees', 'Fees', 'BA LLB fees at IPU colleges', function () { off_table(['BA LLB at', 'Tuition a year', 'With yearly university charges'], [
    ['USLLS, university campus (2026-27)', 'Rs. 1,45,200', 'Rs. 1,80,700 in year 1'],
    ['VIPS-TC', 'Rs. 1,17,200', 'Rs. 1,41,700'],
    ['MAIMS, GIBS, CPJ, Fairfield, TIPS, DME, JEMTEC, KCC', 'Rs. 1,15,000', 'Rs. 1,39,500'],
    ['MSI, ADGIPS, Ideal Institute', 'Rs. 92,000', 'Rs. 1,16,500'],
], 'BA LLB fees'); off_fee_note(); ?>
<p>At USLLS, tuition for the 2026-27 batch goes from Rs. 1,45,200 in year 1 to Rs. 2,12,587 in year 5.</p>
<?php off_src('fee', 'feencr', 'uss'); }],
    ['strip', 'Questions about BA LLB fees?', 'Ask us what each college will cost for all five years', 'Call about BA LLB fees'],
    ['cutoff', 'Cutoff', 'IPU BA LLB cutoff 2026', function () { off_cutoff_course('llb', 'CLAT rank', 'BA LLB', 14); ?>
<p>More on reading these ranks: <a href="/ipu-ba-llb-cutoff.php">IPU BA LLB cutoff</a>.</p>
<?php }],
    ['colleges', 'Colleges', 'BA LLB colleges under IP University', function () { ?>
<p>VIPS-TC has the most BA LLB seats (300), followed by Fairfield (200). Ideal Institute also took BA LLB students through counselling from round 2 of 2026.</p>
<?php off_colleges('ballb', 14); ?>
<p>For a ranked comparison, see <a href="/top-law-colleges-ipu.php">top law colleges in IPU</a>.</p>
<?php }],
    ['strip', 'Which law college can you get?', 'Tell us your CLAT rank and category, and we will check it against these lists', 'Call about BA LLB'],
    ['management-quota', 'Management quota', 'BA LLB management quota in IPU', '<p>Private law colleges under IP University may fill up to 10% of their seats through the management quota, on a merit list made from Class 12 marks. For 2026-27, VIPS-TC has 30 BA LLB management seats, Fairfield 20, MAIMS, CPJ and DME 18 each, and GIBS and KCC 12 each. USLLS has none.</p>
<p>The full steps are in <a href="/ballb-management-quota-ipu.php">BA LLB management quota in IPU</a>.</p>'],
    ['choose', null, 'BA LLB or BBA LLB?', '<p>Both are five years long, both lead to the same licence to practise, and both cost the same at a given college. BA LLB pairs law with political science, history, sociology and economics. It suits students thinking of litigation, the judiciary or the civil services. BBA LLB pairs law with management and suits company law and in-house work. See <a href="/comprehensive-guide-to-bballb-admission-in-ip-university.php">BBA LLB admission in IP University</a>.</p>'],
  ],
  'faqs' => [
    ['question' => 'Is CLAT compulsory for BA LLB in IP University?', 'answer' => 'CLAT is the main route. Seats go to CLAT candidates first. Seats left vacant after that are filled on CUET UG scores.'],
    ['question' => ('Which CLAT is valid for IPU BA LLB admission ' . ADM_YEAR . '?'), 'answer' => 'CLAT 2027, held on 6 December 2026, is the test for the 2027-28 session. GGSIPU will give the counselling dates in its new brochure.'],
    ['question' => 'What CLAT rank is needed for BA LLB in IPU?', 'answer' => 'In round 3 of 2026, for Delhi general students, USLLS closed at CLAT rank 4,267, VIPS-TC at 17,957, MSI at 31,327 and MAIMS at 33,240. GIBS, CPJ, Fairfield and several others stayed open beyond rank 65,000.'],
    ['question' => 'What is the BA LLB fee in IPU?', 'answer' => 'Affiliated colleges charge Rs. 92,000 to Rs. 1,17,200 a year in tuition under the 2025-26 fee order, plus Rs. 24,500 a year in university charges. USLLS charges Rs. 1,45,200 tuition, or Rs. 1,80,700 in all for the first year (2026-27).'],
    ['question' => 'What is the eligibility for BA LLB in IP University?', 'answer' => 'You need 50% in Class 12 from any stream, with a pass in English. SC, ST, defence and PwD candidates need 45%. Class 12 from an open school does not count.'],
    ['question' => 'Does GGSIPU hold a CET for BA LLB?', 'answer' => 'No. The five-year law courses use CLAT and CUET. The GGSIPU CET is only for the three-year LLB, which is open to graduates.'],
    ['question' => 'Is there a management quota for BA LLB in IPU?', 'answer' => 'Yes, up to 10% of seats at private colleges, filled on a merit list. USLLS, the university\'s own law school, has no management quota.'],
  ],
  'end' => ['Need help with law admission?', 'CLAT rank check, college choice, choice filling and management quota', 'Call about BA LLB'],
  'related' => [
    ['title' => 'IPU Law Admission', 'url' => '/IPU-Law-Admission.php', 'desc' => 'BA LLB, BBA LLB and LLB in IP University'],
    ['title' => 'BBA LLB Admission in IPU', 'url' => '/comprehensive-guide-to-bballb-admission-in-ip-university.php', 'desc' => 'Eligibility, fees, cutoff and colleges'],
    ['title' => 'BA LLB Management Quota', 'url' => '/ballb-management-quota-ipu.php', 'desc' => 'How the 10% management seats are filled'],
    ['title' => 'IPU BA LLB Cutoff', 'url' => '/ipu-ba-llb-cutoff.php', 'desc' => 'CLAT ranks by college'],
    ['title' => 'Top Law Colleges in IPU', 'url' => '/top-law-colleges-ipu.php', 'desc' => 'Compare the leading colleges'],
    ['title' => 'All IPU Colleges', 'url' => '/ipu-colleges-list.php', 'desc' => 'Every college under IP University'],
  ],
];
?>

<?php include 'include/templates/page-frame.php'; ?>

<?php include_once("include/base-footer.php"); ?>

</body>

</html>