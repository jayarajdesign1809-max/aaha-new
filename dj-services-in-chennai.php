<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'dj-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'DJ',
  'service_name'=> 'DJ for wedding reception in Chennai',
  'service_type'=> 'DJ services',
  'price_key'   => 'dj',
  'form_event'  => 'Other',
  'area_label'  => 'wedding DJ',
  'title'       => 'DJ for Wedding Reception in Chennai | Wedding DJ from ' . price_label('dj'),
  'description' => 'Book a DJ for your wedding reception in Chennai: wedding, sangeet & party DJ with Tamil, Bollywood & English music, dance-floor lights & LED floor. From ' . price_label('dj') . '.',
  'eyebrow'     => 'Wedding & party DJ · Chennai',
  'h1'          => 'DJ for wedding reception in Chennai that <em>fills the dance floor</em>',
  'lead'        => 'Couple entries, sangeet performances, birthday dance-offs and corporate after-parties. Our DJs mix Tamil kuthu, Bollywood, Telugu and English hits, with sound, lights and an LED dance floor when you want the full club feel.',
  'checks'      => ['Tamil, Bollywood & English sets', 'Couple entry & first-dance cues', 'Dance-floor lights & smoke', 'LED dance floor option'],
  'hero'        => ['dj-led-floor', 'dj-console', 'light-beams'],
  'answer'      => ['How much does it cost to book a DJ for a wedding reception in Chennai?', '<p>Our DJ packages are ' . price_tiers_text('dj') . '. Guest count, set length, dance-floor lighting and extras such as cold pyro or an emcee decide the final price. Extra hours are quoted separately.</p>'],
  'packages_title' => 'DJ for wedding reception in Chennai with price (2027)',
  'gallery'     => ['dj-led-floor', 'dj-console', 'light-beams', 'light-blue', 'light-concert', 'light-pink-truss', 'light-truss', 'ent-dance', 'bd-neon-pink', 'corp-awards'],
  'gallery_title' => 'Wedding DJ in Chennai: real DJ nights',
  'ideas_title' => 'Where our wedding DJs play',
  'ideas'       => ['Wedding reception', 'Sangeet & mehendi', 'Couple entry', 'Birthday & teen parties', 'Corporate after-party', 'New Year & Christmas', 'College fests', 'Pool & rooftop parties'],
  'process_title' => 'How we plan your DJ night',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'Wedding DJ in Chennai: FAQs',
  'areas_title' => 'DJ services across Chennai',
  'contact_title' => 'Book a DJ for your wedding reception',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Wedding DJ in Chennai: what is included', 'toc' => 'What\'s included', 'html' => '
      <p>Looking for a <strong>wedding DJ in Chennai</strong>? We plan the music with you before the event: songs for the bride and groom\'s entry, the cake cutting and the first dance, plus requests for the family dance-off.</p>
      <ul><li>Professional DJ with a club-grade console</li><li>Speakers sized for your guest count</li><li>Wireless mic for speeches and the emcee</li><li>Dance-floor lights, smoke and haze</li><li>Optional LED dance floor, cold pyro and <a href="event-entertainment-services-in-chennai.php">emcee</a></li></ul>
      <p>For larger venues, see our <a href="light-and-sound-services-in-chennai.php">light and sound production</a>.</p>'],
    ['id' => 'marriage', 'h2' => 'DJ for marriage, sangeet & mehendi in Chennai', 'toc' => 'Marriage & sangeet DJ', 'html' => '
      <p>For a sangeet we share a rehearsal playlist with the family a week ahead, then cue each performance on the night. At the reception, the DJ keeps background music soft while guests greet the couple and lifts the tempo once the dance floor opens. The ' . tier_name('dj', 1) . ' package covers sound for 300+ guests with dance-floor lights.</p>'],
    ['id' => 'cost', 'h2' => 'DJ for wedding reception cost in Chennai (2027)', 'toc' => 'DJ price', 'html' => price_table('dj', 'DJ packages – starting prices') . '
      <p>Check your venue\'s sound curfew. Many Chennai hotels and residential areas require music to end by 10–11 PM.</p>'],
    ['id' => 'choose', 'h2' => 'How to choose the best DJ in Chennai for a wedding', 'toc' => 'Choosing a DJ', 'html' => '
      <ol><li><strong>Ask for a video</strong> of a real wedding set, not only a studio mix.</li><li><strong>Confirm the speakers and lights</strong> in writing, sized for your guest count.</li><li><strong>Share must-play and do-not-play lists</strong> and the couple-entry song in advance.</li><li><strong>Check setup time and power needs</strong> with your hall.</li></ol>'],
  ],
  'faqs' => [
    ['How much should a DJ charge for a wedding in Chennai?', '<p>Our ' . tier_name('dj', 0) . ' starts at ' . price_label('dj') . ', the ' . tier_name('dj', 1) . ' at ' . tier_price('dj', 1) . ' and a ' . tier_name('dj', 2) . ' from ' . tier_price('dj', -1) . '.</p>'],
    ['How much does a DJ full set cost in Chennai?', '<p>A full set with moving heads, beams, sparkular effects, line-array sound and a 12×12 ft LED dance floor is our ' . tier_name('dj', 2) . ' package, from ' . tier_price('dj', -1) . '.</p>'],
    ['How much would a DJ cost for 2 hours?', '<p>Most of the cost is setup, sound and transport, which stay the same for a short set, so a 2-hour DJ is usually quoted close to our ' . tier_name('dj', 0) . ' package. Ask us for a short-set quote.</p>'],
    ['Do your DJs play Tamil songs?', '<p>Yes. Tamil kuthu and melody, Bollywood, Telugu, Malayalam, Punjabi and English, mixed to suit your crowd.</p>'],
    ['Can we give our own playlist?', '<p>Yes. Share must-play and do-not-play lists before the event.</p>'],
    ['Is sound included with the DJ?', '<p>Yes. Every DJ package includes speakers and a console sized for the guest count.</p>'],
  ],
];
render_service_page($P);
