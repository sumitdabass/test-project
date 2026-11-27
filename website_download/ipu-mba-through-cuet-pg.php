<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
require_once __DIR__ . '/include/components/mba-tables.php';

$page_url = 'https://ipu.co.in/ipu-mba-through-cuet-pg.php';
$u = mba_official()['source_urls'];
$a = function (string $url, string $label): string { return mba_src_link($url, $label); };
$vac_total = array_sum(array_column(mba_official()['vacancy_2026_09_12'], 'vacant'));

$faqs = [
    ['question' => 'Is CUET PG accepted for IPU MBA?',
     'answer'   => 'Yes, but as the last route. GGSIPU first offers MBA seats to CAT, CMAT and IPU CET candidates. At the 2026 final offline round, the remaining seats were then offered to CUET candidates (' . $a($u['final_offline_2026'], 'Notification 248, 12.09.2026') . ').'],
    ['question' => 'When does IPU consider CUET PG candidates for MBA?',
     'answer'   => 'At the end of the cycle. In 2026, GGSIPU published a CUET merit list for MBA on 25.08.2026 (' . $a($u['cuet_merit_2026'], 'CUET merit list') . ') and held the final offline counselling on 14.09.2026 at the Dwarka campus (' . $a($u['final_offline_2026'], 'Notification 248') . ').'],
    ['question' => 'Can I get USMS through CUET PG?',
     'answer'   => 'Very unlikely. On GGSIPU\'s vacancy list of 12.09.2026, USMS had 1 MBA seat left and none in MBA (Analytics) or MBA (Financial Analysis), and CAT, CMAT and CET candidates get first claim on those at the final round (' . $a($u['vacancy_2026'], 'vacancy list') . ').'],
    ['question' => 'Do I need to apply to GGSIPU if I already have a CUET PG score?',
     'answer'   => 'Yes. GGSIPU draws up its own CUET merit list for MBA (' . $a($u['cuet_merit_2026'], '25.08.2026 list') . '), so a CUET PG score alone is not enough: you need to be in GGSIPU\'s MBA application with that score. Follow the 2027-28 PG brochure on how to declare it once it is released.'],
    ['question' => 'Should I rely on CUET PG alone for an IPU MBA?',
     'answer'   => 'Better not. The CUET route opens only in September, takes only seats that are still vacant, and depends on being present at an offline round on a fixed day. If you can, also take CMAT or IPU CET, which are considered from the main rounds.'],
    ['question' => 'Will CUET PG be used for IPU MBA 2027-28?',
     'answer'   => 'Expected, but not confirmed. CUET PG was the last route in both the 2025 and 2026 cycles; the 2027-28 PG brochure will confirm it. Treat any 2027 date as tentative, based on the 2025 and 2026 cycles.'],
];
?>

<title>IPU MBA Through CUET PG: How the Final-Round Route Works</title>
<meta name="description" content="Can you get an IPU MBA through CUET PG? Yes, as the last route: GGSIPU offers leftover MBA seats to CUET candidates at the final offline round.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/ipu-mba-through-cuet-pg.php">
<meta property="og:title" content="IPU MBA Through CUET PG: How the Final-Round Route Works">
<meta property="og:description" content="GGSIPU offers leftover MBA seats to CUET PG candidates at the final offline round. Official notices and vacancy data, explained.">
<meta property="og:url" content="https://ipu.co.in/ipu-mba-through-cuet-pg.php">
<meta property="og:type" content="article">

<?php
$breadcrumbs = [['Home', '/'], ['MBA Admission', '/mba-admission-ip-university.php'], ['MBA through CUET PG', '']];
include 'include/components/breadcrumb-schema.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'IPU MBA Through CUET PG: How the Final-Round Route Works',
    'description' => 'How GGSIPU uses CUET PG scores for MBA (programme code 101): the CUET merit list, the final offline round and which colleges still had seats.',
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
$hero_h1 = 'IPU MBA Through CUET PG: How the Final-Round Route Works';
$hero_intro = 'CUET PG is GGSIPU\'s fourth and last route into an MBA. Here is when it is used, how it worked in 2025 and 2026, and which colleges still had seats.';
$hero_breadcrumbs = $breadcrumbs;
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-11-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <h2>Yes, but only for the seats left at the end</h2>
    <p>You can get an MBA at a GGSIPU college with a <strong>CUET PG</strong> score, but it is the last route. GGSIPU fills MBA seats (programme code 101) first from CAT, CMAT and IPU CET candidates through the online rounds. Whatever is still vacant at the final offline round is then offered to CUET candidates.</p>
    <p>The 2026 final-round notice puts it plainly: first priority goes to the national-level test and CET candidates, and "thereafter, the remaining seats will be offered to the CUET candidates" (<?= $a($u['final_offline_2026'], 'GGSIPU Notification 248, 12.09.2026') ?>).</p>
    <p>The good news is that seats do remain. After all online rounds in 2026, GGSIPU's own list still showed <?= (int) $vac_total ?> vacant MBA seats (<?= $a($u['vacancy_2026'], 'vacancy list, 12.09.2026') ?>). The catch is that they are mostly at colleges that do not fill, and the route runs on one day in September.</p>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">

    <section>
      <h2>How the CUET PG route worked in 2026</h2>
      <ol>
        <li><strong>Main rounds without CUET:</strong> Round 1 listed CAT 2025, CMAT 2026 and CET 2026 candidates only (<?= $a($u['round1_2026'], 'Notification 73/2026, 01.07.2026') ?>). Rounds 2, 3 and the online spot round followed in July and August.</li>
        <li><strong>CUET merit list:</strong> GGSIPU published a separate CUET merit list for MBA (code 101) on 25.08.2026 (<?= $a($u['cuet_merit_2026'], 'CUET merit list') ?>).</li>
        <li><strong>Vacancy list:</strong> after the online rounds, GGSIPU published the MBA seats still vacant on 12.09.2026 (<?= $a($u['vacancy_2026'], 'vacancy list') ?>); a combined rank list followed on 13.09.2026 (<?= $a($u['notices'], 'GGSIPU notices') ?>).</li>
        <li><strong>Final offline counselling:</strong> held on 14.09.2026 at the Dwarka campus. CAT, CMAT and CET candidates were taken first; the remaining seats went to CUET candidates (<?= $a($u['final_offline_2026'], 'Notification 248') ?>).</li>
      </ol>
      <p>The 2025 cycle followed the same shape: CUET merit lists on 25.08.2025 and 13.09.2025 and a CUET-based round on 11-12.09.2025 (<?= $a($u['notices'], 'GGSIPU notices') ?>). For the round-by-round calendar, see <a href="/ipu-mba-counselling-rounds-explained.php">IPU MBA counselling rounds explained</a>.</p>
    </section>

    <section>
      <h2>Which colleges still had seats for the final round</h2>
      <p>This is the official list of MBA vacancies after all online rounds of 2026. These were the seats on the table at the final offline round, before CAT, CMAT and CET candidates took their pick.</p>
      <?php mba_vacancy_table(); ?>
      <p>Read it two ways. Colleges with large numbers had room for CUET candidates. Colleges that were full or nearly full (USMS, Maharaja Surajmal Institute, MAIT, Don Bosco Institute of Technology, Army Institute of Management &amp; Technology) were realistically out of reach for a CUET-only candidate. The 2027 numbers will differ; these are 2026 figures, not a forecast.</p>
    </section>

    <?php $cta_card = true; $cta_heading = 'Only have a CUET PG score?'; $cta_subtext = 'We can help you plan for the final round and shortlist colleges that still had seats.'; include __DIR__ . '/include/components/cta-strip.php'; ?>

    <section>
      <h2>How to keep the CUET option open</h2>
      <ul>
        <li><strong>Apply to GGSIPU, not just to NTA.</strong> GGSIPU builds its own CUET merit list for MBA from its applicants, so your CUET PG score has to be in your GGSIPU MBA application. Follow the 2027-28 PG brochure instructions when they are out.</li>
        <li><strong>Watch September closely.</strong> The CUET merit list, the vacancy list and the offline round came within about three weeks of each other in 2026. Check the <?= $a($u['notices'], 'official notices page') ?> regularly from late August.</li>
        <li><strong>Plan to be in Dwarka on the day.</strong> The 2026 final round was offline at the university campus (<?= $a($u['final_offline_2026'], 'Notification 248') ?>).</li>
        <li><strong>Add a second score if you can.</strong> CMAT or IPU CET candidates are considered from the main rounds and get first claim at the final round. See <a href="/is-cat-compulsory-for-ipu-mba.php">is CAT compulsory for IPU MBA?</a> and <a href="/low-cat-score-mba-options-delhi.php">MBA options with a low CAT score</a>.</li>
      </ul>
      <p>Expect the 2027-28 cycle to follow a similar pattern, with CUET used last. Dates are tentative, based on the 2025 and 2026 cycles, until GGSIPU publishes the 2027-28 schedule. Full process and fees: <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a>; past closing ranks: <a href="/ipu-mba-cutoff-2025.php">IPU MBA cutoff</a>.</p>
    </section>

    <?php $faq_schema = false; $faq_heading = 'IPU MBA through CUET PG: frequently asked questions'; include __DIR__ . '/include/components/faq-details.php'; ?>

  </div>

</div>

<?php
$related_pages = [
    ['title' => 'IPU MBA Admission Guide', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Programme code 101: eligibility, entrance priority, rounds and fees'],
    ['title' => 'Is CAT Compulsory for IPU MBA?', 'url' => '/is-cat-compulsory-for-ipu-mba.php', 'desc' => 'CAT, CMAT, IPU CET and CUET PG routes explained'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2025 MBA closing ranks and 2026 vacant seats'],
    ['title' => 'Low CAT Score? MBA Options in Delhi', 'url' => '/low-cat-score-mba-options-delhi.php', 'desc' => 'CMAT and CET routes, spot rounds and vacant seats'],
    ['title' => 'MBA vs PGDM', 'url' => '/mba-vs-pgdm.php', 'desc' => 'IPU MBA degree or AICTE-approved PGDM diploma'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>
