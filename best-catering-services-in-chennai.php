<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'best-catering-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Catering',
  'service_name'=> 'Wedding catering services in Chennai',
  'service_type'=> 'Wedding and event catering',
  'price_key'   => 'catering',
  'form_event'  => 'Other',
  'area_label'  => 'wedding catering services',
  'title'       => 'Wedding Catering Services in Chennai | Marriage Caterers from ' . str_replace(' / ', '/', price_label('catering')),
  'description' => 'Wedding catering services in Chennai: banana-leaf veg meals from ' . price_label('catering') . ', Brahmin-style menus, biryani & non-veg buffets, live counters & ice cream.',
  'eyebrow'     => 'Wedding & event caterers · Chennai',
  'h1'          => 'Wedding catering services in Chennai, from <em>banana-leaf feasts</em> to live counters',
  'lead'        => 'Traditional South Indian veg meals on banana leaf, Brahmin-style menus, Chettinad biryani and non-veg buffets, North Indian and Chinese spreads, live dosa and chaat counters, and premium wedding feasts with uniformed service staff.',
  'checks'      => ['Banana-leaf veg meals', 'Biryani & non-veg buffets', 'Live counters & ice cream', 'Serving staff included'],
  'hero'        => ['cater-leaf', 'cater-biryani', 'cater-thali'],
  'answer'      => ['What are the typical costs of wedding food catering in Chennai?', '<p>Our catering packages are ' . price_tiers_text('catering') . ', for a minimum of 100 plates. The final price depends on the number of items, non-veg choices, live counters and guest count.</p>'],
  'packages_title' => 'Wedding catering menus and prices in Chennai (2027)',
  'gallery'     => ['cater-leaf', 'cater-biryani', 'cater-thali', 'wed-lawn-dining', 'wed-lawn-dining-2', 'wed-tent-dining', 'furn-dining', 'furn-red-banquet'],
  'gallery_title' => 'Chennai wedding caterers: food & dining setups',
  'ideas_title' => 'Marriage catering menus we serve',
  'ideas'       => ['Traditional Tamil wedding saapadu', 'Brahmin-style veg meals', 'Chettinad non-veg', 'Ambur & Dindigul biryani', 'Breakfast & tiffin menus', 'North Indian & Mughlai', 'Indo-Chinese counters', 'Live dosa & appam station', 'Chaat & pani puri counter', 'Ice-cream & dessert bar'],
  'process_title' => 'How we plan your wedding menu',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'Wedding catering in Chennai: FAQs',
  'areas_title' => 'Marriage caterers across Chennai',
  'contact_title' => 'Get a wedding menu and quote',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Marriage caterers in Chennai for weddings & functions', 'toc' => 'Our catering', 'html' => '
      <p>Guests remember the food as much as the décor. Our catering partners serve authentic South Indian wedding meals with 18–22 items on banana leaf, Chettinad and biryani non-veg spreads, and multi-cuisine buffets for receptions and corporate events.</p>
      <ul><li>Weddings, receptions and <a href="engagement-planners-in-chennai.php">engagements</a></li><li><a href="house-warming-decoration-in-chennai.php">Housewarming</a> breakfast and lunch</li><li><a href="birthday-event-planners-in-chennai.php">Birthday parties</a> with kid-friendly menus</li><li><a href="corporate-event-management-in-chennai.php">Corporate lunches</a> and conferences</li></ul>
      <p>Pair catering with <a href="event-furniture-services-in-chennai.php">dining tables, chairs and linen</a> for a complete dining setup.</p>'],
    ['id' => 'brahmin', 'h2' => 'Brahmin-style wedding meals in Chennai', 'toc' => 'Brahmin-style menus', 'html' => '
      <p>For Iyer and Iyengar weddings in Mylapore, T. Nagar, Adyar and across Chennai, our partners prepare traditional Brahmin-style menus: no onion and garlic where required, sambar, rasam, kootu, poriyal, appalam, payasam and sweets served on banana leaf, plus breakfast and tiffin for the vratham and muhurtham mornings.</p>'],
    ['id' => 'non-veg', 'h2' => 'Muslim marriage catering & biryani caterers', 'toc' => 'Biryani & non-veg', 'html' => '
      <p>For nikah, walima and reception dinners we serve Ambur and Dindigul-style biryani, Chettinad curries, starters and desserts on buffet counters with chafing dishes, in the ' . tier_name('catering', 1) . ' package from ' . tier_price('catering', 1) . '.</p>'],
    ['id' => 'cost', 'h2' => 'Catering price per plate in Chennai (2027)', 'toc' => 'Price per plate', 'html' => price_table('catering', 'Catering packages – starting price per plate') . '
      <p><strong>How much does it cost to feed 100 or 200 wedding guests?</strong> At our starting rates, traditional veg meals for 100 guests start around ₹' . inr(100 * price_from('catering')) . ' and for 200 guests around ₹' . inr(200 * price_from('catering')) . '. A veg and non-veg buffet starts around ₹' . inr(100 * tier('catering', 1)['from']) . ' for 100 guests and ₹' . inr(200 * tier('catering', 1)['from']) . ' for 200.</p>'],
    ['id' => 'live', 'h2' => 'Wedding ice cream catering & live counters', 'toc' => 'Live counters', 'html' => '
      <p>Add live dosa, appam, chaat and pani puri counters, or an ice-cream and dessert bar, to keep reception guests busy while they wait to greet the couple. Live stations come with the ' . tier_name('catering', 2) . ' and can be added to any buffet. Tasting sessions are available for wedding menus.</p>'],
  ],
  'faqs' => [
    ['What is the catering cost per plate in Chennai?', '<p>Traditional veg meals start at ' . price_label('catering') . ', veg and non-veg buffets at ' . tier_price('catering', 1) . ' and premium wedding feasts at ' . tier_price('catering', 2) . '.</p>'],
    ['How much does it cost to feed 100 wedding guests?', '<p>About ₹' . inr(100 * price_from('catering')) . ' for traditional veg meals or ₹' . inr(100 * tier('catering', 1)['from']) . ' for a veg and non-veg buffet, at our starting per-plate rates.</p>'],
    ['What is the minimum order for catering?', '<p>Our catering packages need a minimum of 100 plates. Smaller home functions can be quoted on request.</p>'],
    ['Is serving staff included in the per-plate price?', '<p>Yes. Serving staff are included. Uniformed service teams and buffet décor come with premium packages.</p>'],
    ['Do you serve non-vegetarian food?', '<p>Yes. Our veg and non-veg buffets include biryani, Chettinad curries and starters.</p>'],
    ['Can we taste the menu before the wedding?', '<p>Yes. Tasting sessions can be arranged for wedding bookings.</p>'],
  ],
];
render_service_page($P);
