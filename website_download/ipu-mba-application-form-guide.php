<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
require_once __DIR__ . '/include/components/mba-tables.php';

$page_url = 'https://ipu.co.in/ipu-mba-application-form-guide.php';
$d = mba_official();
$u = $d['source_urls'];
$src = [
    'no_participation_fee' => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/06/202606051460730530.pdf',
    'touts_advisory'       => 'https://www.ipu.ac.in/Pubinfo2026/nt140720260331.pdf',
];
$reg_fee = null;
foreach ($d['charges_2026'] as $c) { if (stripos($c['label'], 'registration') !== false) { $reg_fee = $c; } }
$a = function (string $url, string $label): string { return mba_src_link($url, $label); };

$faqs = [
    ['question' => 'What is the IPU MBA application fee?',
     'answer'   => 'In the 2026-27 cycle the online registration fee was Rs ' . mba_inr($reg_fee['amount']) . ', non-refundable (' . $a($reg_fee['source'], 'Notification 125/2026') . '). The 2027-28 fee is to be notified by GGSIPU in the new PG brochure.'],
    ['question' => 'When does the IPU MBA application form open?',
     'answer'   => 'With the PG brochure, usually at the end of January or early February. The 2026-27 brochure files are dated 28.01.2026 (' . $a($u['pg_brochure_ch14'], 'PG brochure 2026-27') . '). For 2027-28, expect late January to early February 2027; this is tentative, based on the 2025 and 2026 cycles.'],
    ['question' => 'What is the last date to apply for IPU MBA with a CAT or CMAT score?',
     'answer'   => 'It has moved every year and is usually extended. It was 30.04.2025 in the 2025 cycle (' . $a($u['nlt_2025'], 'Notification 22/2025') . ') and was extended to 30.05.2026 in the 2026 cycle (' . $a($u['notices'], 'GGSIPU notices') . '). Do not wait for an extension.'],
    ['question' => 'Is the IPU CET registration deadline the same as the CAT/CMAT one?',
     'answer'   => 'No, it is earlier. In the 2026 cycle the last and final opportunity to register for IPU CET was 11.04.2026, weeks before the CAT/CMAT application closed (' . $a($u['notices'], 'GGSIPU notices') . ').'],
    ['question' => 'Do I pay a separate counselling fee after applying?',
     'answer'   => 'There was no counselling participation fee in the 2026-27 cycle (' . $a($src['no_participation_fee'], 'notice of 05.06.2026') . '). If you are allotted a seat, you pay a part academic fee to confirm it: Rs 96,000 in the 2026-27 cycle (' . $a($u['round1_result_2026'], 'Notification 89/2026') . ').'],
    ['question' => 'Can final-year students fill the IPU MBA form?',
     'answer'   => 'Yes, final-year graduation students may apply provisionally under the PG brochure eligibility rules. The full eligibility wording is on our <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a>.'],
    ['question' => 'Someone is offering a sure IPU MBA seat for a fee. Is that genuine?',
     'answer'   => 'No. GGSIPU warns candidates every year not to fall for touts promising admission (' . $a($src['touts_advisory'], 'GGSIPU advisory, 14.07.2026') . '). Seats are allotted only through counselling on merit, or through the management quota process run by eligible institutes.'],
];
?>

<title>IPU MBA Application Form: Steps, Fee and Last Date Guide</title>
<meta name="description" content="How to fill the IPU MBA application form: the steps, the registration fee, CAT/CMAT and CET deadlines from past cycles, and mistakes to avoid.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/ipu-mba-application-form-guide.php">
<meta property="og:title" content="IPU MBA Application Form: Steps, Fee and Last Date Guide">
<meta property="og:description" content="Step-by-step guide to the GGSIPU MBA application: route, registration fee, deadlines and what happens after you apply.">
<meta property="og:url" content="https://ipu.co.in/ipu-mba-application-form-guide.php">
<meta property="og:type" content="article">

<?php
$breadcrumbs = [['Home', '/'], ['MBA Admission', '/mba-admission-ip-university.php'], ['MBA Application Form', '']];
include 'include/components/breadcrumb-schema.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'IPU MBA Application Form: A Step-by-Step Guide',
    'description' => 'How to apply for an MBA at GGSIPU (programme code 101): choosing your route, the online form, the registration fee, deadlines from past cycles and what happens next.',
    'mainEntityOfPage' => $page_url,
    'author' => ['@type' => 'Organization', 'name' => 'IPU Admission Guide'],
    'publisher' => ['@type' => 'Organization', 'name' => 'IPU Admission Guide', 'url' => 'https://ipu.co.in'],
    'datePublished' => '2026-11-27',
    'dateModified' => '2026-11-27',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($f) => [
        '@type' => 'Question',
        'name' => $f['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => html_entity_decode(strip_tags($f['answer']), ENT_QUOTES)],
    ], $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>
</head>

<body>

<?php include_once("include/base-nav.php"); ?>

<?php
$hero_h1 = 'IPU MBA Application Form: A Step-by-Step Guide';
$hero_intro = 'Choosing your route, filling the GGSIPU form, paying the fee and the deadlines that caught people out in the last two cycles.';
$hero_breadcrumbs = $breadcrumbs;
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-11-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <h2>Before you start</h2>
    <p>The MBA application at Guru Gobind Singh Indraprastha University (GGSIPU, programme code 101) is filled online on the university's admissions portal, <?= $a('https://ipu.admissions.nic.in/', 'ipu.admissions.nic.in') ?>, where every schedule and notice is also published (<?= $a($u['notices'], 'notices page') ?>). It opens with the PG brochure, which in the 2026 cycle was dated 28.01.2026 (<?= $a($u['pg_brochure_ch14'], 'PG brochure 2026-27') ?>).</p>
    <p>The online registration fee was Rs <?= mba_inr($reg_fee['amount']) ?>, non-refundable, in the 2026-27 cycle (<?= $a($reg_fee['source'], 'Notification 125/2026') ?>). The 2027-28 brochure, fee and dates are not out yet.</p>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">

    <section>
      <h2>Step by step: filling the IPU MBA form</h2>
      <ol>
        <li><strong>Check eligibility.</strong> A recognised bachelor's degree of at least three years with a minimum of 50% aggregate (or the other qualifications the brochure lists); final-year students may apply provisionally. Full wording on our <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a>.</li>
        <li><strong>Pick your route.</strong> Apply with a CAT or CMAT score, or register for IPU CET; CUET PG is used only at the final round. If unsure, read <a href="/is-cat-compulsory-for-ipu-mba.php">is CAT compulsory for IPU MBA?</a> The deadlines differ: in the 2026 cycle CET registration closed on 11.04.2026, while the CAT/CMAT application ran to 30.05.2026 (<?= $a($u['notices'], 'GGSIPU notices') ?>).</li>
        <li><strong>Read the PG brochure.</strong> It sets the eligibility, the order in which scores are used, the documents and the fees for the cycle. Download it from the admissions portal as soon as it is released.</li>
        <li><strong>Register on the portal</strong> with a mobile number and e-mail you will check daily until counselling ends in September; every round is announced there and on the notices page.</li>
        <li><strong>Fill the form and select MBA (programme code 101).</strong> Enter your personal and academic details as they appear on your marksheets.</li>
        <li><strong>Enter your score details.</strong> For CAT or CMAT, copy them exactly from your score card and keep the score card file ready; a mismatch can hold up your application or your counselling. CET candidates get their rank from GGSIPU after the test.</li>
        <li><strong>Pay the registration fee online.</strong> Rs <?= mba_inr($reg_fee['amount']) ?>, non-refundable, in the 2026-27 cycle (<?= $a($reg_fee['source'], 'Notification 125/2026') ?>).</li>
        <li><strong>Save the confirmation page and your login.</strong> You will need them again for counselling enrolment, which is a separate step: in 2026, Round 1 enrolment ran 03-09.07.2026 (<?= $a($u['round1_2026'], 'Notification 73/2026') ?>).</li>
      </ol>
    </section>

    <section>
      <h2>Deadlines from the last two cycles</h2>
      <ul>
        <li><strong>CAT/CMAT application:</strong> last date 30.04.2025 in the 2025 cycle (<?= $a($u['nlt_2025'], 'Notification 22/2025') ?>); extended to 15.05.2026 and then 30.05.2026 in the 2026 cycle (<?= $a($u['notices'], 'GGSIPU notices') ?>).</li>
        <li><strong>IPU CET registration:</strong> "last and final opportunity" until 11.04.2026 in the 2026 cycle (<?= $a($u['notices'], 'GGSIPU notices') ?>).</li>
        <li><strong>Counselling:</strong> the Round 1 result came on 10.07.2026, and later rounds had windows of a day or two (<?= $a($u['round1_result_2026'], 'Notification 89/2026') ?>). See <a href="/ipu-mba-counselling-rounds-explained.php">IPU MBA counselling rounds explained</a>.</li>
      </ul>
      <p>Expected for the 2027-28 cycle (tentative, based on the 2025 and 2026 cycles):</p>
      <ul>
        <?php foreach (array_slice($d['timeline_2027'], 0, 3) as $r): ?>
        <li><strong><?= htmlspecialchars($r['when']) ?>:</strong> <?= htmlspecialchars($r['event']) ?> (<?= htmlspecialchars($r['basis']) ?>; <?= $a($r['source'], 'GGSIPU') ?>).</li>
        <?php endforeach; ?>
      </ul>
    </section>

    <?php $cta_card = true; $cta_heading = 'Want a second check before you pay?'; $cta_subtext = 'Call us and we will go through your route, score details and deadlines with you.'; include __DIR__ . '/include/components/cta-strip.php'; ?>

    <section>
      <h2>Mistakes that cost candidates a cycle</h2>
      <ul>
        <li><strong>Missing the CET deadline</strong> because it closes weeks before the CAT/CMAT one.</li>
        <li><strong>Treating the application as the end.</strong> Applying puts you on the merit list; you still have to enrol for counselling and fill choices in each round.</li>
        <li><strong>Waiting for an extension.</strong> Extensions came in 2026, but GGSIPU is not bound to give one.</li>
        <li><strong>Paying anyone who promises a seat.</strong> GGSIPU warns against touts every year (<?= $a($src['touts_advisory'], 'GGSIPU advisory, 14.07.2026') ?>). Seats come only through counselling or the legal management quota process; see <a href="/mba-management-quota-ipu.php">MBA management quota at IPU</a>.</li>
      </ul>
    </section>

    <section>
      <h2>What happens after you apply</h2>
      <p>Once the form is in, the money and decisions come at counselling. There was no counselling participation fee in the 2026-27 cycle (<?= $a($src['no_participation_fee'], 'notice of 05.06.2026') ?>), but confirming an allotted seat took a part academic fee of Rs 96,000 in the 2026-27 cycle (<?= $a($u['round1_result_2026'], 'Notification 89/2026') ?>). Which colleges are realistic for your rank: <a href="/ipu-mba-cutoff-2025.php">IPU MBA cutoff</a> and <a href="/top-mba-colleges-ipu.php">top MBA colleges under IPU</a>.</p>
    </section>

    <?php $faq_schema = false; $faq_heading = 'IPU MBA application form: frequently asked questions'; include __DIR__ . '/include/components/faq-details.php'; ?>

  </div>

</div>

<?php
$related_pages = [
    ['title' => 'IPU MBA Admission Guide', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Programme code 101: eligibility, entrance priority, rounds and fees'],
    ['title' => 'IPU MBA Counselling Rounds Explained', 'url' => '/ipu-mba-counselling-rounds-explained.php', 'desc' => 'Round 1 to the final offline round, with official dates'],
    ['title' => 'Is CAT Compulsory for IPU MBA?', 'url' => '/is-cat-compulsory-for-ipu-mba.php', 'desc' => 'CAT, CMAT, IPU CET and CUET PG routes explained'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2025 MBA closing ranks and 2026 vacant seats'],
    ['title' => 'MBA Management Quota at IPU', 'url' => '/mba-management-quota-ipu.php', 'desc' => 'Who offers it, the entrance score rule and the fee cap'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>
