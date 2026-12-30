<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'temple-and-social-event-planners-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Temple & Social Event',
  'service_name'=> 'Temple function decoration in Chennai',
  'service_type'=> 'Temple festival and social event decoration',
  'price_key'   => 'temple',
  'form_event'  => 'Temple / Social Event',
  'area_label'  => 'temple function decoration',
  'title'       => 'Temple Function Decoration in Chennai | Festival Décor from ' . price_label('temple'),
  'description' => 'Temple function decoration in Chennai: flower alankaram, temple festival décor, kumbabishekam arrangements, pandals, stage & sound for social events. From ' . price_label('temple') . '.',
  'eyebrow'     => 'Temple & community events · Chennai',
  'h1'          => 'Temple function decoration in Chennai for <em>festivals &amp; social events</em>',
  'lead'        => 'Flower alankaram and entrance thoranams for temple festivals, pandals and stages for kutcheris and pravachanams, plus shamianas, sound and lighting for community functions, exhibitions and large public gatherings. Packages start at ' . price_label('temple') . '.',
  'checks'      => ['Flower alankaram & thoranam', 'Pandal / shamiana & seating', 'Stage, sound & lighting', 'Overnight installation'],
  'hero'        => ['tem-rose-stage', 'tem-campus', 'tem-hall-lights'],
  'answer'      => ['How much does temple function decoration cost in Chennai?', '<p>Our temple and social event packages are ' . price_tiers_text('temple') . '. Festival-week flower prices, crowd size, the number of days and power backup needs affect the final cost.</p>'],
  'packages_title' => 'Temple festival decoration packages & price (2027)',
  'gallery'     => ['tem-rose-stage', 'tem-campus', 'tem-hall-lights', 'tem-expo', 'tem-entrance', 'flower-hall-entry', 'hw-banana-gate', 'sch-crowd', 'stage-tent-carpet', 'wed-temple-venue'],
  'gallery_title' => 'Temple festival decoration & social events: real photos',
  'ideas_title' => 'Temple & community events we manage',
  'ideas'       => ['Temple brahmotsavam & festivals', 'Kumbabishekam', 'Navaratri golu & Durga pooja', 'Vinayagar Chathurthi pandals', 'Carnatic kutcheri & pravachanam', 'Community & association functions', 'Political & public meetings', 'Exhibitions & trade fairs', 'Charity & NGO events', 'Church & mosque festivals'],
  'process_title' => 'How we plan festival and community events',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'Temple function decoration: FAQs',
  'areas_title' => 'Temple & community events across Chennai',
  'contact_title' => 'Plan your temple or community event with us',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Temple festival decoration you can rely on', 'toc' => 'Our approach', 'html' => '
      <p>Temple festivals and community events bring large crowds and strict timings. Our team works with temple committees, residents\' associations and organisers on flower alankaram, stages, seating and crowd flow, and respects every ritual and custom.</p>
      <ul><li>Deity alankaram garlands and flower pallakku décor</li><li>Entrance thoranam, banana trees, kolam and brass lamps</li><li>Stage for kutcheri, drama and pravachanam with <a href="light-and-sound-services-in-chennai.php">sound</a></li></ul>'],
    ['id' => 'kumbabishekam', 'h2' => 'Kumbabishekam arrangements in Chennai', 'toc' => 'Kumbabishekam', 'html' => '
      <p>For a kumbabishekam we plan the pandal and yagasalai arrangements, festival lighting and sound, queues, stalls and signage, and coordinate power backup, with a crew that stays for every day of the ceremonies.</p>'],
    ['id' => 'pandal', 'h2' => 'Pandal & shamiana for community and social functions', 'toc' => 'Pandal & shamiana', 'html' => '
      <p>We set up pandals and shamianas with seating, fans and lighting, a stage with backdrop, a public address system, a welcome arch and red carpet. For bigger gatherings we add <a href="event-furniture-services-in-chennai.php">furniture, German tents and flooring</a>.</p>'],
    ['id' => 'cost', 'h2' => 'Temple & social event cost in Chennai (2027)', 'toc' => 'Event cost', 'html' => price_table('temple', 'Temple & social event packages – starting prices') . '
      <p>Flower prices in Chennai rise sharply during festival weeks, so confirm your order early to lock in the rate.</p>'],
  ],
  'faqs' => [
    ['Do you decorate temples for festivals and kumbabishekam?', '<p>Yes. We provide flower alankaram, entrance thoranams, pandals, stages and lighting for temple festivals and kumbabishekam ceremonies.</p>'],
    ['What is the cost of temple festival decoration in Chennai?', '<p>' . tier_name('temple', 0) . ' starts at ' . price_label('temple') . ', a ' . tier_name('temple', 1) . ' at ' . tier_price('temple', 1) . ' and kumbabishekam or large gatherings from ' . tier_price('temple', -1) . '.</p>'],
    ['Can you set up a shamiana and seating for a community function?', '<p>Yes. Our ' . tier_name('temple', 1) . ' package includes a shamiana or pandal, seating, a stage with backdrop, PA sound and a welcome arch.</p>'],
    ['Do you handle exhibitions and trade fairs?', '<p>Yes. We build stalls, German tents, flooring, signage and power backup.</p>'],
    ['Can you work overnight before a festival day?', '<p>Yes. Most temple installations are done overnight so everything is ready by early morning.</p>'],
  ],
];
render_service_page($P);
