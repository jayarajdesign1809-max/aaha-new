<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'house-warming-decoration-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Housewarming',
  'service_name'=> 'House warming event planner in Chennai',
  'service_type'=> 'Housewarming and gruhapravesam decoration',
  'price_key'   => 'housewarming',
  'form_event'  => 'Housewarming (Gruhapravesam)',
  'area_label'  => 'house warming decoration',
  'title'       => 'House Warming Event Planner in Chennai | Gruhapravesam Décor from ' . price_label('housewarming'),
  'description' => 'House warming event planner & flower decorators in Chennai: marigold thoranam, banana trees, pooja backdrop & full-house florals for gruhapravesam. From ' . price_label('housewarming') . '.',
  'eyebrow'     => 'Gruhapravesam décor · Chennai',
  'h1'          => 'House warming event planner in Chennai for a <em>blessed</em> gruhapravesam',
  'lead'        => 'Marigold and mango-leaf thoranams, jasmine strings, banana trees, kolam and a pooja backdrop, all set up before your muhurtham. Gruhapravesam and griha pravesh décor for apartments, villas and independent houses starts at ' . price_label('housewarming') . '.',
  'checks'      => ['Early-morning muhurtham setup', 'Flowers sourced the same morning', 'Pooja & homam area décor', 'Apartments, villas & houses'],
  'hero'        => ['hw-marigold-door', 'hw-pooja-corner', 'hw-night-lights'],
  'answer'      => ['What is the price list for house warming flower decorators in Chennai?', '<p>Our housewarming packages are ' . price_tiers_text('housewarming') . '. The classic package covers the main door, entrance, staircase and pooja area. Bigger packages add balconies, the gate, the dining area and evening lights. Flower rates rise on auspicious days, so book early.</p>'],
  'packages_title' => 'House warming flower decorators in Chennai: price list (2027)',
  'gallery'     => ['hw-marigold-door', 'hw-pooja-corner', 'hw-night-lights', 'hw-staircase', 'hw-jasmine-door', 'hw-wood-door', 'hw-checker-wall', 'hw-pillars', 'hw-balcony', 'hw-exterior', 'hw-hallway', 'hw-banana-hall', 'hw-banana-gate'],
  'gallery_title' => 'Flower decoration for housewarming in Chennai: real photos',
  'ideas_title' => 'How to decorate a house for a housewarming ceremony',
  'ideas'       => ['Marigold & mango-leaf thoranam', 'Jasmine curtain doorway', 'Banana trees & coconut fronds', 'Marigold checkerboard photo wall', 'Brass urli with floating flowers', 'Rangoli & kolam at the doorstep', 'Pooja room flower backdrop', 'Balcony marigold drapes', 'Evening serial lights', 'Staircase flower garlands'],
  'process_title' => 'How our housewarming decorators work',
  'reviews_title' => 'What families say about our gruhapravesam décor',
  'faq_title'   => 'Housewarming decoration in Chennai: FAQs',
  'areas_title' => 'House warming decorators near you in Chennai',
  'contact_title' => 'Plan your gruhapravesam with us',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Best house warming flower decorators in Chennai', 'toc' => 'Why families choose us', 'html' => '
      <p>Gruhapravesam is one of the most auspicious days for a family, and the décor should feel traditional, fresh and welcoming. Our <strong>house warming flower decorators in Chennai</strong> use flowers bought the same morning: marigold, jasmine, rose, chrysanthemum and mango leaves.</p>
      <p>Most gruhapravesam muhurthams are early in the morning, so our team arrives before dawn and finishes before the priest begins the homam.</p>'],
    ['id' => 'services', 'h2' => 'Gruhapravesam & griha pravesh decoration services', 'toc' => 'What we decorate', 'html' => '
      <ul><li><strong>Front door:</strong> marigold and mango-leaf thoranam, jasmine strings and rose garlands</li><li><strong>Entrance:</strong> banana trees, coconut fronds, kolam and brass lamps</li><li><strong>Pooja and homam area:</strong> flower backdrop, urli arrangements and seating for the priest</li><li><strong>Staircase and balconies:</strong> garlands, drapes and evening serial lights</li><li><strong>Photo corner:</strong> marigold wall or grass wall with a sofa for family photos</li></ul>
      <p>Add <a href="best-catering-services-in-chennai.php">traditional banana-leaf catering</a>, <a href="best-wedding-photographers-in-chennai.php">photography</a> and <a href="light-and-sound-services-in-chennai.php">sound for bhajans</a> if you are hosting guests.</p>'],
    ['id' => 'flowers', 'h2' => 'What flower is good for a housewarming?', 'toc' => 'Best flowers', 'html' => '
      <ul><li><strong>Marigold (saamanthi / sendhu malli):</strong> the classic choice for thoranams. It is bright, long-lasting and considered auspicious.</li><li><strong>Mango leaves:</strong> tied across the door frame to welcome prosperity.</li><li><strong>Jasmine (malli):</strong> for door strings and the pooja room, valued for its fragrance.</li><li><strong>Rose and chrysanthemum:</strong> for garlands, rangoli and the photo backdrop.</li><li><strong>Lotus:</strong> for the pooja area and urli arrangements.</li></ul>'],
    ['id' => 'cost', 'h2' => 'House warming flower decoration cost in Chennai (2027)', 'toc' => 'Housewarming décor cost', 'html' => price_table('housewarming', 'Housewarming decoration packages – starting prices') . '
      <p>Flower prices in Chennai rise sharply on auspicious days and during festival weeks, so book early to lock in your rate.</p>'],
    ['id' => 'simple', 'h2' => 'Apartment gruhapravesam decoration ideas', 'toc' => 'Apartment ideas', 'html' => '
      <p>In an apartment you often have only a door frame and a small foyer. An elegant setup includes:</p>
      <ol><li>A marigold and mango-leaf thoranam with jasmine strings on the frame</li><li>Two small banana plants or brass kuthuvilakku beside the door</li><li>A flower rangoli or kolam on the doorstep</li><li>A compact flower backdrop behind the pooja area</li></ol>
      <p>We check apartment rules on nails and adhesives and use removable fixings.</p>'],
  ],
  'faqs' => [
    ['What is the cost of gruhapravesam decoration in Chennai?', '<p>Our ' . tier_name('housewarming', 0) . ' package starts at ' . price_label('housewarming') . ' and covers the main door, entrance, staircase and pooja backdrop. The ' . tier_name('housewarming', 1) . ' package starts at ' . tier_price('housewarming', 1) . '.</p>'],
    ['Can you set up decoration before an early-morning muhurtham?', '<p>Yes. For early muhurthams our team arrives 2–3 hours before, often around 3–4 AM.</p>'],
    ['Do you use fresh or artificial flowers for housewarming?', '<p>Fresh flowers are standard for gruhapravesam. Artificial flowers can be used for photo corners and backdrops to reduce cost.</p>'],
    ['Do you decorate apartments as well as independent houses?', '<p>Yes. We decorate apartments, villas, duplexes and independent houses across Chennai.</p>'],
    ['Will you remove the decoration after the function?', '<p>Fresh-flower thoranams are usually left on the door, as per tradition. Backdrops and props are removed the same day or the next morning.</p>'],
    ['Can you arrange catering for the housewarming?', '<p>Yes. We can arrange traditional veg meals on banana leaf, breakfast and tiffin menus from ' . price_label('catering') . '. See our <a href="best-catering-services-in-chennai.php">catering packages</a>.</p>'],
  ],
];
render_service_page($P);
