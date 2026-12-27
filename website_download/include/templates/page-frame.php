<?php
/**
 * Fixed reading order for course and college pages (approved Dec 2026, modelled on the MBA page).
 * The page prints its own <head>, nav and page-hero, then sets $pf and includes this file:
 *   $pf = [
 *     'answer'   => 'visible 40-60 word answer (HTML)',
 *     'intro'    => 'one or two short paragraphs (HTML), optional',
 *     'enquiry'  => 'BBA',                          // option preselected in the short form
 *     'sections' => [
 *        ['id', 'Jump label' or null, 'H2 text', 'HTML' or callable that prints],
 *        ['strip', 'Heading', 'Subtext', 'Button label'],
 *     ],
 *     'faqs'     => [['question' => '', 'answer' => ''], ...],   // also printed as FAQPage JSON-LD
 *     'end'      => ['Heading', 'Subtext', 'Button label'],
 *     'related'  => [['title' => '', 'url' => '', 'desc' => ''], ...],
 *   ];
 * include/components/article-frame-css.php must be in <head>.
 */
$pf_strip = function (string $heading, string $sub, string $label): void {
    $cta_card = true; $cta_heading = $heading; $cta_subtext = $sub; $cta_label = $label;
    include __DIR__ . '/../components/cta-strip.php';
};
?>
<div class="ipu-body ipu-frame">

  <div class="ipu-body__intro">
    <section id="ai-summary" class="ipu-answer"><p><strong>Short answer:</strong> <?= $pf['answer'] ?></p></section>
    <?= $pf['intro'] ?? '' ?>
  </div>

  <?php
  $jump_links = [];
  foreach ($pf['sections'] as $pf_s) if ($pf_s[0] !== 'strip' && $pf_s[1]) $jump_links[] = [$pf_s[1], $pf_s[0]];
  $jump_links[] = ['FAQ', 'faq'];
  include __DIR__ . '/../components/jump-links.php';
  ?>

  <div class="ipu-body__aside">
    <?php $enquiry_short = true; $enquiry_course = $pf['enquiry']; include __DIR__ . '/../components/sidebar-enquiry.php'; ?>
  </div>

  <div class="ipu-body__rest">
<?php foreach ($pf['sections'] as $pf_s):
    if ($pf_s[0] === 'strip') { $pf_strip($pf_s[1], $pf_s[2], $pf_s[3]); continue; } ?>
<h2 id="<?= htmlspecialchars($pf_s[0]) ?>"><?= $pf_s[2] ?></h2>
<?php if (is_callable($pf_s[3])) ($pf_s[3])(); else echo $pf_s[3], "\n";
endforeach;

$faqs = $pf['faqs']; $faq_anchor = true; $faq_schema = true;
include __DIR__ . '/../components/faq-details.php';
$pf_strip(...$pf['end']);
?>
  </div>

</div>

<?php $related_pages = $pf['related'] ?? []; include __DIR__ . '/../components/related-pages.php'; ?>
