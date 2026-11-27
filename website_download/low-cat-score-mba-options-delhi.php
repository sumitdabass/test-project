<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
require_once __DIR__ . '/include/components/mba-tables.php';

$page_url = 'https://ipu.co.in/low-cat-score-mba-options-delhi.php';
$u = mba_official()['source_urls'];
$src = [
    'mq_ch12'     => 'https://www.ipu.ac.in/adm2026/adm2026br/br280126pgprg/ch12.pdf',
    'mq_fee_cap'  => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2025/05/2025053010.pdf',
    'mq_advisory' => 'https://www.ipu.ac.in/Pubinfo2026/nt140720260331.pdf',
    'mabs_c360'   => 'https://www.careers360.com/mba/articles/mabs-pgdm-admission-2027-open',
    'gim'         => 'https://gim.ac.in/blog/pgdm-vs-mba-in-india-differences-salary-recognition-career-scope/',
];
$vac_total = array_sum(array_column(mba_official()['vacancy_2026_09_12'], 'vacant'));
$a = function (string $url, string $label): string { return mba_src_link($url, $label); };

$faqs = [
    ['question' => 'Can I get an IPU MBA with a low CAT percentile?',
     'answer'   => 'Often, yes, but not at every college. GGSIPU allots MBA seats by rank, and in 2026 most affiliated colleges still had vacant seats after all online rounds (' . $a($u['vacancy_2026'], 'GGSIPU vacancy list, 12.09.2026') . '). The colleges that fill first, such as USMS, have little room for low ranks. Past vacancies do not promise a seat in the next cycle.'],
    ['question' => 'Is CAT compulsory for IPU MBA?',
     'answer'   => 'No. GGSIPU accepts CAT, CMAT and its own IPU CET for MBA (programme code 101). In the 2026-27 cycle all three were enrolled together from Round 1 (' . $a($u['round1_2026'], 'Notification 73/2026') . '). CUET PG was used last, for seats still left at the final round.'],
    ['question' => 'Can I get IPU MBA admission through CMAT?',
     'answer'   => 'Yes. CMAT is one of the accepted scores. In 2026 CMAT candidates took part from Round 1; in 2025 they joined from the spot rounds. Check the 2027-28 brochure for the order once GGSIPU publishes it.'],
    ['question' => 'Can I get IPU MBA through CUET PG?',
     'answer'   => 'Only as the last route. At the 2026 final offline round, seats went first to CAT, CMAT and CET candidates and only the remaining seats were offered to CUET candidates (' . $a($u['final_offline_2026'], 'Notification 248') . ').'],
    ['question' => 'Can I get MBA admission in Delhi without any entrance exam?',
     'answer'   => 'Not for an IPU MBA. Even a management quota seat needs a qualified entrance score (CAT, CMAT or IPU CET) under the PG brochure rules (' . $a($src['mq_ch12'], 'Ch 12') . '). PGDM institutes set their own exam lists, so check each institute.'],
    ['question' => 'I missed IPU MBA registration. Is there still a chance?',
     'answer'   => 'In the 2026 cycle, later rounds had their own registration windows: Round 2 took fresh registrations and the online spot round had a separate registration. Windows were short, sometimes about one day. Watch the ' . $a($u['notices'], 'official notices page') . ' and register the day a round opens.'],
    ['question' => 'Is management quota worth it for MBA at IPU?',
     'answer'   => 'Only if you want a college that actually fills. With many affiliated MBA seats vacant after the online rounds, most candidates can find a regular seat. Management quota is offered only by unaided institutes and its registration fee is capped at Rs 2,500 (' . $a($src['mq_fee_cap'], 'Notification 60/2025') . ').'],
];
?>

<title>Low CAT Score or Missed IPU? MBA Options in Delhi</title>
<meta name="description" content="Low CAT score or missed IPU MBA? CMAT and IPU CET routes, spot rounds, official vacant-seat data, management quota and PGDM options in Delhi.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/low-cat-score-mba-options-delhi.php">
<meta property="og:title" content="Low CAT Score or Missed IPU? MBA Options in Delhi">
<meta property="og:description" content="CMAT and IPU CET routes, spot rounds, official vacant-seat data, management quota and PGDM options for Delhi MBA aspirants.">
<meta property="og:url" content="https://ipu.co.in/low-cat-score-mba-options-delhi.php">
<meta property="og:type" content="article">

<?php
$breadcrumbs = [['Home', '/'], ['MBA Admission', '/mba-admission-ip-university.php'], ['Low CAT Score Options', '']];
include 'include/components/breadcrumb-schema.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'Low CAT Score or Missed IPU MBA? Your MBA Options in Delhi',
    'description' => 'IPU MBA through CMAT or IPU CET, spot and offline rounds, official vacant-seat data, management quota and PGDM as an alternative.',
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
$hero_h1 = 'Low CAT Score or Missed IPU MBA? Your MBA Options in Delhi';
$hero_intro = 'CMAT and IPU CET routes, late rounds, official vacant-seat data, management quota and PGDM: what is really open, with sources.';
$hero_breadcrumbs = $breadcrumbs;
$hero_show_form = false;
$hero_show_enquire = true;
$show_trust_bar = false; // page covers PGDM as an alternative: no IPU trust bar
$last_updated = '2026-11-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <h2>A low CAT score does not close the IPU MBA route</h2>
    <p>GGSIPU fills its MBA seats (programme code 101) on three scores, not one: CAT, CMAT and its own IPU CET. In the 2026-27 cycle it accepted <strong>CAT 2025, CMAT 2026 and CET 2026</strong> together from Round 1 (<?= $a($u['round1_2026'], 'GGSIPU Notification 73/2026, 01.07.2026') ?>).</p>
    <p>And the seats did not run out. After all online rounds, GGSIPU's own list of 12.09.2026 still showed <strong><?= (int) $vac_total ?> vacant MBA seats</strong> (<?= $a($u['vacancy_2026'], 'official vacancy list') ?>). The colleges that fill first are few; for most others the real question is which college is worth joining and how not to miss a short window.</p>
    <p>Below: the four realistic options, in the order we would look at them.</p>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">

    <section>
      <h2>Option 1: IPU MBA through CMAT or IPU CET</h2>
      <ul>
        <li>In the 2026-27 cycle, CAT 2025, CMAT 2026 and CET 2026 candidates were enrolled in the same Round 1 window (<?= $a($u['round1_2026'], 'Notification 73/2026') ?>).</li>
        <li>That was a change: in 2025-26 the first rounds were for CAT 2024 only, and CMAT/CET candidates joined at the spot rounds (<?= $a($u['nlt_2025'], 'Notification 22/2025') ?>).</li>
        <li>IPU CET registration in 2026 closed with a "last and final opportunity" on 11.04.2026 (<?= $a($u['notices'], 'GGSIPU notices') ?>). If CAT went badly, CMAT and IPU CET are your second and third chances at an IPU seat.</li>
        <li>CUET PG is used last: at the final offline round on 14.09.2026, remaining seats were offered to CUET candidates only after CAT/CMAT/CET candidates (<?= $a($u['final_offline_2026'], 'Notification 248') ?>).</li>
      </ul>
      <p>For 2027-28, GGSIPU has not yet published which exam years it will accept or whether CAT gets a head start. The likely pattern (tentative, based on the 2025 and 2026 cycles) is the same three exams, a year later. Full route: <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a>.</p>
    </section>

    <section>
      <h2>Option 2: later rounds, spot rounds and vacant seats</h2>
      <p>If you missed Round 1, the later rounds still matter. In 2026 Round 2 took fresh registrations and choices with a short window, and its result came out on 23.07.2026 (<?= $a($u['round2_2026'], 'Notification 125/2026') ?>). The online spot round ran registration and fresh choices on 13-17.08.2026, with a spot registration fee of Rs 500 (<?= $a($u['spot_2026'], 'Notification 179/2026') ?>). The final offline counselling was held on 14.09.2026 at the Dwarka campus (<?= $a($u['final_offline_2026'], 'Notification 248') ?>).</p>
      <p>Here is what was still vacant just before that final round, college by college:</p>
      <?php mba_vacancy_table(); ?>
      <p>How to read this: a big number means the college did not run out of seats in 2026, so in that year rank was not the barrier there. A small number or zero (for example at USMS) means the college filled. In 2025 only USMS and MAIT had a closing rank on GGSIPU's list at all (<?= $a($u['cutoff_2025'], 'GGSIPU list, 01.09.2025') ?>). Past vacancies do not promise a seat next year; a stronger year can fill more seats.</p>
      <p>Which of these colleges are worth it? Compare them on our <a href="/top-mba-colleges-ipu.php">top MBA colleges under IPU</a> page.</p>
    </section>

    <?php $cta_card = true; $cta_heading = 'Low score? Get a realistic shortlist'; $cta_subtext = 'Share your CAT, CMAT or CET score and budget; we will tell you which colleges are realistic.'; include __DIR__ . '/include/components/cta-strip.php'; ?>

    <section>
      <h2>Option 3: management quota (only where it is needed)</h2>
      <ul>
        <li>Management quota is 10% of seats in unaided institutions. It does not exist at USMS, minority or government institutions (<?= $a($src['mq_ch12'], 'PG brochure 2026-27, Ch 12') ?>).</li>
        <li>You still need a qualified entrance score; the institute advertises, gives at least 18 days to apply and draws up a merit list (<?= $a($src['mq_ch12'], 'Ch 12, Rule 8') ?>).</li>
        <li>The registration fee is capped at Rs 2,500, however many courses you apply for (<?= $a($src['mq_fee_cap'], 'Notification 60/2025') ?>).</li>
      </ul>
      <p>With so many regular MBA seats vacant, management quota mainly matters at the few colleges that fill. Details: <a href="/mba-management-quota-ipu.php">MBA management quota at IPU</a>.</p>
    </section>

    <section>
      <h2>Option 4: a PGDM instead</h2>
      <p>A PGDM is a diploma from an AICTE-approved autonomous institute, not a GGSIPU programme (<?= $a($src['gim'], 'GIM') ?>). Institutes set their own exam lists, and several accept CMAT, MAT or ATMA as well as CAT: MABS in Rohini, for example, lists CAT, XAT, CMAT, ATMA, MAT and GMAT for its 2027-29 batch (<?= $a($src['mabs_c360'], 'Careers360') ?>; see our <a href="/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php">MABS PGDM page</a>).</p>
      <p>PGDM applications usually run from about September to March, before IPU counselling starts, so this is the option to act on in winter. Check AIU equivalence if you may need a PhD or a government post later. Our <a href="/mba-vs-pgdm.php">MBA vs PGDM comparison</a> explains how.</p>
    </section>

    <section>
      <h2>What to avoid</h2>
      <ul>
        <li><strong>Anyone who promises a seat for money.</strong> GGSIPU warns every year to beware of touts promising admission, including in its management quota advisory of 14.07.2026 (<?= $a($src['mq_advisory'], 'GGSIPU advisory') ?>). Seats are allotted only through GGSIPU counselling or the institute's notified management quota process.</li>
        <li><strong>Missing a one-day window.</strong> In 2026 Round 2 was preponed with a window of about a day (<?= $a($u['round2_2026'], 'Notification 125/2026') ?>). Check the <?= $a($u['notices'], 'official notices page') ?> daily during counselling.</li>
        <li><strong>Choosing on a listing's "expected cutoff".</strong> Many published IPU MBA cutoffs are estimates; rely on GGSIPU's own vacancy and closing-rank lists above.</li>
      </ul>
    </section>

    <?php $faq_schema = false; $faq_heading = 'Low CAT score and IPU MBA: frequently asked questions'; include __DIR__ . '/include/components/faq-details.php'; ?>

  </div>

</div>

<?php
$related_pages = [
    ['title' => 'IPU MBA Admission Guide', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Programme code 101: CAT, CMAT and CET routes, rounds and college-wise fees'],
    ['title' => 'Top MBA Colleges under IPU', 'url' => '/top-mba-colleges-ipu.php', 'desc' => 'Which IPU MBA colleges fill first, with official data'],
    ['title' => 'MBA vs PGDM', 'url' => '/mba-vs-pgdm.php', 'desc' => 'IPU MBA degree or AICTE-approved PGDM: routes, calendars, recognition'],
    ['title' => 'MBA Management Quota at IPU', 'url' => '/mba-management-quota-ipu.php', 'desc' => 'Who offers it, the entrance score rule and the fee cap'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2025 MBA closing ranks and 2026 vacant seats'],
    ['title' => 'MABS PGDM, Rohini', 'url' => '/maharaja-agrasen-business-school-one-of-the-best-PGDM-colleges-in-delhi.php', 'desc' => 'Maharaja Agrasen Business School PGDM: exams and selection'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>
