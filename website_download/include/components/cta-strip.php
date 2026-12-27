<?php
/**
 * CTA Strip Component — Mid-page phone call-to-action
 *
 * Usage:
 *   $cta_heading = "Need Help with B.Tech Admission?";
 *   $cta_subtext = "Get free expert counselling today";
 *   include 'include/components/cta-strip.php';
 */
$cta_heading = $cta_heading ?? 'Need Admission Guidance?';
$cta_subtext = $cta_subtext ?? 'Call our experts for free guidance on IPU admissions';
$cta_card    = $cta_card    ?? false;   // true = rounded card for use inside .ipu-body__rest
$cta_label   = $cta_label   ?? 'Call Now';
$cta_call = function () use ($cta_label) { ?>
  <a href="tel:+919899991342" class="ipu-cta-call" data-cta-src="strip">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="#0d1b6e" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.25 1.01l-2.2 2.2z"/></svg>
    <?= htmlspecialchars($cta_label) ?>: 9899991342
  </a>
<?php };
if ($cta_card): ?>
<div class="ipu-cta-card">
  <div>
    <h3><?= htmlspecialchars($cta_heading) ?></h3>
    <p><?= htmlspecialchars($cta_subtext) ?></p>
  </div>
  <?php $cta_call(); ?>
</div>
<?php else: ?>
<section style="background:linear-gradient(135deg,#0d1b6e 0%,#1a3a9c 100%);padding:40px 0;margin:40px 0">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
        <h3 style="color:#fff;margin-bottom:8px;font-size:clamp(1.2rem,2vw,1.6rem)"><?= htmlspecialchars($cta_heading) ?></h3>
        <p style="color:rgba(255,255,255,.75);margin:0;font-size:15px"><?= htmlspecialchars($cta_subtext) ?></p>
      </div>
      <div class="col-lg-4 col-md-5 text-md-end"><?php $cta_call(); ?></div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php unset($cta_card, $cta_heading, $cta_subtext, $cta_label); ?>
