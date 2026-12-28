<?php
/**
 * Shared parts of the course ad pages (/lp/law-, bba-, btech-, bcom-, bjmc-ba-admission.php).
 * College lists and counts come from the official 2026-27 data files, never typed by hand.
 */
ob_start(); require_once __DIR__ . '/../components/official-tables.php'; ob_end_clean();

const LP_GGSIPU = 'https://cdnbbsr.s3waas.gov.in/s3ea119a40c1592979f51819b0bd38d39d/uploads/2026/';
const LP_UG     = 'https://www.ipu.ac.in/adm2026/adm2026br/br280126ugprg/';

/** "JIMS Rohini" + "Rohini, Delhi" -> "JIMS Rohini, Delhi": do not say the area twice. */
function lp_college_name(string $short, string $area): string
{
    [$place, $city] = array_pad(explode(', ', $area, 2), 2, '');
    return $short . ', ' . ($city !== '' && str_ends_with($short, $place) ? $city : $area);
}

/** Table cell for a college: linked to its own page on this site when it has one. Same tab, so the ad click stays tracked. */
function lp_college_cell(array $c): array
{
    return ['text' => lp_college_name($c['short'], $c['area']), 'url' => $c['page'] ?? ''];
}

/** Ranked rows -> table. Each row: [college, Delhi rank, outside Delhi rank, yearly tuition]. */
function lp_top_table(string $heading, string $unit, array $rows, string $source, int $collapse = 0, string $extra = ''): array
{
    $dash = in_array('–', array_column($rows, 2), true);
    $t = [
        'heading' => $heading,
        'intro'   => 'Listed top to bottom by the highest ' . $unit . ' that got a general seat in round 3 last year (2026). Tap a college name to see its details.',
        'columns' => ['College', 'Delhi rank', 'Outside Delhi rank', 'Tuition a year'],
        'rows'    => $rows,
        'note'    => $extra . 'First shift, general category. ' . ($dash ? 'A dash means the list shows no general rank there. ' : '')
            . 'Tuition is from the 2025-26 fee order (University Schools: 2026-27); other charges are extra. 2027 ranks and fees will be set by GGSIPU.',
        'source'  => $source,
        'source_label' => 'GGSIPU round 3 cutoff list, 2026-27 (PDF)',
    ];
    if ($collapse) $t['collapse_after'] = $collapse;
    return $t;
}

function lp_tuition(?int $fee): string { return $fee ? "Rs.\u{00A0}" . off_inr($fee) : 'Ask us'; }

/** College table in the order the seats filled in 2026 (round 3, Delhi general, first shift). */
function lp_rank_table(string $code, string $cutkey, string $label, string $course, string $unit, int $collapse = 0, int $n = 10): array
{
    $rows = [];
    foreach (off_top_rows($code, $cutkey, $label, $n) as $r) {
        $rows[] = [lp_college_cell($r['c']), off_inr($r['rank']), $r['out'] ? off_inr($r['out']) : '–', lp_tuition($r['fee'])];
    }
    return lp_top_table('Top ' . $course . ' colleges in IP University', $unit, $rows, off_cut()['sources'][$cutkey][2], $collapse);
}

/**
 * MBA: USMS first (its MBA seats went on CAT rank), then the other colleges by GGSIPU CET rank, the test most of them filled on.
 * Where a college has no CET rank for a region, its CAT rank is shown and labelled.
 */
function lp_mba_table(int $collapse = 0): array
{
    $cut = off_cut(); $rows = [];
    $cell = static function (string $key, string $reg) use ($cut): string {
        $cet = $cut['mbacet'][$key]['MBA'][$reg][2][1] ?? null; $cat = $cut['mbacat'][$key]['MBA'][$reg][2][1] ?? null;
        return $cet ? off_inr($cet) : ($cat ? "CAT\u{00A0}" . off_inr($cat) : '–');
    };
    $usms = off_data()['colleges']['usms'];
    $rows[] = [lp_college_cell($usms), $cell('usms', 'd'), $cell('usms', 'o'), lp_tuition($usms['fee']['mba'] ?? null)];
    foreach (off_top_rows('mba', 'mbacet', 'MBA', 20) as $r) {
        $key = array_search($r['c'], off_data()['colleges'], true);
        $rows[] = [lp_college_cell($r['c']), $cell($key, 'd'), $cell($key, 'o'), lp_tuition($r['fee'])];
    }
    return lp_top_table('Top MBA colleges in IP University', 'GGSIPU CET rank', $rows, $cut['sources']['mbacet'][2], $collapse,
        'USMS is listed first and filled its MBA seats on CAT rank. Ranks marked CAT are from the round 3 CAT list; the rest are GGSIPU CET ranks. ');
}

/** Same list for the management quota page: only colleges that have management quota seats in the official list. */
function lp_quota_table(string $key, int $collapse = 0): array
{
    $has = [];
    foreach (off_data()['colleges'] as $c) {
        $q = array_sum(array_map(fn($s) => (int) ($s[2] ?? 0), $c['seats'] ?? [])) + array_sum(array_map(fn($b) => (int) ($b[3] ?? 0), $c['btech'] ?? []));
        if ($q > 0 && empty($c['uss'])) $has[lp_college_name($c['short'], $c['area'])] = true;
    }
    $t = [
        'mba'   => fn() => lp_mba_table(),
        'btech' => fn() => lp_rank_table('btech', 'btech', 'Computer Science & Engineering (CSE)', 'B.Tech CSE', 'JEE Main rank', 0, 99),
        'bba'   => fn() => lp_rank_table('bba', 'bba', 'BBA', 'BBA', 'GGSIPU CET rank', 0, 99),
        'law'   => fn() => lp_rank_table('ballb', 'llb', 'BA LLB', 'BA LLB', 'CLAT rank', 0, 99),
    ][$key]();
    $t['rows'] = array_slice(array_values(array_filter($t['rows'], fn($r) => isset($has[$r[0]['text']]))), 0, 10);
    $t['heading'] = str_replace('Top ', 'Top private ', $t['heading']);
    $t['note'] = 'These are counselling ranks, to show which colleges are in demand. Management quota seats go by each college\'s own merit list. '
        . str_replace('USMS is listed first and filled its MBA seats on CAT rank. ', '', $t['note']);
    if (!in_array('–', array_merge(...$t['rows']), true)) $t['note'] = str_replace('A dash means the list shows no general rank there. ', '', $t['note']);
    if ($collapse) $t['collapse_after'] = $collapse;
    return $t;
}

function lp_fact(string $label, string $value, string $source, string $source_label): array
{
    return ['label' => $label, 'value' => $value, 'source' => $source, 'source_label' => $source_label];
}

/** Management-quota seats of a course in the official 2026-27 list; 0 when that list gives none. */
function lp_quota_seats(string $code): int
{
    $n = 0;
    foreach (off_data()['colleges'] as $c) {
        if ($code === 'btech') foreach ($c['btech'] ?? [] as $b) $n += (int) ($b[3] ?? 0);
        else $n += (int) ($c['seats'][$code][2] ?? 0);
    }
    return $n;
}

function lp_quota_fact(string $code): array
{
    $n = lp_quota_seats($code);
    return lp_fact('Management quota', 'Up to 10% of seats at private colleges, filled by each college on merit' . ($n ? '. ' . off_inr($n) . ' seats in the 2026-27 list' : ''),
        $n ? off_data()['sources']['seats'][0] : LP_UG . 'ch12.pdf', $n ? 'GGSIPU seat notice, 14.07.2026' : 'UG Brochure 2026-27, Ch 12');
}

function lp_seat_fee_fact(bool $second_batch): array
{
    return lp_fact('To confirm a seat', 'Rs. 96,000 or Rs. 60,000 part academic fee after allotment, depending on the course (2026-27 cycle)',
        LP_GGSIPU . ($second_batch ? '07/20260702853989357.pdf' : '06/20260630580876469.pdf'), $second_batch ? 'GGSIPU notice, 02.07.2026' : 'GGSIPU notice, 30.06.2026');
}

function lp_counselling_faq(string $course, string $result): array
{
    return ['q' => 'When does IPU ' . $course . ' counselling start?', 'a' => 'GGSIPU will announce the 2027 dates. In 2026, Round 1 registration ran from 10 to 29 June and the Round 1 result came on ' . $result . '.'];
}

/** Closing questions, the same on every page. */
function lp_common_faqs(string $course, array $own): array
{
    return array_merge($own, [
        ['q' => 'How do you help with ' . $course . ' admission?', 'a' => 'We help you choose colleges, fill choices on time and avoid missing a round.'],
        ['q' => 'Is the first call free?', 'a' => 'Yes. The first call is free.'],
    ]);
}
