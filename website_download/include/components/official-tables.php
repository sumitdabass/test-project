<?php
/**
 * Tables from official GGSIPU data, shared by the course and college pages:
 *   include/data/college-official-2026.php  seats, management-quota seats, tuition orders
 *   include/data/cutoffs-2026.php           2026-27 closing ranks, rounds 1-3
 * The page writes its own H2; each function prints a table and its source line.
 *
 *   off_seats('mait');  off_fees('mait');  off_cutoff_college('mait');  off_quota('mait');
 *   off_colleges('bba');  off_cutoff_course('bba');  off_session_note();
 */
if (!function_exists('off_data')) {

function off_data(): array { static $d; return $d ??= include __DIR__ . '/../data/college-official-2026.php'; }
function off_cut(): array { static $d; return $d ??= include __DIR__ . '/../data/cutoffs-2026.php'; }

/** Indian digit grouping: 193600 -> 1,93,600 */
function off_inr(int $n): string
{
    $s = (string) $n;
    if (strlen($s) <= 3) return $s;
    return preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($s, 0, -3)) . ',' . substr($s, -3);
}

/** code => [name, years, entrance order in 2026-27, key of the yearly fee] */
function off_courses(): array
{
    return [
        'btech'  => ['B.Tech', 4, 'JEE Main, then CUET', 'btech'],
        'mba'    => ['MBA', 2, 'CAT, then CMAT, GGSIPU CET, CUET PG', 'mba'],
        'bba'    => ['BBA', 4, 'GGSIPU CET, then CUET', 'bba'],
        'bcom'   => ['B.Com (Hons)', 4, 'GGSIPU CET, then CUET', 'bcom'],
        'bca'    => ['BCA', 4, 'GGSIPU CET, then CUET', 'bca'],
        'jmc'    => ['BA (JMC), also called BJMC', 4, 'GGSIPU CET, then CUET', 'jmc'],
        'eco'    => ['BA (Hons) Economics', 4, 'GGSIPU CET, then CUET', 'eco'],
        'eng'    => ['BA (Hons) English', 4, 'GGSIPU CET, then CUET', 'eng'],
        'ballb'  => ['BA LLB (Hons)', 5, 'CLAT, then CUET', 'llb'],
        'bballb' => ['BBA LLB (Hons)', 5, 'CLAT, then CUET', 'llb'],
        'mca'    => ['MCA', 2, 'NIMCET and GGSIPU CET', 'mca'],
    ];
}

function off_link(array $s): string
{
    return '<a href="' . htmlspecialchars($s[0]) . '" target="_blank" rel="noopener">' . htmlspecialchars($s[1]) . '</a>';
}
function off_src(string ...$keys): void
{
    $l = array_map(fn($k) => off_link(off_data()['sources'][$k]), $keys);
    echo '<p class="ipu-src">Source: ' . implode('; ', $l) . ".</p>\n";
}
function off_table(array $head, array $rows, string $label): void
{
    echo '<div class="ipu-tablewrap"><table aria-label="' . htmlspecialchars($label) . '"><thead><tr>';
    foreach ($head as $h) echo '<th scope="col">' . $h . '</th>';
    echo "</tr></thead><tbody>\n";
    foreach ($rows as $r) echo '<tr><td>' . implode('</td><td>', $r) . "</td></tr>\n";
    echo "</tbody></table></div>\n";
}
/** First $n rows open, the rest behind a "show all" control (still in the page for search engines). */
function off_long_table(array $head, array $rows, string $label, int $n = 12): void
{
    off_table($head, array_slice($rows, 0, $n), $label);
    $rest = array_slice($rows, $n);
    if (!$rest) return;
    echo '<details class="ipu-more"><summary>Show ' . count($rest) . ' more colleges</summary>' . "\n";
    off_table($head, $rest, $label . ', continued');
    echo "</details>\n";
}
function off_seat_text(array $s): string
{
    if ($s[0] === null) return 'See notice';
    return $s[0] . ($s[1] ? ' + ' . $s[1] . ' (2nd shift)' : '');
}
function off_total(array $s): int { return (int) $s[0] + (int) $s[1]; }

/** Every seat row of a college: [label, seats, course code, years] */
function off_rows(string $key): array
{
    $c = off_data()['colleges'][$key];
    $rows = [];
    foreach ($c['btech'] ?? [] as $b) $rows[] = ['B.Tech ' . $b[0], [$b[1], $b[2], $b[3]], 'btech', 4];
    foreach (off_courses() as $code => $x) {
        if (isset($c['seats'][$code])) $rows[] = [$x[0], $c['seats'][$code], $code, $x[1]];
        foreach ($c['more'][$code] ?? [] as $m) $rows[] = [$m[0], [$m[1], $m[2], $m[3]], $code, $m[4]];
    }
    return $rows;
}

function off_seats(string $key): void
{
    $c = off_data()['colleges'][$key];
    $rows = [];
    $dual = ($c['uss'] ?? false);
    foreach (off_rows($key) as [$label, $s, $code, $y]) {
        $yrs = $dual && $code === 'btech' ? '4 + 1 years' : $y . ($y === 1 ? ' year' : ' years');
        $rows[] = [htmlspecialchars($label) . (str_starts_with($label, 'BBA') && $code === 'bba' ? '*' : ''), $yrs, off_seat_text($s)];
    }
    off_table(['Course', 'Duration', 'Seats 2026-27'], $rows, 'Courses and seats at ' . $c['short']);
    $bba = isset($c['seats']['bba']);
    if ($bba) echo '<p class="ipu-src">* The BBA figure is the 2025-26 intake printed in the 2026-27 brochure. GGSIPU has not put out a separate 2026-27 BBA seat notice.</p>' . "\n";
    if ($bba && count($rows) === 1) off_src('seatbba'); elseif ($bba) off_src('seats', 'seatbba'); else off_src('seats');
}

function off_fees(string $key): void
{
    $d = off_data(); $c = $d['colleges'][$key];
    $rows = [];
    if ($c['uss'] ?? false) {
        foreach (['btech' => 'B.Tech / M.Tech dual degree', 'mba' => 'MBA', 'bba' => 'BBA', 'bcom' => 'B.Com (Hons)', 'jmc' => 'BA (JMC)', 'eco' => 'BA Economics', 'eng' => 'BA English', 'llb' => 'BA LLB and BBA LLB'] as $code => $n)
            if (isset($c['fee'][$code], $d['uss'][$code])) { $u = $d['uss'][$code]; $rows[] = [$n, 'Rs. ' . off_inr($u[0]), 'Rs. ' . off_inr($u[1]), 'Rs. ' . off_inr($u[2])]; }
        off_table(['Course', 'Tuition, year 1', 'Total, year 1', 'Tuition, year 2'], $rows, 'Fees at ' . $c['short']);
        echo "<p>These are the fees for students who joined in 2026-27. GGSIPU will print the fee for the 2027-28 batch in its new brochure.</p>\n";
        off_src('uss');
        return;
    }
    $names = ['btech' => 'B.Tech, all branches', 'mba' => 'MBA', 'bba' => 'BBA', 'bcom' => 'B.Com (Hons)', 'bca' => 'BCA', 'jmc' => 'BA (JMC)', 'eco' => 'BA Economics', 'eng' => 'BA English', 'llb' => 'BA LLB and BBA LLB', 'mca' => 'MCA'];
    $runs = fn($code) => $code === 'btech' ? !empty($c['btech']) : ($code === 'llb' ? isset($c['seats']['ballb']) || isset($c['seats']['bballb']) || $key === 'ideal' : isset($c['seats'][$code]));
    foreach ($names as $code => $n) if (isset($c['fee'][$code]) && $runs($code)) $rows[] = [$n, 'Rs. ' . off_inr($c['fee'][$code]), 'Rs. ' . off_inr($c['fee'][$code] + 24500)];
    off_table(['Course', 'Tuition a year (2025-26 order)', 'With yearly university charges'], $rows, 'Fees at ' . $c['short']);
    off_fee_note();
    off_src(($c['ncr'] ?? false) ? 'feencr' : 'fee');
}

function off_fee_note(): void
{
    echo '<p>Yearly university charges are Rs. 24,500: university charges Rs. 20,000, examination Rs. 3,000, student welfare Rs. 1,000 and innovation Rs. 500. In the first year add a Rs. 10,000 refundable deposit and Rs. 2,000 for the alumni fund. '
       . 'Tuition goes up each year under the same order. For 2026-27, BPIT and BVCOE charged 10% more than their 2025-26 figure, so ask the college for its 2027-28 fee before you pay.</p>' . "\n";
}

function off_closing(?array $r): string { return $r ? off_inr($r[1]) : '&ndash;'; }

function off_cut_src(string $course): string
{
    $l = [];
    foreach (off_cut()['sources'][$course] as $i => $u) if ($u) $l[] = off_link([$u, 'Round ' . ($i + 1)]);
    return implode(', ', $l);
}

/** Closing ranks of one college, for the cutoff courses given (default: all it has). */
function off_cutoff_college(string $key, ?array $courses = null): void
{
    $cut = off_cut();
    $names = ['btech' => ['B.Tech', 'JEE Main rank'], 'mbacat' => ['MBA through CAT', 'rank in GGSIPU\'s CAT merit list'], 'mbacmat' => ['MBA through CMAT', 'CMAT rank'], 'mbacet' => ['MBA through CET', 'CET rank'], 'bba' => ['BBA', 'CET rank'], 'bcom' => ['B.Com (Hons)', 'CET rank'], 'bca' => ['BCA', 'CET rank'], 'jmc' => ['BA (JMC)', 'CET rank'], 'eco' => ['BA Economics', 'CET rank'], 'eng' => ['BA English', 'CET rank'], 'llb' => ['Law', 'CLAT rank']];
    $src = []; $groups = [];
    foreach ($courses ?? array_keys($names) as $course) {
        if (empty($cut[$course][$key])) continue;
        $rows = [];
        foreach ($cut[$course][$key] as $b => $e) {
            if (!array_filter($e['d']) && !array_filter($e['o'])) continue;
            $rows[] = [htmlspecialchars($b), off_closing($e['d'][0]), off_closing($e['d'][2]), off_closing($e['o'][0]), off_closing($e['o'][2])];
        }
        if (!$rows) continue;
        $groups[$names[$course][1]] = array_merge($groups[$names[$course][1]] ?? [], str_starts_with($course, 'mba') ? array_map(fn($r) => [$r[0] . ' via ' . strtoupper(substr($course, 3))] + $r, $rows) : $rows);
        $src[] = $names[$course][0] . ': ' . off_cut_src($course);
    }
    foreach ($groups as $unit => $rows) {
        echo '<h3>Closing ' . htmlspecialchars($unit) . ", general category</h3>\n";
        off_table([$unit === 'JEE Main rank' ? 'Branch' : 'Course', 'Delhi, round 1', 'Delhi, round 3', 'Outside Delhi, round 1', 'Outside Delhi, round 3'], $rows, 'Closing ' . $unit . ', 2026-27');
    }
    echo '<p>The closing rank is the last rank that got a seat in that round. A dash means the list shows no general seat. OBC, SC, ST, EWS and defence seats close at different ranks, given in the same official lists.</p>' . "\n";
    echo '<p class="ipu-src">Source: GGSIPU cutoff lists for 2026-27. ' . implode('. ', $src) . ".</p>\n";
}

/** Colleges offering a course, university school first, then by seats. $c: code in 'seats' ('ballb', 'bba', ...) or 'btech'. */
function off_colleges(string $code, int $open = 12): void
{
    $d = off_data(); $fk = off_courses()[$code][3]; $rows = []; $sum = 0;
    foreach ($d['colleges'] as $c) {
        if ($code === 'btech') { if (empty($c['btech'])) continue; $n = array_sum(array_map(fn($b) => (int) $b[1] + (int) $b[2], $c['btech'])); $txt = (string) $n; }
        else { if (!isset($c['seats'][$code])) continue; $n = off_total($c['seats'][$code]); $txt = off_seat_text($c['seats'][$code]); }
        $name = htmlspecialchars($c['short']);
        if ($c['page']) $name = '<a href="' . $c['page'] . '">' . $name . '</a>';
        $fee = isset($c['fee'][$fk]) ? 'Rs. ' . off_inr($c['fee'][$fk]) . (($c['uss'] ?? false) ? ' (2026-27)' : '') : 'Ask the college';
        $rows[] = [($c['uss'] ?? false) ? 1 : 0, $n, [$name, htmlspecialchars($c['area']), $txt, $fee]];
        $sum += $n;
    }
    usort($rows, fn($a, $b) => [$b[0], $b[1]] <=> [$a[0], $a[1]]);
    off_long_table(['College', 'Area', $code === 'bba' ? 'Seats (2025-26)' : 'Seats (2026-27)', 'Tuition a year (2025-26 order)'], array_column($rows, 2), off_courses()[$code][0] . ' colleges under IP University', $open);
    off_src($code === 'bba' ? 'seatbba' : 'seats', 'fee', 'feencr');
}

function off_count(string $code): array
{
    $n = 0; $s = 0;
    foreach (off_data()['colleges'] as $c) {
        if ($code === 'btech') { if (empty($c['btech'])) continue; $n++; foreach ($c['btech'] as $b) $s += $b[1] + $b[2]; }
        elseif (isset($c['seats'][$code])) { $n++; $s += off_total($c['seats'][$code]); }
    }
    return [$n, $s];
}

/** Closing ranks of a course across colleges, tightest first. $only filters rows by label. */
function off_cutoff_course(string $course, string $unit, ?string $only = null, int $open = 12): void
{
    $d = off_data(); $rows = [];
    foreach (off_cut()[$course] as $key => $bs) foreach ($bs as $b => $e) {
        if ($only !== null && !str_starts_with($b, $only)) continue;
        if (!$e['d'][2] && !$e['d'][0]) continue;
        $c = $d['colleges'][$key] ?? null;
        $name = htmlspecialchars($c['short'] ?? 'Asia Pacific Institute of Management');
        if (!empty($c['page'])) $name = '<a href="' . $c['page'] . '">' . $name . '</a>';
        $extra = trim(str_replace(['BBA (', 'BBA LLB', 'BA LLB'], ['(', '', ''], preg_replace('/^(BBA|B\.Com \(H\)|BA \(JMC\)|BA Economics|BA English|Computer Science & Engineering \(CSE\))(?= –|$)/u', '', $b)));
        $rows[] = [($e['d'][0] ?? $e['d'][2])[1], [$name . ($extra !== '' ? ' ' . htmlspecialchars(ltrim($extra, '– ')) : ''), off_closing($e['d'][0]), off_closing($e['d'][2]), off_closing($e['o'][0]), off_closing($e['o'][2])]];
    }
    usort($rows, fn($a, $b) => $a[0] <=> $b[0]);
    off_long_table(['College', 'Delhi, round 1', 'Delhi, round 3', 'Outside Delhi, round 1', 'Outside Delhi, round 3'], array_column($rows, 1), 'Closing ' . $unit . ' 2026-27', $open);
    echo '<p>The figure is the last ' . htmlspecialchars($unit) . ' that got a general-category seat in that round. A lower rank is a better rank. Other categories close at different ranks, given in the same official lists.</p>' . "\n";
    echo '<p class="ipu-src">Source: GGSIPU cutoff lists for 2026-27: ' . off_cut_src($course) . ".</p>\n";
}

/** Management-quota seats of a college, plus the rule. */
function off_quota(string $key, string $quota_page = '/IP-University-management-quota-admission-eligibility-criteria.php', string $quota_label = 'Management quota admission in IP University'): void
{
    $c = off_data()['colleges'][$key]; $short = htmlspecialchars($c['short']);
    if ($c['uss'] ?? false) {
        echo "<p>$short has no management quota. It is a University School, so every seat is filled through GGSIPU counselling. If you want this course through a management seat, look at the affiliated colleges: see <a href=\"$quota_page\">$quota_label</a>.</p>\n";
        return;
    }
    $rows = [];
    foreach (off_rows($key) as [$label, $s]) if ($s[2] !== null) $rows[] = [htmlspecialchars($label), $s[2] ?: 'None'];
    echo "<p>Private colleges under IP University may fill up to 10% of their seats through the management quota. The seats go by a merit list of applicants, and you still need the marks and the entrance test the course asks for.</p>\n";
    if ($rows) { off_table(['Course', 'Management-quota seats 2026-27'], $rows, 'Management-quota seats at ' . $c['short']); off_src('seats'); }
    echo "<p>Read the full steps in <a href=\"$quota_page\">$quota_label</a>, or call us to check which seats are open.</p>\n";
}

/** One dated line on what is known for 2027-28, the same on every page. */
function off_session_note(string $exam = ''): void
{
    $x = [
        'jee'  => 'JEE Main 2027 Session 1 runs on 20, 21, 22, 23, 24 and 28 January 2027, and Session 2 is in April 2027 (<a href="https://jeemain.nta.nic.in/" target="_blank" rel="noopener">NTA</a>). ',
        'clat' => 'CLAT 2027 was held on 6 December 2026, and that is the score for 2027-28 law admission (<a href="https://consortiumofnlus.ac.in/" target="_blank" rel="noopener">Consortium of NLUs</a>). ',
        'cet'  => 'The GGSIPU CET 2027 dates and the CUET UG 2027 dates are not out yet. ',
        'cat'  => '',
    ][$exam] ?? '';
    echo '<p class="ipu-session"><strong>Session 2027-28:</strong> ' . $x . 'GGSIPU has not yet released its 2027-28 brochure; last year it came out on 28 January. Until then, the figures here are from 2026-27. Checked on 27 December 2026.</p>' . "\n";
}

}

/** The $n colleges of a course that closed first in 2026 (round 3, Delhi general, first shift), with seats and tuition. */
function off_top_rows(string $code, string $cutkey, string $label, int $n = 10): array
{
    $d = off_data(); $fk = off_courses()[$code][3]; $rows = [];
    foreach (off_cut()[$cutkey] as $key => $bs) {
        $e = $bs[$label] ?? null; $c = $d['colleges'][$key] ?? null;
        if (!$c || empty($e['d'][2])) continue;
        $seats = $code === 'btech' ? array_sum(array_map(fn($b) => (int) $b[1] + (int) $b[2], $c['btech'])) : (isset($c['seats'][$code]) ? off_total($c['seats'][$code]) : 0);
        $rows[] = ['rank' => $e['d'][2][1], 'out' => $e['o'][2][1] ?? null, 'c' => $c, 'seats' => $seats, 'fee' => $c['fee'][$fk] ?? null];
    }
    usort($rows, fn($a, $b) => $a['rank'] <=> $b['rank']);
    return array_slice($rows, 0, $n);
}

function off_top(string $code, string $cutkey, string $label, string $unit, int $n = 10): void
{
    $rows = [];
    foreach (off_top_rows($code, $cutkey, $label, $n) as $i => $r) {
        $name = htmlspecialchars($r['c']['short']);
        if ($r['c']['page']) $name = '<a href="' . $r['c']['page'] . '">' . $name . '</a>';
        $rows[] = [$i + 1, $name . ', ' . htmlspecialchars($r['c']['area']), off_inr($r['rank']), $r['out'] ? off_inr($r['out']) : '&ndash;', $r['seats'] ? off_inr($r['seats']) : 'Ask the college', $r['fee'] ? 'Rs. ' . off_inr($r['fee']) . (($r['c']['uss'] ?? false) ? ' (2026-27)' : '') : 'Ask the college'];
    }
    off_table(['No.', 'College', 'Closing ' . $unit . ', Delhi', 'Closing ' . $unit . ', outside Delhi', $code === 'bba' ? 'Seats (2025-26)' : 'Seats (2026-27)', 'Tuition a year (2025-26 order)'], $rows, 'Top ' . $n . ' ' . off_courses()[$code][0] . ' colleges by 2026 closing rank');
    echo '<p>Closing ranks are for the general category in round 3 of 2026' . ($code === 'btech' ? ', for CSE' : '') . ', first shift. A lower number means the college filled earlier. Yearly university charges of about Rs. 24,500 are extra at affiliated colleges.</p>' . "\n";
    echo '<p class="ipu-src">Cutoff source: GGSIPU cutoff lists for 2026-27: ' . off_cut_src($cutkey) . ".</p>\n";
    off_src($code === 'bba' ? 'seatbba' : 'seats', 'fee', 'feencr');
}

/** Our own order of colleges ($keys), with the official 2026 closing rank, seats and tuition beside each. */
function off_own_list(string $code, ?string $cutkey, string $label, array $keys, array $extra = []): void
{
    $d = off_data(); $fk = off_courses()[$code][3]; $rows = [];
    foreach ($keys as $i => $k) {
        if (isset($extra[$k])) { $rows[] = array_merge([$i + 1], $extra[$k]); continue; }
        $c = $d['colleges'][$k]; $e = $cutkey ? (off_cut()[$cutkey][$k][$label] ?? null) : null;
        $name = htmlspecialchars($c['short']);
        if ($c['page']) $name = '<a href="' . $c['page'] . '">' . $name . '</a>';
        $row = [$i + 1, $name . ', ' . htmlspecialchars($c['area']), off_seat_text($c['seats'][$code]), isset($c['fee'][$fk]) ? 'Rs. ' . off_inr($c['fee'][$fk]) . (($c['uss'] ?? false) ? ' (2026-27)' : '') : 'See the college page'];
        if ($cutkey) { $row[] = off_closing($e['d'][2] ?? null); $row[] = off_closing($e['o'][2] ?? null); }
        $rows[] = $row;
    }
    $head = ['No.', 'College', $code === 'bba' ? 'Seats (2025-26)' : 'Seats (2026-27)', 'Tuition a year (2025-26 order)'];
    if ($cutkey) { $head[] = 'Closing CET rank, Delhi'; $head[] = 'Closing CET rank, outside Delhi'; }
    off_table($head, $rows, 'Top ' . count($rows) . ' ' . off_courses()[$code][0] . ' colleges');
    if ($cutkey) echo '<p>Closing ranks are for the general category in round 3 of 2026, first shift. A lower number means the college filled earlier. Yearly university charges of about Rs. 24,500 are extra at affiliated colleges.</p>' . "\n" . '<p class="ipu-src">Cutoff source: GGSIPU cutoff lists for 2026-27: ' . off_cut_src($cutkey) . ".</p>\n";
    off_src($code === 'bba' ? 'seatbba' : 'seats', 'fee', 'feencr');
}

/** Management-quota seats of one course, college by college. */
function off_quota_course(string $code, int $open = 12): void
{
    $rows = [];
    foreach (off_data()['colleges'] as $c) {
        if ($c['uss'] ?? false) continue;
        if ($code === 'btech') {
            if (empty($c['btech'])) continue;
            $n = array_sum(array_map(fn($b) => (int) $b[1] + (int) $b[2], $c['btech']));
            $given = array_filter(array_column($c['btech'], 3), fn($v) => $v !== null);
            $q = $given ? array_sum($given) : null; $part = $given && count($given) < count($c['btech']);
        } else {
            $part = false;
            if (!isset($c['seats'][$code])) continue;
            $n = off_total($c['seats'][$code]); $q = $c['seats'][$code][2];
        }
        $name = htmlspecialchars($c['short']);
        if ($c['page']) $name = '<a href="' . $c['page'] . '">' . $name . '</a>';
        $rows[] = [$q === null ? 0 : ($q > 0 ? 1 : -1), $q ?? $n, [$name, htmlspecialchars($c['area']), off_inr($n), $q === null ? 'Not printed; ask the college' : ($q ? $q . ($part ? ' (printed for some branches only)' : '') : 'None')]];
    }
    usort($rows, fn($a, $b) => [$b[0], $b[1]] <=> [$a[0], $a[1]]);
    off_long_table(['College', 'Area', 'Total seats', 'Management-quota seats'], array_column($rows, 2), 'Management-quota seats for ' . off_courses()[$code][0], $open);
    off_src($code === 'bba' ? 'seatbba' : 'seats');
}
