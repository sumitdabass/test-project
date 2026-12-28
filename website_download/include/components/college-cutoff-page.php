<?php
/**
 * College cutoff page template.
 * Page file sets $cp = ['slug','short','institute','title','meta','h1','intro','published','related'] first.
 * Renders the full document (head through footer). Fails loudly (HTTP 500) if the institute has no data,
 * so a mistyped key can never ship a silently thin page.
 */
$cp = $cp ?? null;
if (!$cp) { http_response_code(500); exit('college-cutoff-page: $cp not set'); }

$load = function ($file) { return is_file($file) ? include $file : []; };
$data25 = $load(__DIR__ . '/../data/btech-cutoffs-2025.php');
$rows25 = $data25[$cp['institute']] ?? [];
// 2026 ranks come from the official lists in include/data/cutoffs-2026.php, the same data the other pages use.
require_once __DIR__ . '/official-tables.php';
$key26 = ['Maharaja Agrasen Institute of Technology' => 'mait', 'Maharaja Surajmal Institute Technology' => 'msit'][$cp['institute']] ?? null;
$rows26 = [];
foreach ($key26 ? (off_cut()['btech'][$key26] ?? []) : [] as $branch => $e) {
    foreach (['delhi' => 'd', 'outside' => 'o'] as $quota => $q) {
        foreach ($e[$q] as $i => $pair) if ($pair) $rows26[$branch]['round_' . ($i + 1)][$quota] = ['min' => $pair[0], 'max' => $pair[1]];
    }
}
if (!$rows25 && !$rows26) {
    error_log('college-cutoff-page: no cutoff data for ' . $cp['institute']);
    http_response_code(500);
    exit('No cutoff data for this institute');
}
$rows = $rows26 ?: $rows25;              // newest available year drives the summary
$data_year = $rows26 ? '2026' : '2025';

$fmt = fn($n) => off_inr((int) $n);
$src = $rows26 ? ' (' . off_cut_src('btech') . ')' : '';
// Overall closing-rank span for a branch across rounds 1-3: best (lowest) min to worst (highest) max.
$span = function (array $b, string $quota) {
    $mins = $maxs = [];
    foreach (['round_1', 'round_2', 'round_3'] as $r) {
        if (isset($b[$r][$quota]['min'])) { $mins[] = $b[$r][$quota]['min']; $maxs[] = $b[$r][$quota]['max']; }
    }
    return $mins ? [min($mins), max($maxs)] : null;
};

$url = 'https://ipu.co.in/' . $cp['slug'];
// Closing rank (Max Rank) of the last Delhi-quota seat in a round, for one branch.
$close = function (array $b, string $round) { return $b[$round]['delhi']['max'] ?? null; };
// CSE has a first and, at some colleges, a second shift. Each shift closes at its own rank, so they are listed separately.
$cse = array_values(array_filter($rows, fn($b) => strpos($b, 'Computer Science & Engineering') === 0, ARRAY_FILTER_USE_KEY));
$cse_line = function (string $quota) use ($cse, $fmt): string {
    $out = [];
    foreach ($cse as $i => $b) {
        if (!isset($b['round_1'][$quota]['max'], $b['round_3'][$quota]['max'])) continue;
        $out[] = ($i ? 'the second shift closed at ' : 'CSE closed at JEE Main rank ') . $fmt($b['round_1'][$quota]['max']) . ' in round 1 and ' . $fmt($b['round_3'][$quota]['max']) . ' in round 3';
    }
    return implode('; ', $out);
};
$faqs = [];
if ($line = $cse_line('delhi')) {
    $faqs[] = ['question' => "What is the {$cp['short']} cutoff for CSE?",
        'answer' => "In the {$data_year} GGSIPU counselling, for Delhi-quota General candidates, $line. The closing rank is the last rank that got a seat."];
}
if ($line = $cse_line('outside')) {
    $faqs[] = ['question' => "What is the {$cp['short']} cutoff for students from outside Delhi?",
        'answer' => "In the {$data_year} counselling, for outside-Delhi General candidates, $line. Outside-Delhi ranks are much tighter because far fewer seats are reserved for them."];
}
if ($cse && ($c1 = $close($cse[0], 'round_1')) !== null && ($c2 = $close($cse[0], 'round_2')) !== null && ($c3 = $close($cse[0], 'round_3')) !== null) {
    $faqs[] = ['question' => "Do closing ranks change between rounds at {$cp['short']}?",
        'answer' => "Yes. For CSE, the last Delhi-quota seat at {$cp['short']} closed at rank " . $fmt($c1) . " in Round 1, " . $fmt($c2) . " in Round 2 and " . $fmt($c3) . " in Round 3 of {$data_year}, a movement of " . $fmt(abs($c3 - $c1)) . " ranks from Round 1 to Round 3. Seats released by candidates who freeze or leave push the cutoff later in each round."];
}
$faqs[] = ['question' => "How do I read Min Rank and Max Rank in the {$cp['short']} cutoff table?",
    'answer' => "Min Rank is the best (lowest) JEE Main rank that received a seat in that round; Max Rank is the last rank that received one. If your rank is below the Max Rank for your branch and quota in an earlier round, you had a realistic chance."];
$faqs[] = ['question' => "Is the {$cp['short']} cutoff the same every year?",
    'answer' => "No. Closing ranks move with the number of candidates, seat matrix and branch demand. Use these figures to compare branches and rounds, then check the latest round notice before filling choices."];
$faqs[] = ['question' => "Does {$cp['short']} offer management-quota seats?",
    'answer' => "Some IPU-affiliated engineering colleges fill part of their intake under management or sponsored quota outside the JEE Main merit list. Read our management-quota guide for how the process works."];

$related_pages = $cp['related'];
$breadcrumbs = [['Home', '/'], ['B.Tech Admission', '/IPU-B-Tech-admission-2026.php'], [$cp['short'] . ' Cutoff', '']];
$ld_article = json_encode([
    '@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $cp['h1'],
    'description' => $cp['meta'],
    'author' => ['@type' => 'Organization', 'name' => 'IPU Admission Guide'],
    'publisher' => ['@type' => 'Organization', 'name' => 'IPU Admission Guide', 'url' => 'https://ipu.co.in'],
    'datePublished' => $cp['published'], 'dateModified' => $cp['modified'] ?? $cp['published'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

include_once __DIR__ . '/../base-head.php';
?>
<title><?= htmlspecialchars($cp['title']) ?></title>
<meta name="description" content="<?= htmlspecialchars($cp['meta']) ?>">
<link rel="canonical" href="<?= $url ?>">
<meta property="og:title" content="<?= htmlspecialchars($cp['title']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($cp['meta']) ?>">
<meta property="og:url" content="<?= $url ?>">
<meta property="og:type" content="article">
<meta property="og:site_name" content="IPU Admission Guide">
<script type="application/ld+json"><?= $ld_article ?></script>
<?php include __DIR__ . '/breadcrumb-schema.php'; ?>
<?php include __DIR__ . '/article-frame-css.php'; ?>
</head>
<body>
<?php include_once __DIR__ . '/../base-nav.php'; ?>
<?php
$hero_h1 = $cp['h1'];
$hero_breadcrumbs = $breadcrumbs;
$hero_call_label = 'Call about ' . $cp['short'] . ' cutoff';
$hero_show_form = false;
$hero_show_enquire = true;
include __DIR__ . '/page-hero.php';
?>
<div class="ipu-body">

  <div class="ipu-body__intro">

  <section id="ai-summary" style="background:#f0f7ff;border-left:4px solid #1a3a9c;padding:20px 24px;border-radius:0 8px 8px 0;margin-bottom:32px">
    <p style="font-weight:700;color:#0d1b6e;margin-bottom:8px">AI Summary</p>
    <p style="margin:0;color:#4a5568;font-size:15px"><?= htmlspecialchars($cp['intro']) ?></p>
  </section>

  <p style="background:#fff8e1;border-left:4px solid #f59e0b;padding:14px 18px;border-radius:0 8px 8px 0;font-size:14px;color:#4a5568">
    <strong>Note:</strong> figures are General category, Delhi (home-state) and Outside-Delhi quota closing ranks from GGSIPU counselling rounds 1 to 3. Category-wise cutoffs are more relaxed.
  </p>

  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
  <h2>Branch-wise closing ranks, <?= $data_year ?> (all rounds)</h2>
  <div style="overflow-x:auto;border:1px solid #e2e8f0;border-radius:8px">
    <table style="width:100%;min-width:560px;border-collapse:collapse;font-size:14px">
      <thead><tr style="background:#0d1b6e;color:#fff"><th style="padding:10px;text-align:left">Branch</th><th style="padding:10px;text-align:center">Delhi quota</th><th style="padding:10px;text-align:center">Outside Delhi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $branch => $rounds): $d = $span($rounds, 'delhi'); $o = $span($rounds, 'outside'); ?>
        <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px"><?= htmlspecialchars($branch) ?></td>
          <td style="padding:10px;text-align:center"><?= $d ? $fmt($d[0]) . ' – ' . $fmt($d[1]) : '—' ?></td>
          <td style="padding:10px;text-align:center"><?= $o ? $fmt($o[0]) . ' – ' . $fmt($o[1]) : '—' ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p style="font-size:13px;color:#64748b;margin-top:8px">Source: GGSIPU <?= $data_year ?> B.Tech counselling, rounds 1, 2 and 3<?= $src ?>. Read the ranks as Min – Max JEE Main rank.</p>


  <h2 style="margin-top:32px">How closing ranks move from Round 1 to Round 3</h2>
  <p style="font-size:14px;color:#4a5568">Last Delhi-quota seat (Max Rank) in each round. A larger number in a later round means the cutoff opened up as seats were released.</p>
  <div style="overflow-x:auto;border:1px solid #e2e8f0;border-radius:8px">
    <table style="width:100%;min-width:560px;border-collapse:collapse;font-size:14px">
      <thead><tr style="background:#0d1b6e;color:#fff"><th style="padding:10px;text-align:left">Branch</th><th style="padding:10px;text-align:center">Round 1</th><th style="padding:10px;text-align:center">Round 2</th><th style="padding:10px;text-align:center">Round 3</th><th style="padding:10px;text-align:center">Round 1 to Round 3</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $branch => $rounds): $c1 = $close($rounds, 'round_1'); $c2 = $close($rounds, 'round_2'); $c3 = $close($rounds, 'round_3'); ?>
        <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px"><?= htmlspecialchars($branch) ?></td>
          <td style="padding:10px;text-align:center"><?= $c1 !== null ? $fmt($c1) : '—' ?></td>
          <td style="padding:10px;text-align:center"><?= $c2 !== null ? $fmt($c2) : '—' ?></td>
          <td style="padding:10px;text-align:center"><?= $c3 !== null ? $fmt($c3) : '—' ?></td>
          <td style="padding:10px;text-align:center"><?= ($c1 !== null && $c3 !== null) ? ($c3 >= $c1 ? '+' : '−') . $fmt(abs($c3 - $c1)) : '—' ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p style="font-size:13px;color:#64748b;margin-top:8px">Source: GGSIPU <?= $data_year ?> B.Tech counselling<?= $src ?>. Compare Round 1 to Round 3 before deciding how many rounds to wait.</p>

  <p>Planning your choice list? Call <a href="tel:+919899991342"><strong>9899991342</strong></a> for free rank guidance.</p>

<?php
$cta_card = true;
$cta_heading = "Need Help with {$cp['short']} Cutoff Analysis?";
$cta_subtext = "Get free rank analysis and a realistic choice-filling plan";
include __DIR__ . '/cta-strip.php';
include __DIR__ . '/faq-details.php';
?>
  </div>

</div>

<?php
include __DIR__ . '/related-pages.php';
include_once __DIR__ . '/../base-footer.php';
?>
</body>
</html>
