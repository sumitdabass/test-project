<?php
/**
 * Paid lander template (Google Ads Search final URLs under /lp/).
 * Spec: docs/seo/audits/2026-11-27/ads-landing-pages.md sections 3.2-3.4.
 *
 * Each /lp/<slug>.php sets $lp and includes this file:
 *   $lp = [
 *     'slug'           => 'mba-admission',          // canonical https://ipu.co.in/lp/<slug>.php
 *     'title'          => '<title> text',           // optional, defaults to h1
 *     'description'    => 'meta description',       // optional
 *     'h1'             => '<= 40 chars',
 *     'support'        => 'one support line',
 *     'course'         => 'value preset in the hidden course field of both forms',
 *     'facts'          => [['label' => .., 'value' => .., 'source' => url, 'source_label' => optional]],
 *     'colleges'       => null | ['heading' => .., 'intro' => .., 'columns' => [..], 'rows' => [[..]], 'note' => .., 'source' => url],
 *     'faqs'           => [['q' => .., 'a' => ..]],
 *     'organic_url'    => '/full-guide.php',        // fallback organic page; the lander links out to it
 *     'organic_label'  => 'link text',              // optional
 *     'show_trust_bar' => bool,                     // false on PGDM (not a GGSIPU programme)
 *   ];
 *
 * SEO: noindex, follow + self-canonical, no JSON-LD, never in sitemap.xml, never linked from organic pages.
 * Clock: hours are Mon-Sat 9 AM-7 PM IST. Tests inject the time with $lp_now (DateTimeImmutable) or,
 * only under the CLI / built-in dev server, the IPU_LP_NOW environment variable. Nothing a request
 * sends (query, body, headers, cookies) can change the clock.
 */

if (!defined('IPU_LP_BUSINESS_NAME')) {
    // Business name chosen by the owner, 2026-12-26.
    define('IPU_LP_BUSINESS_NAME', 'IPU Admission');
}
if (!defined('IPU_LP_PHONE_TEL'))  { define('IPU_LP_PHONE_TEL', '+919899991342'); }
if (!defined('IPU_LP_PHONE_SHOW')) { define('IPU_LP_PHONE_SHOW', '9899991342'); }

if (!function_exists('lp_e')) {
    function lp_e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

    /** Current time in IST. $injected wins; IPU_LP_NOW is honoured only under the CLI or the dev server. */
    function lp_now_ist(?DateTimeInterface $injected = null): DateTimeImmutable {
        $tz = new DateTimeZone('Asia/Kolkata');
        if ($injected !== null) {
            return DateTimeImmutable::createFromInterface($injected)->setTimezone($tz);
        }
        if (in_array(PHP_SAPI, ['cli', 'cli-server'], true)) {
            $env = getenv('IPU_LP_NOW');
            if (is_string($env) && $env !== '') {
                try { return new DateTimeImmutable($env, $tz); } catch (Exception $e) { /* fall through to the real clock */ }
            }
        }
        return new DateTimeImmutable('now', $tz);
    }

    /** ['open' => bool, 'reopens' => ''|'today'|'tomorrow'|'Monday']; open Mon-Sat 09:00-18:59 IST. */
    function lp_hours_state(DateTimeImmutable $now): array {
        $dow  = (int) $now->format('N');   // 1 = Monday .. 7 = Sunday
        $mins = (int) $now->format('G') * 60 + (int) $now->format('i');
        $workday = $dow <= 6;
        if ($workday && $mins >= 9 * 60 && $mins < 19 * 60) {
            return ['open' => true, 'reopens' => ''];
        }
        if ($workday && $mins < 9 * 60) {
            return ['open' => false, 'reopens' => 'today'];
        }
        // After 7 PM Mon-Fri -> tomorrow; after 7 PM Saturday or any time Sunday -> Monday.
        if ($dow <= 5) {
            return ['open' => false, 'reopens' => 'tomorrow'];
        }
        return ['open' => false, 'reopens' => 'Monday'];
    }

    function lp_phone_svg(int $size = 20): string {
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.25 1.01l-2.2 2.2z"/></svg>';
    }

    /** One enquiry form, same contract as sidebar-enquiry.php / sendemail.php; course is a hidden preset. */
    function lp_form(string $id, string $course, string $heading, string $error = ''): void {
        ?>
<div class="lp-form" id="<?= lp_e($id) ?>">
  <p class="lp-form__heading"><?= lp_e($heading) ?></p>
  <form class="enquiry-form" method="POST" action="/sendemail.php" novalidate>
    <div style="position:absolute;left:-9999px" aria-hidden="true">
      <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <input type="hidden" name="page_url" value="<?= lp_e($_SERVER['REQUEST_URI'] ?? '') ?>">
    <input type="hidden" name="form_loaded_at" value="">
    <?php require_once __DIR__ . '/../helpers/tracking.php'; ipu_tracking_inputs(); ?>
    <input type="hidden" name="course" value="<?= lp_e($course) ?>">
    <label class="lp-sr" for="<?= lp_e($id) ?>-name">Full name</label>
    <input class="ipu-input lp-input" id="<?= lp_e($id) ?>-name" type="text" name="name" placeholder="Full Name" required autocomplete="name">
    <label class="lp-sr" for="<?= lp_e($id) ?>-phone">Mobile number</label>
    <input class="ipu-input lp-input" id="<?= lp_e($id) ?>-phone" type="tel" name="phone" placeholder="Mobile Number" required inputmode="tel" autocomplete="tel" maxlength="20">
    <?php if ($error !== ''): ?>
    <div class="ipu-enquiry__error" role="alert"><?= lp_e($error) ?></div>
    <?php endif; ?>
    <button class="ipu-btn-primary lp-submit" type="submit">Request a Callback</button>
    <p class="lp-form__fine">Free. We call you back during working hours. No spam.</p>
  </form>
</div>
<?php
    }
}

// ---- inputs -------------------------------------------------------------------------------
$lp = $lp ?? [];
$lp_slug      = preg_replace('/[^a-z0-9-]/', '', (string) ($lp['slug'] ?? ''));
$lp_h1        = (string) ($lp['h1'] ?? '');
$lp_course    = (string) ($lp['course'] ?? 'Other');
$lp_facts     = is_array($lp['facts'] ?? null) ? $lp['facts'] : [];
$lp_colleges  = is_array($lp['colleges'] ?? null) ? $lp['colleges'] : null;
$lp_tables    = is_array($lp['college_tables'] ?? null) ? $lp['college_tables'] : ($lp_colleges ? [$lp_colleges] : []);   // one or more college tables
$lp_faqs      = is_array($lp['faqs'] ?? null) ? $lp['faqs'] : [];
$lp_organic   = (string) ($lp['organic_url'] ?? '/');
$lp_hours     = lp_hours_state(lp_now_ist(isset($lp_now) && $lp_now instanceof DateTimeInterface ? $lp_now : null));

require_once __DIR__ . '/../helpers/form-gates.php';
$lp_form_error = ipu_page_form_error($form_error ?? null);

// ---- <head> via base-head.php (same GTM loader + phone_click listener as every page) -------
$head_title       = (string) ($lp['title'] ?? $lp_h1);
$head_description = isset($lp['description']) ? (string) $lp['description'] : null;
$head_robots      = 'noindex, follow';
$head_canonical   = 'https://ipu.co.in/lp/' . $lp_slug . '.php';
$skip_legacy_css  = true;
include __DIR__ . '/../base-head.php';
?>
<style>
  :root{ --action:#ff7a1a; --action-label:#0d1b6e; --ink:#0d1b6e; --border-strong:#d4d3df; }
  .lp-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
  .lp-header{position:static;background:#fff;border-bottom:1px solid var(--ipu-rule)}
  .lp-header__in{max-width:1100px;margin:0 auto;padding:10px 16px;font-weight:800;font-size:16px;color:var(--ipu-ink);line-height:1.4}
  .lp-wrap{max-width:1100px;margin:0 auto;padding:0 16px}
  .lp-hero{background:linear-gradient(135deg,var(--ipu-ink) 0%,var(--ipu-ink-2) 100%);color:#fff;padding:18px 0 24px}
  .lp-hero__grid{display:grid;gap:18px}
  @media(min-width:900px){.lp-hero{padding:40px 0}.lp-hero__grid{grid-template-columns:minmax(0,1fr) 380px;gap:40px;align-items:start}}
  .lp-hero h1{color:#fff;font-size:clamp(1.5rem,6.4vw,2.4rem);line-height:1.2;margin:0 0 8px;font-weight:800}
  .lp-hero__support{color:rgba(255,255,255,.88);font-size:16px;line-height:1.5;margin:0 0 14px}
  a.lp-call{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:56px;padding:14px 18px;border-radius:10px;
    background:var(--action);color:var(--action-label);font-weight:800;font-size:18px;text-decoration:none;box-shadow:var(--ipu-cta-shadow)}
  a.lp-call:hover{background:#ff8a35;color:var(--action-label)}
  @media(min-width:900px){a.lp-call{max-width:420px}}
  a.lp-call--ghost{background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.6);box-shadow:none;min-height:48px;font-size:16px;margin-top:10px}
  a.lp-call--ghost:hover{background:rgba(255,255,255,.08);color:#fff}
  /* out-of-hours primary: navy fill (orange is reserved for call buttons) */
  a.lp-callback{display:flex;align-items:center;justify-content:center;width:100%;min-height:56px;padding:14px 18px;border-radius:10px;
    background:var(--ink);color:#fff;border:2px solid #fff;font-weight:800;font-size:18px;text-decoration:none;box-shadow:var(--ipu-cta-shadow)}
  a.lp-callback:hover{background:#1a2a8a;color:#fff}
  @media(min-width:900px){a.lp-callback{max-width:420px}}
  .lp-hours{font-size:14px;color:rgba(255,255,255,.8);margin:8px 0 0}
  .lp-hours strong{color:var(--ipu-amber)}
  .lp-disclosure{font-size:13px;line-height:1.5;color:rgba(255,255,255,.78);margin:10px 0 0;padding-top:10px;border-top:1px solid rgba(255,255,255,.18)}
  .lp-disclosure a{color:#fff;text-decoration:underline}
  .lp-form{background:#fff;border-radius:14px;padding:18px;box-shadow:var(--ipu-shadow-md);color:var(--ipu-ink)}
  .lp-form__heading{font-size:17px;font-weight:800;color:var(--ipu-ink);margin:0 0 10px}
  .lp-input{min-height:48px}
  .lp-submit{width:100%;min-height:52px}
  .lp-form__fine{font-size:12px;color:#64748b;margin:8px 0 0;text-align:center}
  .lp-section{padding:28px 0}
  .lp-section h2{font-size:22px;line-height:1.25;font-weight:800;color:var(--ipu-ink);margin:0 0 14px}
  @media(min-width:900px){.lp-section h2{font-size:26px}}
  .lp-section p{margin:0 0 12px}
  .lp-alt{background:var(--ipu-bg)}
  .lp-facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;list-style:none;padding:0;margin:0}
  .lp-fact{background:#fff;border:1px solid var(--ipu-rule);border-radius:12px;padding:14px 16px}
  .lp-fact__label{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--ipu-orange);font-weight:700;margin:0 0 4px}
  .lp-fact__value{font-size:16px;font-weight:700;color:var(--ipu-ink);line-height:1.4;margin:0 0 6px}
  .lp-fact__src{font-size:12px;color:#64748b;margin:0}
  .lp-steps{list-style:none;padding:0;margin:0 0 12px;display:grid;gap:12px;counter-reset:lpstep}
  @media(min-width:900px){.lp-steps{grid-template-columns:repeat(3,1fr)}}
  .lp-steps li{counter-increment:lpstep;background:#fff;border:1px solid var(--ipu-rule);border-radius:12px;padding:14px 16px}
  .lp-steps li::before{content:counter(lpstep);display:inline-flex;width:28px;height:28px;border-radius:50%;background:var(--ipu-highlight);color:var(--ipu-ink-2);font-weight:800;align-items:center;justify-content:center;margin-bottom:6px}
  .lp-steps strong{display:block;color:var(--ipu-ink)}
  .lp-guarantee{font-weight:700;color:var(--ipu-ink)}
  .lp-table{width:100%;border-collapse:collapse;font-size:14px}
  .lp-table th{background:#0d1b6e;color:#fff;text-align:left;padding:10px 12px}
  .lp-table td{padding:10px 12px;border-bottom:1px solid var(--ipu-rule)}
  .lp-note{font-size:13px;color:#64748b;margin-top:8px}
  .lp-strip{background:linear-gradient(135deg,var(--ipu-ink) 0%,var(--ipu-ink-2) 100%);color:#fff;border-radius:14px;padding:20px;display:grid;gap:12px}
  @media(min-width:900px){.lp-strip{grid-template-columns:1fr auto;align-items:center}}
  .lp-strip p{color:rgba(255,255,255,.88);margin:0}
  .lp-strip strong{color:#fff;font-size:18px}
  .lp-faq details{border:1px solid var(--ipu-rule);border-radius:12px;margin-bottom:10px;background:#fff}
  .lp-faq summary{cursor:pointer;min-height:52px;padding:12px 16px;font-weight:700;color:var(--ipu-ink);list-style:none;display:flex;align-items:center;justify-content:space-between;gap:12px}
  .lp-faq summary::-webkit-details-marker{display:none}
  .lp-faq summary::after{content:"+";color:var(--ipu-orange);font-size:22px;font-weight:700}
  .lp-faq details[open] summary::after{content:"\2212"}
  .lp-faq details p{padding:0 16px 14px;margin:0}
  .lp-end__grid{display:grid;gap:18px}
  @media(min-width:900px){.lp-end__grid{grid-template-columns:1fr 380px;align-items:start}}
  .lp-end .lp-form{border:1px solid var(--ipu-rule)}
  .lp-end a.lp-call{margin-bottom:6px}
  .lp-footer{background:#091453;color:rgba(255,255,255,.75);font-size:13px;padding:22px 0}
  .lp-footer p{color:rgba(255,255,255,.75);margin:0 0 6px}
  .lp-footer a{color:#fff;text-decoration:underline}
<?php include __DIR__ . '/../components/sticky-cta-css.php'; ?>
</style>
<body>
<!-- GTM noscript fallback -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5GXCN7Z" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<header class="lp-header">
  <div class="lp-header__in">IPU Admission Guide</div>
</header>

<main>
<section class="lp-hero">
  <div class="lp-wrap lp-hero__grid">
    <div>
      <h1><?= lp_e($lp_h1) ?></h1>
      <p class="lp-hero__support"><?= lp_e($lp['support'] ?? '') ?></p>
<?php if ($lp_hours['open']): ?>
      <a class="lp-call lp-primary" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-hero"><?= lp_phone_svg(22) ?> Call Now: <?= IPU_LP_PHONE_SHOW ?></a>
      <p class="lp-hours">Mon&ndash;Sat, 9 AM&ndash;7 PM</p>
<?php else: ?>
      <a class="lp-callback lp-primary" href="#enquiry-form" data-cta-src="lp-hero-enquire">Request a Callback</a>
      <p class="lp-hours"><strong>Lines open 9 AM <?= lp_e($lp_hours['reopens']) ?>.</strong> Leave your number and we will call you then. Mon&ndash;Sat, 9 AM&ndash;7 PM</p>
      <a class="lp-call lp-call--ghost" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-hero"><?= lp_phone_svg(18) ?> <?= IPU_LP_PHONE_SHOW ?></a>
<?php endif; ?>
      <p class="lp-disclosure">Independent admission guidance by <?= lp_e(IPU_LP_BUSINESS_NAME) ?>. Not affiliated with GGSIPU. Official site: <a href="https://ipu.ac.in" target="_blank" rel="noopener">ipu.ac.in</a></p>
    </div>
    <?php lp_form('enquiry-form', $lp_course, 'Get a call back', $lp_form_error); ?>
  </div>
</section>

<?php $lp_print_tables = static function () use ($lp_tables) { ?>
<?php foreach ($lp_tables as $lp_colleges): if (empty($lp_colleges['rows'])) { continue; } ?>
<section class="lp-section">
  <div class="lp-wrap">
    <h2><?= lp_e($lp_colleges['heading'] ?? 'Colleges') ?></h2>
<?php if (!empty($lp_colleges['intro'])): ?>
    <p><?= lp_e($lp_colleges['intro']) ?></p>
<?php endif; ?>
    <div class="ipu-tablewrap">
      <table class="lp-table">
        <thead><tr><?php foreach ($lp_colleges['columns'] ?? [] as $c): ?><th><?= lp_e($c) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
<?php foreach ($lp_colleges['rows'] as $row): ?>
          <tr><?php foreach ($row as $cell): ?><td><?= lp_e($cell) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php if (!empty($lp_colleges['note']) || !empty($lp_colleges['source'])): ?>
    <p class="lp-note"><?= lp_e($lp_colleges['note'] ?? '') ?><?php if (!empty($lp_colleges['source'])): ?> Source: <a href="<?= lp_e($lp_colleges['source']) ?>" target="_blank" rel="noopener"><?= lp_e($lp_colleges['source_label'] ?? 'official notice (PDF)') ?></a>.<?php endif; ?></p>
<?php endif; ?>
  </div>
</section>
<?php endforeach; ?>
<?php }; ?>
<?php if (!empty($lp['tables_first'])) { $lp_print_tables(); } ?>

<?php if ($lp_facts): ?>
<section class="lp-section">
  <div class="lp-wrap">
    <h2>Key facts</h2>
    <ul class="lp-facts">
<?php foreach ($lp_facts as $f): ?>
      <li class="lp-fact">
        <p class="lp-fact__label"><?= lp_e($f['label'] ?? '') ?></p>
        <p class="lp-fact__value"><?= lp_e($f['value'] ?? '') ?></p>
<?php if (!empty($f['source'])): ?>
        <p class="lp-fact__src">Source: <a href="<?= lp_e($f['source']) ?>" target="_blank" rel="noopener"><?= lp_e($f['source_label'] ?? 'official notice') ?></a></p>
<?php endif; ?>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<section class="lp-section lp-alt">
  <div class="lp-wrap">
    <h2>How we help</h2>
    <ol class="lp-steps">
      <li><strong>Call or request a callback</strong>Tell us your scores, budget and preferred location.</li>
      <li><strong>Shortlist</strong>We go through eligibility, colleges and fees with you, from official notices.</li>
      <li><strong>Application and counselling support</strong>We walk you through forms, choice filling and deadlines.</li>
    </ol>
    <p class="lp-guarantee">We guide; we don't guarantee seats. Seats are allotted only through the official admission process.</p>
  </div>
</section>

<?php if (empty($lp['tables_first'])) { $lp_print_tables(); } ?>

<section class="lp-section">
  <div class="lp-wrap">
    <div class="lp-strip">
      <p><strong>Have a question about your options?</strong><br>Mon&ndash;Sat, 9 AM&ndash;7 PM. The first call is free.</p>
      <a class="lp-call" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-mid"><?= lp_phone_svg(20) ?> Call <?= IPU_LP_PHONE_SHOW ?></a>
    </div>
  </div>
</section>

<?php if (!empty($lp['show_trust_bar'])): ?>
<?php include __DIR__ . '/../components/trust-bar.php'; ?>
<?php endif; ?>

<?php if ($lp_faqs): ?>
<section class="lp-section lp-faq">
  <div class="lp-wrap">
    <h2>Questions</h2>
<?php foreach ($lp_faqs as $q): ?>
    <details>
      <summary><?= lp_e($q['q'] ?? '') ?></summary>
      <p><?= lp_e($q['a'] ?? '') ?></p>
    </details>
<?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="lp-section lp-alt lp-end">
  <div class="lp-wrap lp-end__grid">
    <div>
      <h2>Talk to us</h2>
      <p>Call during working hours, or leave your number and we will call you back.</p>
      <a class="lp-call" href="tel:<?= IPU_LP_PHONE_TEL ?>" data-cta-src="lp-footer"><?= lp_phone_svg(20) ?> Call Now: <?= IPU_LP_PHONE_SHOW ?></a>
      <p class="lp-note">Mon&ndash;Sat, 9 AM&ndash;7 PM</p>
    </div>
    <?php lp_form('enquiry-form-footer', $lp_course, 'Request a callback'); ?>
  </div>
</section>
</main>

<footer class="lp-footer">
  <div class="lp-wrap">
    <p><strong><?= lp_e(IPU_LP_BUSINESS_NAME) ?></strong> &middot; Phone <?= IPU_LP_PHONE_SHOW ?> &middot; Mon&ndash;Sat, 9 AM&ndash;7 PM</p>
    <p>Independent admission guidance by <?= lp_e(IPU_LP_BUSINESS_NAME) ?>. Not affiliated with GGSIPU. Official site: <a href="https://ipu.ac.in" target="_blank" rel="noopener">ipu.ac.in</a></p>
    <p><a href="<?= lp_e($lp_organic) ?>"><?= lp_e($lp['organic_label'] ?? 'Read the full guide') ?></a> &middot; <a href="/privacy-policy.php">Privacy Policy &amp; Terms</a></p>
  </div>
</footer>

<?php include __DIR__ . '/../components/sticky-cta.php'; ?>
<?php include __DIR__ . '/../components/cta-listener.php'; ?>
<script src="/assets/js/app.js?v=20261226" defer></script>
</body>
</html>
