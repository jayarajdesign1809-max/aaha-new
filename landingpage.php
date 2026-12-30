<?php
/**
 * Area landing pages: /wedding-planners-in-{slug}.php → landingpage.php?citySlug={slug} (.htaccess).
 * Unique copy per area comes from the `duplicatepage` table (managed in /Admin → Landing pages):
 *   pagename (slug), pagetitle (area name), pagedescription (meta), blogtitle (H2), blogcontent (HTML), status.
 * Everything else is generated, with area-specific variation to avoid near-duplicate pages.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/blog.php'; // blog_is_dev()

$slug = isset($_GET['citySlug']) ? strtolower(preg_replace('/[^A-Za-z0-9-]/', '', (string)$_GET['citySlug'])) : '';
$row = null;

if ($slug !== '') {
    $db = aaha_db();
    if ($db) {
        try {
            $st = $db->prepare('SELECT id, pagename, pagetitle, pagedescription, blogtitle, blogcontent FROM duplicatepage WHERE status = 1 AND pagename = ? LIMIT 1');
            $st->execute([$slug]);
            $row = $st->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Throwable $e) { error_log('[aaha] landingpage: ' . $e->getMessage()); }
    } elseif (blog_is_dev() && isset($AREAS[$slug])) {
        // Local preview only – production reads the database.
        $row = ['pagename' => $slug, 'pagetitle' => $AREAS[$slug], 'pagedescription' => '', 'blogtitle' => 'Trusted wedding planners in ' . $AREAS[$slug],
                'blogcontent' => '<p>Local preview placeholder. On the live site this paragraph is the unique area content from the Admin panel.</p>'];
    }
}

if (!$row || trim($row['pagetitle']) === '') {
    http_response_code(404);
    $P = ['path' => 'wedding-planners-in-chennai.php', 'title' => 'Page not found | Aaha Decor Events', 'description' => 'This page could not be found.', 'robots' => 'noindex, follow', 'no_preload' => true];
    page_start($P);
    echo '<section class="ty-wrap"><div class="container"><div class="ty-card"><h1 class="thanks-title">We couldn\'t find that area page</h1><p class="thanks-msg">We still decorate weddings all over Chennai. See our main wedding page or pick your area below.</p><div class="thanks-actions"><a class="btn btn-primary" href="wedding-planners-in-chennai.php">Wedding planners in Chennai</a></div></div>' . areas_block('wedding planners') . '</div></section>';
    page_end($P);
    exit;
}

$area = trim(preg_replace('/\s+/', ' ', strip_tags($row['pagetitle'])));
if ($area === strtolower($area)) $area = ucwords($area); // only fix all-lowercase names; keep "K.K. Nagar", "OMR" etc. as entered
$path = 'wedding-planners-in-' . $slug . '.php';
$seed = crc32($slug);

// Deterministic, area-specific selection of photos & ordering so pages are not identical.
$pool = ['wed-pavilion-1', 'wed-pavilion-2', 'wed-pavilion-3', 'wed-monogram-ring', 'wed-beach-frames', 'wed-white-reception', 'wed-night-aisle', 'wed-rose-wall', 'wed-sea-arch',
         'wed-pastel-sofa', 'wed-grand-stage', 'wed-church-aisle', 'wed-peach-hexagon', 'wed-green-monogram', 'wed-ring-arch', 'wed-temple-venue', 'wed-white-pillars', 'wed-lawn-dining',
         'wed-church-door', 'wed-drape-stage', 'wed-beach-ceremony', 'wed-monogram-pink', 'wed-garden-mandap', 'wed-night-seating', 'wed-tent-dining', 'wed-gold-sofa', 'wed-hall-stage',
         'stage-floral-wall', 'stage-monogram-wood', 'stage-gold-drape', 'stage-pink-throne', 'stage-orchid-hall', 'eng-hexagon', 'eng-pink-chaise', 'flower-entrance-arch'];
mt_srand($seed);
$shuffled = $pool;
for ($i = count($shuffled) - 1; $i > 0; $i--) { $j = mt_rand(0, $i); $t = $shuffled[$i]; $shuffled[$i] = $shuffled[$j]; $shuffled[$j] = $t; }
mt_srand();
$hero = array_slice($shuffled, 0, 3);
$gal  = array_slice($shuffled, 3, 12);

// Nearby / other areas for internal linking (exclude self)
$others = [];
foreach ($AREAS as $s => $n) if ($s !== $slug) $others[$s] = $n;
$keys = array_keys($others);
$start = $seed % max(1, count($keys));
$nearby = [];
for ($i = 0; $i < min(10, count($keys)); $i++) { $k = $keys[($start + $i) % count($keys)]; $nearby[$k] = $others[$k]; }

$from = price_from('wedding');
$desc = trim(strip_tags((string)$row['pagedescription']));
if ($desc === '') $desc = 'Wedding planners & marriage decorators in ' . $area . ', Chennai: mandap, reception stage, flowers, lighting & catering. Real photos. Packages from ' . price_label('wedding') . '.';

$faqs = [
  ['How much do wedding planners in ' . $area . ' charge?', '<p>Our wedding décor packages for venues in ' . e($area) . ' are ' . price_tiers_text('wedding') . '. Prices vary with venue size, flowers and date.</p>'],
  ['Do you decorate marriage halls and hotels in ' . $area . '?', '<p>Yes. We decorate marriage halls, hotels, community halls and homes in and around ' . e($area) . ', following each venue\'s setup timings.</p>'],
  ['Can you handle the whole wedding, not just the décor?', '<p>Yes. Along with décor we coordinate <a href="best-catering-services-in-chennai.php">catering</a>, <a href="best-wedding-photographers-in-chennai.php">photography</a>, <a href="bridal-makeup-artist-in-chennai.php">bridal makeup</a>, <a href="light-and-sound-services-in-chennai.php">lighting &amp; sound</a> and <a href="dj-services-in-chennai.php">DJ</a>.</p>'],
  ['How do I book a wedding planner in ' . $area . '?', '<p>Send your wedding date, venue and budget on WhatsApp (' . e($BUSINESS['phone_display']) . ') or through the form on this page. We share designs and a quote, usually the same day.</p>'],
];

$P = [
  'path'        => $path,
  'nav'         => 'events',
  'title'       => 'Wedding Planners in ' . $area . ' | Marriage Decoration from ' . price_label('wedding'),
  'description' => $desc,
  'crumbs'      => [['Home', '/'], ['Wedding planners', 'wedding-planners-in-chennai.php'], [$area, null]],
  'hero'        => $hero,
  'hero_sizes'  => '(max-width: 960px) 66vw, 36vw',
  'price_key'   => 'wedding',
  'service_name'=> 'Wedding planning & decoration in ' . $area . ', Chennai',
  'service_type'=> 'Wedding planning and decoration',
  'faqs'        => $faqs,
  'gallery'     => $gal,
  'gallery_name'=> 'Wedding decoration photos – Aaha Decor Events (serving ' . $area . ')',
  'modified'    => filemtime(__FILE__),
];
page_start($P);
$wa = 'Hi Aaha Decor Events, I am planning a wedding in ' . $area . '. Date: ';
?>

<section class="hero-svc">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <div class="hero-svc-grid">
      <div>
        <p class="eyebrow">Wedding planners · <?= e($area) ?>, Chennai</p>
        <h1>Wedding planners in <?= e($area) ?> for <em>beautiful</em> mandaps &amp; receptions</h1>
        <p class="lead speakable">Aaha Decor Events plans and decorates weddings for families in <?= e($area) ?> and nearby Chennai neighbourhoods: muhurtham mandaps, reception stages, entrance flowers, lighting and complete wedding coordination. Wedding décor packages start at ₹<?= inr($from) ?>.</p>
        <div class="hero-price"><span class="hp-ico" aria-hidden="true">₹</span><span>Wedding décor from<strong>₹<?= inr($from) ?></strong></span></div>
        <ul class="checks"><li>Mandap &amp; reception stage</li><li>Fresh flowers &amp; lighting</li><li>Catering, photo &amp; makeup</li><li>Halls, hotels &amp; homes in <?= e($area) ?></li></ul>
        <div class="hero-ctas">
          <button type="button" class="btn btn-primary btn-lg" data-open-quote data-package="Wedding – <?= e($area) ?>">Get free quote</button>
          <a class="btn btn-wa btn-lg" href="<?= e(wa_link($wa)) ?>" target="_blank" rel="noopener" data-track="whatsapp_hero"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg> WhatsApp</a>
          <a class="btn btn-outline btn-lg" href="#packages">View packages</a>
        </div>
      </div>
      <div class="hero-svc-media">
        <figure><?= img($hero[0], 'lg', ['loading' => 'eager', 'sizes' => '(max-width: 960px) 66vw, 36vw']) ?></figure>
        <figure><?= img($hero[1], 'sm', ['sizes' => '(max-width: 960px) 33vw, 18vw', 'loading' => 'eager', 'fetchpriority' => 'auto']) ?></figure>
        <figure><?= img($hero[2], 'sm', ['sizes' => '(max-width: 960px) 33vw, 18vw', 'loading' => 'eager', 'fetchpriority' => 'auto']) ?><a class="more" href="#gallery">+<?= count($gal) ?> photos</a></figure>
      </div>
    </div>
  </div>
</section>

<section class="sec">
  <div class="container content-grid">
    <article class="prose">
      <h2><?= e(trim($row['blogtitle']) !== '' ? strip_tags($row['blogtitle']) : 'Wedding planning in ' . $area) ?></h2>
      <?php
        // Unique area text from Admin (typed in a plain textarea): turn blank lines into paragraphs unless it already has HTML blocks
        $body = trim((string)$row['blogcontent']);
        if ($body !== '' && !preg_match('/<(p|div|h[1-6]|ul|ol|table|section|article)\b/i', $body)) {
            $body = implode("\n", array_map(function ($para) { return '<p>' . nl2br(trim($para)) . '</p>'; }, preg_split('/\R\s*\R/', $body)));
        }
        echo $body;
      ?>
      <h2>What we handle for weddings in <?= e($area) ?></h2>
      <ul>
        <li><a href="stage-decoration-services-in-chennai.php">Reception &amp; wedding stage decoration</a> with monograms, floral walls and couple seating</li>
        <li><a href="flower-decoration-services-in-chennai.php">Fresh-flower mandaps</a>, entrance arches, aisle stands and car décor</li>
        <li><a href="light-and-sound-services-in-chennai.php">Lighting &amp; sound</a>, <a href="dj-services-in-chennai.php">DJ</a> and <a href="event-entertainment-services-in-chennai.php">nadaswaram or live music</a></li>
        <li><a href="best-catering-services-in-chennai.php">Wedding catering</a>, <a href="best-wedding-photographers-in-chennai.php">photography</a> and <a href="bridal-makeup-artist-in-chennai.php">bridal makeup</a></li>
        <li>Related functions: <a href="engagement-planners-in-chennai.php">engagement</a>, <a href="baby-shower-event-planners-in-chennai.php">valaikappu</a> and <a href="house-warming-decoration-in-chennai.php">housewarming</a></li>
      </ul>
    </article>
    <aside class="sticky-aside">
      <div class="aside-card">
        <h3>Wedding packages</h3>
        <ul>
          <?php foreach (pricing('wedding') as $pk): ?><li><a href="#packages"><?= e($pk['name']) ?> <small>₹<?= inr($pk['from']) ?></small></a></li><?php endforeach; ?>
        </ul>
        <button type="button" class="btn btn-primary" data-open-quote data-package="Wedding – <?= e($area) ?>">Get exact quote</button>
        <a class="btn btn-wa" href="<?= e(wa_link($wa)) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg> WhatsApp</a>
      </div>
    </aside>
  </div>
</section>

<section class="sec sec--sand" id="packages">
  <div class="container">
    <?= section_head('Packages & prices', 'Marriage decorators in ' . e($area) . ': packages with price') ?>
    <?= pricing_cards('wedding', 'Wedding (' . $area . ')') ?>
  </div>
</section>

<section class="sec" id="gallery">
  <div class="container">
    <?= section_head('Real photos', 'Wedding stage decoration photos from our team', 'A selection of real weddings our team has decorated across Chennai. Tap to enlarge and ask for the price of any design.') ?>
    <?= gallery($gal, ['id' => 'g-area', 'more_url' => 'wedding-gallery.php', 'more_label' => 'See all wedding photos']) ?>
  </div>
</section>

<section class="sec sec--dark">
  <div class="container">
    <?= section_head('How it works', 'How our wedding organisers work, from first call to wedding day') ?>
    <?= process_steps() ?>
  </div>
</section>

<section class="sec">
  <div class="container" style="max-width:920px">
    <?= section_head('FAQ', 'Wedding planners in ' . e($area) . ': FAQs') ?>
    <?= faq_list($faqs) ?>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Nearby', 'Wedding planners near ' . e($area)) ?>
    <ul class="area-list area-list--center">
      <?php foreach ($nearby as $s => $n): ?><li><a href="wedding-planners-in-<?= e($s) ?>.php">Wedding planners in <?= e($n) ?></a></li><?php endforeach; ?>
      <li><a href="wedding-planners-in-chennai.php">All of Chennai</a></li>
    </ul>
  </div>
</section>

<section class="sec" id="contact">
  <div class="container">
    <div class="form-shell">
      <div class="form-side">
        <p class="eyebrow">Free consultation</p>
        <h2>Planning a wedding in <?= e($area) ?>?</h2>
        <p>Share your date, venue and budget. We'll send design ideas and a clear quote, usually the same day.</p>
        <ul>
          <li><i>1</i><span><b>Share details</b>Date, venue &amp; budget</span></li>
          <li><i>2</i><span><b>Get ideas &amp; quote</b>Reference photos + written price</span></li>
          <li><i>3</i><span><b>We set up</b>On time, with cleanup included</span></li>
        </ul>
      </div>
      <div class="form-main"><?= enquiry_form(['id' => 'pageForm', 'page' => 'Area page – ' . $area, 'event' => 'Wedding / Reception']) ?></div>
    </div>
  </div>
</section>

<?php page_end($P);
