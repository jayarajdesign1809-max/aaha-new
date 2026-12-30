<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'wedding-planners-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Wedding & Reception',
  'service_name'=> 'Wedding planners in Chennai',
  'service_type'=> 'Wedding planning and wedding decoration',
  'price_key'   => 'wedding',
  'form_event'  => 'Wedding / Reception',
  'area_label'  => 'wedding planners',
  'title'       => 'Wedding Planners in Chennai | Marriage Decoration from ' . price_label('wedding'),
  'description' => 'Wedding planners & marriage organisers in Chennai for mandap, reception stage, flowers, catering & photography. 500+ events. Packages from ' . price_label('wedding') . '.',
  'eyebrow'     => 'Wedding & marriage planners · Chennai',
  'h1'          => 'Wedding planners in Chennai for <em>dream</em> mandaps &amp; receptions',
  'lead'        => 'Aaha Decor Events is a team of wedding organisers in Chennai who design and run the whole celebration: jasmine-and-marigold muhurtham mandaps, reception stages, church aisles and beach weddings on ECR. Wedding décor packages start at ' . price_label('wedding') . '.',
  'checks'      => ['Mandap & reception stage design', 'Fresh flowers & wedding garlands', 'Catering, photography & DJ in one plan', 'Halls, hotels, resorts, churches & beaches'],
  'hero'        => ['wed-pavilion-2', 'wed-monogram-ring', 'wed-sea-arch'],
  'answer'      => ['How much do wedding planners in Chennai charge?', '<p>Our wedding packages are ' . price_tiers_text('wedding') . '. A reception stage alone sits at the lower end. Mandap, reception, entrance, aisle and lighting together, or a beach or destination wedding, sit higher. Flowers, venue size, guest count and the muhurtham date decide the final price.</p>'],
  'packages_title' => 'Wedding planners in Chennai with price (2027 packages)',
  'gallery'     => ['wed-pavilion-1', 'wed-monogram-ring', 'wed-beach-frames', 'wed-white-reception', 'wed-night-aisle', 'wed-rose-wall', 'wed-sea-arch', 'wed-pastel-sofa', 'wed-grand-stage', 'wed-church-aisle', 'wed-peach-hexagon', 'wed-pavilion-3', 'wed-green-monogram', 'wed-ring-arch', 'wed-temple-venue', 'wed-white-pillars', 'wed-lawn-dining', 'wed-church-door', 'wed-drape-stage', 'wed-beach-ceremony', 'wed-monogram-pink', 'wed-garden-mandap', 'wed-night-seating', 'wed-tent-dining', 'wed-church-tall', 'wed-gold-sofa', 'wed-altar', 'wed-garden-entry', 'wed-hall-stage', 'wed-pavilion-4', 'wed-lawn-dining-2', 'wed-altar-2', 'stage-monogram-wood', 'stage-gold-drape'],
  'gallery_filters' => true,
  'gallery_title' => 'Marriage decoration in Chennai: real wedding & reception photos',
  'ideas_title' => 'Wedding stage decoration ideas trending in Chennai',
  'ideas'       => ['Traditional jasmine & marigold mandap', 'Kerala-style pavilion mandap', 'Pastel floral reception stage', 'Monogram ring backdrop', 'Crystal & chandelier stage', 'Beach mandap on ECR', 'Resort lawn wedding', 'Church aisle & altar florals', 'Nikah stage with drapes', 'Haldi & mehendi setups', 'Sangeet stage with truss lights', 'Royal gold & red theme'],
  'process_title' => 'How our wedding event planners work',
  'reviews_title' => 'What couples say about our marriage planners',
  'faq_title'   => 'Wedding planners in Chennai: questions couples ask',
  'areas_title' => 'Wedding organisers near you in Chennai',
  'contact_title' => 'Talk to our wedding event planners in Chennai',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Marriage planners in Chennai for every tradition', 'toc' => 'Why couples choose us', 'html' => '
      <p>A wedding involves hundreds of decisions. As <strong>marriage planners in Chennai</strong>, we make them simple: one team designs your décor, coordinates every vendor and manages the day, so your family can enjoy each ritual instead of running around.</p>
      <p>Book complete wedding planning or only <a href="stage-decoration-services-in-chennai.php">wedding stage decoration</a>. Either way we agree the theme, colours and budget with you, then share reference photos and a written, itemised quote before you pay anything.</p>
      <p>Our crews work in marriage halls, hotels, resorts and beach venues across Anna Nagar, T. Nagar, Velachery, Porur, Tambaram, OMR and ECR, so we already know the setup timings, power and access rules at most Chennai venues.</p>'],
    ['id' => 'services', 'h2' => 'Wedding event management in Chennai: what is included', 'toc' => 'What\'s included', 'html' => '
      <h3>Wedding decoration</h3>
      <ul><li>Muhurtham mandap and manavarai decoration</li><li>Reception stage with backdrop, monogram and couple sofa</li><li>Entrance arches, welcome boards, aisle flowers and <a href="flower-decoration-services-in-chennai.php">wedding garlands</a></li><li>Seer varisai plate decoration, dining hall and table centrepieces</li><li>Haldi, mehendi and sangeet setups</li></ul>
      <h3>Planning and coordination</h3>
      <ul><li>Budget planning and a wedding-day timeline</li><li>Venue shortlisting: halls, hotels, resorts and beach venues</li><li>Vendor management and on-the-day coordination</li></ul>
      <h3>Add-on services</h3>
      <p>Bundle <a href="best-catering-services-in-chennai.php">wedding catering</a>, <a href="best-wedding-photographers-in-chennai.php">candid photography and video</a>, <a href="bridal-makeup-artist-in-chennai.php">bridal makeup</a>, <a href="light-and-sound-services-in-chennai.php">light and sound</a>, a <a href="dj-services-in-chennai.php">wedding reception DJ</a> and <a href="event-entertainment-services-in-chennai.php">live music</a> into one plan with one point of contact.</p>'],
    ['id' => 'cost', 'h2' => 'Wedding planner cost in Chennai (2027 prices)', 'toc' => 'Wedding planner cost', 'html' => price_table('wedding', 'Aaha Decor Events wedding packages – starting prices') . '
      <p><strong>What changes the price?</strong></p>
      <ul><li><strong>Flowers:</strong> fresh jasmine, roses and orchids cost more than premium artificial florals, and imported flowers cost more still.</li><li><strong>Venue size:</strong> a 40 ft reception stage needs far more material than a 24 ft stage.</li><li><strong>Date:</strong> muhurtham dates and November to February are peak season.</li><li><strong>Lighting and extras:</strong> truss lighting, LED walls, photo booths and ceiling florals are added separately.</li></ul>
      <p>Compare every event on our <a href="event-decoration-price-list-in-chennai.php">decoration price list</a>.</p>'],
    ['id' => 'budget', 'h2' => 'Budget wedding planners in Chennai: getting more for less', 'toc' => 'Budget weddings', 'html' => '
      <p>A beautiful wedding does not need the biggest package. Our ' . tier_name('wedding', 0) . ' package starts at ' . price_label('wedding') . ', and these choices stretch any budget further:</p>
      <ul><li>Use fresh flowers in front of the stage and premium artificial florals behind.</li><li>Use one backdrop for both the muhurtham and the reception, restyled between functions.</li><li>Choose a weekday or a non-peak muhurtham date when flower prices are lower.</li><li>Book décor, lighting, photography and catering together for a better bundle price.</li></ul>'],
    ['id' => 'styles', 'h2' => 'Christian, Brahmin, beach & destination wedding planners', 'toc' => 'Wedding styles', 'html' => '
      <p>We decorate traditional Tamil weddings (Iyer, Iyengar, Chettiar, Mudaliar and more), Brahmin weddings, Telugu and Kannada weddings, <strong>Christian church weddings</strong>, Muslim nikah and walima functions, North Indian weddings and intimate temple weddings. We also set up <strong>beach and destination weddings</strong> at ECR and Mahabalipuram resorts.</p>
      <p>Each style has its own customs, from banana-tree entrances and kolam at a Tamil wedding to white tulle aisles at a church wedding. We plan the décor around your rituals and timings.</p>'],
    ['id' => 'choose', 'h2' => 'How to choose the best wedding planners in Chennai', 'toc' => 'Choosing a planner', 'html' => '
      <ol><li><strong>Look at real photos</strong> from weddings they have done, not stock images.</li><li><strong>Ask for a written, itemised quote</strong> that says what is and is not included.</li><li><strong>Check venue experience:</strong> have they worked at your hall or resort before?</li><li><strong>Confirm setup and dismantling timings</strong>, especially for early-morning muhurthams.</li><li><strong>Meet the person in charge on the day</strong>, not just the salesperson.</li></ol>
      <p>Book full wedding planning 4–6 months ahead, and décor-only services 4–8 weeks ahead for peak-season dates.</p>'],
  ],
  'faqs' => [
    ['How much do wedding planners charge in Chennai?', '<p>Our wedding packages start at ' . price_label('wedding') . ' for a reception stage and go to ' . tier_price('wedding', -1) . '+ for luxury, beach and destination weddings. Full planning and coordination is quoted once we know your guest count, venue and the services you need.</p>'],
    ['Do you offer budget wedding planning in Chennai?', '<p>Yes. The ' . tier_name('wedding', 0) . ' package starts at ' . price_label('wedding') . ' and covers the reception stage backdrop, couple sofa, stage-front flowers and basic lighting. Tell us your budget and we will suggest the best mix of fresh and artificial flowers.</p>'],
    ['What services do your wedding planners provide?', '<p>Wedding decoration (mandap, reception stage, entrance, dining), venue shortlisting, vendor coordination, catering, photography and videography, bridal makeup, lighting, sound, DJ, entertainment and wedding-day management.</p>'],
    ['Do you decorate both the muhurtham and the reception?', '<p>Yes. Many couples book our ' . tier_name('wedding', 1) . ' package, which covers the muhurtham stage or mandap, the reception stage, the entrance and the aisle.</p>'],
    ['Can you plan a beach or destination wedding near Chennai?', '<p>Yes. We set up beach mandaps and resort weddings along ECR and Mahabalipuram, and plan destination weddings elsewhere in Tamil Nadu.</p>'],
    ['Do you plan Christian, Brahmin, Telugu and Muslim weddings?', '<p>Yes. We decorate church aisles, altars and receptions for Christian weddings, traditional mandaps for Brahmin and Telugu weddings, and nikah and walima stages for Muslim weddings, as well as North Indian ceremonies.</p>'],
    ['How early should we book a wedding planner in Chennai?', '<p>Book 4–6 months ahead for full planning and 4–8 weeks ahead for décor only. Muhurtham dates from November to February fill up fastest.</p>'],
    ['Do you provide wedding catering and photography?', '<p>Yes. Photography and video packages start at ' . price_label('photo') . ' and catering starts at ' . price_label('catering') . '. See our <a href="best-catering-services-in-chennai.php">catering</a> and <a href="best-wedding-photographers-in-chennai.php">photography</a> pages.</p>'],
    ['Will you recreate a reception stage design from Instagram?', '<p>Yes. Send the reference on WhatsApp. We will recreate it or adapt it to your venue, with a clear price.</p>'],
    ['Which areas in Chennai do you cover for weddings?', '<p>All of Chennai, including Anna Nagar, Adyar, T. Nagar, Velachery, Porur, Ambattur, Tambaram, Guindy, OMR and ECR.</p>'],
  ],
];
render_service_page($P);
