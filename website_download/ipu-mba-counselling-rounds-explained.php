<?php require_once __DIR__ . '/include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) { session_cache_limiter('public'); session_cache_expire(30); session_start(); }
include_once("include/base-head.php");
include_once("include/form-handler.php");
require_once __DIR__ . '/include/components/mba-tables.php';

$page_url = 'https://ipu.co.in/ipu-mba-counselling-rounds-explained.php';
$d = mba_official();
$u = $d['source_urls'];
$src = [
    'no_participation_fee' => 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/06/202606051460730530.pdf',
];
$a = function (string $url, string $label): string { return mba_src_link($url, $label); };

$faqs = [
    ['question' => 'How many rounds are there in IPU MBA counselling?',
     'answer'   => 'In the 2026-27 cycle there were three online rounds (Round 3 with sliding), one online spot round and a final offline round at the Dwarka campus. CUET PG candidates were considered only at that final round (' . $a($u['final_offline_2026'], 'Notification 248') . ').'],
    ['question' => 'How much do I pay to confirm an IPU MBA seat?',
     'answer'   => 'In the 2026-27 cycle, a part academic fee of Rs 96,000 confirmed an allotted seat, after which you chose Freeze or Float (' . $a($u['round1_result_2026'], 'Notification 89/2026') . '). The 2027-28 amount is to be notified by GGSIPU.'],
    ['question' => 'Is there a counselling participation fee for IPU MBA?',
     'answer'   => 'Not in the 2026-27 cycle: GGSIPU notified that there was no counselling participation fee for admissions in 2026-27 (' . $a($src['no_participation_fee'], 'notice of 05.06.2026') . '). The online registration fee is separate. Check the 2027-28 brochure for the next cycle.'],
    ['question' => 'Can I change my choices in Round 2?',
     'answer'   => 'In 2026, yes: Round 2 opened fresh registration and fresh choice filling on 21-22.07.2026 (' . $a($u['round2_2026'], 'Notification 125/2026') . '). The window was short, so keep an updated choice list ready before the round opens.'],
    ['question' => 'What happens if I miss a round?',
     'answer'   => 'You can usually still join a later round, but each one has its own registration window. In 2026 the online spot round had a separate registration from 13 to 17.08.2026 (' . $a($u['spot_2026'], 'Notification 179/2026') . '). Missing a window means waiting for the next round, where fewer seats are left.'],
    ['question' => ('When will IPU MBA counselling ' . ADM_YEAR . ' start?'),
     'answer'   => 'GGSIPU has not announced it. Going by the last two cycles, the Round 1 result is likely between mid June and early July 2027, with rounds 2 and 3 in July, the spot round in August and the final round in September. All of this is tentative, based on the 2025 and 2026 cycles.'],
    ['question' => 'Should I freeze or float my IPU MBA seat?',
     'answer'   => 'Freeze if you are happy with the allotted college and want to leave later rounds. Float if you want to keep the seat but stay in line for a higher choice. Our choice filling guide explains both options in detail.'],
];
?>

<title>IPU MBA Counselling Rounds Explained: Dates, Windows, Fees</title>
<meta name="description" content="IPU MBA counselling, round by round: what happened in 2025 and 2026, the short choice-filling windows, the seat fee and a tentative <?= ADM_YEAR ?> calendar.">
<meta name="robots" content="index, follow">
<link rel="canonical" href="https://ipu.co.in/ipu-mba-counselling-rounds-explained.php">
<meta property="og:title" content="IPU MBA Counselling Rounds Explained: Dates, Windows, Fees">
<meta property="og:description" content="Round 1 to the final offline round: how GGSIPU MBA counselling actually ran in 2025 and 2026, with official notices.">
<meta property="og:url" content="https://ipu.co.in/ipu-mba-counselling-rounds-explained.php">
<meta property="og:type" content="article">

<?php
$breadcrumbs = [['Home', '/'], ['MBA Admission', '/mba-admission-ip-university.php'], ['MBA Counselling Rounds', '']];
include 'include/components/breadcrumb-schema.php';
?>

<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'IPU MBA Counselling Rounds Explained: From Round 1 to the Final Offline Round',
    'description' => 'How GGSIPU MBA (programme code 101) counselling runs round by round, with the official 2025 and 2026 dates, the short choice-filling windows and a tentative calendar for the next cycle.',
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
$hero_h1 = 'IPU MBA Counselling Rounds Explained: From Round 1 to the Final Offline Round';
$hero_intro = 'How GGSIPU fills MBA seats over three months, what each round asks of you, and why the short windows in July catch so many candidates out.';
$hero_breadcrumbs = $breadcrumbs;
$hero_show_form = false;
$hero_show_enquire = true;
$last_updated = '2026-11-27';
include __DIR__ . '/include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <h2>How IPU MBA counselling works, in one paragraph</h2>
    <p>GGSIPU allots MBA seats (programme code 101) through centralised online counselling on merit rank, with no interview. In the 2026-27 cycle that meant <strong>three online rounds</strong> (the third with sliding), an <strong>online spot round</strong>, and a <strong>final offline round</strong> at the Dwarka campus, running from early July to mid September (<?= $a($u['notices'], 'GGSIPU notices') ?>).</p>
    <p>Each round has its own short window. Rounds 2 and 3 typically gave candidates <strong>24 to 30 hours</strong> to register and fill choices. A seat is confirmed by paying a part academic fee, which was Rs 96,000 in the 2026-27 cycle (<?= $a($u['round1_result_2026'], 'Notification 89/2026') ?>).</p>
  </div>

  <div class="ipu-body__aside">
    <?php include __DIR__ . '/include/components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">

    <section>
      <h2>The 2026-27 cycle, round by round</h2>
      <p>These are the dates GGSIPU actually used for MBA in 2026, from its own notices.</p>
      <div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">
        <thead><tr style="background:#0d1b6e;color:#fff">
          <th style="padding:10px 12px;text-align:left">Step</th>
          <th style="padding:10px 12px;text-align:left">When (2026)</th>
          <th style="padding:10px 12px;text-align:left">Source</th>
        </tr></thead>
        <tbody>
        <?php foreach ($d['rounds_2026'] as $i => $r): ?>
          <tr style="border-bottom:1px solid #e2e8f0<?= $i % 2 ? ';background:#f8faff' : '' ?>">
            <td style="padding:10px 12px"><strong><?= htmlspecialchars($r['step']) ?></strong></td>
            <td style="padding:10px 12px"><?= htmlspecialchars($r['when']) ?></td>
            <td style="padding:10px 12px"><?= $a($r['source'], 'GGSIPU notice') ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </section>

    <section>
      <h2>What each round asks of you</h2>
      <h3>Round 1: enrolment and choice filling</h3>
      <p>In 2026, enrolment ran 03-09.07.2026 and choice filling 06-09.07.2026, for CAT 2025, CMAT 2026 and CET 2026 candidates together (<?= $a($u['round1_2026'], 'Notification 73/2026') ?>). You list the colleges and programmes you want in order; the system allots on merit rank.</p>
      <h3>After an allotment: fee, then Freeze or Float</h3>
      <p>The Round 1 result came on 10.07.2026. To keep the seat, candidates paid the part academic fee of Rs 96,000 (2026-27 cycle) by 14.07.2026 and chose Freeze or Float; withdrawal was allowed till 16.07.2026 (<?= $a($u['round1_result_2026'], 'Notification 89/2026') ?>). Freeze keeps your seat and takes you out of later rounds; Float keeps the seat while you stay in line for a higher choice. See the <a href="/ipu-choice-filling-strategy.php">choice filling strategy guide</a>.</p>
      <h3>Round 2: fresh registration, very short window</h3>
      <p>In 2026, Round 2 fresh registration and choice filling ran 21-22.07.2026 and the result came on 23.07.2026 (<?= $a($u['round2_2026'], 'Notification 125/2026') ?>). The online registration fee, non-refundable, was Rs 2,500 in the 2026-27 cycle (<?= $a($u['round2_2026'], 'Notification 125/2026') ?>).</p>
      <h3>Round 3 and sliding</h3>
      <p>Round 3 ran 29-30.07.2026 with the result by 31.07.2026, followed by sliding and physical reporting (<?= $a($u['notices'], 'GGSIPU notices') ?>).</p>
      <h3>Online spot round</h3>
      <p>A separate registration and fresh choice filling ran 13-17.08.2026; spot round registration cost Rs 500 in the 2026-27 cycle (<?= $a($u['spot_2026'], 'Notification 179/2026') ?>).</p>
      <h3>CUET merit list and final offline round</h3>
      <p>GGSIPU published a CUET merit list for MBA on 25.08.2026 (<?= $a($u['cuet_merit_2026'], 'CUET merit list') ?>) and the list of seats still vacant on 12.09.2026 (<?= $a($u['vacancy_2026'], 'vacancy list') ?>). The final offline counselling was held on 14.09.2026 at the Dwarka campus: CAT, CMAT and CET candidates first, then CUET candidates (<?= $a($u['final_offline_2026'], 'Notification 248') ?>). More in <a href="/ipu-mba-through-cuet-pg.php">IPU MBA through CUET PG</a>.</p>
    </section>

    <section>
      <h2>Why the windows matter: 24 to 30 hours</h2>
      <p>The rounds that decide most allotments are the shortest. In 2026, Round 2 was moved forward from the announced date to a registration and choice-filling window of 21-22.07.2026 (<?= $a($u['round2_2026'], 'Notification 125/2026') ?>), and Round 3 ran over 29-30.07.2026 (<?= $a($u['notices'], 'GGSIPU notices') ?>). A candidate who checks the portal once a week can miss a whole round.</p>
      <ul>
        <li>Keep your login, documents and an ordered college list ready before Round 1 results.</li>
        <li>Check the <?= $a($u['notices'], 'official notices page') ?> daily from early July to mid September.</li>
        <li>Decide in advance which colleges you would Freeze on, so the fee deadline does not force a rushed choice.</li>
      </ul>
    </section>

    <?php $cta_card = true; $cta_heading = 'A round window just opened?'; $cta_subtext = 'Call us the same day: we will help you check your choice list before it closes.'; include __DIR__ . '/include/components/cta-strip.php'; ?>

    <section>
      <h2>2025 vs 2026: what changed</h2>
      <div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">
        <thead><tr style="background:#0d1b6e;color:#fff">
          <th style="padding:10px 12px;text-align:left">Step</th>
          <th style="padding:10px 12px;text-align:left">2025-26 cycle</th>
          <th style="padding:10px 12px;text-align:left">2026-27 cycle</th>
        </tr></thead>
        <tbody>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>Who took part in the first rounds</strong></td><td style="padding:10px 12px">CAT 2024 candidates only (<?= $a($u['nlt_2025'], 'Notification 22/2025') ?>)</td><td style="padding:10px 12px">CAT, CMAT and CET together (<?= $a($u['round1_2026'], 'Notification 73/2026') ?>)</td></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>Round 1 result</strong></td><td style="padding:10px 12px">About 26.06.2025 (<?= $a($u['notices'], 'notices') ?>)</td><td style="padding:10px 12px">10.07.2026 (<?= $a($u['round1_result_2026'], 'Notification 89/2026') ?>)</td></tr>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>Round 2</strong></td><td style="padding:10px 12px">Schedule 08-09.07.2025, result about 15.07.2025 (<?= $a($u['notices'], 'notices') ?>)</td><td style="padding:10px 12px">21-22.07.2026, result 23.07.2026 (<?= $a($u['round2_2026'], 'Notification 125/2026') ?>)</td></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>Round 3</strong></td><td style="padding:10px 12px">22.07.2025 (<?= $a($u['notices'], 'notices') ?>)</td><td style="padding:10px 12px">29-30.07.2026, result by 31.07.2026 (<?= $a($u['notices'], 'notices') ?>)</td></tr>
          <tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px 12px"><strong>Online spot round(s)</strong></td><td style="padding:10px 12px">Spot 01 and 02 notified 04.08.2025; CMAT and CET joined here (<?= $a($u['notices'], 'notices') ?>)</td><td style="padding:10px 12px">13-17.08.2026 (<?= $a($u['spot_2026'], 'Notification 179/2026') ?>)</td></tr>
          <tr style="border-bottom:1px solid #e2e8f0;background:#f8faff"><td style="padding:10px 12px"><strong>Offline / CUET round</strong></td><td style="padding:10px 12px">Special offline round notified 29.08.2025; CUET-based round 11-12.09.2025 (<?= $a($u['notices'], 'notices') ?>)</td><td style="padding:10px 12px">Final offline counselling 14.09.2026, Dwarka (<?= $a($u['final_offline_2026'], 'Notification 248') ?>)</td></tr>
        </tbody>
      </table></div>
      <p>In both years the pattern was the same: counselling from late June or early July to mid September, with the short windows in July.</p>
    </section>

    <section>
      <h2>Tentative calendar for the 2027-28 cycle</h2>
      <p>GGSIPU has not published the 2027-28 MBA schedule. This projection is built from the dates it actually used in 2025 and 2026; it is tentative, based on the 2025 and 2026 cycles.</p>
      <?php mba_timeline_2027(); ?>
      <p>For eligibility, accepted scores and fees, see the <a href="/mba-admission-ip-university.php">IPU MBA admission guide</a>. For which colleges fill and which do not, see the <a href="/ipu-mba-cutoff-2025.php">IPU MBA cutoff page</a>.</p>
    </section>

    <?php $faq_schema = false; $faq_heading = 'IPU MBA counselling: frequently asked questions'; include __DIR__ . '/include/components/faq-details.php'; ?>

  </div>

</div>

<?php
$related_pages = [
    ['title' => 'IPU MBA Admission Guide', 'url' => '/mba-admission-ip-university.php', 'desc' => 'Programme code 101: eligibility, entrance priority, rounds and fees'],
    ['title' => 'IPU MBA Cutoff', 'url' => '/ipu-mba-cutoff-2025.php', 'desc' => 'Official 2025 MBA closing ranks and 2026 vacant seats'],
    ['title' => 'IPU MBA through CUET PG', 'url' => '/ipu-mba-through-cuet-pg.php', 'desc' => 'The final-round route for CUET PG candidates'],
    ['title' => 'IPU Choice Filling Strategy', 'url' => '/ipu-choice-filling-strategy.php', 'desc' => 'Freeze vs float and how to order your choices'],
    ['title' => 'Top MBA Colleges under IPU', 'url' => '/top-mba-colleges-ipu.php', 'desc' => 'Which IPU MBA colleges fill first, with official data'],
];
include 'include/components/related-pages.php';
?>

<?php include_once("include/base-footer.php"); ?>

</body>
</html>
