<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/templates/ad-page.php';

// Enquiry page linked from area pages & campaigns. Same focused layout as the ads pages (noindex).
render_ad_page([
  'path'        => 'wedding-enquiry.php',
  'title'       => 'Wedding & Event Enquiry | Aaha Decor Events Chennai',
  'description' => 'Send your wedding or event details to Aaha Decor Events, Chennai, and get design ideas with a clear quote.',
  'label'       => 'Wedding & Event',
  'price_key'   => 'wedding',
  'form_event'  => '',
  'h1'          => 'Tell us about your <em>celebration</em>',
  'lead'        => 'Weddings, receptions, engagements, birthdays, housewarmings and corporate events across Chennai. Share your date and venue, and we\'ll reply with ideas and a quote, usually the same day.',
  'bullets'     => ['Free design consultation', 'Real photos & written quotes', 'One team for décor, lights, photo & food', 'Setup & dismantling included'],
  'hero'        => ['wed-ring-arch'],
  'gallery'     => ['wed-pavilion-2', 'eng-hexagon', 'bd-sharvan', 'hw-marigold-door', 'bs-valaikappu', 'pub-green-throne', 'corp-awards', 'stage-floral-wall', 'wed-beach-ceremony', 'ann-monogram', 'sch-cultural', 'wed-night-aisle'],
  'faqs'        => [
    ['How quickly will you reply?', '<p>Usually the same day by phone or WhatsApp.</p>'],
    ['What details should I share?', '<p>Event type, date, venue or area, guest count, budget and any reference photos.</p>'],
    ['Do you provide a written quote?', '<p>Yes. Every quote is itemised in writing before you book.</p>'],
  ],
]);
