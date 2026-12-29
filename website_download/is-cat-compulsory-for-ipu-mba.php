<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
require_once __DIR__ . '/include/components/mba-tables.php';
require_once __DIR__ . '/include/components/official-tables.php';

$page_url = 'https://ipu.co.in/is-cat-compulsory-for-ipu-mba.php';
$u = mba_official()['source_urls'];
$a = function (string $url, string $label): string { return mba_src_link($url, $label); };

$faqs = [
    ['question' => 'Can I get an IPU MBA without a CAT score?',
     'answer'   => 'Yes. GGSIPU also admits MBA candidates on CMAT and on its own IPU CET. In the 2026-27 cycle, CAT 2025, CMAT 2026 and CET 2026 candidates were all enrolled from Round 1 (' . $a($u['round1_2026'], 'Notification 73/2026') . '). CUET PG was used last, for seats still left at the final offline round.'],
    ['question' => 'Is MAT, XAT or GMAT accepted for IPU MBA?',
     'answer'   => 'No. The 2026-27 MBA counselling notices list only CAT, CMAT and IPU CET, with CUET PG used at the end (' . $a($u['round1_2026'], 'Round 1 notice') . ', ' . $a($u['final_offline_2026'], 'final round notice') . '). MAT, XAT and GMAT are used by PGDM institutes, which run their own admissions outside GGSIPU.'],
    ['question' => 'What CAT percentile do I need for an IPU MBA?',
     'answer'   => 'GGSIPU publishes ranks, not percentiles. In round 3 of 2026-27, the CAT route closed at rank 304 for the USMS MBA, 520 at MAIT and 522 at MSI, for Delhi general category candidates (' . off_cut_src('mbacat') . '). These are places among GGSIPU applicants who used CAT, not all-India CAT ranks. Past data does not promise a seat in the next cycle.'],
    ['question' => 'Does IPU MBA have a group discussion or interview?',
     'answer'   => 'Not in recent cycles. The 2025 and 2026 MBA counselling notices allot seats by merit rank through online choice filling, with no interview step (' . $a($u['notices'], 'GGSIPU notices') . '). Some older articles still mention an interview weightage; it does not appear in the official notices.'],
    ['question' => 'Will CAT 2026 be accepted for IPU MBA 2027-28?',
     'answer'   => ('Expected, but not yet confirmed. The 2026-27 cycle used CAT 2025, CMAT 2026 and CET 2026, so the 2027-28 cycle is likely to use CAT 2026, CMAT 2027 and CET 2027. This is tentative, based on the 2025 and 2026 cycles, until GGSIPU releases the 2027-28 PG brochure.')],
    ['question' => 'If I have both CAT and CMAT scores, which should I use?',
     'answer'   => 'Use the score that gives you the better rank for the colleges you want, and follow the brochure instructions on how to declare it. In round 3 of 2026-27, MAIT closed at CAT rank 520 and CMAT rank 33,501 for Delhi general category candidates, so both scores worked there. The USMS MBA list shows general category ranks on CAT only (' . off_cut_src('mbacat') . '; ' . off_cut_src('mbacmat') . ').'],
];
?>

<title>Is CAT Compulsory for IPU MBA? CAT, CMAT, CET and CUET PG</title>
<meta name="description" content="Is CAT compulsory for IPU MBA? No. GGSIPU admits MBA students on CAT, CMAT and IPU CET, with CUET PG used last. What changed between 2025 and 2026.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/is-cat-compulsory-for-ipu-mba.php">
<meta property="og:title" content="Is CAT Compulsory for IPU MBA? CAT, CMAT, CET and CUET PG">
<meta property="og:description" content="GGSIPU admits MBA students on CAT, CMAT and IPU CET, with CUET PG used last. Official notices, explained.">
<meta property="og:url" content="https://ipu.co.in/is-cat-compulsory-for-ipu-mba.php">
<meta property="og:type" content="article">

<?php
$breadcrumbs = [['Home', '/'], ['MBA Admission', '/mba-admission-ip-university.php'], ['Is CAT Compulsory?', '']];
include 'include/components/breadcrumb-schema.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'Is CAT Compulsory for IPU MBA? The Four Accepted Routes',
    'description' => 'Which entrance scores GGSIPU accepts for MBA (programme code 101), how CAT, CMAT, IPU CET and CUET PG were used in 2025 and 2026, and what to expect next cycle.',
    'mainEntityOfPage' => $page_url,
    'author' => ['@type' => 'Organization', 'name' => 'IPU Admission Guide'],
    'publisher' => ['@type' => 'Organization', 'name' => 'IPU Admission Guide', 'url' => 'https://ipu.co.in'],
    'datePublished' => '2026-11-27',
    'dateModified' => '2026-12-27',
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
$hero_h1 = 'Is CAT Compulsory for IPU MBA? The Four Accepted Routes';
$hero_intro = 'CAT, CMAT, IPU CET and CUET PG: which scores GGSIPU accepts for MBA, in what order, and what changed between the 2025 and 2026 cycles.';
$hero_breadcrumbs = $breadcrumbs;
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-12-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <h2>The short answer: no</h2>
    <p>CAT is <strong>not compulsory</strong> for an MBA at Guru Gobind Singh Indraprastha University (GGSIPU, programme code 101). GGSIPU fills MBA seats using three entrance scores, <strong>CAT, CMAT and its own IPU CET</strong>, and then offers any seats still left to <strong>CUET PG</strong> candidates.</p>
    <p>In the 2026-27 cycle, the Round 1 notice listed CAT 2025, CMAT 2026 and CET 2026 candidates together (<?= $a($u['round1_2026'], 'GGSIPU Notification 73/2026, 01.07.2026') ?>). At the final offline round, seats went first to CAT, CMAT and CET candidates and only then to CUET candidates (<?= $a($u['final_offline_2026'], 'Notification 248, 12.09.2026') ?>).</p>
    <p>So without a CAT score you still have three routes. What CAT does give you is the best shot at the few colleges that fill completely, such as USMS.</p>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">

    <section>
      <h2>The four routes into an IPU MBA</h2>
      <div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">
        <thead><tr style="background:#0d1b6e;color:#fff">
          <th style="padding:10px 12px;text-align:left">Score</th>
          <th style="padding:10px 12px;text-align:left">How GGSIPU used it in the 2026-27 cycle</th>
          <th style="padding:10px 12px;text-align:left">Source</th>
        </tr></thead>
        <tbody>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>CAT</strong></td><td style="padding:10px 12px">CAT 2025 candidates enrolled from Round 1</td><td style="padding:10px 12px"><?= $a($u['round1_2026'], 'Notification 73/2026') ?></td></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>CMAT</strong></td><td style="padding:10px 12px">CMAT 2026 candidates enrolled from Round 1</td><td style="padding:10px 12px"><?= $a($u['round1_2026'], 'Notification 73/2026') ?></td></tr>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>IPU CET</strong> (GGSIPU's own test)</td><td style="padding:10px 12px">CET 2026 candidates enrolled from Round 1</td><td style="padding:10px 12px"><?= $a($u['round1_2026'], 'Notification 73/2026') ?></td></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>CUET PG</strong></td><td style="padding:10px 12px">Separate CUET merit list for MBA; seats offered only after CAT, CMAT and CET candidates at the final round</td><td style="padding:10px 12px"><?= $a($u['cuet_merit_2026'], 'CUET merit list') ?>, <?= $a($u['final_offline_2026'], 'Notification 248') ?></td></tr>
        </tbody>
      </table></div>
      <p>The site's <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a> sets out the order of priority given in the PG brochure (CAT, then CMAT, then IPU CET, then CUET PG), the eligibility rules and the fee structure. If you only have a CUET PG score, read <a href="/ipu-mba-through-cuet-pg.php">IPU MBA through CUET PG</a>.</p>
    </section>

    <section>
      <h2>Did CAT get a head start? 2025 vs 2026</h2>
      <ul>
        <li><strong>2025-26 cycle:</strong> the first rounds were for CAT 2024 candidates only (<?= $a($u['nlt_2025'], 'Notification 22/2025, "MBA (CAT 2024 Only)"') ?>). CMAT and CET candidates joined at the spot rounds notified on 04.08.2025 (<?= $a($u['notices'], 'GGSIPU notices') ?>).</li>
        <li><strong>2026-27 cycle:</strong> CAT, CMAT and CET candidates were enrolled together from Round 1 (<?= $a($u['round1_2026'], 'Notification 73/2026, 01.07.2026') ?>).</li>
        <li><strong>2027-28 cycle:</strong> not yet announced. Expect CAT 2026, CMAT 2027 and CET 2027, then CUET PG, but whether CAT again gets the early rounds (the 2025 pattern) or all three run together (the 2026 pattern) will only be known from the 2027-28 PG brochure. This is tentative, based on the 2025 and 2026 cycles.</li>
      </ul>
    </section>

    <section>
      <h2>Where CAT actually makes a difference</h2>
      <p>For most IPU MBA colleges, the exam you took mattered less than whether you registered and filled choices on time: after all online rounds of 2026, GGSIPU still listed vacant MBA seats at most affiliated colleges (<?= $a($u['vacancy_2026'], 'vacancy list, 12.09.2026') ?>). The exceptions are the few colleges that fill, such as USMS, MAIT and MSI. These are the round 3 closing ranks of 2026-27:</p>
      <?php mba_closing_ranks_2026_short(['usms', 'mait', 'msi', 'rdias', 'iitm', 'donbosco']); ?>
      <p>The CAT ranks are places among GGSIPU applicants who used CAT, not all-India CAT ranks. At USMS, the general category MBA seats closed on CAT. MAIT and MSI also filled seats through IPU CET and CMAT, so you can reach a college that fills without CAT. For the full picture, see the <a href="/ipu-mba-cutoff-2025.php">IPU MBA cutoff page</a> and <a href="/top-mba-colleges-ipu.php">top MBA colleges under IPU</a>.</p>
    </section>

    <?php $cta_card = true; $cta_heading = 'Not sure which score to use?'; $cta_subtext = 'Tell us your CAT, CMAT or CET score and we will help you plan your college choices.'; include __DIR__ . '/include/components/cta-strip.php'; ?>

    <section>
      <h2>Which exam should you plan for?</h2>
      <h3>You already have a CAT score</h3>
      <p>Apply to GGSIPU with it. It is the score USMS has closed on, and it is accepted for every IPU MBA college.</p>
      <h3>You missed CAT or scored low</h3>
      <p>CMAT and IPU CET are full routes, not back doors. IPU CET registration closes earlier than the CAT/CMAT application: in the 2026 cycle the last and final opportunity for CET registration was 11.04.2026 (<?= $a($u['notices'], 'GGSIPU notices') ?>). See also <a href="/low-cat-score-mba-options-delhi.php">MBA options with a low CAT score</a>.</p>
      <h3>You only have MAT, XAT or GMAT</h3>
      <p>These are not among the scores in GGSIPU's MBA notices. They are used by PGDM institutes, which admit students on their own. Compare the two paths in <a href="/mba-vs-pgdm.php">MBA vs PGDM</a>.</p>
    </section>

    <?php $faq_schema = false; $faq_heading = 'CAT and IPU MBA: frequently asked questions'; include __DIR__ . '/include/components/faq-details.php'; ?>

  </div>

</div>

<?php
$related_pages = [
    ['title' => 'IPU MBA Admission Guide', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Programme code 101: eligibility, entrance priority, rounds and fees'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2026 MBA closing ranks and vacant seats'],
    ['title' => 'Low CAT Score? MBA Options in Delhi', 'url' => '/low-cat-score-mba-options-delhi.php', 'desc' => 'CMAT and CET routes, spot rounds and vacant seats'],
    ['title' => 'Top MBA Colleges under IPU', 'url' => '/top-mba-colleges-ipu.php', 'desc' => 'Which IPU MBA colleges fill first, with official data'],
    ['title' => 'MBA vs PGDM', 'url' => '/mba-vs-pgdm.php', 'desc' => 'IPU MBA degree or AICTE-approved PGDM diploma'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>
