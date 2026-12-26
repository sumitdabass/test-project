<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
require_once __DIR__ . '/include/components/mba-tables.php';

$page_url = 'https://ipu.co.in/usms-vs-mait-vs-msi-mba.php';
$d = mba_official();
$u = $d['source_urls'];
$src = [
    'mq_ch12' => 'https://www.ipu.ac.in/adm2026/adm2026br/br280126pgprg/ch12.pdf',
];
$a = function (string $url, string $label): string { return mba_src_link($url, $label); };

// The three colleges as they appear in the official lists (vacancy list names; 2025 cut-off list short names).
$colleges = [
    'USMS' => ['name' => 'University School of Management Studies', 'short' => 'USMS', 'page' => '/usms-admission.php', 'where' => 'Dwarka (GGSIPU campus)', 'type' => 'GGSIPU\'s own university school'],
    'MAIT' => ['name' => 'Maharaja Agrasen Institute of Technology', 'short' => 'MAIT', 'page' => '/mait-admission.php', 'where' => 'Rohini', 'type' => 'Affiliated institute'],
    'MSI'  => ['name' => 'Maharaja Surajmal Institute', 'short' => 'MSI', 'page' => '/msi-admission.php', 'where' => 'Janakpuri', 'type' => 'Affiliated institute'],
];
foreach ($colleges as $k => &$c) {
    $c['vacancy'] = array_values(array_filter($d['vacancy_2026_09_12'], fn($r) => $r['institute'] === $c['name']));
    $c['ranks']   = array_values(array_filter($d['closing_ranks_2025'], fn($r) => $r['institute'] === $c['short']));
}
unset($c);
$usms_fee = $d['fees']['University School of Management Studies (USMS), Dwarka'];

$vac_cell = function (array $rows): string {
    if (!$rows) return 'Not on the list';
    return implode('<br>', array_map(fn($r) => htmlspecialchars($r['programme']) . ': <strong>' . (int) $r['vacant'] . '</strong>', $rows));
};
$rank_cell = function (array $rows): string {
    if (!$rows) return 'No closing rank published';
    return implode('<br>', array_map(fn($r) => htmlspecialchars($r['programme']) . ': ' . htmlspecialchars($r['exam']) . ' rank <strong>' . number_format($r['rank']) . '</strong>', $rows));
};

$faqs = [
    ['question' => 'Which is better for MBA: USMS, MAIT or MSI?',
     'answer'   => 'All three fill almost completely, which is the clearest sign of demand: on GGSIPU\'s vacancy list of 12.09.2026, USMS had 1 MBA seat left, MAIT 2 and MSI none (' . $a($u['vacancy_2026'], 'vacancy list') . '). USMS is the university\'s own school; MAIT and MSI are affiliated institutes. Compare fees, location and verified placement data for your own goal rather than a ranking.'],
    ['question' => 'What CAT or CMAT rank do I need for USMS or MAIT MBA?',
     'answer'   => 'GGSIPU\'s 2025 list gave closing ranks of CAT 371 for USMS MBA and CMAT 18,019 for MAIT MBA (' . $a($u['cutoff_2025'], 'GGSIPU list, 01.09.2025') . '). It published no closing rank for MSI that year, and we could not locate published 2026 closing ranks in GGSIPU\'s notices. Ranks change every year.'],
    ['question' => 'What is the MBA fee at USMS?',
     'answer'   => 'For the batch admitted in 2026-27, USMS tuition was Rs ' . mba_inr($usms_fee['tuition_yr1']) . ' in year 1, Rs ' . mba_inr($usms_fee['total_yr1']) . ' with university and other charges (' . $a($usms_fee['source'], 'PG brochure 2026-27, Ch 14') . '). Fees for the 2027-28 batch are to be notified.'],
    ['question' => 'What is the MBA fee at MAIT and MSI?',
     'answer'   => 'Both are affiliated institutes, so their MBA fee is the one fixed for each of them by the Delhi government\'s 6th SFRC notification, which covers batches from 2025-26 to 2027-28 (' . $a($u['sfrc_2025'], 'SFRC notification') . '). We have not reproduced those figures here; check the notification or ask the institute.'],
    ['question' => 'Do USMS, MAIT and MSI have management quota MBA seats?',
     'answer'   => 'USMS does not: management quota is not available at university schools (' . $a($src['mq_ch12'], 'PG brochure 2026-27, Ch 12') . '). It applies only to unaided institutes, so for MAIT and MSI check the management quota seat list GGSIPU publishes each July.'],
    ['question' => 'Do these colleges offer MBA specialisations?',
     'answer'   => 'On GGSIPU\'s 2026 vacancy list, USMS appears with three programmes: MBA, MBA (Analytics) and MBA (Financial Analysis). MAIT and MSI appear with MBA only (' . $a($u['vacancy_2026'], 'vacancy list') . '). Electives within the MBA are set by each college.'],
];
?>

<title>USMS vs MAIT vs MSI MBA: Fees, Closing Ranks and Seats</title>
<meta name="description" content="USMS vs MAIT vs MSI for an IPU MBA, compared only on official data: 2025 closing ranks, 2026 vacant seats, fees and management quota rules.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/usms-vs-mait-vs-msi-mba.php">
<meta property="og:title" content="USMS vs MAIT vs MSI MBA: Fees, Closing Ranks and Seats">
<meta property="og:description" content="Three IPU MBA colleges that fill, compared on GGSIPU's own data: closing ranks, vacant seats, fees and management quota.">
<meta property="og:url" content="https://ipu.co.in/usms-vs-mait-vs-msi-mba.php">
<meta property="og:type" content="article">

<?php
$breadcrumbs = [['Home', '/'], ['MBA Admission', '/mba-admission-ip-university.php'], ['USMS vs MAIT vs MSI', '']];
include 'include/components/breadcrumb-schema.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'USMS vs MAIT vs MSI for MBA: What the Official Data Shows',
    'description' => 'A comparison of three GGSIPU MBA colleges that fill, using only GGSIPU data: closing ranks, vacant seats, fees and management quota rules.',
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
$hero_h1 = 'USMS vs MAIT vs MSI for MBA: What the Official Data Shows';
$hero_intro = 'Three IPU MBA colleges that fill, compared only on what GGSIPU has published, and a plain list of what it has not.';
$hero_breadcrumbs = $breadcrumbs;
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-11-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <h2>Why these three</h2>
    <p>Most IPU MBA colleges still had vacant seats after all online rounds in 2026. <strong>USMS</strong> (University School of Management Studies), <strong>MAIT</strong> (Maharaja Agrasen Institute of Technology) and <strong>MSI</strong> (Maharaja Surajmal Institute) were among the few that were full or nearly full, with 1, 2 and 0 general MBA seats left on GGSIPU's list of 12.09.2026 (<?= $a($u['vacancy_2026'], 'official vacancy list') ?>).</p>
    <p>This page compares them only on figures GGSIPU has published. Where a number is not published (MBA placements, the MAIT and MSI fee figures) or we could not locate it (2026 closing ranks), we say so instead of guessing.</p>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">

    <section>
      <h2>Side by side</h2>
      <div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">
        <thead><tr style="background:#0d1b6e;color:#fff">
          <th style="padding:10px 12px;text-align:left">Point</th>
          <?php foreach ($colleges as $c): ?><th style="padding:10px 12px;text-align:left"><?= htmlspecialchars($c['short']) ?></th><?php endforeach; ?>
        </tr></thead>
        <tbody>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>What it is</strong></td>
            <?php foreach ($colleges as $c): ?><td style="padding:10px 12px"><?= htmlspecialchars($c['type']) ?>, <?= htmlspecialchars($c['where']) ?></td><?php endforeach; ?></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>Vacant seats after online rounds, 12.09.2026</strong></td>
            <?php foreach ($colleges as $c): ?><td style="padding:10px 12px"><?= $vac_cell($c['vacancy']) ?></td><?php endforeach; ?></tr>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>Closing rank, 2025</strong></td>
            <?php foreach ($colleges as $c): ?><td style="padding:10px 12px"><?= $rank_cell($c['ranks']) ?></td><?php endforeach; ?></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>Year-1 MBA fee</strong></td>
            <td style="padding:10px 12px">Tuition Rs <?= mba_inr($usms_fee['tuition_yr1']) ?>; total Rs <?= mba_inr($usms_fee['total_yr1']) ?> (<?= htmlspecialchars($usms_fee['batch']) ?> batch) &mdash; <?= $a($usms_fee['source'], 'PG brochure, Ch 14') ?></td>
            <td style="padding:10px 12px">Fixed by the 6th SFRC notification; figure not reproduced here &mdash; <?= $a($u['sfrc_2025'], 'SFRC notification') ?></td>
            <td style="padding:10px 12px">Fixed by the 6th SFRC notification; figure not reproduced here &mdash; <?= $a($u['sfrc_2025'], 'SFRC notification') ?></td></tr>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>Management quota</strong></td>
            <td style="padding:10px 12px">None (university school) &mdash; <?= $a($src['mq_ch12'], 'PG brochure, Ch 12') ?></td>
            <td style="padding:10px 12px">Only if listed on GGSIPU's MQ seat list for the year</td>
            <td style="padding:10px 12px">Only if listed on GGSIPU's MQ seat list for the year</td></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>MBA placement data</strong></td>
            <td style="padding:10px 12px" colspan="3">Not published by GGSIPU for any of the three; ask each college for its latest MBA placement report</td></tr>
        </tbody>
      </table></div>
      <p style="font-size:13px;color:#64748b;margin-top:8px">Sources: vacancies from GGSIPU's &ldquo;Vacant seats for MBA (CET Code-101)&rdquo;, 12.09.2026 (<?= $a($u['vacancy_2026'], 'PDF') ?>); closing ranks from GGSIPU's &ldquo;Tentative vacancy and maximum cut-off rank&rdquo;, 01.09.2025 (<?= $a($u['cutoff_2025'], 'PDF') ?>); fees and quota as linked in each cell. Locations from our college pages.</p>
    </section>

    <section>
      <h2>What the numbers tell you</h2>
      <h3>USMS: the CAT-rank college</h3>
      <p>In 2025, USMS was the only MBA college whose closing ranks were CAT ranks: 371 for MBA, 702 for MBA (Analytics) and 560 for MBA (Financial Analysis) (<?= $a($u['cutoff_2025'], 'GGSIPU list, 01.09.2025') ?>). It is also the only one of the three whose fee we quote here: tuition of Rs <?= mba_inr($usms_fee['tuition_yr1']) ?> in year 1 for the batch admitted in 2026-27 (<?= $a($usms_fee['source'], 'PG brochure 2026-27, Ch 14') ?>). More on the <a href="/usms-admission.php">USMS admission page</a>.</p>
      <h3>MAIT: reachable on CMAT</h3>
      <p>MAIT's 2025 closing rank was a CMAT rank, 18,019 (<?= $a($u['cutoff_2025'], 'GGSIPU list, 01.09.2025') ?>), which makes it the clearest example of a college that fills and is reachable without a top CAT score. It had 2 MBA seats vacant on 12.09.2026 (<?= $a($u['vacancy_2026'], 'vacancy list') ?>). More on the <a href="/mait-admission.php">MAIT admission page</a>.</p>
      <h3>MSI: full in 2026, no 2025 closing rank</h3>
      <p>MSI had no vacant MBA seat on GGSIPU's list of 12.09.2026 (<?= $a($u['vacancy_2026'], 'vacancy list') ?>), but GGSIPU's 2025 list gave no closing rank for it (<?= $a($u['cutoff_2025'], 'GGSIPU list, 01.09.2025') ?>). So we cannot tell you what rank it closed at. More on the <a href="/msi-admission.php">MSI admission page</a>.</p>
    </section>

    <?php $cta_card = true; $cta_heading = 'USMS, MAIT or MSI for your rank?'; $cta_subtext = 'Share your CAT or CMAT score and we will help you order your choices.'; include __DIR__ . '/include/components/cta-strip.php'; ?>

    <section>
      <h2>What is not published (and how to find out)</h2>
      <ul>
        <li><strong>2026 closing ranks:</strong> we could not locate published 2026 closing ranks in GGSIPU's notices for any IPU MBA college; only the vacancy list is available. Our <a href="/ipu-mba-cutoff-2025.php">IPU MBA cutoff page</a> will add them if GGSIPU releases them.</li>
        <li><strong>MAIT and MSI MBA fees:</strong> fixed in the SFRC notification, which is a scanned document we have not transcribed. Ask the institute for its fee for your batch in writing, or read it in the <?= $a($u['sfrc_2025'], 'notification') ?>.</li>
        <li><strong>MBA placements:</strong> GGSIPU does not publish college-wise MBA placement figures. Ask each college for its latest MBA placement report and check how many students it covers.</li>
        <li><strong>Seat intake:</strong> the number of MBA seats per college is in GGSIPU's seat matrix for the year; check it when the 2027-28 brochure is released.</li>
      </ul>
      <p>For the full list of IPU MBA colleges, including those with seats left in 2026, see <a href="/top-mba-colleges-ipu.php">top MBA colleges under IPU</a> and the <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a>.</p>
    </section>

    <?php $faq_schema = false; $faq_heading = 'USMS vs MAIT vs MSI: frequently asked questions'; include __DIR__ . '/include/components/faq-details.php'; ?>

  </div>

</div>

<?php
$related_pages = [
    ['title' => 'IPU MBA Admission Guide', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Programme code 101: eligibility, entrance priority, rounds and fees'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2025 MBA closing ranks and 2026 vacant seats'],
    ['title' => 'USMS Admission', 'url' => '/usms-admission.php', 'desc' => 'University School of Management Studies, Dwarka'],
    ['title' => 'MAIT Admission', 'url' => '/mait-admission.php', 'desc' => 'Maharaja Agrasen Institute of Technology, Rohini'],
    ['title' => 'MSI Admission', 'url' => '/msi-admission.php', 'desc' => 'Maharaja Surajmal Institute, Janakpuri'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>
