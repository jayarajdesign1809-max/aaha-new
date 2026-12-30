<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'puberty-function-stage-decoration-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Puberty Function',
  'service_name'=> 'Puberty function decoration in Chennai (manjal neerattu vizha)',
  'service_type'=> 'Puberty function decoration',
  'price_key'   => 'puberty',
  'form_event'  => 'Puberty Function',
  'area_label'  => 'puberty function decoration',
  'title'       => 'Puberty Function Decoration in Chennai | Manjal Neerattu Vizha from ' . price_label('puberty'),
  'description' => 'Puberty function decoration in Chennai for manjal neerattu vizha & half saree functions: floral stages, throne seating, seer varisai tables & entrance. From ' . price_label('puberty') . '.',
  'eyebrow'     => 'Manjal neerattu vizha · Chennai',
  'h1'          => 'Puberty function decoration in Chennai, <em>traditional &amp; elegant</em>',
  'lead'        => 'A graceful manjal neerattu vizha stage with fresh-flower arches, a carved throne, brass lamps and a seer varisai display, for a family function at home or a grand hall celebration. Packages start at ' . price_label('puberty') . '.',
  'checks'      => ['Fresh-flower arches & rings', 'Throne / carved sofa seating', 'Seer varisai table styling', 'Home, terrace & hall setups'],
  'hero'        => ['pub-green-throne', 'pub-sofa-arch', 'pub-rose-wall'],
  'answer'      => ['What decoration is suitable for a puberty function?', '<p>A puberty function (manjal neerattu vizha) traditionally uses a <strong>fresh-flower stage</strong> with marigold, jasmine and roses, a <strong>decorated chair or throne</strong> for the girl, brass lamps, kolam, banana trees at the entrance and a table for seer varisai. Our packages are ' . price_tiers_text('puberty') . '.</p>'],
  'packages_title' => 'Puberty function decoration price in Chennai (2027)',
  'gallery'     => ['pub-green-throne', 'pub-sofa-arch', 'pub-rose-wall', 'pub-ring-stage', 'pub-pink-stair', 'stage-pink-throne', 'stage-green-gold', 'bs-peach-drape', 'stage-orange-floral', 'flower-hall-entry', 'bs-gold-carved'],
  'gallery_title' => 'Manjal neerattu vizha decoration: real stage photos',
  'ideas_title' => 'Puberty ceremony stage decoration ideas',
  'ideas'       => ['Green grass wall & floral ring', 'Red rose wall backdrop', 'Traditional marigold stage', 'Pink drape canopy entrance', 'Carved wooden throne', 'Peacock & temple theme', 'Pastel modern floral', 'Seer varisai display table'],
  'process_title' => 'How we plan your function',
  'reviews_title' => 'What families say about our function décor',
  'faq_title'   => 'Puberty function decoration: FAQs',
  'areas_title' => 'Puberty function decorators near you in Chennai',
  'contact_title' => 'Plan your manjal neerattu vizha with us',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Manjal neerattu vizha decoration with tradition and care', 'toc' => 'Our approach', 'html' => '
      <p>The <strong>manjal neerattu vizha</strong> or ritu kala samskara is an important family celebration in Tamil Nadu. Our team decorates with care for the customs, such as the mangala snanam area, seer varisai trays and the aarti, while keeping the stage modern enough for beautiful photographs.</p>
      <p>We handle functions at home, on terraces, in community halls and in marriage halls across Chennai.</p>'],
    ['id' => 'half-saree', 'h2' => 'Half saree function decoration', 'toc' => 'Half saree function', 'html' => '
      <p>Many families now hold a <strong>half saree function</strong> (pavadai dhavani or langa voni) as a grand celebration in a hall. For these we design a larger stage with a fresh-flower arch, a carved sofa, a stage-front flower bed, an entrance arch with a welcome board and a photo booth, much like a reception stage.</p>'],
    ['id' => 'services', 'h2' => 'Our puberty function services in Chennai', 'toc' => 'What we provide', 'html' => '
      <ul><li>Stage with fresh-flower arch, ring or wall backdrop</li><li>Throne, carved sofa or decorated chair for the girl</li><li>Seer varisai display table with brass and flower styling</li><li>Entrance arch, banana trees, kolam and welcome board</li><li>Photo booth and stage lighting</li><li>Add-ons: <a href="best-catering-services-in-chennai.php">catering</a>, <a href="best-wedding-photographers-in-chennai.php">photography</a>, <a href="bridal-makeup-artist-in-chennai.php">makeup and saree draping</a> and <a href="event-entertainment-services-in-chennai.php">nadaswaram</a></li></ul>'],
    ['id' => 'cost', 'h2' => 'Puberty function decoration cost in Chennai (2027)', 'toc' => 'Décor cost', 'html' => price_table('puberty', 'Puberty function decoration packages – starting prices') . '
      <p>Stage width, fresh versus artificial flowers and extras such as an entrance arch and photo booth affect the price.</p>'],
  ],
  'faqs' => [
    ['What is the cost of puberty function decoration in Chennai?', '<p>Our puberty function décor starts at ' . price_label('puberty') . ' for the ' . tier_name('puberty', 0) . ', ' . tier_price('puberty', 1) . ' for a ' . tier_name('puberty', 1) . ' and ' . tier_price('puberty', -1) . ' for a ' . tier_name('puberty', 2) . '.</p>'],
    ['Can you decorate a puberty function at home?', '<p>Yes. We set up floral backdrops and decorated seating in living rooms, halls and terraces.</p>'],
    ['What is the difference between a manjal neerattu vizha and a half saree function?', '<p>The manjal neerattu vizha is the traditional ceremony with the ritual bath and blessings, usually held soon after puberty. A half saree function is often a larger celebration held later, in a hall, with a stage much like a reception. We decorate both.</p>'],
    ['Do you provide the throne or sofa for the stage?', '<p>Yes. Carved sofas, thrones and decorated chairs are included in our stage packages.</p>'],
    ['Do you arrange seer varisai table décor?', '<p>Yes. We style the seer varisai display with brass items, flowers and cloth draping.</p>'],
    ['Can you also arrange catering and photography?', '<p>Yes. Veg and non-veg catering, photography and makeup can be bundled with the décor.</p>'],
  ],
];
render_service_page($P);
