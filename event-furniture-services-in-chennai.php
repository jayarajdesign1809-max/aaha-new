<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'event-furniture-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Event Furniture & Tents',
  'service_name'=> 'Wedding chairs for rent in Chennai',
  'service_type'=> 'Event furniture and tent rental',
  'price_key'   => 'furniture',
  'form_event'  => 'Other',
  'area_label'  => 'chairs and tables rental',
  'title'       => 'Wedding Chairs for Rent in Chennai | Chairs & Tables from ' . price_label('furniture'),
  'description' => 'Wedding chairs for rent in Chennai with covers, chairs and tables for rent, VIP sofas, shamiana, German tents & flooring for weddings & events. Chairs from ' . price_label('furniture') . '.',
  'eyebrow'     => 'Furniture & tent rental · Chennai',
  'h1'          => 'Wedding chairs for rent in Chennai, plus <em>tables, tents &amp; shamiana</em>',
  'lead'        => 'Banquet chairs with covers and bows, round tables with linen, VIP sofas, buffet counters, shamianas, German hangar tents, flooring, fans and power backup, delivered, set up and collected after your event.',
  'checks'      => ['Chairs, covers & bows', 'Round tables & linen', 'Shamiana & German tents', 'Delivery, setup & pickup'],
  'hero'        => ['furn-red-banquet', 'furn-dining', 'furn-seating'],
  'answer'      => ['Where can I rent wedding chairs in Chennai?', '<p>You can rent them from us, delivered and arranged anywhere in Chennai. Our rates start at ' . price_tiers_text('furniture') . ', depending on quantity, tent type and event duration.</p>'],
  'packages_title' => 'Chairs and tables for rent in Chennai: price (2027)',
  'gallery'     => ['furn-red-banquet', 'furn-dining', 'furn-seating', 'wed-lawn-dining', 'wed-lawn-dining-2', 'wed-tent-dining', 'stage-tent-carpet', 'tem-campus', 'wed-pavilion-4', 'wed-night-seating'],
  'gallery_title' => 'Event furniture rental: seating, dining & tent setups',
  'ideas_title' => 'Event furniture we rent',
  'ideas'       => ['Banquet chairs & covers', 'Tiffany / chiavari chairs', 'VIP & couple sofas', 'Round & rectangular tables', 'Table linen & runners', 'Buffet & cake tables', 'Shamiana & pandal', 'German hangar tents', 'Carpet & platform flooring', 'Fans, coolers & gensets'],
  'process_title' => 'How rental orders work',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'Chairs and tables rental: FAQs',
  'areas_title' => 'Furniture & tent rental across Chennai',
  'contact_title' => 'Get a rental quote',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Chairs and tables for rent in Chennai', 'toc' => 'What we provide', 'html' => '
      <p>Whether you are hosting 50 guests at home or 2,000 at an open ground, we supply and arrange seating, dining, tents and flooring, matched to your <a href="stage-decoration-services-in-chennai.php">stage décor</a> colours.</p>
      <ul><li>Weddings and receptions on lawns and open plots</li><li>Home functions such as <a href="house-warming-decoration-in-chennai.php">housewarmings</a> and <a href="puberty-function-stage-decoration-in-chennai.php">puberty functions</a></li><li><a href="temple-and-social-event-planners-in-chennai.php">Temple festivals and community events</a></li><li><a href="corporate-event-management-in-chennai.php">Corporate family days and exhibitions</a></li></ul>'],
    ['id' => 'tents', 'h2' => 'Shamiana & German tent rental', 'toc' => 'Tents & shamiana', 'html' => '
      <p>For lawns and open plots we put up shamianas and German hangar tents with carpet or platform flooring, ceiling drapes, lighting, fans or coolers, and generator backup, priced per square foot.</p>'],
    ['id' => 'count', 'h2' => 'How many chairs and tables for 50, 100 or 200 guests?', 'toc' => 'How many to rent', 'html' => '
      <ul><li><strong>Chairs:</strong> one per guest plus about 10% spare, so 55 chairs for 50 guests and 110 for 100.</li><li><strong>Round tables:</strong> a 5 ft round table seats 8–10 guests, so plan 6 tables for 50 guests, 12 for 100 and 22–25 for 200.</li><li><strong>Extras:</strong> add buffet, cake and gift tables, and a couple sofa for the stage.</li></ul>'],
    ['id' => 'cost', 'h2' => 'Event furniture rental price in Chennai (2027)', 'toc' => 'Rental price', 'html' => price_table('furniture', 'Furniture & tent rental – starting prices') . '
      <p>Delivery within Chennai, setup and pickup are included for standard orders. Prices are per event day.</p>'],
  ],
  'faqs' => [
    ['How much does it cost to rent a wedding chair in Chennai?', '<p>Cushioned banquet chairs with covers start at ' . price_label('furniture') . ', for a minimum of 50 chairs, including delivery and arrangement.</p>'],
    ['How many chairs do I need for 50 guests?', '<p>About 55: one per guest plus around 10% spare for late arrivals and family on stage.</p>'],
    ['What is the minimum order for chair rental?', '<p>The minimum is 50 chairs for delivery. Smaller orders can be combined with décor bookings.</p>'],
    ['Do you provide German hangar tents?', '<p>Yes. We provide German hangar tents and shamianas with flooring, ceiling drapes, lighting and fans, from ' . tier_price('furniture', 2) . '.</p>'],
    ['Are setup and pickup included?', '<p>Yes. Delivery, arrangement and pickup within Chennai are included in standard rental orders.</p>'],
    ['Can you supply power backup?', '<p>Yes. Generators can be arranged with tent and lighting bookings.</p>'],
  ],
];
render_service_page($P);
