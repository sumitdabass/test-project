<?php
require_once __DIR__ . '/../website_download/include/news-helpers.php';

/** Returns an array of human-readable problems; empty array == valid. */
function news_validate_post(array $fm, string $body): array {
    $errors = [];
    // The scraper prompt's five categories (deployment/prompts/news-rewrite-system.md) plus the legacy spellings.
    $allowed = ['Counselling', 'CET', 'Admissions', 'Results', 'General', 'Admission', 'Result', 'Cutoff', 'Exam', 'News', 'Fees'];
    if (trim($fm['title'] ?? '') === '') $errors[] = 'missing title';
    if (trim($fm['slug'] ?? '') === '')  $errors[] = 'missing slug';
    $body_words = str_word_count(strip_tags($body));
    if ($body_words < 40)   $errors[] = "body too short ($body_words words; min 40)";
    if ($body_words > 4000) $errors[] = "body too long ($body_words words; max 4000)";
    $date = $fm['date'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        $errors[] = "implausible date: '$date'";
    } else {
        $y = (int)$d->format('Y');
        if ($y < 2020 || $y > 2030) $errors[] = "date year out of range: $y";
    }
    $cat = $fm['category'] ?? 'General';
    if (!in_array($cat, $allowed, true)) $errors[] = "unknown category: '$cat'";
    return $errors;
}

function news_build_single_post(string $md_path, string $out_dir): string {
    [$fm, $body_md] = news_parse_mdfile($md_path);

    $problems = news_validate_post($fm, $body_md);
    if ($problems) {
        fwrite(STDERR, "VALIDATION FAILED for $md_path:\n  - " . implode("\n  - ", $problems) . "\n");
        throw new RuntimeException("news_validate_post rejected $md_path");
    }

    $fm['read_time'] = news_read_time($body_md);
    $fm['body_html'] = news_md_to_html($body_md);

    if (empty($fm['image'])) {
        $fm['image'] = news_category_image($fm['category'] ?? 'General');
    }

    $slug = $fm['slug'] ?? news_slugify($fm['title']);
    $out_file = rtrim($out_dir, '/') . '/' . $slug . '.php';

    $exported = var_export($fm, true);
    $content = "<?php\n\$post = $exported;\ninclude __DIR__ . '/../include/news-template.php';\n";

    if (!is_dir($out_dir)) mkdir($out_dir, 0755, true);
    file_put_contents($out_file, $content);

    return $out_file;
}

function news_load_all_posts(string $content_dir): array {
    $posts = [];
    foreach (glob(rtrim($content_dir, '/') . '/*.md') as $md) {
        [$fm, $body] = news_parse_mdfile($md);
        $fm['read_time'] = news_read_time($body);
        $posts[] = $fm;
    }
    // Newest first regardless of the featured flag (owner preference); slug is a deterministic tiebreaker.
    usort($posts, function ($a, $b) {
        $c = strcmp($b['date'], $a['date']);
        return $c !== 0 ? $c : strcmp($a['slug'] ?? '', $b['slug'] ?? '');
    });
    return $posts;
}

function news_build_index(string $content_dir, string $out_dir): string {
    $posts = news_load_all_posts($content_dir);

    // Post cards grid (with mid-CTA strip after the 6th card)
    $grid = '';
    foreach ($posts as $i => $post) {
        if (empty($post['image'])) {
            $post['image'] = news_category_image($post['category'] ?? 'General');
        }
        $category_attr = htmlspecialchars($post['category'] ?? 'General', ENT_QUOTES);
        $title_attr = htmlspecialchars(strtolower($post['title'] ?? ''), ENT_QUOTES);
        $post_export = var_export($post, true);
        $grid .= "        <div class=\"blog-item\" data-category=\"$category_attr\" data-title=\"$title_attr\">\n";
        $grid .= "          <?php \$post = $post_export; include __DIR__ . '/../include/news-card.php'; ?>\n";
        $grid .= "        </div>\n";
        if ($i === 5) {
            $grid .= <<<'CTA'
        <div class="news-grid__cta">
          <?php
          $cta_card = true; $cta_heading = 'Confused about IPU admission?';
          $cta_subtext = 'Talk to our expert right now. Free guidance, no charges.'; $cta_label = 'Call now';
          include __DIR__ . '/../include/components/cta-strip.php';
          ?>
        </div>

CTA;
        }
    }

    // Category filter buttons: "All" + news_categories()
    $cat_buttons = '';
    foreach (array_merge(['All'], news_categories()) as $cat) {
        $active = $cat === 'All' ? ' active' : '';
        $cat_esc = htmlspecialchars($cat, ENT_QUOTES);
        $cat_buttons .= "        <button type=\"button\" class=\"btn-cat$active\" data-cat=\"$cat_esc\">$cat_esc</button>\n";
    }

    $top = <<<'TOP'
<?php require_once __DIR__ . '/../include/season.php';
ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();
include_once __DIR__ . '/../include/base-head.php';
include_once __DIR__ . '/../include/form-handler.php';
?>
<title>IPU News &amp; Announcements — Latest Updates for <?= ADM_YEAR ?>-<?= ADM_YEAR_END ?></title>
<meta name="description" content="Latest news and announcements from GGSIPU — counselling schedules, CET updates, admission notifications, results.">
<link rel="canonical" href="https://ipu.co.in/news/">
<meta name="robots" content="index, follow">
<meta property="og:title" content="IPU News &amp; Announcements — Latest Updates for <?= ADM_YEAR ?>-<?= ADM_YEAR_END ?>">
<meta property="og:description" content="Latest news and announcements from GGSIPU — counselling schedules, CET updates, admission notifications, results.">
<meta property="og:url" content="https://ipu.co.in/news/">
<meta property="og:type" content="website">
<?php include __DIR__ . '/../include/components/article-frame-css.php'; ?>
<style>
.news-tools input{width:100%;min-height:48px;padding:10px 18px;border-radius:999px;border:1.5px solid #c5d0ee;font-size:16px}
.news-tools input:focus{border-color:#1a3a9c;outline:3px solid rgba(26,58,156,.2)}
.cat-filter{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 24px}
.btn-cat{min-height:44px;padding:0 16px;border-radius:999px;border:1px solid #c5d0ee;color:#1a3a9c;background:#fff;font-size:14px;font-weight:600;cursor:pointer}
.btn-cat:hover,.btn-cat.active{background:#1a3a9c;border-color:#1a3a9c;color:#fff}
.btn-cat:focus-visible,.news-more:focus-visible{outline:3px solid #ff7a1a;outline-offset:2px}
.news-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,270px),1fr));gap:20px}
.news-grid__cta,.no-results-msg{grid-column:1/-1}
.blog-card-wrap{background:#fff;border:1px solid var(--ipu-rule);border-radius:12px;overflow:hidden;height:100%;display:flex;flex-direction:column}
.blog-card-wrap img{display:block;width:100%;height:auto;aspect-ratio:1200/630;object-fit:cover}
.blog-card-body{padding:16px;flex:1;display:flex;flex-direction:column}
.blog-cat-tag{font-size:13px;font-weight:700;color:#1a3a9c;margin-bottom:6px}
.blog-card-title{font-size:16px;font-weight:700;color:var(--ipu-ink);line-height:1.4;margin-bottom:8px;text-decoration:none;display:block}
.blog-card-title:hover,.blog-read-more:hover{color:#c2410c}
.ipu-body .blog-excerpt{font-size:14px;color:#4a5568;line-height:1.55;flex:1;margin-bottom:12px}
.blog-meta{display:flex;justify-content:space-between;align-items:center;font-size:13px;color:#4a5568;border-top:1px solid var(--ipu-rule);padding-top:10px}
.blog-read-more{color:#1a3a9c;font-weight:700;text-decoration:none}
.urgent-badge{display:inline-block;background:#dc2626;color:#fff;font-size:12px;font-weight:700;padding:1px 8px;border-radius:999px;margin-left:6px}
.blog-item.hidden{display:none}
.no-results-msg{display:none;text-align:center;color:#4a5568;padding:24px}
.news-more{display:block;width:100%;min-height:48px;margin-top:24px;border:1.5px solid #1a3a9c;border-radius:999px;background:#fff;color:#1a3a9c;font-size:16px;font-weight:700;cursor:pointer}
.news-more:hover{background:#1a3a9c;color:#fff}
.news-more[hidden]{display:none}
</style>
<body>

<?php
include_once __DIR__ . '/../include/base-nav.php';

$hero_h1           = 'IPU News &amp; Announcements';
$hero_intro        = 'Latest updates on GGSIPU admissions, counselling, CET &amp; results';
$hero_breadcrumbs  = [['Home', '/'], ['News', '']];
$hero_show_form    = false;
$hero_show_enquire = true;
$show_trust_bar    = false;
include __DIR__ . '/../include/components/page-hero.php';
?>

<div class="ipu-body">

  <div class="ipu-body__intro">
    <div class="news-tools">
      <input type="search" id="newsSearch" aria-label="Search news" placeholder="Search news… e.g. CET, counselling, results" autocomplete="off">
      <div class="cat-filter">

TOP;

    $grid_open = <<<'MID'
      </div>
    </div>

    <div class="news-grid" id="newsGrid">

MID;

    $bottom = <<<'BOTTOM'
        <div class="no-results-msg" id="noResults" role="status">No news found. Try a different search or category.</div>
    </div>
    <button type="button" class="news-more" id="newsMore" hidden>Show more news</button>
  </div>

  <div class="ipu-body__aside">
    <?php
    include __DIR__ . '/../include/news-popular-blogs.php';
    $enquiry_short = true;
    include __DIR__ . '/../include/components/sidebar-enquiry.php';
    ?>
  </div>

</div>

<?php include_once __DIR__ . '/../include/base-footer.php'; ?>

<script>
// Every article is in the page; this only shortens the list. Search and categories look through all of them.
(function () {
  const PAGE = 24;
  const buttons = document.querySelectorAll('.btn-cat');
  const items = [...document.querySelectorAll('.blog-item')];
  const more = document.getElementById('newsMore');
  const search = document.getElementById('newsSearch');
  const none = document.getElementById('noResults');
  const cta = document.querySelector('.news-grid__cta');
  let category = 'All', query = '', limit = PAGE;

  function apply() {
    const all = category === 'All' && query === '';
    let shown = 0;
    items.forEach((item, i) => {
      const match = (category === 'All' || item.dataset.category === category) && item.dataset.title.includes(query);
      const show = match && (!all || i < limit);
      item.classList.toggle('hidden', !show);
      if (show) shown++;
    });
    none.style.display = shown ? 'none' : 'block';
    more.hidden = !all || limit >= items.length;
    if (cta) cta.style.display = all ? '' : 'none';
  }
  function pick(name) {
    category = name;
    buttons.forEach(b => {
      b.classList.toggle('active', b.dataset.cat === name);
      b.setAttribute('aria-pressed', b.dataset.cat === name);
    });
    apply();
  }

  buttons.forEach(b => b.addEventListener('click', () => pick(b.dataset.cat)));
  search.addEventListener('input', () => { query = search.value.trim().toLowerCase(); apply(); });
  more.addEventListener('click', () => {
    const first = items[limit];
    limit += PAGE;
    apply();
    if (first) first.querySelector('.blog-card-title').focus({ preventScroll: true });
  });

  // Article breadcrumbs link here as /news/?cat=counselling
  const wanted = (new URLSearchParams(location.search).get('cat') || '').toLowerCase();
  const start = [...buttons].find(b => b.dataset.cat.toLowerCase() === wanted);
  pick(start ? start.dataset.cat : 'All');
})();
</script>
</body>
</html>

BOTTOM;

    $out = $top . $cat_buttons . $grid_open . $grid . $bottom;

    if (!is_dir($out_dir)) mkdir($out_dir, 0755, true);
    $out_file = rtrim($out_dir, '/') . '/index.php';
    file_put_contents($out_file, $out);
    return $out_file;
}

function news_update_sitemap(string $content_dir, string $sitemap_path): void {
    $posts = news_load_all_posts($content_dir);
    $xml = file_exists($sitemap_path) ? file_get_contents($sitemap_path) : '';
    if ($xml === '') {
        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n</urlset>\n";
    }

    // strip any previous news entries (idempotent) — matches both /news/<slug>.php and the bare /news/ index
    $xml = preg_replace('#\s*<url>\s*<loc>https://ipu\.co\.in/news/[^<]*</loc>.*?</url>#s', '', $xml);

    $new_entries = '';
    foreach ($posts as $p) {
        $loc = 'https://ipu.co.in/news/' . $p['slug'] . '.php';
        $lastmod = htmlspecialchars($p['date_modified'] ?? $p['date'], ENT_QUOTES);
        $new_entries .= "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_QUOTES) . "</loc>\n    <lastmod>$lastmod</lastmod>\n    <changefreq>weekly</changefreq>\n  </url>\n";
    }
    // also include /news/ index
    $new_entries .= "  <url>\n    <loc>https://ipu.co.in/news/</loc>\n    <lastmod>" . date('Y-m-d') . "</lastmod>\n    <changefreq>daily</changefreq>\n  </url>\n";

    $xml = str_replace('</urlset>', $new_entries . '</urlset>', $xml);
    file_put_contents($sitemap_path, $xml);
}

function news_update_llms_txt(string $content_dir, string $llms_path): void {
    $posts = news_load_all_posts($content_dir);
    $existing = file_exists($llms_path) ? file_get_contents($llms_path) : "# IPU.co.in\n";

    // strip previous News section (idempotent)
    $existing = preg_replace('/\n## IPU News.*?(?=\n## |\z)/s', '', $existing);

    $section = "\n## IPU News\n\nLatest IPU-related news and announcements:\n\n";
    foreach ($posts as $p) {
        $url = 'https://ipu.co.in/news/' . $p['slug'] . '.php';
        $section .= "- [" . $p['title'] . "]($url) — " . $p['tldr'] . "\n";
    }

    file_put_contents($llms_path, rtrim($existing, "\n") . "\n" . $section);
}

function news_cleanup_orphans(string $content_dir, string $out_dir): array {
    // Build the set of slugs that SHOULD exist from the MD source files.
    $expected = [];
    foreach (glob(rtrim($content_dir, '/') . '/*.md') as $md) {
        [$fm, ] = news_parse_mdfile($md);
        $slug = $fm['slug'] ?? news_slugify($fm['title'] ?? basename($md, '.md'));
        $expected[$slug] = true;
    }
    // Walk generated *.php files in out_dir. Any that aren't in $expected and
    // aren't index.php are orphans from a now-deleted MD — remove them.
    $removed = [];
    foreach (glob(rtrim($out_dir, '/') . '/*.php') as $php) {
        $name = basename($php, '.php');
        if ($name === 'index') continue;
        if (!isset($expected[$name])) {
            unlink($php);
            $removed[] = $php;
        }
    }
    return $removed;
}

function news_build_all(string $content_dir, string $web_dir): array {
    $posts_written = [];
    foreach (glob(rtrim($content_dir, '/') . '/*.md') as $md) {
        $posts_written[] = news_build_single_post($md, $web_dir . '/news/');
    }
    $removed = news_cleanup_orphans($content_dir, $web_dir . '/news/');
    foreach ($removed as $r) {
        echo "  removed orphan: $r\n";
    }
    news_build_index($content_dir, $web_dir . '/news/');
    news_update_sitemap($content_dir, $web_dir . '/sitemap.xml');
    news_update_llms_txt($content_dir, $web_dir . '/llms.txt');
    return $posts_written;
}

// CLI entry
if (php_sapi_name() === 'cli' && realpath($argv[0]) === __FILE__) {
    $repo_root = dirname(__DIR__);
    $written = news_build_all($repo_root . '/content/news', $repo_root . '/website_download');
    echo "Built " . count($written) . " posts.\n";
    foreach ($written as $w) echo "  $w\n";
}
