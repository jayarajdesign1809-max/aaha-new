<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/ad-page.php';

render_ad_page([
  'path'        => 'wedding-google-ads.php',
  'title'       => 'Wedding Planners in Chennai | Wedding Decoration from ' . price_label('wedding') . ' – Free Quote',
  'description' => 'Wedding planning & decoration in Chennai: mandap, reception stage, flowers, lighting, catering & photography. Packages from ₹' . inr(price_from('wedding')) . '. Get a free quote today.',
  'label'       => 'Wedding & Reception',
  'price_key'   => 'wedding',
  'form_event'  => 'Wedding / Reception',
  'h1'          => 'Wedding planning &amp; stage decoration in Chennai, <em>done beautifully</em>',
  'lead'        => 'Mandaps, reception stages, entrance flowers, lighting and complete coordination by one Chennai team. Share your date and get design ideas with a clear quote.',
  'bullets'     => ['Wedding décor from ₹' . inr(price_from('wedding')), 'Real photos & written quotes', 'Halls, hotels, resorts & beaches', 'Setup & dismantling included'],
  'hero'        => ['wed-pavilion-2'],
  'gallery'     => ['wed-pavilion-1', 'wed-monogram-ring', 'wed-beach-frames', 'wed-white-reception', 'wed-night-aisle', 'wed-rose-wall', 'wed-sea-arch', 'wed-pastel-sofa', 'wed-grand-stage', 'wed-peach-hexagon', 'stage-floral-wall', 'wed-church-aisle'],
  'faqs'        => [
    ['What is included in your wedding planning service?', '<p>Stage and mandap décor, flowers, entrance and aisle, lighting, plus optional catering, photography, makeup, DJ and full wedding-day coordination.</p>'],
    ['How much does wedding decoration cost?', '<p>Our wedding packages are ' . price_tiers_text('wedding') . '. Prices vary with your requirements.</p>'],
    ['Do you work across Chennai?', '<p>Yes, including OMR, ECR, Tambaram, Porur, Anna Nagar, Velachery and nearby resorts.</p>'],
    ['How do I confirm my booking?', '<p>Approve the quote and pay a small advance to block your date.</p>'],
  ],
]);
