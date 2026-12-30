<?php
require __DIR__ . '/includes/bootstrap.php';

$all = array_merge($GLOBALS['NAV_EVENTS'], $GLOBALS['NAV_SERVICES']);

// Each Service node uses the same @id as on its own page, so search engines see one entity per service.
$services = [];
foreach ($all as $it) {
    $services[] = schema_service([
        'price_key'    => $it['key'],
        'service_name' => $it['label'] . ' in Chennai',
        'service_type' => $it['label'],
        'description'  => $it['label'] . ' packages by Aaha Decor Events, Chennai, starting from ₹' . inr(price_from($it['key'])) . (price_unit($it['key']) ? ' ' . price_unit($it['key']) : '') . '.',
        'hero'         => [$it['img']],
    ], abs_url($it['url']));
}

$P = [
  'path'        => 'event-decoration-price-list-in-chennai.php',
  'nav'         => 'pricing',
  'title'       => 'Event Decoration Price List in Chennai 2027 | Wedding & Stage Décor Cost',
  'description' => 'Event decoration price list in Chennai (2027): wedding from ' . price_label('wedding') . ', stage from ' . price_label('stage') . ', birthday & housewarming from ' . price_label('birthday') . ', plus DJ, photo & catering.',
  'crumbs'      => [['Home', '/'], ['Price list', null]],
  'hero'        => ['stage-floral-wall'],
  'no_preload'  => true,
  'extra_schema'=> $services,
  'faqs'        => [
    ['What is the cost of event decoration in Chennai?', '<p>With Aaha Decor Events, birthday, housewarming, baby shower and anniversary décor starts at ' . price_label('birthday') . ', puberty functions at ' . price_label('puberty') . ', engagement and stage decoration at ' . price_label('engagement') . ' and wedding &amp; reception décor at ' . price_label('wedding') . '. Corporate events start at ' . price_label('corporate') . ' and school annual days at ' . price_label('school') . '.</p>'],
    ['What is the stage decoration price in Chennai?', '<p>Our stage decoration packages are ' . price_tiers_text('stage') . '. Reception stage decoration with price depends on stage width, fresh or artificial flowers and lighting.</p>'],
    ['Is there a low budget wedding stage decoration with price in Chennai?', '<p>Yes. Our ' . e(pricing('wedding')[0]['name']) . ' package starts at ' . price_label('wedding') . ' and covers a reception stage backdrop with flowers, couple sofa, stage-front flower bed and lighting. Mixing fresh flowers in front with artificial florals behind keeps the cost down.</p>'],
    ['Are these prices fixed?', '<p>No. They are starting prices. The final price depends on your venue size, flowers, theme, date and add-ons. We share an exact written quote after understanding your requirements.</p>'],
    ['Is GST included in the prices?', '<p>Prices shown are exclusive of GST. GST is added where applicable, and GST invoices are available for corporate clients.</p>'],
    ['Do prices include setup and dismantling?', '<p>Yes. Standard setup and dismantling within Chennai city limits are included in all décor packages.</p>'],
    ['How much advance do I need to pay?', '<p>A small advance confirms your date. The balance is usually paid before or on the event day. We confirm the exact terms in your quote.</p>'],
    ['Why do decoration prices go up on muhurtham days?', '<p>Fresh-flower prices in Chennai rise sharply on auspicious days and during festival weeks, and crews and venues are in high demand. Booking early helps lock your rate.</p>'],
  ],
];
page_start($P);
?>

<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <p class="eyebrow">Updated January 2027</p>
    <h1>Event decoration price list in Chennai (2027)</h1>
    <p class="lead">Transparent starting prices for every event and service we offer, so you can plan your budget before you call. Tap any section for photos and package details.</p>
  </div>
</section>

<section class="sec--tight">
  <div class="container" style="max-width:1000px">
    <?= answer_box('How much does event decoration cost in Chennai?', '<p>At Aaha Decor Events, <strong>birthday, housewarming, baby shower and anniversary décor starts at ' . price_label('birthday') . '</strong>, <strong>puberty functions at ' . price_label('puberty') . '</strong>, <strong>engagement, stage and flower decoration at ' . price_label('stage') . '</strong> and <strong>wedding &amp; reception décor at ' . price_label('wedding') . '</strong>. Complete weddings with mandap, reception, entrance and lighting run ' . price_tiers_text('wedding') . '. Prices vary with venue size, flowers, theme and date.</p>') ?>
  </div>
</section>

<section class="sec sec--tight">
  <div class="container">
    <?= section_head('At a glance', 'Event decoration cost in Chennai – starting prices') ?>
    <div class="table-wrap">
      <table class="ptable">
        <caption>Aaha Decor Events – starting prices, Chennai (January 2027)</caption>
        <thead><tr><th scope="col">Event / service</th><th scope="col">Starting from</th><th scope="col">Most booked package</th><th scope="col">Details</th></tr></thead>
        <tbody>
        <?php foreach ($all as $it):
            $pk = pricing($it['key']); $pop = $pk[0];
            foreach ($pk as $p) if (!empty($p['popular'])) { $pop = $p; break; }
            $u = price_unit($it['key']); ?>
          <tr>
            <th scope="row"><?= e($it['label']) ?></th>
            <td>₹<?= inr(price_from($it['key'])) ?><?= $u ? ' ' . e($u) : '' ?></td>
            <td><?= e($pop['name']) ?> – ₹<?= inr($pop['from']) ?><?= !empty($pop['unit']) ? ' ' . e($pop['unit']) : '' ?></td>
            <td><a href="<?= e($it['url']) ?>#packages">See packages</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= price_disclaimer() ?>
  </div>
</section>

<?php foreach ([['Events', $GLOBALS['NAV_EVENTS']], ['Services', $GLOBALS['NAV_SERVICES']]] as $gi => $grp): ?>
<section class="sec<?= $gi === 0 ? ' sec--sand' : '' ?>">
  <div class="container">
    <?= section_head($grp[0], $gi === 0 ? 'Wedding, birthday &amp; function decoration packages with price' : 'Stage, flower, DJ, photography &amp; catering prices in Chennai') ?>
    <div class="plist">
    <?php foreach ($grp[1] as $it): ?>
      <article class="plist-item" id="<?= e($it['key']) ?>">
        <a class="plist-media" href="<?= e($it['url']) ?>"><?= img($it['img'], 'sm', ['sizes' => '(max-width: 760px) 100vw, 300px']) ?></a>
        <div class="plist-body">
          <h3><a href="<?= e($it['url']) ?>"><?= e($it['label']) ?> price in Chennai</a></h3>
          <?= price_table($it['key'], $it['label'] . ' – starting prices') ?>
          <p class="plist-cta"><a class="btn btn-ghost btn-sm" href="<?= e($it['url']) ?>">Photos &amp; what's included →</a>
            <button type="button" class="btn btn-outline btn-sm" data-open-quote data-package="<?= e($it['label']) ?>">Get exact quote</button></p>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="sec">
  <div class="container content-grid">
    <article class="prose">
      <h2 id="factors">What affects stage decoration cost in Chennai?</h2>
      <ol>
        <li><strong>Flowers:</strong> fresh jasmine, roses and orchids cost more than premium artificial florals. Imported flowers such as tulips and hydrangea cost the most.</li>
        <li><strong>Venue size:</strong> a 40 ft reception stage or a 1,000-guest hall needs far more material and crew than a living room.</li>
        <li><strong>Date &amp; season:</strong> muhurtham days, weekends and November to February are peak demand, when flower market rates spike.</li>
        <li><strong>Theme complexity:</strong> 3D props, custom fabrication, ceiling installations and LED letters add cost.</li>
        <li><strong>Lighting &amp; sound:</strong> uplighting is often included, while truss lighting, LED walls and DJ setups are add-ons.</li>
        <li><strong>Timing &amp; travel:</strong> very early setups (before 5 AM), tight turnarounds and venues outside Chennai city may add charges.</li>
      </ol>
      <h2 id="save">Low budget wedding stage decoration: how to get the best value</h2>
      <ul>
        <li>Mix fresh flowers in front with artificial florals in the background.</li>
        <li>Reuse the reception stage backdrop for photos and the cake cutting.</li>
        <li>Book 4–8 weeks ahead for peak dates to lock flower and crew rates.</li>
        <li>Bundle décor, <a href="light-and-sound-services-in-chennai.php">lighting</a>, <a href="best-wedding-photographers-in-chennai.php">photography</a> and <a href="best-catering-services-in-chennai.php">catering</a> with one team for a better package price.</li>
      </ul>
      <p class="updated">Prices last reviewed: <?= date('F Y', max(filemtime(__FILE__), filemtime(__DIR__ . '/includes/data/pricing.php'))) ?>. Rates are indicative for Chennai city limits.</p>
    </article>
    <aside class="sticky-aside">
      <div class="aside-card">
        <h3>Get an exact quote</h3>
        <p>Share your date, venue and the look you like. We'll reply with a written quote.</p>
        <button type="button" class="btn btn-primary" data-open-quote>Get free quote</button>
        <a class="btn btn-wa" href="<?= e(wa_link('Hi Aaha Decor Events, I saw your price list. I would like a quote for my event. Date: ')) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg> WhatsApp</a>
      </div>
    </aside>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container" style="max-width:920px">
    <?= section_head('FAQ', 'Decoration pricing questions') ?>
    <?= faq_list($P['faqs']) ?>
  </div>
</section>

<?= cta_band() ?>

<?php page_end($P);
