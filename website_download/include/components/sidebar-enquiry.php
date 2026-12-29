<?php require_once __DIR__ . '/../season.php';
// include/components/sidebar-enquiry.php
// Unified enquiry sidebar — visual sibling of the index.php hero form.
// Form contract MUST match form-handler.php / sendemail.php exactly:
//   POST /sendemail.php
//   fields: name, phone, email, course, page_url, website (honeypot)
// Locals (all optional):
//   $enquiry_heading       string  — card heading, default "Get Free Admission Guidance"
//   $enquiry_subheading    string  — card subheading
//   $enquiry_show_phone    bool    — render the navy phone block above the form (default true)
//   $enquiry_show_popular  bool    — render the popular-guides list below the form (default true)
//   $enquiry_short         bool    — name, phone and course only (default false: also asks for email)
//   $enquiry_course        string  — option value to preselect, e.g. 'MBA'
//   $enquiry_popular       array   — list of [label, url] tuples for the popular block

$enquiry_heading      = $enquiry_heading      ?? 'Get Free Admission Guidance';
$enquiry_subheading   = $enquiry_subheading   ?? 'No charges. Our expert team will call you.';
$enquiry_show_phone   = $enquiry_show_phone   ?? true;
$enquiry_show_popular = $enquiry_show_popular ?? true;
$enquiry_short        = $enquiry_short        ?? false;
$enquiry_course       = $enquiry_course       ?? '';
$enquiry_popular      = $enquiry_popular      ?? [
    [('B.Tech Admission ' . ADM_YEAR), '/IPU-B-Tech-admission-2026.php'],
    ['MBA Admission Guide',   '/mba-admission-ip-university.php'],
    [('Law Admission ' . ADM_YEAR),    '/IPU-Law-Admission.php'],
    ['BBA Admission Guide',   '/comprehensive-guide-to-bba-colleges-under-ip-university-top-10-institutions.php'],
    ['Management Quota',      '/IP-University-management-quota-admission-eligibility-criteria.php'],
];

// Error slot: form-handler.php may set $form_error (tolerate it being unset);
// otherwise a whitelisted ?form_error= code from sendemail.php's redirect-back.
require_once __DIR__ . '/../helpers/form-gates.php';
$enquiry_error = ipu_page_form_error($form_error ?? null);
?>
<aside class="ipu-enquiry">

  <?php if ($enquiry_show_phone): ?>
  <div class="ipu-enquiry__phone">
    <span class="ipu-enquiry__phone-badge">Experts online</span>
    <p class="ipu-enquiry__phone-label">Talk to our admission team</p>
    <a class="ipu-enquiry__phone-num" href="tel:+919899991342" data-cta-src="sidebar">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.25 1.01l-2.2 2.2z"/></svg>
      9899991342
    </a>
    <span class="ipu-enquiry__phone-hours">Mon–Sat · 9 AM – 7 PM</span>
  </div>
  <?php endif; ?>

  <div class="ipu-enquiry__form-wrap" id="enquiry-form">
    <h3 class="ipu-enquiry__heading"><?= htmlspecialchars($enquiry_heading) ?></h3>
    <p class="ipu-enquiry__subheading"><?= htmlspecialchars($enquiry_subheading) ?></p>

    <form class="ipu-enquiry__form enquiry-form" method="POST" action="/sendemail.php" novalidate>
      <div style="position:absolute;left:-9999px" aria-hidden="true">
        <input type="text" name="website" tabindex="-1" autocomplete="off">
      </div>
      <input type="hidden" name="page_url" value="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?>">
      <input type="hidden" name="form_loaded_at" value="">
      <?php require_once __DIR__ . '/../helpers/tracking.php'; ipu_tracking_inputs(); ?>

      <input class="ipu-input" type="text"  name="name"  placeholder="Full Name"           required autocomplete="name">
      <input class="ipu-input" type="tel"   name="phone" placeholder="Phone Number"        required inputmode="tel" autocomplete="tel" maxlength="20">
<?php if (!$enquiry_short): ?>
      <input class="ipu-input" type="email" name="email" placeholder="Email (optional)"    autocomplete="email">
<?php endif; ?>

      <select class="ipu-input" name="course" required>
        <option value="">Select Course</option>
        <option value="B.Tech"<?= $enquiry_course === 'B.Tech' ? ' selected' : '' ?>>B.Tech</option>
        <option value="MBA"<?= $enquiry_course === 'MBA' ? ' selected' : '' ?>>MBA</option>
        <option value="PGDM"<?= $enquiry_course === 'PGDM' ? ' selected' : '' ?>>PGDM</option>
        <option value="BBA"<?= $enquiry_course === 'BBA' ? ' selected' : '' ?>>BBA</option>
        <option value="BA LLB"<?= $enquiry_course === 'BA LLB' ? ' selected' : '' ?>>BA LLB (Law)</option>
        <option value="BBA LLB"<?= $enquiry_course === 'BBA LLB' ? ' selected' : '' ?>>BBA LLB (Law)</option>
        <option value="MCA"<?= $enquiry_course === 'MCA' ? ' selected' : '' ?>>MCA</option>
        <option value="BCA"<?= $enquiry_course === 'BCA' ? ' selected' : '' ?>>BCA</option>
        <option value="BJMC"<?= $enquiry_course === 'BJMC' ? ' selected' : '' ?>>BJMC</option>
        <option value="B.Com"<?= $enquiry_course === 'B.Com' ? ' selected' : '' ?>>B.Com</option>
        <option value="BA Economics"<?= $enquiry_course === 'BA Economics' ? ' selected' : '' ?>>BA Economics</option>
        <option value="BA English"<?= $enquiry_course === 'BA English' ? ' selected' : '' ?>>BA English</option>
        <option value="Management Quota"<?= $enquiry_course === 'Management Quota' ? ' selected' : '' ?>>Management Quota</option>
        <option value="Counselling"<?= $enquiry_course === 'Counselling' ? ' selected' : '' ?>>Admission Help</option>
        <option value="Other"<?= $enquiry_course === 'Other' ? ' selected' : '' ?>>Other</option>
      </select>

      <?php if ($enquiry_error !== ''): ?>
        <div class="ipu-enquiry__error" role="alert"><?= htmlspecialchars($enquiry_error) ?></div>
      <?php endif; ?>
      <button class="ipu-btn-primary ipu-enquiry__submit" type="submit">Request a Callback</button>
      <p class="ipu-enquiry__fine">100% Free. No spam, ever.</p>
    </form>
  </div>

  <?php if ($enquiry_show_popular && !empty($enquiry_popular)): ?>
  <div class="ipu-enquiry__popular">
    <h4>Popular Guides</h4>
    <ul>
      <?php foreach ($enquiry_popular as $p): ?>
        <li><a href="<?= htmlspecialchars($p[1]) ?>"><?= htmlspecialchars($p[0]) ?> <span aria-hidden="true">→</span></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php endif; ?>

</aside>
