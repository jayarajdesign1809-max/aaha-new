<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'anniversary-event-planners-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Anniversary',
  'service_name'=> 'Anniversary event planners in Chennai',
  'service_type'=> 'Anniversary and private party decoration',
  'price_key'   => 'anniversary',
  'form_event'  => 'Anniversary / Private Party',
  'area_label'  => 'anniversary decoration',
  'title'       => 'Anniversary Event Planners in Chennai | Surprise Décor from ' . price_label('anniversary'),
  'description' => 'Anniversary event planners & surprise planners in Chennai: surprise setups, dinner-party stages and silver & golden jubilee functions. Packages from ' . price_label('anniversary') . '.',
  'eyebrow'     => 'Anniversary planners · Chennai',
  'h1'          => 'Anniversary event planners in Chennai, from <em>surprises</em> to golden jubilees',
  'lead'        => 'Surprise your partner with a candle-lit setup, host a dinner party with a floral stage, or celebrate your parents\' 25th or 50th with a grand jubilee function. We decorate homes, hotel rooms, terraces, restaurants and halls across Chennai, from ' . price_label('anniversary') . '.',
  'checks'      => ['Surprise setups at home & hotels', 'Rose petals, candles & balloons', 'Silver & golden jubilee stages', 'Memory-lane photo walls'],
  'hero'        => ['ann-monogram', 'ann-rose-gold', 'ann-red-floral'],
  'answer'      => ['What are the price lists for surprise planners in Chennai?', '<p>Our anniversary packages are ' . price_tiers_text('anniversary') . '. A surprise setup at home or in a hotel sits at the lower end, while jubilee functions with a stage, photo wall, seating and sound sit higher. Catering and photography are quoted separately.</p>'],
  'packages_title' => 'Anniversary event planners in Chennai: price list (2027)',
  'gallery'     => ['ann-monogram', 'ann-rose-gold', 'ann-red-floral', 'ann-white-sofa', 'ann-hall', 'wed-rose-wall', 'stage-pink-throne', 'wed-monogram-pink', 'wed-night-seating', 'bd-neon-pink'],
  'gallery_title' => 'Anniversary decoration in Chennai: real photos',
  'ideas_title' => 'Ideas for celebrating an anniversary in Chennai',
  'ideas'       => ['Candle-lit surprise room', 'Rose-gold balloon wall', 'Heart-shaped rose petals', 'Photo-string memory lane', 'Rooftop candlelight dinner', '25th silver jubilee stage', '50th golden jubilee stage', 'Renewal-of-vows ceremony'],
  'process_title' => 'How our surprise planners work',
  'reviews_title' => 'What couples say about our celebrations',
  'faq_title'   => 'Anniversary event planners: FAQs',
  'areas_title' => 'Anniversary decorators near you in Chennai',
  'contact_title' => 'Plan your anniversary surprise with us',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Anniversary surprise planners in Chennai', 'toc' => 'What we plan', 'html' => '
      <p>Whether it is your first anniversary or your parents\' 50th, our <strong>anniversary event planners in Chennai</strong> design celebrations that feel personal: your photos, your colours and the music you both love.</p>
      <ul><li><strong>Surprise setups</strong> at home or in a hotel room, ready before you arrive</li><li><strong>Dinner parties</strong> on terraces, in restaurants or in private dining rooms</li><li><strong>Renewal of vows</strong> with an aisle, arch and officiant setup</li></ul>
      <p>For a surprise, share access timings for the home or hotel room. We coordinate quietly with a family member or the hotel front desk.</p>'],
    ['id' => 'jubilee', 'h2' => 'Silver & golden jubilee anniversary celebrations', 'toc' => 'Jubilee functions', 'html' => '
      <p>For a 25th or 50th anniversary we design a grand stage with a monogram ring, an entrance, a memory-lane photo wall of the couple\'s years together, guest seating and dining décor, with sound for speeches. Add a <a href="best-wedding-photographers-in-chennai.php">photographer</a>, <a href="event-entertainment-services-in-chennai.php">live acoustic music</a> or <a href="best-catering-services-in-chennai.php">catering</a> for the evening.</p>'],
    ['id' => 'cost', 'h2' => 'Anniversary event planners in Chennai: cost (2027)', 'toc' => 'Anniversary décor cost', 'html' => price_table('anniversary', 'Anniversary decoration packages – starting prices')],
    ['id' => 'private', 'h2' => 'Surprise party planners in Chennai for other occasions', 'toc' => 'Private parties', 'html' => '
      <p>We also decorate bachelorette parties, retirement functions, welcome-home parties, proposal setups, naming ceremonies and cradle ceremonies. For kids\' parties and birthday surprises, see our <a href="birthday-event-planners-in-chennai.php">birthday event planners</a>.</p>'],
  ],
  'faqs' => [
    ['What is the cost of a surprise anniversary setup in Chennai?', '<p>Our ' . tier_name('anniversary', 0) . ' starts at ' . price_label('anniversary') . ' with a floral or balloon backdrop, couple seating, rose petals, candles, LED lights, a cake table and a photo string.</p>'],
    ['Can you decorate a hotel room for an anniversary surprise?', '<p>Yes. We coordinate with the hotel for access and finish before you check in.</p>'],
    ['Do you plan 25th and 50th wedding anniversary functions?', '<p>Yes. Our ' . tier_name('anniversary', 2) . ' package starts at ' . tier_price('anniversary', -1) . ' and includes a stage, entrance, photo wall, seating décor and sound, with catering and photography on request.</p>'],
    ['Do you use real candles?', '<p>We use LED candles by default for safety, and real candles only where the venue allows them.</p>'],
    ['How much notice do you need?', '<p>Surprise setups can often be done with 2–3 days\' notice. Jubilee functions need one to two weeks.</p>'],
  ],
];
render_service_page($P);
