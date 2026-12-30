<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'flower-decoration-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Flower Decoration',
  'service_name'=> 'Flower decorators in Chennai',
  'service_type'=> 'Flower decoration',
  'price_key'   => 'flower',
  'form_event'  => 'Stage / Flower Decoration only',
  'area_label'  => 'flower decorators',
  'title'       => 'Flower Decorators in Chennai | Wedding Flower Decoration from ' . price_label('flower'),
  'description' => 'Flower decorators in Chennai for wedding stages, mandaps, entrances, wedding garlands, car décor & housewarmings: jasmine, marigold, roses & orchids. From ' . price_label('flower') . '.',
  'eyebrow'     => 'Floral decorators · Chennai',
  'h1'          => 'Flower decorators in Chennai with <em>fresh jasmine, roses &amp; orchids</em>',
  'lead'        => 'Fresh-flower mandaps, stage walls, entrance arches, aisle stands, wedding garlands, car décor and pooja garlands. Our florists work with marigold, jasmine, roses, chrysanthemums, carnations and orchids for weddings and every family function.',
  'checks'      => ['Mandap & stage florals', 'Wedding garlands (maalai)', 'Entrance arches & thoranam', 'Wedding car decoration'],
  'hero'        => ['stage-floral-wall', 'flower-entrance-arch', 'flower-church-aisle'],
  'answer'      => ['How much do flower decorators in Chennai charge?', '<p>Our flower decoration packages are ' . price_tiers_text('flower') . '. Prices rise on muhurtham days, when flower market rates spike, so we confirm the flower rate when you book.</p>'],
  'packages_title' => 'Flower decorators in Chennai with price (2027)',
  'gallery'     => ['stage-floral-wall', 'flower-entrance-arch', 'flower-church-aisle', 'flower-hall-entry', 'stage-orange-floral', 'wed-rose-wall', 'wed-church-door', 'wed-church-tall', 'wed-night-aisle', 'wed-garden-entry', 'hw-marigold-door', 'hw-jasmine-door', 'wed-altar', 'wed-pavilion-1', 'tem-rose-stage', 'hw-checker-wall'],
  'gallery_title' => 'Wedding flower decoration in Chennai: real photos',
  'ideas_title' => 'Floral decoration styles our florists create',
  'ideas'       => ['Jasmine & rose mandap', 'Marigold thoranam', 'Fresh rose wall', 'Orchid aisle stands', 'Church pew florals', 'Wedding car bonnet décor', 'Ceiling flower installations', 'Bridal entry phoolon ki chadar', 'Table centrepieces', 'Flower rangoli'],
  'process_title' => 'How our florists work',
  'reviews_title' => 'What clients say about our flower décor',
  'faq_title'   => 'Flower decoration in Chennai: FAQs',
  'areas_title' => 'Chennai flower decorators near you',
  'contact_title' => 'Get a floral design and quote',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Floral decorators in Chennai for weddings & functions', 'toc' => 'What we decorate', 'html' => '
      <p>Flowers make South Indian celebrations what they are, from jasmine strings on the mandap to marigold thoranams at the door. As <strong>flower decorators in Chennai</strong>, we create:</p>
      <ul><li>Wedding stage and mandap florals</li><li>Entrance arches, welcome boards and aisle flowers</li><li>Church weddings with pew florals and altar arrangements</li><li>Wedding car decoration</li><li>Pooja, <a href="house-warming-decoration-in-chennai.php">housewarming</a> and <a href="temple-and-social-event-planners-in-chennai.php">temple festival</a> garlands</li><li>Table centrepieces and bouquets</li></ul>'],
    ['id' => 'garlands', 'h2' => 'Wedding garlands & engagement garlands in Chennai', 'toc' => 'Wedding garlands', 'html' => '
      <p>The garland exchange (maalai maatral) is one of the most photographed moments of a South Indian wedding. We make <strong>wedding garlands</strong> in rose, jasmine, orchid, carnation and mixed designs, matched to the couple\'s outfits, plus lighter <a href="engagement-planners-in-chennai.php">engagement garlands</a> and garlands for parents and the deity. Garlands are included in the ' . tier_name('flower', 1) . ' package and can be added to any décor booking.</p>'],
    ['id' => 'cost', 'h2' => 'Flower decoration price list in Chennai (2027)', 'toc' => 'Flower décor cost', 'html' => price_table('flower', 'Flower decoration packages – starting prices') . '
      <p><strong>Seasonal note:</strong> jasmine (malli) prices in Chennai can multiply on peak muhurtham days and during festival weeks.</p>'],
    ['id' => 'housewarming', 'h2' => 'Flower decoration for housewarming in Chennai', 'toc' => 'Housewarming flowers', 'html' => '
      <p>For a gruhapravesam we decorate the main door with a marigold and mango-leaf thoranam, add jasmine strings, banana trees and a pooja backdrop, and finish before an early-morning muhurtham. See our <a href="house-warming-decoration-in-chennai.php">housewarming packages</a>.</p>'],
    ['id' => 'flowers', 'h2' => 'Which flowers work best for each function?', 'toc' => 'Choosing flowers', 'html' => '
      <ul><li><strong>Muhurtham and housewarming:</strong> jasmine, marigold, rose, mango leaves and banana trees, which are traditional and auspicious</li><li><strong>Reception:</strong> roses, carnations, gerberas, orchids and hydrangea for a modern, luxe look</li><li><strong>Church weddings:</strong> white lilies, roses, baby\'s breath and tulle</li><li><strong>Budget-friendly:</strong> premium artificial florals in the background with fresh flowers in front</li></ul>'],
  ],
  'faqs' => [
    ['What is the cost of flower decoration for a wedding in Chennai?', '<p>Our ' . tier_name('flower', 1) . ' package, with mandap florals, wedding garlands, entrance strings and car décor, starts at ' . tier_price('flower', 1) . '. Stage and entrance florals start at ' . price_label('flower') . ' and full-venue florals at ' . tier_price('flower', -1) . '.</p>'],
    ['Do you make wedding garlands?', '<p>Yes. Rose, jasmine, orchid and carnation wedding garlands are made fresh for the day and matched to the couple\'s outfits.</p>'],
    ['Do you decorate wedding cars with flowers?', '<p>Yes. We decorate car bonnets, doors and rear windows with fresh roses, orchids and ribbons.</p>'],
    ['Do you use fresh or artificial flowers?', '<p>Both. Fresh flowers are standard for traditional functions, and premium artificial florals are used where you want to save budget or need the décor to last.</p>'],
    ['Can you deliver flower garlands for poojas?', '<p>Yes. We supply and set up garlands, thoranams and flower rangolis for poojas, homams and temple functions.</p>'],
    ['How fresh are the flowers on the day?', '<p>Flowers are bought fresh for each event and arranged a few hours before the function.</p>'],
  ],
];
render_service_page($P);
