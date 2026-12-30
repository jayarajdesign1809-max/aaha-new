<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'light-and-sound-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Light & Sound',
  'service_name'=> 'Light and sound service in Chennai',
  'service_type'=> 'Event lighting and sound system rental',
  'price_key'   => 'lighting',
  'form_event'  => 'Other',
  'area_label'  => 'light and sound service',
  'title'       => 'Light and Sound Service in Chennai | Sound System Rental from ' . price_label('lighting'),
  'description' => 'Light and sound service in Chennai: sound system rental, speakers for rent, stage lighting rental, DJ lights, truss & LED walls for weddings & events. From ' . price_label('lighting') . '.',
  'eyebrow'     => 'Event lighting & sound · Chennai',
  'h1'          => 'Light and sound service in Chennai for <em>every stage</em>',
  'lead'        => 'From party lights and a sound system for a reception to a full truss stage with moving heads, line-array speakers and an LED wall for a sangeet or awards night. Our technicians set up, operate and pack up.',
  'checks'      => ['Sound system & wireless mics', 'Moving heads, beams & pars', 'Truss stages & LED walls', 'Technician on site'],
  'hero'        => ['light-truss', 'light-blue', 'light-beams'],
  'answer'      => ['How much does sound system rental cost in Chennai?', '<p>Our light and sound packages are ' . price_tiers_text('lighting') . '. Guest count, venue size, the number of speakers and moving lights, and LED-wall size decide the final price.</p>'],
  'packages_title' => 'Light & sound rental price in Chennai (2027)',
  'gallery'     => ['light-truss', 'light-blue', 'light-beams', 'light-concert', 'light-pink-truss', 'dj-led-floor', 'corp-awards', 'corp-conference', 'sch-cultural', 'wed-night-seating', 'hw-night-lights', 'tem-hall-lights'],
  'gallery_title' => 'Stage lighting rental: real setups by our team',
  'ideas_title' => 'DJ lights for rent & lighting effects',
  'ideas'       => ['Sharpy & beam moving heads', 'LED par uplighting', 'Fairy & curtain lights', 'Cold pyro / sparkular', 'Low-fog dry-ice entry', 'Haze & smoke machines', 'Follow spotlight', 'LED wall & projector', 'Gobo monogram projection', 'Serial lights for homes'],
  'process_title' => 'How our technical team works',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'Light and sound service: FAQs',
  'areas_title' => 'Light & sound rental across Chennai',
  'contact_title' => 'Get a light and sound quote',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Professional light and sound service in Chennai', 'toc' => 'What we provide', 'html' => '
      <p>Good lighting makes décor look twice as good in photos, and clear sound means every speech and song is heard. We plan the rig for your venue size, audience and programme, then a technician runs it for the whole event.</p>
      <p>Pair it with a <a href="dj-services-in-chennai.php">DJ</a> or <a href="event-entertainment-services-in-chennai.php">live band</a>, or add <a href="stage-decoration-services-in-chennai.php">stage decoration</a>.</p>'],
    ['id' => 'sound', 'h2' => 'Sound system rental & speakers for rent', 'toc' => 'Sound rental', 'html' => '
      <ul><li>Sound systems for receptions, poojas, meetings and parties</li><li>Line-array speakers for receptions, concerts and corporate shows</li><li>Wireless, collar and headset mics</li><li>Mixers, monitor speakers for live bands and a sound engineer</li></ul>'],
    ['id' => 'lighting', 'h2' => 'Stage lighting rental & DJ lights for rent', 'toc' => 'Lighting rental', 'html' => '
      <ul><li>Wedding and reception stage uplighting</li><li>Moving heads, beams and LED pars for dance floors</li><li>Truss structures, LED walls and projectors</li><li>Fairy, curtain and serial lights for homes and lawns</li><li>Special effects: cold pyro, low fog and haze</li></ul>'],
    ['id' => 'cost', 'h2' => 'Light and sound service cost in Chennai (2027)', 'toc' => 'Rental cost', 'html' => price_table('lighting', 'Light & sound packages – starting prices') . '
      <p>Prices include transport within Chennai, setup and an operator. Generator power and LED-wall size are quoted separately.</p>'],
  ],
  'faqs' => [
    ['What is the cost of sound system rental in Chennai?', '<p>Our ' . tier_name('lighting', 0) . ' package, with sound for 150–300 guests, two wireless mics and party lights, starts at ' . price_label('lighting') . '.</p>'],
    ['Do you provide stage lighting rental with moving heads?', '<p>Yes. The ' . tier_name('lighting', 1) . ' package with moving heads, line-array speakers and a sound engineer starts at ' . tier_price('lighting', 1) . '.</p>'],
    ['Do you provide truss and LED walls?', '<p>Yes. Truss stages with sharpy and beam lights, concert sound and an LED wall option start at ' . tier_price('lighting', -1) . '.</p>'],
    ['Is an operator included?', '<p>Yes. A technician sets up, operates and packs up the equipment.</p>'],
    ['Can you provide serial lights for a housewarming or wedding home?', '<p>Yes. We install serial and curtain lights for homes, gates and balconies.</p>'],
    ['Do you provide cold pyro and low fog for couple entries?', '<p>Yes, where the venue permits. They can be added to any lighting package.</p>'],
  ],
];
render_service_page($P);
