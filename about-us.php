<?php
require __DIR__ . '/includes/bootstrap.php';

$P = [
  'path'        => 'about-us.php',
  'nav'         => 'about',
  'title'       => 'About Aaha Decor Events | Event Decorators & Planners in Chennai',
  'description' => 'Aaha Decor Events is a Chennai event decoration & management team for weddings, family functions, parties & corporate events: one team from idea to setup.',
  'crumbs'      => [['Home', '/'], ['About us', null]],
  'page_type'   => 'AboutPage',
  'hero'        => ['wed-pavilion-1'],
  'no_preload'  => true,
];
$b = $BUSINESS;
page_start($P);
?>

<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <p class="eyebrow">About us</p>
    <h1>We're Aaha Decor Events: Chennai's celebration makers</h1>
    <p class="lead speakable">Aaha Decor Events is an event decoration and management company in Chennai. We design and set up décor for weddings, receptions, engagements, birthdays, housewarmings, baby showers, puberty functions, corporate events and school annual days, from intimate home functions to grand beach weddings on ECR.</p>
  </div>
</section>

<section class="sec sec--tight">
  <div class="container"><?= trust_strip() ?></div>
</section>

<section class="sec">
  <div class="container split">
    <div class="split-media"><?= img('wed-pavilion-1', 'lg', ['sizes' => '(max-width: 900px) 100vw, 50vw']) ?></div>
    <div class="prose">
      <h2>Who we are</h2>
      <!-- Owner: add your founding year, founder names and team photo here. Real details build trust and help Google (E-E-A-T). -->
      <p>The name says it all. <strong>"Aaha!"</strong> is what we want every guest to say when they walk into your venue. We are a Chennai-based team of decorators, florists, lighting technicians and event coordinators.</p>
      <p>Décor is our core, and because families and companies want one point of contact, we also coordinate lighting, sound, DJ, photography, makeup, catering and furniture. Our crews work across Chennai, from apartment housewarmings to resort weddings on ECR and school annual days.</p>
      <p><strong>Our promise:</strong> <?= e($b['tagline']) ?>. Real photos, clear pricing and decorations that are ready on time.</p>
    </div>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('What makes us different', 'Why Chennai families &amp; brands choose us') ?>
    <ul class="features">
      <li class="feature"><div class="feature-ico" aria-hidden="true">₹</div><h3>Transparent pricing</h3><p>Starting prices for every package are published on our site, and every quote is itemised in writing.</p></li>
      <li class="feature"><div class="feature-ico" aria-hidden="true">✿</div><h3>Real photos only</h3><p>Every image on this website is from an event we decorated. No stock photos.</p></li>
      <li class="feature"><div class="feature-ico" aria-hidden="true">⏱</div><h3>On-time setup</h3><p>We plan around muhurtham timings and venue rules, and we're ready before your guests arrive.</p></li>
      <li class="feature"><div class="feature-ico" aria-hidden="true">☰</div><h3>One team, one call</h3><p>Décor, lighting, sound, DJ, photography, makeup, catering and furniture, all coordinated by one person.</p></li>
      <li class="feature"><div class="feature-ico" aria-hidden="true">♥</div><h3>Respect for tradition</h3><p>From valaikappu to nikah and church weddings, we know the customs behind every setup.</p></li>
      <li class="feature"><div class="feature-ico" aria-hidden="true">✓</div><h3>Setup &amp; cleanup included</h3><p>Our crew installs, supervises and dismantles, so your family doesn't have to lift a thing.</p></li>
    </ul>
  </div>
</section>

<section class="sec">
  <div class="container">
    <?= section_head('What we do', 'Events we decorate') ?>
    <?= link_cards($GLOBALS['NAV_EVENTS']) ?>
    <div class="mt-4"></div>
    <?= section_head('', 'Services we offer', '', 'center', 'h3') ?>
    <?= link_cards($GLOBALS['NAV_SERVICES']) ?>
  </div>
</section>

<section class="sec sec--dark">
  <div class="container">
    <?= section_head('How we work', 'From first call to final setup') ?>
    <?= process_steps() ?>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Client love', 'What our clients say') ?>
    <?= testimonials() ?>
  </div>
</section>

<section class="sec sec--tight">
  <div class="container">
    <?= section_head('Across Chennai', 'Areas we serve') ?>
    <?= areas_block() ?>
  </div>
</section>

<?= cta_band('Let\'s make your celebration say "aaha!"') ?>

<?php page_end($P);
