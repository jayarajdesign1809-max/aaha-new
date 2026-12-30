<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'event-entertainment-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Event Entertainment',
  'service_name'=> 'Live band for wedding and event entertainment in Chennai',
  'service_type'=> 'Event entertainment',
  'price_key'   => 'entertainment',
  'form_event'  => 'Other',
  'area_label'  => 'event entertainment',
  'title'       => 'Live Band for Wedding in Chennai | Event Entertainment from ' . price_label('entertainment'),
  'description' => 'Live band for weddings in Chennai: wedding music bands, light music orchestra, emcees, dancers, nadaswaram & chenda melam. Packages from ' . price_label('entertainment') . '.',
  'eyebrow'     => 'Live entertainment · Chennai',
  'h1'          => 'Live band for wedding &amp; events in Chennai that <em>keeps guests talking</em>',
  'lead'        => 'Wedding music bands, light music orchestras, acoustic singers, bilingual emcees, Bollywood and folk dance troupes, nadaswaram, chenda melam, thappattam and magic shows, booked and coordinated together with your décor.',
  'checks'      => ['Live bands & light music orchestra', 'Tamil & English emcees', 'Nadaswaram & chenda melam', 'Dancers, magicians & kids\' acts'],
  'hero'        => ['ent-band', 'ent-dance', 'light-concert'],
  'answer'      => ['How much does a live band for a wedding cost in Chennai?', '<p>Our entertainment packages are ' . price_tiers_text('entertainment') . '. Band size, set length, sound needs and travel decide the final price.</p>'],
  'packages_title' => 'Event entertainment packages & price (2027)',
  'gallery'     => ['ent-band', 'ent-dance', 'light-concert', 'sch-cultural', 'dj-led-floor', 'corp-awards', 'light-blue', 'wed-night-seating'],
  'gallery_title' => 'Wedding music band & live entertainment at our events',
  'ideas_title' => 'Entertainment options for weddings & events',
  'ideas'       => ['Bilingual emcee / anchor', 'Acoustic singer & guitarist', 'Live band (Tamil, film & retro)', 'Violin, flute & saxophone', 'Nadaswaram & thavil', 'Chenda melam', 'Thappattam & folk dance', 'Bollywood dance troupe', 'Magic & puppet shows', 'Caricature & tattoo artists'],
  'process_title' => 'How we book and manage artists',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'Live band & event entertainment: FAQs',
  'areas_title' => 'Event entertainment across Chennai',
  'contact_title' => 'Book live entertainment for your event',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Wedding music band & light music orchestra', 'toc' => 'Live bands', 'html' => '
      <p>The right entertainment turns a function into a celebration. For weddings we book <strong>live bands</strong> and <strong>light music orchestras</strong> that play Tamil film hits, retro melodies, devotional songs and Bollywood sets, plus acoustic duos for a quieter reception. We handle the sound, stage and running order so everything starts on time.</p>
      <p>Add a <a href="dj-services-in-chennai.php">DJ</a> after the live set, or <a href="light-and-sound-services-in-chennai.php">concert lighting</a> for the stage.</p>'],
    ['id' => 'emcee', 'h2' => 'Emcee for events in Chennai', 'toc' => 'Emcees', 'html' => '
      <p>Our bilingual Tamil and English emcees host receptions, sangeets, birthdays, school annual days and corporate shows, with a script, games and audience engagement tuned to your crowd.</p>'],
    ['id' => 'traditional', 'h2' => 'Chenda melam, nadaswaram & folk artists', 'toc' => 'Traditional artists', 'html' => '
      <ul><li><strong>Weddings:</strong> nadaswaram and thavil for the muhurtham, chenda melam for a grand baraat or couple entry</li><li><strong>Temple and community events:</strong> thappattam, karagattam and folk dance troupes</li><li><strong>Kids\' parties:</strong> magicians, puppet shows, balloon artists and game hosts</li></ul>'],
    ['id' => 'cost', 'h2' => 'Live band for wedding: cost in Chennai (2027)', 'toc' => 'Entertainment cost', 'html' => price_table('entertainment', 'Entertainment packages – starting prices') . '
      <p>Artist availability is limited on peak muhurtham dates, so book entertainment as soon as your date is fixed.</p>'],
  ],
  'faqs' => [
    ['How much does an emcee cost in Chennai?', '<p>Our bilingual Tamil and English emcees start at ' . price_label('entertainment') . ' for up to 4 hours, including the script and games.</p>'],
    ['How much does a live band or light music orchestra cost?', '<p>Our ' . tier_name('entertainment', 2) . ' package, with a wedding music band or light music orchestra and full sound support, starts at ' . tier_price('entertainment', -1) . '.</p>'],
    ['Can you arrange nadaswaram and chenda melam for a wedding?', '<p>Yes. We arrange nadaswaram and thavil artists for muhurthams, and chenda melam for grand entries.</p>'],
    ['Do you provide entertainment for kids\' birthday parties?', '<p>Yes. Magic shows, puppet shows, balloon twisting, tattoo artists and game hosts.</p>'],
    ['Is sound included with live performers?', '<p>Basic sound support is included. Large venues may need our <a href="light-and-sound-services-in-chennai.php">sound package</a>.</p>'],
  ],
];
render_service_page($P);
