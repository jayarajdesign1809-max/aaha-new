<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'stage-decoration-services-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Stage Decoration',
  'service_name'=> 'Wedding stage decorators in Chennai',
  'service_type'=> 'Stage decoration',
  'price_key'   => 'stage',
  'form_event'  => 'Stage / Flower Decoration only',
  'area_label'  => 'stage decorators',
  'title'       => 'Wedding Stage Decorators in Chennai | Stage Decoration from ' . price_label('stage'),
  'description' => 'Wedding stage decorators & marriage decorators in Chennai: reception stage decoration, floral walls, monograms & lighting. Real photos. Stage decoration from ' . price_label('stage') . '.',
  'eyebrow'     => 'Stage decorators · Chennai',
  'h1'          => 'Wedding stage decorators in Chennai, <em>from ' . price_label('stage') . '</em>',
  'lead'        => 'The stage is where every photo is taken. We design reception, wedding, engagement and function stages with floral walls, monograms, frames, chandeliers and lighting, sized for your hall and your budget.',
  'checks'      => ['Floral walls, frames & arches', 'Monogram & name boards', 'Couple sofa & flower beds', 'Uplighting & chandeliers'],
  'hero'        => ['stage-floral-wall', 'stage-monogram-wood', 'stage-pink-throne'],
  'answer'      => ['What is the stage decoration price in Chennai?', '<p>Our stage packages are ' . price_tiers_text('stage') . '. Stage width (usually 24–40 ft in Chennai marriage halls), fresh versus artificial flowers and lighting decide the final price.</p>'],
  'packages_title' => 'Stage decoration price in Chennai (2027 packages)',
  'gallery'     => ['stage-floral-wall', 'stage-monogram-wood', 'stage-pink-throne', 'stage-gold-drape', 'stage-monogram-long', 'stage-green-gold', 'stage-tent-carpet', 'stage-pink-mandap', 'stage-orchid-hall', 'stage-pink-drape', 'stage-orange-floral', 'stage-reception-long', 'stage-engagement-floral', 'wed-white-reception', 'wed-peach-hexagon', 'wed-ring-arch', 'wed-green-monogram', 'wed-gold-sofa', 'wed-hall-stage', 'wed-drape-stage'],
  'gallery_title' => 'Reception stage decoration in Chennai: real photos',
  'ideas_title' => 'Marriage stage decoration designs trending in Chennai',
  'ideas'       => ['Full fresh-flower wall', 'Wooden monogram panel', 'Hexagon & geometric frames', 'Floral ring / moon gate', 'Crystal & chandelier stage', 'Pastel drape swags', 'Green grass wall & gold', 'Royal carved backdrop', 'Minimal boho pampas', 'Temple-style mandap'],
  'process_title' => 'How our stage decorators work',
  'reviews_title' => 'What clients say about our stage decors',
  'faq_title'   => 'Stage decoration in Chennai: FAQs',
  'areas_title' => 'Stage decorators near you in Chennai',
  'contact_title' => 'Get a stage design and quote',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Marriage decorators in Chennai for every function', 'toc' => 'Stages we design', 'html' => '
      <p>As <strong>stage decorators in Chennai</strong>, we create backdrops for receptions, muhurthams, engagements, baby showers, puberty functions, birthdays and corporate events. Every design starts with your hall\'s stage width and ceiling height, so the backdrop fills the frame in photos.</p>
      <ul><li><a href="wedding-planners-in-chennai.php">Wedding and reception stages</a></li><li><a href="engagement-planners-in-chennai.php">Engagement stages</a></li><li><a href="puberty-function-stage-decoration-in-chennai.php">Puberty function stages</a></li><li><a href="baby-shower-event-planners-in-chennai.php">Valaikappu and baby shower stages</a></li><li><a href="corporate-event-management-in-chennai.php">Corporate and conference stages</a></li></ul>'],
    ['id' => 'reception', 'h2' => 'Reception stage decoration & stage flower decoration', 'toc' => 'Reception stages', 'html' => '
      <p>A reception stage is seen by every guest and in every family photo, so it gets the most attention: a backdrop of frames, a monogram or a full flower wall, a couple sofa with side stands, a stage-front flower bed and warm uplighting. For <strong>stage flower decoration</strong> we use roses, carnations, orchids and jasmine in front, where the camera sees them, and premium artificial florals higher up.</p>
      <p>Add <a href="light-and-sound-services-in-chennai.php">stage lighting</a> or a <a href="flower-decoration-services-in-chennai.php">matching flower entrance</a> for a complete look.</p>'],
    ['id' => 'cost', 'h2' => 'Wedding stage decoration cost in Chennai (2027)', 'toc' => 'Stage décor cost', 'html' => price_table('stage', 'Stage decoration packages – starting prices') . '
      <p><strong>Fresh vs artificial flowers:</strong> premium artificial florals keep costs down and look great in photos. Fresh roses, orchids and jasmine add fragrance and luxury at a higher price. Many couples mix both.</p>'],
    ['id' => 'budget', 'h2' => 'Low budget wedding stage decoration with price', 'toc' => 'Budget stages', 'html' => '
      <p>Our ' . tier_name('stage', 0) . ' starts at ' . price_label('stage') . ' and includes a fabric drape backdrop in your colours, a fresh and artificial flower mix, a sofa with side stands, stage carpet and skirting, and stage lights. To keep a wedding stage on budget:</p>
      <ul><li>Pick one focal element, such as a floral ring or monogram, instead of a full flower wall.</li><li>Reuse the same stage for the engagement or reception with a quick restyle.</li><li>Avoid peak muhurtham dates if your date is flexible; flower rates are lower.</li></ul>'],
    ['id' => 'seer', 'h2' => 'Seer varisai plates decoration in Chennai', 'toc' => 'Seer varisai plates', 'html' => '
      <p>We style seer varisai plates and the display table with flowers, brass and cloth draping for weddings, engagements and puberty functions, so the gifts look as good in photos as the stage. Ask for it as an add-on to any stage package.</p>'],
    ['id' => 'tips', 'h2' => 'How to choose the right stage design', 'toc' => 'Choosing a design', 'html' => '
      <ol><li><strong>Measure the stage:</strong> most Chennai marriage halls have 24–40 ft stages, so ask the hall manager.</li><li><strong>Match the outfits:</strong> pick backdrop colours that contrast with the bride\'s saree or lehenga.</li><li><strong>Think about the camera:</strong> avoid busy patterns directly behind the couple.</li><li><strong>Plan lighting:</strong> warm uplights make flowers glow, and cool white suits crystal stages.</li></ol>'],
  ],
  'faqs' => [
    ['What is the cost of reception stage decoration in Chennai?', '<p>Our stage packages start at ' . price_label('stage') . ' for a ' . tier_name('stage', 0) . ', ' . tier_price('stage', 1) . ' for a ' . tier_name('stage', 1) . ' and ' . tier_price('stage', -1) . ' for a ' . tier_name('stage', 2) . ' with a fresh-flower wall.</p>'],
    ['Do you offer low budget wedding stage decoration in Chennai?', '<p>Yes. The ' . tier_name('stage', 0) . ' at ' . price_label('stage') . ' is our budget option, and we can suggest ways to get a richer look for less.</p>'],
    ['Do you decorate stages in any marriage hall in Chennai?', '<p>Yes. We work in marriage halls, hotels, resorts and community halls across Chennai and follow each venue\'s setup timings.</p>'],
    ['How long does stage decoration take to set up?', '<p>Simple stages take 2–3 hours. Designer and premium stages take 4–8 hours, and we plan the timing around your muhurtham or reception.</p>'],
    ['Can you recreate a stage design from Instagram?', '<p>Yes. Share the picture and your hall details on WhatsApp and we will quote for it.</p>'],
    ['Is lighting included with stage decoration?', '<p>Stage lights are included in every package. Designer and premium stages include uplighting, and truss lighting is an add-on.</p>'],
  ],
];
render_service_page($P);
