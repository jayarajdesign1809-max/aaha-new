<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/service-page.php';

$P = [
  'path'        => 'bridal-makeup-artist-in-chennai.php',
  'nav'         => 'services',
  'label'       => 'Bridal Makeup',
  'service_name'=> 'Bridal makeup artist in Chennai',
  'service_type'=> 'Bridal makeup',
  'price_key'   => 'makeup',
  'form_event'  => 'Wedding / Reception',
  'area_label'  => 'bridal makeup',
  'title'       => 'Bridal Makeup Artist in Chennai | Bridal Makeup from ' . tier_price('makeup', 1),
  'description' => 'Bridal makeup artist in Chennai: HD & airbrush bridal makeup from ' . tier_price('makeup', 1) . ', groom makeup, hairstyles with flowers & saree draping. Party makeup from ' . price_label('makeup') . '.',
  'eyebrow'     => 'Bridal makeup · Chennai',
  'h1'          => 'Bridal makeup artist in Chennai for a <em>flawless</em> muhurtham &amp; reception',
  'lead'        => 'HD and airbrush bridal makeup, South Indian bridal hairstyles with fresh jasmine, saree and lehenga draping, groom makeup and party makeup for the family, at your home or the venue, on the day of your wedding.',
  'checks'      => ['HD & airbrush bridal makeup', 'Traditional hair with flowers', 'Saree & lehenga draping', 'Groom, family & bridesmaid makeup'],
  'hero'        => ['mk-bridal', 'mk-eyes', 'mk-artist'],
  'answer'      => ['How much does a makeup artist cost in Chennai?', '<p>Our makeup packages are ' . price_tiers_text('makeup') . ' per person. Very early starts, travel outside Chennai city and hair extensions are charged extra.</p>'],
  'packages_title' => 'Bridal makeup Chennai cost: 2027 price list',
  'gallery'     => ['mk-bridal', 'mk-eyes', 'mk-artist', 'ph-camera', 'wed-pavilion-1', 'eng-hexagon', 'bs-valaikappu', 'pub-green-throne'],
  'gallery_title' => 'Bridal makeup in Chennai: brides & functions we have styled',
  'ideas_title' => 'Bridal looks our Chennai makeup artists create',
  'ideas'       => ['Traditional South Indian bride', 'Kerala bride', 'Muslim bride', 'Christian white-gown bride', 'Reception glam', 'Engagement soft glam', 'Valaikappu & seemantham look', 'Puberty function look', 'Groom grooming', 'Family & bridesmaids'],
  'process_title' => 'How we plan your bridal look',
  'reviews_title' => 'What brides say',
  'faq_title'   => 'Bridal makeup artist in Chennai: FAQs',
  'areas_title' => 'Makeup artists across Chennai',
  'contact_title' => 'Check your makeup artist\'s availability',
  'sections'    => [
    ['id' => 'about', 'h2' => 'Chennai makeup artists for every wedding look', 'toc' => 'Our services', 'html' => '
      <p>Your makeup has to last through a long muhurtham, the heat, tears of joy and hundreds of photos. Our <strong>bridal makeup artists in Chennai</strong> use long-wear HD and airbrush products suited to the climate and to South Indian skin tones.</p>
      <p>Book with your <a href="wedding-planners-in-chennai.php">wedding décor</a> and <a href="best-wedding-photographers-in-chennai.php">photography</a> for a smooth wedding day.</p>'],
    ['id' => 'bridal', 'h2' => 'Bridal makeup in Chennai: what is included', 'toc' => 'Bridal makeup', 'html' => '
      <ul><li>Bridal HD or airbrush makeup with lashes</li><li>Traditional bun, braid and jadai with fresh jasmine</li><li>Kanjeevaram saree draping and pre-pleating</li><li>Jewellery setting and touch-ups between ceremonies</li><li>A trial session on request</li></ul>'],
    ['id' => 'groom', 'h2' => 'Groom & bridegroom makeup in Chennai', 'toc' => 'Groom makeup', 'html' => '
      <p>Grooms are photographed as often as brides. Our groom makeup evens the skin tone, controls shine under stage lights and keeps the look natural, with hair styling and safa or turban tying on request. It can be added to the ' . tier_name('makeup', 2) . '.</p>'],
    ['id' => 'party', 'h2' => 'Party makeup artist for family & bridesmaids', 'toc' => 'Party makeup', 'html' => '
      <p>For mothers, sisters, bridesmaids and guests, our ' . tier_name('makeup', 0) . ' starts at ' . price_label('makeup') . ' per person with HD makeup, a simple hairstyle and saree draping. It is also our most affordable option for engagements, receptions and family functions.</p>'],
    ['id' => 'cost', 'h2' => 'Bridal makeup price list in Chennai (2027)', 'toc' => 'Makeup price', 'html' => price_table('makeup', 'Makeup packages – starting prices') . '
      <p>Airbrush makeup costs more than HD because it uses specialised products and equipment and lasts longer on long wedding days.</p>'],
  ],
  'faqs' => [
    ['What is the cost of bridal makeup in Chennai?', '<p>Bridal HD makeup starts at ' . tier_price('makeup', 1) . ' and the ' . tier_name('makeup', 2) . ' at ' . tier_price('makeup', 2) . '. Party makeup for family starts at ' . price_label('makeup') . '.</p>'],
    ['How much should I pay my makeup artist?', '<p>Compare what is included, not just the price: number of looks, hairstyling, draping, lashes, a trial and touch-ups. In Chennai, a complete bridal look with these usually costs more than a makeup-only booking.</p>'],
    ['What is the airbrush makeup cost in Chennai?', '<p>Our ' . tier_name('makeup', 2) . ', covering both muhurtham and reception looks, starts at ' . tier_price('makeup', 2) . '.</p>'],
    ['What is the price of engagement makeup?', '<p>Engagement makeup is usually booked as our ' . tier_name('makeup', 1) . ' (from ' . tier_price('makeup', 1) . ') for the bride, with ' . tier_name('makeup', 0) . ' (from ' . price_label('makeup') . ') for family.</p>'],
    ['Do you offer a makeup trial?', '<p>Yes. A trial session can be booked before the wedding for a small fee.</p>'],
    ['Will the artist come to our home or venue?', '<p>Yes. Our artists come to your home, hotel room or wedding hall.</p>'],
    ['Is HD or airbrush makeup better for a South Indian wedding?', '<p>Both work well. Airbrush lasts longer and feels lighter on long muhurtham-plus-reception days, while HD is more budget-friendly.</p>'],
  ],
];
render_service_page($P);
