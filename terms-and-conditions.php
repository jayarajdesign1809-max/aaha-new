<?php
require __DIR__ . '/includes/bootstrap.php';
$b = $BUSINESS;
$P = [
  'path'        => 'terms-and-conditions.php',
  'title'       => 'Terms & Conditions | Aaha Decor Events',
  'description' => 'Booking, pricing, payment, cancellation and service terms for event decoration and management by Aaha Decor Events, Chennai.',
  'crumbs'      => [['Home', '/'], ['Terms & conditions', null]],
  'robots'      => 'index, follow',
  'no_preload'  => true,
];
page_start($P);
?>
<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <h1>Terms &amp; conditions</h1>
    <p class="lead">Last updated: <?= date('j F Y', filemtime(__FILE__)) ?></p>
  </div>
</section>
<section class="sec sec--tight">
  <div class="container">
    <article class="prose legal">
      <!-- Owner: confirm advance %, cancellation and damage terms with your actual policy and a legal adviser. -->
      <p>These terms apply to services booked with <?= e($b['name']) ?>. Your written quote or invoice will contain the specific terms for your event and takes priority over this page.</p>
      <h2>1. Prices on this website</h2>
      <p>All prices shown are indicative <strong>starting prices</strong> for Chennai city limits. <strong>Prices may vary based on your requirements</strong>, including venue size, flower type, theme, date, travel and add-ons. GST is extra where applicable. Your final price is the one in your written quote.</p>
      <h2>2. Booking &amp; payment</h2>
      <p>Your date is confirmed only after you accept the quote and pay the advance stated in it. The balance is payable as per the quote, usually before or on the event day.</p>
      <h2>3. Changes &amp; cancellations</h2>
      <p>Changes to design, quantities or timings may change the price. Cancellation and refund terms are given in your quote. Fresh flowers and custom-made items ordered for your event may not be refundable.</p>
      <h2>4. Venue access &amp; permissions</h2>
      <p>You are responsible for venue bookings, setup and dismantling time slots, power supply and any permissions the venue or authorities require (for example for drones, cold pyro or sound after hours).</p>
      <h2>5. Design &amp; natural variation</h2>
      <p>Reference photos show the style of a design. Flowers, fabrics and colours can vary slightly with season and availability, and we'll use the closest available alternative.</p>
      <h2>6. Props &amp; damage</h2>
      <p>Props, furniture and equipment remain our property. Loss or damage caused by guests or the venue may be charged at actual cost.</p>
      <h2>7. Photos</h2>
      <p>We may photograph our décor at your event for our portfolio and social media. Tell us if you prefer we don't feature your event.</p>
      <h2>8. Contact</h2>
      <p>Questions? Email <a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a> or call <a href="tel:<?= e($b['phone']) ?>"><?= e($b['phone_display']) ?></a>.</p>
    </article>
  </div>
</section>
<?php page_end($P);
