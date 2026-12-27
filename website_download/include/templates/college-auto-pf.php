<?php
/**
 * Builds the page-frame content of a smaller college page from official data (seats, fees, cutoffs, quota),
 * keeping the page's own description, campus list and location FAQs. Sentences that quote salaries, percentiles,
 * seat counts or entrance tests are left out: those facts come from the data files, which carry a source.
 * Returns null when the college has no official record. Used by college-page-template.php.
 */
require_once __DIR__ . '/college-sections.php';

function college_auto_pf(string $slug, array $cd): ?array
{
    $key = null;
    foreach (off_data()['colleges'] as $k => $c) if (($c['page'] ?? null) === "/$slug.php") { $key = $k; break; }
    if (!$key) return null;
    $c = off_data()['colleges'][$key]; $n = $cd['short_name']; $h = htmlspecialchars($n);
    $label = ['btech' => 'B.Tech', 'mba' => 'MBA', 'bba' => 'BBA', 'bcom' => 'B.Com (Hons)', 'bca' => 'BCA', 'jmc' => 'BJMC', 'eco' => 'BA Economics', 'eng' => 'BA English', 'ballb' => 'BA LLB', 'bballb' => 'BBA LLB', 'mca' => 'MCA'];
    $seats = [];
    if (!empty($c['btech'])) $seats['btech'] = array_sum(array_map(fn($b) => (int) $b[1] + (int) $b[2], $c['btech']));
    foreach ($label as $code => $_) if (isset($c['seats'][$code])) $seats[$code] = off_total($c['seats'][$code]);
    if (!$seats) return null;
    $has = fn(string ...$x) => (bool) array_intersect($x, array_keys($seats));
    $placed = college_placement_facts($key, $n) !== '';
    $list = function (array $p): string { $l = array_pop($p); return $p ? implode(', ', $p) . ' and ' . $l : $l; };
    $fees = fn(string $code) => $c['fee'][off_courses()[$code][3]] ?? null;
    $inr = fn(int $v) => 'Rs. ' . off_inr($v);
    $lead = $has('ballb') && $seats['ballb'] >= 180 ? 'ballb' : array_key_first($seats);
    if ($lead === 'mba' && $has('bba')) $lead = 'bba';
    $uss = $c['uss'] ?? false;

    // closing ranks of the main course
    $cut = off_cut(); $row = null; $unit = 'GGSIPU CET rank';
    if ($lead === 'btech') { $unit = 'JEE Main rank'; $rows = $cut['btech'][$key] ?? []; $what = isset($rows['Computer Science & Engineering (CSE)']) ? 'Computer Science & Engineering (CSE)' : array_key_first($rows); }
    elseif ($lead === 'ballb') { $unit = 'CLAT rank'; $rows = $cut['llb'][$key] ?? []; $what = 'BA LLB'; }
    elseif ($lead === 'mca') { $rows = []; $what = ''; }
    else { $rows = $cut[$lead][$key] ?? []; $what = array_key_first($rows); }
    $row = $rows[$what] ?? null;
    $whatName = $lead === 'btech' ? 'B.Tech ' . str_replace('Computer Science & Engineering (CSE)', 'CSE', (string) $what) : $label[$lead];
    $last = null; if ($row) foreach ([2, 1, 0] as $r) if ($row['d'][$r]) { $last = [$r + 1, $row['d'][$r][1]]; break; }

    // answer
    $parts = []; foreach ($seats as $code => $v) if ($v) $parts[] = $label[$code] . " ($v)";
    $short = $parts; if (count($parts) > 7) { $short = array_slice($parts, 0, 5); $short[] = (count($parts) - 5) . ' more courses'; }
    $exam = [];
    if ($has('btech')) $exam[] = 'JEE Main for B.Tech';
    if ($has('bba', 'bcom', 'bca', 'jmc', 'eco', 'eng')) $exam[] = 'the GGSIPU CET for ' . $list(array_values(array_intersect_key($label, array_flip(array_intersect(['bba', 'bcom', 'bca', 'jmc', 'eco', 'eng'], array_keys($seats))))));
    if ($has('ballb', 'bballb')) $exam[] = 'CLAT for law';
    if ($has('mba')) $exam[] = 'CAT for MBA';
    if ($has('mca')) $exam[] = 'NIMCET for MCA';
    $answer = "$h is " . ($uss ? 'a University School of GGSIPU on the ' : 'a private college under GGSIPU (IP University) in ') . htmlspecialchars($c['area']) . '. Its seats: ' . $list($short) . '. The first entrance test is ' . $list($exam) . '.';
    if ($fees($lead)) $answer .= " {$label[$lead]} tuition is " . $inr($fees($lead)) . ' a year ' . ($uss ? 'for the 2026-27 batch.' : 'in the 2025-26 fee order.');

    // the page's own description, without unsourced or duplicated figures
    $drop = '/LPA|percentile|seats|intake|placement|recruit|highest|lowest|largest|most versatile|9899991342|\bCET\b|CUET|CLAT|JEE|\b3[- ]?year|\bRs\b|₹|cutoff|below|Use these|Together, the|They show|quota benefits|\branked\b|top \d|management quota/iu';
    $about = '';
    if (preg_match_all('~<p[^>]*>(.*?)</p>~is', str_replace('\n', ' ', $cd['about_text'] ?? ''), $m)) foreach ($m[1] as $p) {
        if ($uss && str_contains($p, 'IPU-affiliated')) continue;
        $keep = array_filter(preg_split('/(?<=[.!?])\s+(?=[A-Z<])/', trim($p)), fn($x) => !preg_match($drop, strip_tags($x)));
        if ($keep) $about .= '<p>' . implode(' ', $keep) . "</p>\n";
    }

    // admission process, by group of courses
    $proc = '';
    if ($has('btech')) $proc .= '<h3>B.Tech</h3><p>Seats go to JEE Main candidates first, then CUET for seats left vacant. You need 55% in Physics, Chemistry and Maths in Class 12, and a pass in English. See <a href="/IPU-B-Tech-admission-2026.php">IPU B.Tech admission</a>.</p>';
    $ug = array_values(array_intersect_key($label, array_flip(array_intersect(['bba', 'bcom', 'bca', 'jmc', 'eco', 'eng'], array_keys($seats)))));
    if ($ug) $proc .= '<h3>' . $list($ug) . '</h3><p>Seats go to GGSIPU CET candidates first. CUET scores are used only for seats left vacant. You need 50% in Class 12 with a pass in English.' . ($has('bca') ? ' BCA also needs Maths or a computer subject.' : '') . '</p>';
    if ($has('ballb', 'bballb')) $proc .= '<h3>BA LLB and BBA LLB</h3><p>Seats go to CLAT candidates first, then CUET. There is no GGSIPU CET for the five-year law courses. See <a href="/IPU-Law-Admission.php">IPU law admission</a>.</p>';
    if ($lead === 'ballb' && !$has('bballb')) $proc = str_replace('BA LLB and BBA LLB', 'BA LLB', $proc);
    if ($has('mba')) $proc .= '<h3>MBA</h3><p>The order is CAT, CMAT, GGSIPU CET, then CUET PG. See <a href="/mba-admission-ip-university.php">MBA admission in IP University</a>.</p>';
    if ($has('mca')) $proc .= '<h3>MCA</h3><p>The order is NIMCET, GGSIPU CET, then CUET PG. See <a href="/mca-admission-ipu.php">MCA admission in IPU</a>.</p>';
    $proc .= "<h3>Steps</h3><ol><li>Take the entrance test for your course.</li><li>Register for counselling on the GGSIPU admission portal.</li><li>Add $h to your choices, in your true order of preference.</li><li>Pay the part fee when a seat is allotted, then report to the college with your documents.</li></ol>";

    // similar colleges: same area and main course first
    $area = fn(string $a) => preg_match('/Rohini|Janakpuri|Dwarka|Noida|Narela|Faridabad/', $a, $x) ? $x[0] : $a;
    $sim = [];
    foreach (off_data()['colleges'] as $k => $o) {
        if ($k === $key || empty($o['page'])) continue;
        $v = $lead === 'btech' ? array_sum(array_map(fn($b) => (int) $b[1] + (int) $b[2], $o['btech'] ?? [])) : (isset($o['seats'][$lead]) ? off_total($o['seats'][$lead]) : 0);
        if (!$v) continue;
        $near = $area($o['area']) === $area($c['area']);
        $sim[] = [$near ? 1 : 0, abs(($o['fee'][off_courses()[$lead][3]] ?? 0) - ($fees($lead) ?? 0)), -$v, [$o['page'], htmlspecialchars($o['short'] . ', ' . $o['area']), "{$label[$lead]}, $v seats" . (isset($o['fee'][off_courses()[$lead][3]]) ? ', tuition ' . $inr($o['fee'][off_courses()[$lead][3]]) . ' a year' : '')]];
    }
    usort($sim, fn($a, $b) => [$b[0], $a[1], $a[2]] <=> [$a[0], $b[1], $b[2]]);

    // questions
    $faqs = [];
    $faqs[] = ['question' => "What courses does $n offer under IPU?", 'answer' => 'The 2026-27 GGSIPU lists give ' . $list(array_map(fn($p) => preg_replace('/\((\d+)\)$/', '($1 seats)', $p), $parts)) . ', counting both shifts where there are two.'];
    if ($last && $row['d'][0]) {
        $a = "In 2026, $whatName at $n closed at $unit " . off_inr($row['d'][0][1]) . ' in round 1' . ($last[0] > 1 ? ' and ' . off_inr($last[1]) . " in round {$last[0]}" : '') . ' for Delhi general students.';
        if ($row['o'][0]) $a .= ' For students from outside Delhi, round 1 closed at ' . off_inr($row['o'][0][1]) . '.';
        $faqs[] = ['question' => "What is the $whatName cutoff at $n?", 'answer' => $a . ' GGSIPU publishes ranks, not percentiles.'];
    }
    $f = []; foreach ($seats as $code => $_) if ($fees($code)) $f[off_inr($fees($code))][] = $label[$code];
    if ($f && !$uss) { $t = []; foreach ($f as $v => $ls) $t[] = "Rs. $v for " . $list($ls); $faqs[] = ['question' => "What is the fee at $n?", 'answer' => 'In the 2025-26 fee order, yearly tuition is ' . $list($t) . '. University charges add Rs. 24,500 a year.']; }
    $faqs[] = ['question' => "How do I get admission in $n?", 'answer' => 'Take ' . $list(array_map(fn($x) => $x, $exam)) . ". Then register for GGSIPU counselling and add $n to your choices. Seats are allotted by rank."];
    if (!$uss) {
        $mq = 0; $known = false; foreach (off_rows($key) as [, $s]) if ($s[2] !== null) { $known = true; $mq += (int) $s[2]; }
        $faqs[] = ['question' => "Does $n have management quota seats?", 'answer' => $mq ? "Yes. GGSIPU's 2026-27 notice lists $mq management-quota seats at $n for the courses it covers. They are filled on a merit list, and you still need the entrance test." : ($known ? "GGSIPU's 2026-27 notice lists none for $n in the courses it covers. All those seats go through counselling." : "Private colleges may fill up to 10% of seats through the management quota, on a merit list. GGSIPU's notice does not give a number for $n, so call us or ask the college.")];
    }
    $faqs[] = ['question' => "When does $n admission 2027 start?", 'answer' => 'GGSIPU has not announced the 2027-28 dates. ' . ($has('btech') ? 'JEE Main 2027 Session 1 is from 20 to 28 January 2027, and Session 2 is in April.' : ($has('ballb') ? 'For law, the CLAT 2027 score from December 2026 is the one that counts.' : 'Last year the brochure came out on 28 January.'))];
    foreach ($cd['faqs'] ?? [] as $q) if (!preg_match('/LPA|percentile|placement|cutoff|cut-off|courses|programmes|branches|seats|\bCET\b|CLAT|JEE|CUET|get admission|take admission|management quota|\b3[- ]?year|better than|Why is|\bfee/iu', $q['question'] . ' ' . strip_tags($q['answer']))) $faqs[] = $q;

    $quota = ['btech' => ['/btech-management-quota-ipu.php', 'B.Tech management quota in IPU'], 'bba' => ['/bba-management-quota-ipu.php', 'BBA management quota in IPU'], 'ballb' => ['/ballb-management-quota-ipu.php', 'BA LLB management quota in IPU']][$lead] ?? ['/IP-University-management-quota-admission-eligibility-criteria.php', 'Management quota admission in IP University'];
    $li = ''; foreach ($cd['campus_life'] ?? [] as $x) if (!preg_match($drop, $x)) $li .= '<li>' . htmlspecialchars($x) . '</li>';
    $campus = '<p>' . $h . ' is in ' . htmlspecialchars($c['area']) . (empty($cd['address']) || str_contains($cd['address'], 'verify') ? '' : ': ' . htmlspecialchars($cd['address'])) . '.</p>' . ($li ? "<ul>$li</ul>" : '');
    $s = college_sections([
        'key' => $key, 'name' => $h, 'exam' => $lead === 'btech' ? 'jee' : ($lead === 'ballb' ? 'clat' : 'cet'),
        'process' => $proc, 'quota' => $quota, 'campus' => $campus, 'similar' => array_column(array_slice($sim, 0, 4), 3),
        'facts' => $placed ? $key : null,
        'placements' => $placed ? '' : "<p>We could not verify an average package for $h from a dated college document, so we do not quote one. Ask the placement cell for last year's list for your course: students registered, students placed and the median offer.</p>",
    ]);
    $any = false; foreach ($cut as $course => $v) if ($course !== 'sources' && !empty($v[$key])) $any = true;
    if (!$any) $s = array_values(array_filter($s, fn($x) => $x[0] !== 'cutoff'));
    if (!array_filter($seats, fn($c2, $code) => $fees($code), ARRAY_FILTER_USE_BOTH)) $s = array_values(array_filter($s, fn($x) => $x[0] !== 'fees'));

    return [
        'answer' => $answer, 'intro' => $about, 'enquiry' => ['bcom' => 'B.Com', 'jmc' => 'BJMC'][$lead] ?? $label[$lead], 'sections' => $s, 'faqs' => $faqs,
        'end' => ["Need help with $n admission?", 'Course choice, cutoff check, choice filling and management quota', "Call about $n"],
        'related' => $cd['related_pages'] ?? [],
    ];
}
