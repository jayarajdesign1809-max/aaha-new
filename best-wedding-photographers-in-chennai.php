<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'best-wedding-photographers-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Photography & Video',
  'service_name'=> 'Wedding photographers in Chennai',
  'service_type'=> 'Wedding photography and videography',
  'price_key'   => 'photo',
  'form_event'  => 'Other',
  'area_label'  => 'wedding photographers',
  'title'       => 'Wedding Photographers in Chennai | Candid Wedding Photography from ' . price_label('photo'),
  'description' => 'Wedding photographers in Chennai: candid wedding photography, traditional video & cinematic films from ' . price_label('photo') . '. Brahmin, Christian & pre-wedding shoots.',
  'eyebrow'     => 'Photography & videography · Chennai',
  'h1'          => 'Wedding photographers in Chennai for <em>candid &amp; cinematic</em> memories',
  'lead'        => 'Candid and traditional photography, cinematic wedding films, highlight reels, drone shots and live streaming for weddings, engagements, birthdays, housewarmings and corporate events. Book it with your décor so the stage and lighting are planned for the camera.',
  'checks'      => ['Candid + traditional coverage', 'Cinematic films & teasers', 'Pre-wedding photoshoots', 'Albums & online gallery'],
  'hero'        => ['ph-camera', 'ph-video', 'ph-stage'],
  'answer'      => ['How much does marriage photography cost in Chennai?', '<p>Our photography packages are ' . price_tiers_text('photo') . '. Raw files, extra hours, additional photographers, drone coverage and album upgrades are quoted separately.</p>'],
  'packages_title' => 'Wedding photography packages in Chennai (2027 price)',
  'gallery'     => ['ph-camera', 'ph-video', 'ph-stage', 'wed-pavilion-1', 'wed-beach-ceremony', 'wed-night-aisle', 'mk-bridal', 'stage-floral-wall', 'eng-hexagon', 'bd-sharvan'],
  'gallery_title' => 'Candid wedding photography: our crews at work',
  'gallery_lead' => 'Photo crews at our events, plus the kind of décor our photographers capture best.',
  'ideas_title' => 'Wedding photography in Chennai: what we cover',
  'ideas'       => ['Candid wedding photography', 'Traditional photo & video', 'Cinematic wedding film', 'Pre-wedding & couple shoots', 'Maternity & baby shower shoots', '1st birthday photography', 'Housewarming coverage', 'Corporate event coverage', 'Drone shots (where permitted)', 'Live streaming & LED feed'],
  'process_title' => 'How we plan your wedding coverage',
  'reviews_title' => 'What couples say',
  'faq_title'   => 'Wedding photographers in Chennai: FAQs',
  'areas_title' => 'Wedding photographers across Chennai',
  'contact_title' => 'Check our photographers\' availability',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Chennai marriage photographers for candid & traditional coverage', 'toc' => 'Our services', 'html' => '
      <p>Every celebration has a story. Our photography partners capture it with candid moments, family portraits, décor details and cinematic films. Because we also do the <a href="stage-decoration-services-in-chennai.php">stage</a> and <a href="light-and-sound-services-in-chennai.php">lighting</a>, we plan backdrop colours and light levels that look great on camera.</p>
      <ul><li>Candid and traditional photography</li><li>Cinematic wedding films, teasers and reels</li><li>Drone coverage, where permitted</li><li>Live streaming and LED-wall live feed</li><li>Premium albums and online galleries</li></ul>'],
    ['id' => 'candid', 'h2' => 'Candid wedding photography in Chennai', 'toc' => 'Candid photography', 'html' => '
      <p>Candid photographers move quietly through the day and catch real moments: the bride\'s smile at the kasi yatra, tears at the kanyadaanam, friends dancing at the reception. A traditional photographer covers the rituals and family groups at the same time, so nothing is missed.</p>'],
    ['id' => 'styles', 'h2' => 'Brahmin, Christian & reception photography', 'toc' => 'Wedding styles', 'html' => '
      <p>Our teams know the order of a <strong>Brahmin wedding</strong>, from vratham and kasi yatra to oonjal and saptapadi, and where to stand for each. We also cover Christian church weddings, Telugu and Muslim weddings, and <strong>reception photography</strong> with stage portraits and guest greetings.</p>'],
    ['id' => 'prewedding', 'h2' => 'Pre wedding photoshoot in Chennai', 'toc' => 'Pre-wedding shoots', 'html' => '
      <p>Popular <strong>pre wedding shoot</strong> spots near Chennai include ECR beaches, Mahabalipuram, heritage bungalows and city cafés. A pre-wedding shoot is an option in the ' . tier_name('photo', 1) . ' package and included in the ' . tier_name('photo', 2) . ' package.</p>'],
    ['id' => 'cost', 'h2' => 'Wedding photography price in Chennai (2027)', 'toc' => 'Photography cost', 'html' => price_table('photo', 'Photography & video packages – starting prices')],
    ['id' => 'choose', 'h2' => 'How to choose the best wedding photographers in Chennai', 'toc' => 'Choosing a photographer', 'html' => '
      <ol><li><strong>Ask for one full wedding gallery</strong>, not only highlights, to judge consistency.</li><li><strong>Confirm who will shoot your wedding</strong>, not just the studio name.</li><li><strong>Check deliverables in writing:</strong> number of edited photos, film length, album size and delivery time.</li><li><strong>Ask about backup</strong> cameras, memory cards and a second shooter.</li></ol>'],
  ],
  'faqs' => [
    ['How much does wedding photography cost in Chennai?', '<p>Our packages start at ' . price_label('photo') . ' for photo plus traditional video, ' . tier_price('photo', 1) . ' for candid plus traditional wedding coverage, and ' . tier_price('photo', -1) . ' for candid and cinematic coverage with a pre-wedding shoot.</p>'],
    ['Is 300 photos enough for a wedding?', '<p>For a single function, 300 edited photos can be enough. A full South Indian wedding with muhurtham and reception usually needs more, which is why our packages include 500+ edited photos.</p>'],
    ['Who is the best wedding photographer in Chennai?', '<p>The best photographer is the one whose full galleries you like and whose deliverables fit your budget. Ask any studio, including us, for a complete wedding gallery and a written list of deliverables before you book.</p>'],
    ['When will we receive our photos and video?', '<p>Edited photos are usually delivered in an online gallery within 7–14 days. Wedding films take 4–6 weeks.</p>'],
    ['Do you offer drone coverage?', '<p>Yes, where the venue and local rules permit drone flying.</p>'],
    ['Can we book photography without decoration?', '<p>Yes, photography can be booked on its own, though bundling it with décor gives the best results.</p>'],
  ],
];
render_service_page($P);
