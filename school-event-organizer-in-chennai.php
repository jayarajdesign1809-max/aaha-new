<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'school-event-organizer-in-chennai.php',
  'nav'         => 'events',
  'label'       => 'School & Annual Day',
  'service_name'=> 'School event organisers in Chennai',
  'service_type'=> 'School annual day and college event management',
  'price_key'   => 'school',
  'form_event'  => 'School / Annual Day',
  'area_label'  => 'school event organisers',
  'title'       => 'School Event Organisers in Chennai | Annual Day from ' . price_label('school'),
  'description' => 'School event organisers in Chennai for annual day event management: performance stages, stage lights, sound, LED walls, sports & graduation days. From ' . price_label('school') . '.',
  'eyebrow'     => 'Annual day organisers · Chennai',
  'h1'          => 'School event organisers in Chennai for <em>unforgettable</em> annual days',
  'lead'        => 'Performance stages, sound, stage lighting and LED walls for annual days, plus sports days, graduation days, cultural fests and science expos for schools and colleges. Our crew works around school timings and safety rules.',
  'checks'      => ['Performance stage with steps & drapes', 'Stage lights for dance & drama', 'Sound with 6–8 wireless mics', 'Sports day & graduation setups'],
  'hero'        => ['sch-cultural', 'sch-stage', 'sch-sports'],
  'answer'      => ['How much does annual day event management cost in Chennai?', '<p>Our school and college packages are ' . price_tiers_text('school') . '. Stage size, audience count, the lighting rig and LED screen area are the biggest factors. Sports day and graduation setups are quoted separately.</p>'],
  'packages_title' => 'Annual day event management packages & price (2027)',
  'gallery'     => ['sch-cultural', 'sch-stage', 'sch-sports', 'sch-crowd', 'sch-entrance', 'sch-auditorium', 'tem-entrance', 'light-truss', 'light-concert', 'ent-dance', 'tem-campus', 'tem-hall-lights'],
  'gallery_title' => 'Annual day stage decoration: real school event photos',
  'ideas_title' => 'School & college events we organise',
  'ideas'       => ['Annual day & cultural fest', 'Sports day & march-past', 'Graduation & convocation', 'Science & art exhibitions', 'Children\'s Day & Teachers\' Day', 'Kindergarten concerts', 'College symposiums', 'Alumni meets'],
  'process_title' => 'How we run your annual day',
  'reviews_title' => 'What our clients say',
  'faq_title'   => 'School event organisers: FAQs',
  'areas_title' => 'School & college events across Chennai',
  'contact_title' => 'Plan your annual day with us',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Annual day event management for schools in Chennai', 'toc' => 'Why schools choose us', 'html' => '
      <p>An annual day is the highlight of the school year for students and parents. As <strong>school event organisers in Chennai</strong>, we build stages that are safe for children, bright enough for good photos and sized for your auditorium or ground.</p>
      <p>We coordinate with your cultural committee on the running order, mic plan and green-room needs, so teachers can focus on the students.</p>'],
    ['id' => 'services', 'h2' => 'Annual day stage decoration, light & sound', 'toc' => 'What we provide', 'html' => '
      <ul><li>Performance stage with steps, skirting, drapes and backdrop</li><li>Stage lighting: pars, spotlights, moving heads and follow-spot</li><li>Sound with wireless and collar mics, and a sound engineer</li><li>LED wall or projector for videos and live feed</li><li>Chief-guest stage, podium, lamp-lighting and bouquets</li><li>Entrance arch, red carpet, shamiana and audience seating</li><li><a href="best-wedding-photographers-in-chennai.php">Photo and video coverage</a> for the school</li></ul>'],
    ['id' => 'college', 'h2' => 'College event management in Chennai', 'toc' => 'College events', 'html' => '
      <p>For colleges we produce cultural fests, symposiums, convocations, alumni meets and sports meets, with concert-grade <a href="light-and-sound-services-in-chennai.php">sound and lighting</a>, band and celebrity coordination, entry management, branding, stalls and signage.</p>'],
    ['id' => 'cost', 'h2' => 'Annual day event cost in Chennai (2027)', 'toc' => 'Annual day cost', 'html' => price_table('school', 'School event packages – starting prices') . '
      <p>We can phase the budget across sports day and annual day.</p>'],
    ['id' => 'safety', 'h2' => 'Safety first for student events', 'toc' => 'Safety', 'html' => '
      <p>We use certified truss structures, taped and covered cabling, anti-slip stage carpet and guard rails on raised platforms. Power comes through MCB-protected distribution boards, and a technician stays on site throughout the programme.</p>'],
  ],
  'faqs' => [
    ['What is the cost of annual day event management in Chennai?', '<p>Our ' . tier_name('school', 0) . ' package starts at ' . price_label('school') . '. A ' . tier_name('school', 1) . ' with a truss stage, LED screen and video coverage starts at ' . tier_price('school', 1) . '.</p>'],
    ['Do you provide sound and lighting for school annual days?', '<p>Yes. Sound systems with wireless mics, stage lighting and an operator are part of every annual day package.</p>'],
    ['Can you set up the stage a day before the event?', '<p>Yes. We usually set up the evening before so students can rehearse on the real stage.</p>'],
    ['Do you organise sports day and graduation day events?', '<p>Yes. We handle march-past arches, chief-guest stages, PA systems, shamianas and convocation stages. These are quoted based on the ground and the programme.</p>'],
    ['Do you work with colleges as well?', '<p>Yes. We handle college cultural fests, symposiums, convocations and alumni meets.</p>'],
  ],
];
render_service_page($P);
