<?php
/**
 * IPU MBA tables from official GGSIPU data (include/data/mba-2026-official.php).
 *
 * Usage (page writes its own H2 and intro; these print the table + source line):
 *   require_once __DIR__ . '/include/components/mba-tables.php';
 *   mba_timeline_2027();  mba_fee_table();  mba_vacancy_table();
 *   mba_vacancy_table('University School of Management Studies');   // one institute's rows
 */

if (!function_exists('mba_official')) {

function mba_official(): array
{
    static $d = null;
    if ($d === null) $d = include __DIR__ . '/../data/mba-2026-official.php';
    return $d;
}

/** Indian digit grouping: 193600 -> 1,93,600 */
function mba_inr(int $n): string
{
    $s = (string) $n;
    if (strlen($s) <= 3) return $s;
    $last3 = substr($s, -3);
    $rest = substr($s, 0, -3);
    return preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $last3;
}

function mba_src_link(string $url, string $label): string
{
    return '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener">' . htmlspecialchars($label) . '</a>';
}

function mba_th(string $t): string
{
    return '<th style="padding:10px 12px;text-align:left">' . $t . '</th>';
}

function mba_td(string $t): string
{
    return '<td style="padding:10px 12px">' . $t . '</td>';
}

function mba_timeline_2027(): void
{
    $d = mba_official();
    echo '<div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">';
    echo '<thead><tr style="background:#0d1b6e;color:#fff">' . mba_th('When (tentative)') . mba_th('Step') . mba_th('What happened before') . mba_th('Source') . '</tr></thead><tbody>';
    foreach ($d['timeline_2027'] as $i => $r) {
        $bg = $i % 2 ? ';background:#f8faff' : '';
        echo '<tr style="border-bottom:1px solid #e2e8f0' . $bg . '">'
            . mba_td('<strong>' . htmlspecialchars($r['when']) . '</strong>')
            . mba_td(htmlspecialchars($r['event']))
            . mba_td(htmlspecialchars($r['basis']))
            . mba_td(mba_src_link($r['source'], 'GGSIPU'))
            . '</tr>';
    }
    echo '</tbody></table></div>';
    echo '<p style="font-size:13px;color:#64748b;margin-top:8px">All 2027 dates are tentative, based on the 2025 and 2026 cycles. GGSIPU has not published the 2027-28 schedule; dates will be replaced with official ones when the notices are out.</p>';
}

function mba_fee_table(): void
{
    $d = mba_official();
    $u = $d['source_urls'];
    echo '<div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">';
    echo '<thead><tr style="background:#0d1b6e;color:#fff">' . mba_th('College') . mba_th('Batch') . mba_th('Year-1 tuition (Rs.)') . mba_th('Source') . '</tr></thead><tbody>';
    foreach ($d['fees'] as $college => $f) {
        echo '<tr style="border-bottom:1px solid #e2e8f0">'
            . mba_td('<strong>' . htmlspecialchars($college) . '</strong>')
            . mba_td(htmlspecialchars($f['batch']) . ' batch, year 1')
            . mba_td('<strong>' . mba_inr($f['tuition_yr1']) . '</strong> (total year 1: ' . mba_inr($f['total_yr1']) . ')')
            . mba_td(mba_src_link($f['source'], 'PG Brochure ' . $f['batch'] . ', Ch 14'))
            . '</tr>';
    }
    echo '<tr style="border-bottom:1px solid #e2e8f0;background:#f8faff">'
        . mba_td('<strong>Affiliated MBA colleges</strong> (every institute other than USMS)')
        . mba_td('2025-26 to 2027-28 batches')
        . mba_td('Fixed college by college by the 6th SFRC notification dated 14.07.2025')
        . mba_td(mba_src_link($u['sfrc_2025'], 'SFRC notification') . ' &middot; ' . mba_src_link($u['sfrc_ncr_2025'], 'NCR institutes'))
        . '</tr>';
    echo '</tbody></table></div>';
    echo '<ul style="font-size:14px;margin-top:12px">';
    foreach ($d['charges_2026'] as $c) {
        echo '<li>' . htmlspecialchars($c['label']) . ' (2026-27 cycle): <strong>Rs. ' . mba_inr($c['amount']) . '</strong> &mdash; ' . mba_src_link($c['source'], 'GGSIPU notice') . '</li>';
    }
    echo '</ul>';
    echo '<p style="font-size:13px;color:#64748b">USMS fees for students admitted in 2027-28: to be notified by GGSIPU in the 2027-28 PG brochure. The affiliated-college fees in the SFRC notification already cover the 2027-28 batch.</p>';
}

/** All 24 rows of the 12.09.2026 vacancy list, or only the rows whose institute starts with $institute. */
function mba_vacancy_table(?string $institute = null): void
{
    $d = mba_official();
    $rows = $d['vacancy_2026_09_12'];
    if ($institute !== null) {
        $rows = array_values(array_filter($rows, fn($r) => strpos($r['institute'], $institute) === 0));
    }
    echo '<div class="ipu-tablewrap"><table class="ipu-table" style="width:100%;border-collapse:collapse;font-size:14px">';
    echo '<thead><tr style="background:#0d1b6e;color:#fff">' . mba_th('Institute') . mba_th('Programme') . mba_th('Vacant seats on 12.09.2026') . '</tr></thead><tbody>';
    foreach ($rows as $i => $r) {
        $bg = $i % 2 ? ';background:#f8faff' : '';
        echo '<tr style="border-bottom:1px solid #e2e8f0' . $bg . '">'
            . mba_td(htmlspecialchars($r['institute']))
            . mba_td(htmlspecialchars($r['programme']))
            . mba_td('<strong>' . (int) $r['vacant'] . '</strong>')
            . '</tr>';
    }
    if ($institute === null) {
        $total = array_sum(array_column($rows, 'vacant'));
        echo '<tr style="background:#eef2ff">' . mba_td('<strong>Total</strong>') . mba_td(count($rows) . ' rows') . mba_td('<strong>' . $total . '</strong>') . '</tr>';
    }
    echo '</tbody></table></div>';
    echo '<p style="font-size:13px;color:#64748b;margin-top:8px">Source: GGSIPU, &ldquo;Vacant seats for MBA (CET Code-101)&rdquo;, 12.09.2026, after all online rounds &mdash; '
        . mba_src_link($d['source_urls']['vacancy_2026'], 'official notice (PDF)') . '.</p>';
}

/** 2025 closing ranks: the only MBA rows on GGSIPU's 01.09.2025 list that had one. */
function mba_closing_ranks_2025(?string $institute = null): void
{
    $d = mba_official();
    $rows = $d['closing_ranks_2025'];
    if ($institute !== null) {
        $rows = array_values(array_filter($rows, fn($r) => $r['institute'] === $institute));
    }
    echo '<ul style="font-size:14px">';
    foreach ($rows as $r) {
        echo '<li>' . htmlspecialchars($r['institute'] . ' ' . $r['programme']) . ': ' . htmlspecialchars($r['exam']) . ' rank <strong>' . number_format($r['rank']) . '</strong></li>';
    }
    echo '</ul>';
    echo '<p style="font-size:13px;color:#64748b">Source: GGSIPU &ldquo;Tentative vacancy and maximum cut-off rank&rdquo;, 01.09.2025 &mdash; '
        . mba_src_link($d['source_urls']['cutoff_2025'], 'official list (PDF)') . '. Every other MBA row on that list showed &ldquo;Not Applicable&rdquo; (no closing rank).</p>';
}

}
