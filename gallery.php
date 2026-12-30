<?php
require __DIR__ . '/includes/bootstrap.php';

// Filter groups (chip => manifest categories). Order = chip order.
$groups = [
  'wedding'      => ['wedding', 'reception'],
  'engagement'   => ['engagement'],
  'decor'        => ['stage', 'flower'],
  'birthday'     => ['birthday'],
  'housewarming' => ['housewarming'],
  'babyshower'   => ['babyshower'],
  'puberty'      => ['puberty'],
  'anniversary'  => ['anniversary'],
  'corporate'    => ['corporate'],
  'school'       => ['school'],
  'temple'       => ['temple'],
  'nights'       => ['lighting', 'dj', 'entertainment'],
  'extras'       => ['furniture', 'catering', 'makeup', 'photo'],
];
$catToGroup = [];
foreach ($groups as $g => $cs) foreach ($cs as $c) $catToGroup[$c] = $g;

// Interleave groups so "All" shows a varied mix instead of 30 wedding photos first.
$buckets = [];
foreach (images() as $k => $i) { $g = isset($catToGroup[$i['cat']]) ? $catToGroup[$i['cat']] : 'extras'; $buckets[$g][] = $k; }
$keys = [];
$order = array_keys($groups);
while (array_filter($buckets)) {
    foreach ($order as $g) { if (!empty($buckets[$g])) $keys[] = array_shift($buckets[$g]); }
}

$active = (isset($_GET['cat']) && isset($groups[$_GET['cat']])) ? $_GET['cat'] : 'all';
$total = count($keys);

$P = [
  'path'        => 'gallery.php',
  'nav'         => 'gallery',
  'title'       => 'Event Decoration Photos Chennai | ' . $total . '+ Wedding & Function Décor',
  'description' => $total . '+ real event decoration photos from Chennai: wedding stages, reception décor, birthday themes, gruhapravesam flowers & corporate events. Ask the price of any design.',
  'crumbs'      => [['Home', '/'], ['Gallery', null]],
  'page_type'   => 'CollectionPage',
  'hero'        => ['wed-night-aisle'],
  'no_preload'  => true,
  'gallery'     => $keys,
  'gallery_name'=> 'Aaha Decor Events – event decoration photo gallery, Chennai',
  'faqs'        => [
    ['Are these photos from your own events?', '<p>Yes. Every photo in this gallery is from an event decorated by the Aaha Decor Events team in and around Chennai.</p>'],
    ['Can I get the price of a design I see here?', '<p>Yes. Open any photo and tap "Ask price for this" to send it to us on WhatsApp. We\'ll reply with the price for your venue and date.</p>'],
    ['Can you customise a design to my colours?', '<p>Yes. Every setup can be adapted to your colours, venue size, flowers and budget.</p>'],
  ],
];
page_start($P);
?>

<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <p class="eyebrow">Real work · Real Chennai venues</p>
    <h1>Event decoration gallery: <?= $total ?>+ real setups from Chennai</h1>
    <p class="lead speakable">Wedding mandaps, reception stages, birthday themes, gruhapravesam flowers, valaikappu stages and corporate events, all decorated by our team. Filter by occasion, tap a photo to enlarge it, and ask for its price on WhatsApp.</p>
  </div>
</section>

<section class="sec sec--tight" style="padding-top:8px">
  <div class="container">
    <?= gallery($keys, ['id' => 'g-all', 'filters' => true, 'groups' => $groups, 'active' => $active, 'sync_url' => true]) ?>
    <?= price_disclaimer() ?>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Find your occasion', 'See packages &amp; prices by event', 'Each page has more photos, what\'s included and starting prices.') ?>
    <?= link_cards($GLOBALS['NAV_EVENTS']) ?>
    <div class="mt-4"></div>
    <?= section_head('', 'Décor &amp; event services', '', 'center', 'h3') ?>
    <?= link_cards($GLOBALS['NAV_SERVICES']) ?>
  </div>
</section>

<section class="sec">
  <div class="container" style="max-width:920px">
    <?= section_head('FAQ', 'About our gallery') ?>
    <?= faq_list($P['faqs']) ?>
  </div>
</section>

<?= cta_band('Seen a design you love?', 'Send us the photo on WhatsApp. We\'ll recreate it for your venue with a clear quote.') ?>

<?php page_end($P);
