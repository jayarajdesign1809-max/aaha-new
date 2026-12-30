<?php
require __DIR__ . '/includes/bootstrap.php';
$b = $BUSINESS;
$P = [
  'path'        => 'privacy-policy.php',
  'title'       => 'Privacy Policy | Aaha Decor Events',
  'description' => 'How Aaha Decor Events collects, uses and protects the personal information you share through our website, phone and WhatsApp.',
  'crumbs'      => [['Home', '/'], ['Privacy policy', null]],
  'robots'      => 'index, follow',
  'no_preload'  => true,
];
page_start($P);
?>
<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <h1>Privacy policy</h1>
    <p class="lead">Last updated: <?= date('j F Y', filemtime(__FILE__)) ?></p>
  </div>
</section>
<section class="sec sec--tight">
  <div class="container">
    <article class="prose legal">
      <!-- Owner: have this reviewed by your legal adviser. -->
      <p>This policy explains how <?= e($b['name']) ?> ("we", "us") handles the information you share with us when you use <?= e(SITE_URL) ?>, call us, or message us on WhatsApp.</p>
      <h2>Information we collect</h2>
      <ul>
        <li><strong>Enquiry details</strong> you submit: name, mobile number, email (optional), event type, date, venue/area, budget and message.</li>
        <li><strong>Technical data</strong> collected automatically: pages visited, device and browser type and approximate location, through Google Analytics.</li>
        <li><strong>Spam-protection data</strong> processed by Google reCAPTCHA when you submit a form.</li>
      </ul>
      <h2>How we use it</h2>
      <ul>
        <li>To respond to your enquiry, prepare quotes and plan your event.</li>
        <li>To contact you by phone, WhatsApp or email about your enquiry or booking.</li>
        <li>To improve our website and understand which services people are interested in.</li>
      </ul>
      <p>We do <strong>not</strong> sell or rent your personal information. We share it only with vendors directly involved in your event (for example a photographer or caterer you have booked through us), or when required by law.</p>
      <h2>Cookies &amp; third-party services</h2>
      <p>Our website uses Google Analytics and Google reCAPTCHA, which may set cookies and process data under Google's privacy policy. WhatsApp links open WhatsApp, which is governed by its own privacy policy.</p>
      <h2>Data retention &amp; security</h2>
      <p>We keep enquiry records only as long as needed for our services and business records, and we protect them with reasonable technical measures.</p>
      <h2>Your choices</h2>
      <p>You can ask us to access, correct or delete your personal information, or to stop contacting you, at any time.</p>
      <h2>Contact</h2>
      <p>Email <a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a> or call <a href="tel:<?= e($b['phone']) ?>"><?= e($b['phone_display']) ?></a>.</p>
    </article>
  </div>
</section>
<?php page_end($P);
