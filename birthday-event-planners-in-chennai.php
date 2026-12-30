<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'birthday-event-planners-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Birthday Party',
  'service_name'=> 'Birthday event planners in Chennai',
  'service_type'=> 'Birthday party decoration and planning',
  'price_key'   => 'birthday',
  'form_event'  => 'Birthday Party',
  'area_label'  => 'birthday party planners',
  'title'       => 'Birthday Event Planners in Chennai | Party Decoration from ' . price_label('birthday'),
  'description' => 'Birthday event planners & surprise planners in Chennai: theme stages, 1st birthday parties, balloon décor, LED name letters, emcee & games. From ' . price_label('birthday') . '.',
  'eyebrow'     => 'Birthday party planners · Chennai',
  'h1'          => 'Birthday event planners in Chennai for <em>unforgettable</em> parties',
  'lead'        => 'Jungle, princess and cartoon theme stages for a 1st birthday, surprise parties for someone you love, or a full banquet celebration with games and an emcee. Our team plans and decorates birthdays for kids, teens and adults across Chennai, from ' . price_label('birthday') . '.',
  'checks'      => ['1st birthday theme stages', 'Surprise birthday setups', 'LED name & number letters', 'Emcee, games & magic shows'],
  'hero'        => ['bd-sharvan', 'bd-pastel-name', 'bd-butterfly'],
  'answer'      => ['What is the price list for birthday event planners in Chennai?', '<p>Our birthday packages are ' . price_tiers_text('birthday') . '. Theme printing, balloon count, venue size and add-ons such as LED letters, a smoke entry, an emcee or a <a href="dj-services-in-chennai.php">DJ</a> change the final price. Catering and photography are quoted separately.</p>'],
  'packages_title' => 'Birthday party planners price list in Chennai (2027)',
  'gallery'     => ['bd-sharvan', 'bd-pastel-name', 'bd-butterfly', 'bd-jungle-name', 'bd-cocomelon', 'bd-under-sea', 'bd-pink-arch', 'bd-sequin', 'bd-arches-hall', 'bd-gold-drape', 'bd-pink-name', 'bd-butterfly-hall', 'bd-hall-theme', 'bd-neon-pink', 'bd-entry-lights', 'bd-balloon-arch', 'dj-led-floor', 'ent-dance'],
  'gallery_title' => 'Birthday event management in Chennai: real party photos',
  'ideas_title' => 'Birthday party themes our planners decorate',
  'ideas'       => ['Jungle safari', 'Princess & castle', 'Superhero', 'Unicorn & rainbow', 'Under the sea', 'Butterfly garden', 'Space & rockets', 'Cars & racing', 'Boho pastel', 'Cartoon character themes', 'Neon & sequin (teens & adults)', 'Milestone 50th / 60th'],
  'process_title' => 'How our birthday party organisers work',
  'reviews_title' => 'What parents say about our birthday parties',
  'faq_title'   => 'Birthday party planners in Chennai: FAQs',
  'areas_title' => 'Birthday party organisers near you in Chennai',
  'contact_title' => 'Plan a birthday with our event planners',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Birthday event management in Chennai, from concept to cleanup', 'toc' => 'Why parents choose us', 'html' => '
      <p>A birthday is a milestone worth celebrating properly. As <strong>birthday party organisers in Chennai</strong>, we plan birthdays for babies, kids, teens, adults and senior citizens, from family gatherings at home to grand banquet celebrations.</p>
      <p>Concept, décor, entertainment, catering and photography all come from one team, so you do not have to coordinate five vendors on the day.</p>'],
    ['id' => 'first-birthday', 'h2' => '1st birthday party organisers in Chennai', 'toc' => '1st birthday parties', 'html' => '
      <p>A baby\'s first birthday is usually the biggest party of childhood. As a <strong>1st birthday event planner</strong>, we take care of:</p>
      <ul><li>A theme stage with the baby\'s name and age</li><li>Balloon garlands, entrance arch and welcome board</li><li>Cake table, dessert table and return-gift corner</li><li>Photo booth and selfie wall for guests</li><li>Emcee, games, tattoo artist, magic show and puppet show add-ons</li><li><a href="best-wedding-photographers-in-chennai.php">Photography and video</a> and <a href="best-catering-services-in-chennai.php">catering</a></li></ul>'],
    ['id' => 'surprise', 'h2' => 'Birthday surprise planners in Chennai', 'toc' => 'Surprise parties', 'html' => '
      <p>Planning a surprise for your partner, parent or friend? Our <strong>surprise birthday party planners</strong> set up a balloon and floral backdrop, candles, a photo string with your pictures and a cake table at home, on a terrace, in a hotel room or at a restaurant, and finish before the guest of honour arrives.</p>
      <p>For a couple\'s celebration, see our <a href="anniversary-event-planners-in-chennai.php">anniversary surprise planners</a>.</p>'],
    ['id' => 'cost', 'h2' => 'Birthday party planners price in Chennai (2027)', 'toc' => 'Birthday party cost', 'html' => price_table('birthday', 'Birthday decoration packages – starting prices') . '
      <p>Compare every event on our <a href="event-decoration-price-list-in-chennai.php">decoration price list</a>.</p>'],
    ['id' => 'choose', 'h2' => 'Choosing an event management company in Chennai for birthday parties', 'toc' => 'How to choose', 'html' => '
      <ol><li><strong>Ask for photos of real parties</strong>, not printed catalogue images.</li><li><strong>Check what the price covers:</strong> setup, dismantling, theme printing, name board and lights.</li><li><strong>Confirm the setup time</strong> your hall or clubhouse allows, usually 2–4 hours before the party.</li><li><strong>Book entertainment early</strong> for weekend parties, especially magicians and emcees.</li></ol>'],
  ],
  'faqs' => [
    ['How much does a birthday planner cost in Chennai?', '<p>Our birthday packages start at ' . price_label('birthday') . ' for a ' . tier_name('birthday', 0) . ', ' . tier_price('birthday', 1) . ' for a ' . tier_name('birthday', 1) . ' and ' . tier_price('birthday', -1) . ' for a ' . tier_name('birthday', 2) . ' with entertainment and coordination.</p>'],
    ['Do you plan surprise birthday parties in Chennai?', '<p>Yes. We set up surprise décor at homes, terraces, hotel rooms and restaurants, timed so everything is ready before the guest of honour arrives.</p>'],
    ['How long does birthday decoration setup take?', '<p>About 2–4 hours for a theme stage, depending on the venue and the props involved.</p>'],
    ['Do you decorate 1st birthday parties in halls and hotels?', '<p>Yes. We regularly decorate party halls, hotel banquets and clubhouses across Chennai, including the entrance, stage, cake table and seating.</p>'],
    ['Can you customise the theme with my child\'s name and photos?', '<p>Yes. Printed backdrops, name boards, standees and LED letters can all carry your child\'s name, age and photos.</p>'],
    ['Do you provide entertainment for kids\' birthday parties?', '<p>Yes. We offer an emcee, games, magic shows, puppet shows, tattoo artists, balloon twisting and a DJ.</p>'],
    ['Do you plan birthday parties for adults?', '<p>Yes, including 18th, 30th, 50th, 60th and 75th milestone birthdays with neon signs, sequin walls, floral stages and dinner décor.</p>'],
    ['How do I book a birthday party planner?', '<p>Send your date, venue and theme on WhatsApp or through the form. We reply with designs and a quote, and a small advance confirms the booking.</p>'],
  ],
];
render_service_page($P);
