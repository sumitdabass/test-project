<?php
/**
 * Yearly admission-year check. Changes nothing, only lists.
 *   php scripts/admission-year-check.php          lines that name last year's admission by hand
 * Run it straight after changing ADM_YEAR in website_download/include/season.php.
 */
$root = dirname(__DIR__) . '/website_download/';
require $root . 'include/season.php';

$old = (string)(ADM_YEAR - 1);
$errors = 0;
if (!preg_match('/^20\d\d$/', ADM_YEAR) || ADM_YEAR_END !== substr((string)(ADM_YEAR + 1), -2)) {
    echo "ERROR: season.php: ADM_YEAR " . ADM_YEAR . " and ADM_YEAR_END " . ADM_YEAR_END . " do not belong together\n";
    $errors++;
}

$files = array_merge(glob($root . '*.php'), glob($root . 'lp/*.php'), glob($root . 'include/*.php'),
    glob($root . 'include/*/*.php'), glob($root . 'api/*.php'),
    [$root . '.well-known/ai.json', $root . 'AI_AGENT_README.md', $root . 'llms.txt']);
$uses = $lines = 0;
$hit = $mixed = [];
foreach ($files as $f) {
    if (!is_file($f) || basename($f) === 'season.php') continue;
    $src = file_get_contents($f);
    $name = str_replace($root, '', $f);
    if (str_contains($src, 'ADM_YEAR')) {
        $uses++;
        if (!str_contains($src, '/season.php')) { echo "ERROR: $name uses ADM_YEAR but does not load season.php\n"; $errors++; }
    }
    foreach (explode("\n", $src) as $i => $l) {
        // links and file names keep their year for good, so they are not listed
        $t = preg_replace('~(?:https?://|/)[\w./%?=&#-]+|[\w-]+\.(?:php|pdf|webp|jpg|png|json)~', '', $l);
        if (preg_match('/(?<!\d)' . $old . '(?!\d)/', $t, $m, PREG_OFFSET_CAPTURE)) {
            $hit[$name][] = '  ' . ($i + 1) . ': ' . trim(preg_replace('/\s+/', ' ', strip_tags(substr($t, max(0, $m[0][1] - 60), 150))));
            $lines++;
        } elseif (preg_match('/ADM_YEAR\b/', $t) && preg_match('/(?<!\d)20\d\d(?!\d)/', $t, $m, PREG_OFFSET_CAPTURE)) {
            // the new year next to an older one, e.g. "Cutoff 2026 ... for ADM_YEAR admission"
            $mixed[$name][] = '  ' . ($i + 1) . ': ' . trim(preg_replace('/\s+/', ' ', substr($t, max(0, $m[0][1] - 60), 150)));
        }
    }
}
echo "Admission year is " . ADM_YEAR . '-' . ADM_YEAR_END . ". $uses files take it from season.php.\n";
echo "$lines lines in " . count($hit) . " files still say $old. Past facts (cutoffs, fees, dates that happened) stay. Anything about the coming admission needs the new official figure.\n\n";
foreach ($hit as $name => $ls) echo "$name\n" . implode("\n", $ls) . "\n";
echo "\nThe new year beside an older one, in " . count($mixed) . " files. Check the older figure is still the latest there is.\n\n";
foreach ($mixed as $name => $ls) echo "$name\n" . implode("\n", $ls) . "\n";
exit($errors ? 1 : 0);
