<?php
/**
 * Standard section list of a college page, for templates/page-frame.php. Same order on every college page:
 * session note, courses and seats, admission process, fees, cutoff, call strip, placements, management quota, campus, similar colleges.
 *   college_sections([
 *     'key' => 'mait', 'name' => 'MAIT', 'facts' => 'mait' or null, 'exam' => 'jee'|'cet'|'clat'|'cat',
 *     'process' => HTML, 'courses_note' => HTML, 'fees_note' => HTML, 'cutoff_note' => HTML, 'cutoffs' => ['btech', ...] or null,
 *     'placements' => HTML, 'campus' => HTML, 'quota' => [url, label], 'similar' => [[url, name, why], ...],
 *   ])
 */
require_once __DIR__ . '/../components/official-tables.php';

/** Figures the college itself publishes, each with its source (include/data/college-facts-2026.json). */
function college_placement_facts(string $facts_key, string $name): string
{
    $f = json_decode(file_get_contents(__DIR__ . '/../data/college-facts-2026.json'), true)[$facts_key] ?? [];
    $li = '';
    foreach (['avg_package_lpa' => 'Average package', 'avg_package_cse_lpa' => 'Average package, CSE', 'highest_package_lpa' => 'Highest package'] as $k => $label) {
        if (!isset($f[$k])) continue;
        $li .= '<li><strong>' . $label . ':</strong> Rs. ' . $f[$k]['v'] . ' lakh a year. ' . htmlspecialchars(ucfirst($f[$k]['note'] ?? '')) . ' (<a href="' . htmlspecialchars($f[$k]['source']) . '" target="_blank" rel="noopener">college source</a>).</li>';
    }
    return $li ? '<p>These are the figures ' . htmlspecialchars($name) . ' publishes itself:</p><ul>' . $li . '</ul><p>The highest package is one student\'s offer. The average, and the number of students placed in your branch, tell you more.</p>' : '';
}

/** One line under the college's cutoff table that links to the cutoff page of each course it has ranks for. */
function college_cutoff_links(string $key, ?array $courses = null): string
{
    $pages = [
        'mbacat' => ['/ipu-mba-cutoff-2025.php', 'MBA'], 'mbacmat' => ['/ipu-mba-cutoff-2025.php', 'MBA'], 'mbacet' => ['/ipu-mba-cutoff-2025.php', 'MBA'],
        'bba' => ['/ipu-bba-cutoff.php', 'BBA'], 'bcom' => ['/ipu-bcom-cutoff-2025.php', 'B.Com'], 'jmc' => ['/ipu-bjmc-cutoff-2025.php', 'BJMC'],
        'llb' => ['/ipu-ba-llb-cutoff.php', 'BA LLB and BBA LLB'], 'btech' => ['/ipu-btech-cutoff-2025.php', 'B.Tech'], 'eco' => ['/ipu-ba-economics-cutoff-2025.php', 'BA Economics'],
    ];
    $links = [];
    foreach ($pages as $course => [$url, $label]) {
        if (($courses === null || in_array($course, $courses, true)) && !empty(off_cut()[$course][$key])) $links[$url] = "<a href=\"$url\">IPU $label cutoff</a>";
    }
    return $links ? '<p class="ipu-compare">Compare with other colleges: ' . implode(', ', $links) . ".</p>\n" : '';
}

function college_sections(array $c): array
{
    $n = $c['name']; $k = $c['key'];
    $s = [];
    $s[] = ['courses', 'Courses', "Courses and seats at $n", function () use ($c, $k) { off_session_note($c['exam']); off_seats($k); echo $c['courses_note'] ?? ''; }];
    $s[] = ['process', 'Admission', "$n admission process", $c['process']];
    $s[] = ['fees', 'Fees', "$n fees", function () use ($c, $k) { echo $c['fees_note'] ?? ''; off_fees($k); }];
    $s[] = ['strip', "Questions about $n fees?", 'Ask us what the full course will cost, year by year', "Call about $n fees"];
    $s[] = ['cutoff', 'Cutoff', "$n cutoff 2026", function () use ($c, $k) { off_cutoff_college($k, $c['cutoffs'] ?? null); echo $c['cutoff_note'] ?? '', college_cutoff_links($k, $c['cutoffs'] ?? null); }];
    $s[] = ['strip', "Can you get $n with your rank?", 'Tell us your rank and category, and we will check it against these lists', "Call about $n admission"];
    $s[] = ['placements', 'Placements', "Placements at $n", ($c['facts'] ?? null ? college_placement_facts($c['facts'], $n) : '') . ($c['placements'] ?? '')];
    $s[] = ['management-quota', 'Management quota', "Management quota at $n", fn() => off_quota($k, ...$c['quota'])];
    $s[] = ['campus', null, "$n campus and location", $c['campus']];
    $li = '';
    foreach ($c['similar'] as [$u, $t, $w]) $li .= "<li><a href=\"$u\">$t</a>: $w</li>\n";
    $s[] = ['similar', 'Similar colleges', "Colleges similar to $n", "<ul>\n$li</ul>"];
    return $s;
}
