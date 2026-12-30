<?php
require __DIR__ . '/includes/bootstrap.php';

$keys = [];
foreach (images() as $k => $i) if (in_array($i['cat'], ['wedding', 'reception', 'stage', 'flower'], true)) $keys[] = $k;
foreach (['eng-hexagon', 'eng-pink-chaise', 'eng-lilac', 'eng-green-arch', 'wed-green-arch'] as $k) if (!in_array($k, $keys, true)) $keys[] = $k;
$total = count($keys);

$P = [
  'path'        => 'wedding-gallery.php',
  'nav'         => 'gallery',
  'title'       => 'Wedding Decoration Photos Chennai | ' . $total . ' Mandap, Reception & Stage Designs',
  'description' => 'Real wedding decoration photos from Chennai: mandaps, reception stages, ECR beach weddings, church aisles & engagement stages. Ask the price of any design.',
  'crumbs'      => [['Home', '/'], ['Gallery', 'gallery.php'], ['Wedding gallery', null]],
  'page_type'   => 'CollectionPage',
  'hero'        => ['wed-beach-ceremony'],
  'no_preload'  => true,
  'gallery'     => $keys,
  'gallery_name'=> 'Wedding & reception decoration photos – Aaha Decor Events, Chennai',
];
page_start($P);
?>

<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <p class="eyebrow">Wedding & reception</p>
    <h1>Wedding decoration photos from Chennai weddings</h1>
    <p class="lead speakable"><?= $total ?> real wedding setups by Aaha Decor Events: traditional mandaps, reception stages, beach weddings on ECR, church weddings and engagement stages. Wedding décor packages start at ₹<?= inr(price_from('wedding')) ?>.</p>
    <div class="hero-ctas" style="margin-top:18px">
      <a class="btn btn-primary" href="wedding-planners-in-chennai.php#packages">See wedding packages</a>
      <a class="btn btn-outline" href="stage-decoration-services-in-chennai.php">Stage decoration prices</a>
    </div>
  </div>
</section>

<section class="sec sec--tight" style="padding-top:8px">
  <div class="container">
    <?= gallery($keys, ['id' => 'g-wedding', 'filters' => true]) ?>
    <?= price_disclaimer() ?>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Plan your wedding', 'Wedding services under one roof') ?>
    <?= link_cards(array_filter($GLOBALS['NAV_SERVICES'], function ($s) { return in_array($s['key'], ['stage', 'flower', 'lighting', 'photo', 'makeup', 'catering', 'dj'], true); })) ?>
  </div>
</section>

<?= cta_band('Want this look for your wedding?', 'Send us the photo on WhatsApp with your date and hall. We\'ll reply with a quote.') ?>

<?php page_end($P);
