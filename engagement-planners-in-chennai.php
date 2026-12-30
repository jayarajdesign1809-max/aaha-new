<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'engagement-planners-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Engagement',
  'service_name'=> 'Engagement event planners in Chennai',
  'service_type'=> 'Engagement decoration',
  'price_key'   => 'engagement',
  'form_event'  => 'Engagement',
  'area_label'  => 'engagement decoration',
  'title'       => 'Engagement Event Planners in Chennai | Stage Décor from ' . price_label('engagement'),
  'description' => 'Engagement event planners in Chennai for nichayathartham & ring ceremony stages, engagement garlands, name boards & lighting. Real photos. From ' . price_label('engagement') . '.',
  'eyebrow'     => 'Engagement planners · Chennai',
  'h1'          => 'Engagement event planners in Chennai for a <em>picture-perfect</em> ring ceremony',
  'lead'        => 'From a family nichayathartham to a grand ring ceremony in a hotel ballroom, we design the stage, flowers, engagement garlands, couple seating and lighting so every photo looks beautiful. Engagement décor starts at ' . price_label('engagement') . '.',
  'checks'      => ['Ring ceremony stage & backdrop', 'Engagement garlands for the couple', 'Couple name board / monogram', 'Halls, hotels, rooftops & homes'],
  'hero'        => ['eng-hexagon', 'eng-pink-chaise', 'eng-lilac'],
  'answer'      => ['How much do engagement event planners in Chennai charge?', '<p>Our engagement packages are ' . price_tiers_text('engagement') . '. Stage width, fresh versus artificial flowers, lighting, and whether you need an entrance and photo booth decide the final cost.</p>'],
  'packages_title' => 'Engagement event planners in Chennai: price (2027 packages)',
  'gallery'     => ['eng-hexagon', 'eng-pink-chaise', 'eng-lilac', 'eng-green-arch', 'eng-name-board', 'wed-green-arch', 'stage-engagement-floral', 'stage-pink-drape', 'stage-pink-throne', 'stage-green-gold', 'wed-ring-arch', 'wed-monogram-pink', 'wed-rose-wall', 'wed-peach-hexagon', 'stage-orchid-hall', 'flower-entrance-arch'],
  'gallery_title' => 'Stage decoration for engagement in Chennai: real photos',
  'ideas_title' => 'Engagement stage decoration themes couples love',
  'ideas'       => ['Gold hexagon frame stage', 'Pastel floral arch', 'Green foliage & white sofa', 'Lilac drape with fairy lights', 'Couple name neon sign', 'Monogram ring backdrop', 'Traditional thamboolam stage', 'Rooftop boho engagement', 'Ring tray & ring platter styling', 'Hotel ballroom LED backdrop'],
  'process_title' => 'How our engagement planners work',
  'reviews_title' => 'What families say about our engagement décor',
  'faq_title'   => 'Engagement event planners in Chennai: FAQs',
  'areas_title' => 'Engagement decorators near you in Chennai',
  'contact_title' => 'Plan your engagement with our event planners',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Top engagement event planners in Chennai for every family', 'toc' => 'Why families choose us', 'html' => '
      <p>An engagement is the first big function of the wedding season, and the stage is where every photograph is taken. As <strong>engagement event planners in Chennai</strong>, we design traditional, modern and luxury engagement setups, from intimate family functions to grand ring ceremonies.</p>
      <p>Book complete engagement planning or only <a href="stage-decoration-services-in-chennai.php">stage decoration for the engagement</a>. Either way you get reference photos, a written quote and one coordinator from booking to setup.</p>'],
    ['id' => 'services', 'h2' => 'Engagement decoration & engagement garlands in Chennai', 'toc' => 'What we provide', 'html' => '
      <h3>Engagement decoration</h3>
      <ul><li>Ring ceremony stage with frames, arches or drapes</li><li>Floral backdrops with fresh and premium artificial flowers</li><li>Engagement garlands (maalai) in rose, jasmine or orchid</li><li>Couple name board, monogram or neon sign</li><li>Entrance arch, welcome board and aisle stands</li><li>Thamboolam, ring tray and seer varisai plate styling</li></ul>
      <h3>Planning and add-ons</h3>
      <p>Pair your décor with <a href="best-wedding-photographers-in-chennai.php">candid photography</a>, <a href="bridal-makeup-artist-in-chennai.php">engagement makeup</a>, <a href="best-catering-services-in-chennai.php">catering</a>, <a href="light-and-sound-services-in-chennai.php">light and sound</a> and a <a href="dj-services-in-chennai.php">DJ</a> for the party after the ceremony.</p>'],
    ['id' => 'cost', 'h2' => 'Engagement decoration cost in Chennai (2027)', 'toc' => 'Engagement décor cost', 'html' => price_table('engagement', 'Engagement decoration packages – starting prices') . '
      <p>Want the same look carried into the reception? See our <a href="wedding-planners-in-chennai.php">wedding packages</a>, or compare every event on the <a href="event-decoration-price-list-in-chennai.php">price list</a>.</p>'],
    ['id' => 'budget', 'h2' => 'Budget engagement event planners: simple stage ideas', 'toc' => 'Budget ideas', 'html' => '
      <ul><li>Choose one strong backdrop, such as a floral arch or hexagon frame, instead of several small props.</li><li>Use fresh flowers only where the camera sees them: the frame, the sofa sides and the stage front.</li><li>Reuse the engagement backdrop for the photo booth after the ceremony.</li><li>For a home engagement, plan about 10 ft of wall space behind the couple and a power point nearby for lights.</li></ul>'],
    ['id' => 'styles', 'h2' => 'Nichayathartham, ring ceremony & roka decoration', 'toc' => 'Ceremony styles', 'html' => '
      <p>We decorate Tamil nichayathartham and parisam functions, Brahmin and Telugu engagements, Christian ring ceremonies, Muslim mangni functions and North Indian roka and sagai celebrations. Venues include homes, apartment clubhouses, marriage halls, hotels, rooftops and resorts across Chennai.</p>'],
  ],
  'faqs' => [
    ['What is the cost of engagement decoration in Chennai?', '<p>Our engagement décor starts at ' . price_label('engagement') . ' for the ' . tier_name('engagement', 0) . ' package. The ' . tier_name('engagement', 1) . ' starts at ' . tier_price('engagement', 1) . ' and signature themes from ' . tier_price('engagement', -1) . '. The final price depends on flowers, stage size and add-ons.</p>'],
    ['Do you provide engagement garlands in Chennai?', '<p>Yes. Rose, jasmine, orchid and carnation engagement garlands for the couple are included in the ' . tier_name('engagement', 1) . ' package and can be added to any other package.</p>'],
    ['Do you decorate engagements at home?', '<p>Yes. The ' . tier_name('engagement', 0) . ' package fits living rooms, terraces and apartment clubhouses as well as halls.</p>'],
    ['Can you add the couple\'s names to the stage?', '<p>Yes. We make name boards, monograms and neon signs for engagement stages.</p>'],
    ['How early should we book engagement decoration?', '<p>Two to four weeks is usually enough. Book earlier for muhurtham dates and weekends in the peak season (November to February).</p>'],
    ['Do you provide engagement photography and makeup?', '<p>Yes. Photography and video start at ' . price_label('photo') . ' and party or engagement makeup at ' . price_label('makeup') . '. You can bundle them with your décor package.</p>'],
    ['Can you recreate an engagement design from Instagram or Pinterest?', '<p>Yes. Send us the picture on WhatsApp and we will quote for the same design or a version adapted to your venue.</p>'],
    ['Which areas do you cover for engagement decoration?', '<p>All of Chennai, including Anna Nagar, T. Nagar, Velachery, Tambaram, Porur, OMR and ECR.</p>'],
  ],
];
render_service_page($P);
