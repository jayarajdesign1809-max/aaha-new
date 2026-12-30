<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'baby-shower-event-planners-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Baby Shower',
  'service_name'=> 'Baby shower decoration in Chennai (seemantham & valaikappu)',
  'service_type'=> 'Baby shower decoration',
  'price_key'   => 'babyshower',
  'form_event'  => 'Baby Shower (Seemantham / Valaikappu)',
  'area_label'  => 'baby shower decoration',
  'title'       => 'Baby Shower Decoration in Chennai | Seemantham & Valaikappu from ' . price_label('babyshower'),
  'description' => 'Baby shower decoration in Chennai for seemantham & valaikappu: oonjal stages, floral backdrops & pastel themes at home or in a hall. From ' . price_label('babyshower') . '.',
  'eyebrow'     => 'Seemantham & valaikappu · Chennai',
  'h1'          => 'Baby shower decoration in Chennai for <em>seemantham &amp; valaikappu</em>',
  'lead'        => 'Traditional valaikappu stages with an oonjal and brass lamps, or a soft pastel baby shower with balloons and an "Oh baby" sign. We decorate homes, terraces and halls so the mom-to-be feels celebrated. Packages start at ' . price_label('babyshower') . '.',
  'checks'      => ['Oonjal (swing) & carved sofa', 'Bangle tray & seer table styling', 'Pastel, floral & royal themes', 'Home, terrace & hall setups'],
  'hero'        => ['bs-valaikappu', 'bs-pink-ring', 'bs-gold-carved'],
  'answer'      => ['How much do baby shower decorators charge in Chennai?', '<p>Our baby shower packages are ' . price_tiers_text('babyshower') . '. Fresh jasmine and marigold stages cost more than artificial floral or balloon setups, and hall functions need a larger stage than a home seemantham.</p>'],
  'packages_title' => 'Baby shower decorators in Chennai with price (2027)',
  'gallery'     => ['bs-valaikappu', 'bs-pink-ring', 'bs-gold-carved', 'bs-peach-drape', 'bs-white-drape', 'pub-sofa-arch', 'stage-pink-throne', 'wed-pastel-sofa', 'stage-orange-floral', 'hw-checker-wall'],
  'gallery_title' => 'Seemantham & valaikappu decoration: real photos',
  'ideas_title' => 'Baby shower stage decoration themes',
  'ideas'       => ['Traditional oonjal valaikappu', 'Marigold & jasmine stage', 'Pastel balloon "Oh baby"', 'Twinkle little star', 'Boy or girl? reveal décor', 'Peach & gold drapes', 'Floral ring backdrop', 'Godh bharai with red & gold'],
  'process_title' => 'How our baby shower organisers work',
  'reviews_title' => 'What families say about our baby shower décor',
  'faq_title'   => 'Baby shower decoration in Chennai: FAQs',
  'areas_title' => 'Baby shower decorators near you in Chennai',
  'contact_title' => 'Plan your seemantham or valaikappu with us',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Baby shower organisers in Chennai for meaningful celebrations', 'toc' => 'Why families choose us', 'html' => '
      <p>A seemantham or valaikappu blesses the mother and baby, so the décor needs both tradition and comfort. As <strong>baby shower organisers in Chennai</strong>, we create stages that look beautiful in photos and keep the mom-to-be comfortable, with cushioned seating, good airflow and easy access.</p>
      <p>We decorate Tamil valaikappu, Brahmin and Telugu seemantham, Kannada seemantha, North Indian godh bharai and modern western-style baby showers.</p>'],
    ['id' => 'valaikappu', 'h2' => 'Valaikappu decoration: the traditional stage', 'toc' => 'Valaikappu décor', 'html' => '
      <ul><li>Marigold and jasmine backdrop with brass lamps and kolam</li><li>Decorated oonjal (swing), carved sofa or throne chair for the mom-to-be</li><li>Bangle tray, seer varisai and gift table styling</li><li>Entrance thoranam with banana trees</li></ul>'],
    ['id' => 'seemantham', 'h2' => 'Seemantham decoration at home or in a hall', 'toc' => 'Seemantham décor', 'html' => '
      <p>For a seemantham at home we keep the setup compact: a floral or drape backdrop, a decorated seat, a low table for the rituals and a name board for photos. In a hall we add an entrance, a photo booth and a games corner with gender-neutral props.</p>
      <p>Add <a href="best-catering-services-in-chennai.php">catering</a>, <a href="best-wedding-photographers-in-chennai.php">maternity photography</a> and <a href="bridal-makeup-artist-in-chennai.php">makeup and saree draping</a> to the same booking.</p>'],
    ['id' => 'cost', 'h2' => 'Baby shower decoration price in Chennai (2027)', 'toc' => 'Baby shower décor cost', 'html' => price_table('babyshower', 'Baby shower decoration packages – starting prices') . '
      <p>Ask us for the most cost-effective version of the look you like.</p>'],
    ['id' => 'budget', 'h2' => 'What is a normal budget for a baby shower in Chennai?', 'toc' => 'Typical budget', 'html' => '
      <p>Most families plan three costs: <strong>décor</strong> (from ' . price_label('babyshower') . ' with us), <strong>food</strong> (traditional veg meals from ' . price_label('catering') . ', so 75 guests come to about ₹' . inr(75 * price_from('catering')) . ') and <strong>photography</strong> (from ' . price_label('photo') . '). A home function with close family needs less; a hall function with 200 guests needs more.</p>'],
  ],
  'faqs' => [
    ['What is the cost of valaikappu decoration in Chennai?', '<p>A ' . tier_name('babyshower', 1) . ' with oonjal, marigold and jasmine backdrop, brass lamps and entrance thoranam starts at ' . tier_price('babyshower', 1) . '. A simpler ' . tier_name('babyshower', 0) . ' starts at ' . price_label('babyshower') . '.</p>'],
    ['Can you decorate a baby shower at home?', '<p>Yes. The ' . tier_name('babyshower', 0) . ' package fits living rooms and terraces as well as halls.</p>'],
    ['Do you provide an oonjal (swing) for valaikappu?', '<p>Yes. We provide decorated oonjals, carved sofas and throne chairs.</p>'],
    ['Who is typically in charge of a baby shower?', '<p>It depends on family custom: in many families the expectant mother\'s parents or in-laws host the valaikappu or seemantham. We work with whoever is hosting and coordinate timings with the priest and the family.</p>'],
    ['Do you decorate western-style baby showers?', '<p>Yes. Pastel balloon décor, "Oh baby" signs, dessert tables and gender-reveal setups are all available.</p>'],
    ['How early should we book baby shower decoration?', '<p>One to two weeks ahead is usually fine. Book earlier if your date is a muhurtham day.</p>'],
  ],
];
render_service_page($P);
