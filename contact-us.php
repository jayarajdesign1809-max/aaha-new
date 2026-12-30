<?php
require __DIR__ . '/includes/bootstrap.php';

$b = $BUSINESS;
$P = [
  'path'        => 'contact-us.php',
  'nav'         => 'contact',
  'title'       => 'Contact Aaha Decor Events | Event Decorators in Chennai',
  'description' => 'Contact Aaha Decor Events, event decorators & planners in Chennai. Call or WhatsApp +91 78974 44744, or send your event details for a free quote.',
  'crumbs'      => [['Home', '/'], ['Contact us', null]],
  'page_type'   => 'ContactPage',
  'hero'        => ['wed-ring-arch'],
  'no_preload'  => true,
  'faqs'        => [
    ['How quickly will you reply to my enquiry?', '<p>We usually reply the same day by phone or WhatsApp. For urgent dates, call or WhatsApp us directly.</p>'],
    ['What details should I share for a quote?', '<p>Your event type, date, venue or area, approximate guest count, budget, and any reference photos of designs you like.</p>'],
    ['Do you visit the venue before the event?', '<p>For weddings and large events we can do a site visit or video call to check stage size, power and access.</p>'],
    ['Which areas do you serve?', '<p>All of Chennai, including OMR, ECR, Tambaram, Porur, Anna Nagar, Velachery and nearby towns. Events outside Chennai are quoted with travel.</p>'],
  ],
];
page_start($P);
?>

<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <p class="eyebrow">Contact us</p>
    <h1>Let's plan your celebration</h1>
    <p class="lead speakable">Call or WhatsApp Aaha Decor Events on <a href="tel:<?= e($b['phone']) ?>"><?= e($b['phone_display']) ?></a>, email <a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a>, or fill the form below. Share your date and venue, and we'll send ideas and a clear quote, usually the same day.</p>
  </div>
</section>

<section class="sec sec--tight" style="padding-top:8px">
  <div class="container">
    <ul class="contact-cards">
      <li><a href="tel:<?= e($b['phone']) ?>" data-track="call_contact"><span class="cc-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-phone"/></svg></span><span><small>Call us</small><strong><?= e($b['phone_display']) ?></strong></span></a></li>
      <li><a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" data-track="whatsapp_contact"><span class="cc-ico cc-ico--wa"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg></span><span><small>WhatsApp</small><strong>Chat with our team</strong></span></a></li>
      <li><a href="mailto:<?= e($b['email']) ?>"><span class="cc-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-mail"/></svg></span><span><small>Email</small><strong><?= e($b['email']) ?></strong></span></a></li>
      <li><div><span class="cc-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-pin"/></svg></span><span><small>Service area</small><strong>All of Chennai, OMR &amp; ECR</strong></span></div></li>
    </ul>
  </div>
</section>

<section class="sec sec--sand" id="contact">
  <div class="container">
    <div class="form-shell">
      <div class="form-side">
        <p class="eyebrow">Free consultation</p>
        <h2>Send your event details</h2>
        <p>The more you tell us, the more accurate your quote. Reference photos help too, and you can send them on WhatsApp after submitting.</p>
        <ul>
          <li><i>1</i><span><b>Share details</b>Event, date, venue &amp; budget</span></li>
          <li><i>2</i><span><b>Get ideas &amp; quote</b>Reference photos + written price</span></li>
          <li><i>3</i><span><b>We set up</b>On time, with cleanup included</span></li>
        </ul>
        <div class="contact-row">
          <a href="<?= e($b['social']['instagram']) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-ig"/></svg>Instagram</a>
          <a href="<?= e($b['social']['facebook']) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-fb"/></svg>Facebook</a>
        </div>
      </div>
      <div class="form-main"><?= enquiry_form(['id' => 'contactForm', 'page' => 'Contact page']) ?></div>
    </div>
  </div>
</section>

<?php /* Owner: when you add a public address in includes/config.php, embed your Google Business Profile map here. */ ?>

<section class="sec">
  <div class="container" style="max-width:920px">
    <?= section_head('FAQ', 'Before you contact us') ?>
    <?= faq_list($P['faqs']) ?>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Explore', 'Browse packages while you wait') ?>
    <?= link_cards($GLOBALS['NAV_EVENTS']) ?>
  </div>
</section>

<?php page_end($P);
