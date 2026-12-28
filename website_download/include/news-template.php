<?php
/** @var array $post — must include body_html, title, slug, date, date_modified, category, tags, read_time, is_urgent, image, tldr, faq */
require_once __DIR__ . '/news-helpers.php';
require_once __DIR__ . '/news-jsonld.php';

$post_url = 'https://ipu.co.in/news/' . htmlspecialchars($post['slug'], ENT_QUOTES) . '.php';
$img_abs  = 'https://ipu.co.in/' . ltrim($post['image'], '/');
$jsonld_article = news_jsonld_newsarticle($post);
$jsonld_faq     = news_jsonld_faqpage($post);
$jsonld_bc      = news_jsonld_breadcrumb($post);

if (session_status() === PHP_SESSION_NONE) session_start();
include_once __DIR__ . '/base-head.php';
?>

<title><?= htmlspecialchars($post['title'], ENT_QUOTES) ?> — IPU News</title>
<meta name="description" content="<?= htmlspecialchars($post['tldr'], ENT_QUOTES) ?>">
<link rel="canonical" href="<?= $post_url ?>">
<meta name="robots" content="index, follow, max-image-preview:large">

<meta property="og:type" content="article">
<meta property="og:title" content="<?= htmlspecialchars($post['title'], ENT_QUOTES) ?>">
<meta property="og:description" content="<?= htmlspecialchars($post['tldr'], ENT_QUOTES) ?>">
<meta property="og:url" content="<?= $post_url ?>">
<meta property="og:image" content="<?= htmlspecialchars($img_abs, ENT_QUOTES) ?>">
<meta property="og:site_name" content="IPU.co.in">
<meta property="article:published_time" content="<?= htmlspecialchars($post['date'], ENT_QUOTES) ?>">
<meta property="article:modified_time" content="<?= htmlspecialchars($post['date_modified'], ENT_QUOTES) ?>">
<meta property="article:section" content="<?= htmlspecialchars($post['category'], ENT_QUOTES) ?>">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($post['title'], ENT_QUOTES) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($post['tldr'], ENT_QUOTES) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($img_abs, ENT_QUOTES) ?>">

<script type="application/ld+json"><?= $jsonld_article ?></script>
<?php if ($jsonld_faq): ?>
<script type="application/ld+json"><?= $jsonld_faq ?></script>
<?php endif; ?>
<script type="application/ld+json"><?= $jsonld_bc ?></script>

<?php include __DIR__ . '/components/article-frame-css.php'; ?>
<style>
.news-urgent-banner{background:#fef3c7;border-left:4px solid #f59e0b;color:#92400e;padding:12px 16px;border-radius:0 8px 8px 0;font-size:15px;margin-bottom:16px}
.news-post__image{margin:0 0 24px}
.news-post__image img{display:block;width:100%;height:auto;border-radius:12px}
.news-tldr{background:var(--ipu-bg);border-radius:12px;padding:18px;margin-bottom:24px}
.news-tldr strong{display:block;color:#1a3a9c;font-size:15px;margin-bottom:4px}
.news-tldr p{margin:0;line-height:1.7}
.news-post__body h2:not(:first-child){margin-top:32px}
.news-post__body li{margin-bottom:6px}
.news-post__body a{color:#1a3a9c;text-decoration:underline}
.news-post .ipu-cta-card{margin:32px 0}
.news-post__tags{margin-top:24px;padding-top:16px;border-top:1px solid var(--ipu-rule)}
.news-tag{display:inline-block;background:#e8effe;color:#1a3a9c;font-size:13px;font-weight:600;padding:4px 12px;border-radius:999px;margin:0 6px 6px 0}
</style>

<body>
<?php
include_once __DIR__ . '/base-nav.php';

$news_meta = '<time datetime="' . htmlspecialchars($post['date'], ENT_QUOTES) . '">Published ' . htmlspecialchars($post['date'], ENT_QUOTES) . '</time>';
if (!empty($post['date_modified']) && $post['date_modified'] !== $post['date']) {
    $news_meta .= ' · Updated ' . htmlspecialchars($post['date_modified'], ENT_QUOTES);
}
$news_meta .= ' · ' . (int)$post['read_time'] . ' min read';

$hero_h1           = htmlspecialchars($post['title'], ENT_QUOTES);
$hero_meta         = $news_meta;
$hero_breadcrumbs  = [
    ['Home', '/'], ['News', '/news/'],
    [$post['category'], '/news/?cat=' . strtolower($post['category'])],
];
$hero_show_form    = false;
$hero_show_enquire = true;
$show_trust_bar    = false;
include __DIR__ . '/components/page-hero.php';
?>

<div class="ipu-body">

  <article class="ipu-body__intro news-post">
    <?php if (!empty($post['is_urgent'])): ?>
    <div class="news-urgent-banner">Time-sensitive: please check dates directly with official sources.</div>
    <?php endif; ?>

    <div class="news-tldr">
      <strong>In short</strong>
      <p><?= htmlspecialchars($post['tldr'], ENT_QUOTES) ?></p>
    </div>

    <figure class="news-post__image">
      <img src="/<?= htmlspecialchars(ltrim($post['image'], '/'), ENT_QUOTES) ?>" alt="<?= htmlspecialchars($post['title'], ENT_QUOTES) ?>" width="1200" height="630">
    </figure>

    <div class="news-post__body">
      <?= $post['body_html'] ?>
    </div>

    <?php
    $cta_card = true; $cta_heading = 'Questions about this update?';
    $cta_subtext = 'Call for free guidance on IPU admission.'; $cta_label = 'Call now';
    include __DIR__ . '/components/cta-strip.php';

    // The FAQPage JSON-LD is already in the head.
    $faqs = array_map(fn($f) => ['question' => $f['q'], 'answer' => '<p>' . htmlspecialchars($f['a'], ENT_QUOTES) . '</p>'], $post['faq'] ?? []);
    $faq_schema = false;
    include __DIR__ . '/components/faq-details.php';
    ?>

    <?php if (!empty($post['tags'])): ?>
    <div class="news-post__tags">
      <?php foreach ($post['tags'] as $tag): ?>
        <span class="news-tag"><?= htmlspecialchars($tag, ENT_QUOTES) ?></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </article>

  <div class="ipu-body__aside">
    <?php
    include __DIR__ . '/news-popular-blogs.php';
    $enquiry_short = true;
    include __DIR__ . '/components/sidebar-enquiry.php';
    ?>
  </div>

</div>

<?php include_once __DIR__ . '/base-footer.php'; ?>
</body>
</html>
