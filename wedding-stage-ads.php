<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/ad-page.php';

render_ad_page([
  'path'        => 'wedding-stage-ads.php',
  'title'       => 'Stage Decoration in Chennai from ' . price_label('stage') . ' | Wedding & Reception',
  'description' => 'Wedding, reception & function stage decoration in Chennai with floral walls, monograms, frames & lighting. From ₹' . inr(price_from('stage')) . '. Get a free quote.',
  'label'       => 'Stage Decoration',
  'price_key'   => 'stage',
  'form_event'  => 'Stage / Flower Decoration only',
  'h1'          => 'Stage decoration in Chennai that <em>steals the show</em>',
  'lead'        => 'Reception, wedding, engagement and function stages with floral walls, monograms, frames, chandeliers and lighting, designed for your hall and budget.',
  'bullets'     => ['Stages from ₹' . inr(price_from('stage')), 'Design, materials & lighting included', 'Fresh or premium artificial flowers', 'Setup & dismantling included'],
  'hero'        => ['stage-floral-wall'],
  'gallery'     => ['stage-floral-wall', 'stage-monogram-wood', 'stage-pink-throne', 'stage-gold-drape', 'stage-green-gold', 'stage-orchid-hall', 'stage-pink-drape', 'stage-orange-floral', 'wed-white-reception', 'wed-peach-hexagon', 'eng-hexagon', 'pub-green-throne'],
  'faqs'        => [
    ['What is included in your stage decoration service?', '<p>Design, backdrop materials, flowers, sofa, stage carpet, lighting, setup and dismantling are included.</p>'],
    ['How much does stage decoration cost?', '<p>Our stage packages are ' . price_tiers_text('stage') . '.</p>'],
    ['Which functions do you decorate stages for?', '<p>Receptions, weddings, engagements, valaikappu, puberty functions, birthdays and corporate events.</p>'],
    ['Can you recreate a design from Instagram?', '<p>Yes. Send us the picture on WhatsApp for a quote.</p>'],
  ],
]);
