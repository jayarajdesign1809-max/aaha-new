<?php
require __DIR__ . '/includes/bootstrap.php';

// First name passed by mail.php after a non-JS form submission (?n=Priya). Sanitised and length-limited.
$name = isset($_GET['n']) ? trim(preg_replace('/[^\p{L}\p{M} .\'-]/u', '', (string)$_GET['n'])) : '';
$name = function_exists('mb_substr') ? mb_substr($name, 0, 30, 'UTF-8') : substr($name, 0, 30);

$P = [
  'path'        => 'thank-you.php',
  'title'       => 'Thank you – Aaha Decor Events',
  'description' => 'Thank you for contacting Aaha Decor Events. Our décor team will reach out shortly.',
  'robots'      => 'noindex, nofollow',
  'no_preload'  => true,
];
page_start($P);
?>
<section class="ty-wrap">
  <div class="container">
    <div class="ty-card">
      <div class="thanks-burst" aria-hidden="true"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M15 27l7 7 15-16"/></svg></div>
      <h1 class="thanks-title">Thank you<?= $name !== '' ? ', ' . e($name) : '' ?>!</h1>
      <p class="thanks-msg">Your enquiry has reached our décor team. We'll call or WhatsApp you shortly with ideas and a quote.</p>
      <ol class="thanks-steps">
        <li><strong>Shortly</strong> We'll call you to understand your event.</li>
        <li><strong>Next</strong> Reference designs and a clear quote on WhatsApp.</li>
        <li><strong>Then</strong> Lock your date and relax. We handle the décor.</li>
      </ol>
      <div class="thanks-actions">
        <a class="btn btn-wa btn-lg" href="<?= e(wa_link('Hi Aaha Decor Events, I just sent an enquiry on your website.')) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg> Chat now on WhatsApp</a>
        <a class="btn btn-ghost" href="gallery.php">Browse décor ideas while you wait</a>
        <a class="btn btn-ghost" href="./">Back to home</a>
      </div>
    </div>
  </div>
</section>
<script>if (typeof gtag === 'function') gtag('event', 'generate_lead', { method: 'form_fallback' });</script>
<?php page_end($P);
