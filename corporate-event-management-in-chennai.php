<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'corporate-event-management-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'Corporate Event',
  'service_name'=> 'Corporate event management in Chennai',
  'service_type'=> 'Corporate event management',
  'price_key'   => 'corporate',
  'form_event'  => 'Corporate Event',
  'area_label'  => 'corporate event management',
  'title'       => 'Corporate Event Management in Chennai | Event Planner from ' . price_label('corporate'),
  'description' => 'Corporate event management in Chennai: conferences, product launches, awards nights, dealer meets & office décor with stage, LED & sound. GST invoice. From ' . price_label('corporate') . '.',
  'eyebrow'     => 'Corporate event planners · Chennai',
  'h1'          => 'Corporate event management in Chennai that <em>reflects your brand</em>',
  'lead'        => 'Conferences, product launches, awards nights, dealer meets, family days and office festive décor, planned and produced by one team with stage, LED, lighting, sound and an on-ground crew. We work across OMR, Guindy, Ambattur and every Chennai business hub.',
  'checks'      => ['Stage, LED wall & truss lighting', 'Branded backdrops & signage', 'Emcee, live band & DJ', 'GST invoice & PO billing'],
  'hero'        => ['corp-awards', 'corp-conference', 'corp-office-diwali'],
  'answer'      => ['How much does a corporate event organiser cost in Chennai?', '<p>Our corporate packages are ' . price_tiers_text('corporate') . '. Audience size, LED screen area, the lighting rig, entertainment and show length decide the final budget. Office festive décor for Diwali, Pongal or Christmas is quoted separately by floor area.</p>'],
  'packages_title' => 'Corporate event planner in Chennai: packages & price (2027)',
  'gallery'     => ['corp-awards', 'corp-conference', 'corp-office-diwali', 'corp-office-pongal', 'corp-cafeteria', 'light-truss', 'light-concert', 'light-pink-truss', 'tem-expo', 'furn-red-banquet', 'ent-band', 'sch-cultural'],
  'gallery_title' => 'Corporate event organisers in Chennai: our recent work',
  'ideas_title' => 'Corporate events our planners manage',
  'ideas'       => ['Annual day & awards night', 'Product & brand launches', 'Conferences & AGMs', 'Dealer & channel-partner meets', 'Employee family day', 'Office Diwali & Pongal décor', 'Christmas & New Year parties', 'Seminars & training programmes', 'Exhibitions & expo stalls', 'Team-building & outings'],
  'process_title' => 'How our corporate event planners work',
  'reviews_title' => 'What clients say about our corporate events',
  'faq_title'   => 'Corporate event management in Chennai: FAQs',
  'areas_title' => 'Corporate event organisers across Chennai',
  'contact_title' => 'Brief our corporate event management team',
  'sections'    => [
    ['id' => 'about', 'h2' => 'A corporate event management company in Chennai that delivers', 'toc' => 'Why companies choose us', 'html' => '
      <p>Corporate events motivate employees, launch products and build relationships with customers and partners. As a <strong>corporate event management company in Chennai</strong>, we plan around your objectives, audience and brand guidelines, then produce the event end to end.</p>
      <p>You get one project manager, a clear quote with line items, PO and GST billing, and a production crew that works overnight or on weekends so your office is not disrupted.</p>'],
    ['id' => 'what', 'h2' => 'What does a corporate event planner do?', 'toc' => 'What a planner does', 'html' => '
      <p>A corporate event planner turns a business goal into a working event. That means agreeing the brief and budget, choosing the venue, designing the stage and branding, booking sound, lighting, LED and entertainment, writing the show flow, managing vendors and running the event on the day, then dismantling and closing the paperwork.</p>'],
    ['id' => 'services', 'h2' => 'Corporate event planners in Chennai: our services', 'toc' => 'Services', 'html' => '
      <h3>Conferences, seminars and meetings</h3>
      <p>Stage and branded backdrops, LED screens, podium, wireless mics, delegate tables and registration desks for AGMs, leadership summits, investor meets and training programmes.</p>
      <h3>Product launches and brand events</h3>
      <p>Reveal concepts, media walls, press-conference setups and product demonstration zones.</p>
      <h3>Annual day, awards and gala dinners</h3>
      <p>Truss stages with LED walls, concert lighting, line-array sound, <a href="event-entertainment-services-in-chennai.php">emcees and live bands</a> and <a href="dj-services-in-chennai.php">DJs</a>, plus banquet seating décor.</p>
      <h3>Office festive décor</h3>
      <p>Diwali lanterns and rangoli, Pongal pots and sugarcane, Onam pookalam, Christmas trees and New Year themes for reception, cafeteria and work floors.</p>
      <h3>Exhibitions and family days</h3>
      <p>Stall fabrication, German tents, games zones and <a href="best-catering-services-in-chennai.php">catering</a> for employee family days.</p>'],
    ['id' => 'cost', 'h2' => 'Corporate event cost in Chennai (2027)', 'toc' => 'Corporate event cost', 'html' => price_table('corporate', 'Corporate event packages – starting prices') . '
      <p>We send a detailed proposal with options within 24–48 hours of the brief.</p>'],
    ['id' => 'choose', 'h2' => 'How to choose the best corporate event organisers in Chennai', 'toc' => 'Choosing an organiser', 'html' => '
      <ol><li><strong>Ask for work at your scale:</strong> a 100-seat seminar and a 2,000-guest annual day need very different crews.</li><li><strong>Check that technical production is in-house or tightly managed</strong>: stage, LED, lighting and sound cause most event-day problems.</li><li><strong>Insist on an itemised quote</strong> with GST, so finance can approve it quickly.</li><li><strong>Confirm a single point of contact</strong> from brief to dismantling.</li></ol>
      <p>We work with IT and ITES companies on OMR and in Guindy, manufacturing and auto units in Sriperumbudur and Oragadam, banks, hospitals, educational institutions, real-estate developers and retail brands.</p>'],
  ],
  'faqs' => [
    ['How much does it cost to organise a corporate event in Chennai?', '<p>Conference and seminar setups start at ' . price_label('corporate') . ', product launches and dealer meets at ' . tier_price('corporate', 1) . ', and full awards nights or annual days from ' . tier_price('corporate', -1) . '. We share an itemised proposal after the brief.</p>'],
    ['What is a corporate event planner?', '<p>A professional or company that plans and runs business events such as conferences, launches, awards nights and family days, handling the venue, stage, branding, technical production, vendors and the show on the day.</p>'],
    ['Do you provide GST invoices?', '<p>Yes. We bill with GST invoices and can work against your purchase order and vendor-registration process.</p>'],
    ['Can you decorate our office for Diwali, Pongal or Christmas?', '<p>Yes. We install festive décor overnight or on weekends so work is not disrupted, and remove it after the festival.</p>'],
    ['Do you handle stage, LED wall, lighting and sound?', '<p>Yes. Truss stages, LED walls, concert lighting and line-array sound are managed by our technical team. See <a href="light-and-sound-services-in-chennai.php">light and sound</a>.</p>'],
    ['Can you organise corporate events outside Chennai city?', '<p>Yes, including Sriperumbudur, Oragadam, Mahindra World City, Mahabalipuram resorts and other Tamil Nadu locations.</p>'],
    ['How early should we brief you?', '<p>Two to four weeks for most events, and four to eight weeks for large annual days and launches.</p>'],
  ],
];
render_service_page($P);
