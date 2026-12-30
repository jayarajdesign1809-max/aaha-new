<?php
require __DIR__ . '/includes/bootstrap.php';

// The owner's January 2027 price list covers every event plus these services.
$priceRows = array_merge($GLOBALS['NAV_EVENTS'], array_values(array_filter($GLOBALS['NAV_SERVICES'], function ($s) {
    return in_array($s['key'], ['stage', 'flower', 'lighting', 'dj', 'photo'], true);
})));

$costAnswer = '<p>At Aaha Decor Events, <strong>birthday, housewarming, baby shower and anniversary décor starts at ' . price_label('birthday') . '</strong>, puberty functions at ' . price_label('puberty') . ', <strong>engagement, stage and flower decoration at ' . price_label('engagement') . '</strong>, <strong>wedding &amp; reception décor at ' . price_label('wedding') . '</strong>, corporate events at ' . price_label('corporate') . ' and school annual days at ' . price_label('school') . '. Venue size, flowers, theme and date decide the final cost.</p>';

$faqs = [
    ['How much does an event management company in Chennai charge?', $costAnswer . '<p>See the full <a href="event-decoration-price-list-in-chennai.php">2027 price list</a>.</p>'],
    ['How much should you pay an event planner?', '<p>Compare what each quote includes rather than the headline price: design, materials, flowers, lighting, crew, setup, dismantling and on-the-day coordination. Our packages include setup and dismantling within Chennai, and every quote is itemised in writing.</p>'],
    ['Which events do you decorate and manage?', '<p>Weddings and receptions, engagements (nichayathartham), birthdays and first birthdays, housewarming (gruhapravesam), baby showers (seemantham / valaikappu), puberty functions (manjal neerattu vizha), anniversaries, corporate events, school annual days and temple or community functions.</p>'],
    ['What are the 7 stages of event planning?', '<p>1. Set the goal, guest count and budget. 2. Fix the date and venue. 3. Choose the theme and design. 4. Book vendors such as décor, catering, photography and sound. 5. Send invitations and confirm guests. 6. Run the event on the day. 7. Wrap up: dismantle, settle bills and review. We handle stages 3, 4, 6 and 7 for you, and help with the rest.</p>'],
    ['Do you decorate at home or only in halls?', '<p>Both. We set up at apartments, independent houses, terraces, clubhouses, marriage halls, hotels, resorts and beach venues on ECR and OMR.</p>'],
    ['How early should I book an event organiser in Chennai?', '<p>For weddings and muhurtham dates, book 4–8 weeks ahead, especially between November and February. Birthdays, housewarmings and baby showers can often be arranged in 1–2 weeks, subject to availability.</p>'],
    ['Do you use fresh or artificial flowers?', '<p>Both. Traditional functions usually use fresh jasmine, marigold and roses sourced on the day. Artificial and premium silk flowers suit budget-friendly or reusable themes. We suggest the right mix for your budget.</p>'],
    ['Can you match a design I saw on Instagram or Pinterest?', '<p>Yes. Share a reference photo on WhatsApp and we will recreate it or suggest a version that fits your venue and budget, with a clear quote.</p>'],
    ['Do you provide lighting, sound, DJ and catering too?', '<p>Yes. Besides décor we arrange <a href="light-and-sound-services-in-chennai.php">light and sound</a>, <a href="dj-services-in-chennai.php">DJ</a>, <a href="event-entertainment-services-in-chennai.php">entertainment</a>, <a href="best-wedding-photographers-in-chennai.php">photography</a>, <a href="bridal-makeup-artist-in-chennai.php">bridal makeup</a> and <a href="best-catering-services-in-chennai.php">catering</a>, so you can manage your event with one team.</p>'],
    ['Is setup and dismantling included in the price?', '<p>Yes. Standard setup, dismantling and cleanup within Chennai city limits are included in every package. Travel outside the city, very early morning muhurtham setups and venue-specific charges are quoted separately.</p>'],
    ['How do I get a quote?', '<p>Call or WhatsApp <a href="tel:+917897444744">+91 78974 44744</a>, or use the quote form. Share your event type, date, venue and guest count. We send design ideas and a written quote, usually the same day.</p>'],
    ['Which areas of Chennai do you cover?', '<p>All of Chennai, including Anna Nagar, T. Nagar, Adyar, Velachery, Porur, Tambaram, OMR, ECR, Sholinganallur, Medavakkam and nearby suburbs.</p>'],
];

$homeGallery = ['wed-pavilion-2', 'bd-sharvan', 'hw-marigold-door', 'eng-hexagon', 'wed-monogram-ring', 'bs-valaikappu', 'pub-green-throne', 'corp-awards', 'wed-sea-arch', 'bd-pastel-name', 'hw-checker-wall', 'stage-floral-wall', 'ann-monogram', 'wed-church-aisle', 'sch-cultural', 'bd-under-sea', 'hw-banana-hall', 'wed-ring-arch', 'eng-pink-chaise', 'bs-peach-drape', 'light-blue', 'wed-night-aisle', 'bd-neon-pink', 'tem-rose-stage'];

$P = [
    'path'        => 'index.php',
    'nav'         => 'home',
    'title'       => 'Event Management Company in Chennai | Event Organizers – Aaha Decor Events',
    'description' => 'Event management company in Chennai for weddings, birthdays, housewarming, baby showers & corporate events. 500+ events. Packages from ' . price_label('birthday') . '. Free quote.',
    'hero'        => ['wed-beach-frames'],
    'hero_sizes'  => '(max-width: 960px) 60vw, 30vw',
    'og_image'    => 'wed-beach-frames',
    'faqs'        => $faqs,
    'gallery'     => $homeGallery,
    'gallery_name'=> 'Aaha Decor Events – event decoration portfolio, Chennai',
];
page_start($P);
?>

<!-- ============ HERO ============ -->
<section class="hero-home">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow">Event organisers &amp; decorators · Chennai</p>
      <h1 class="hero-title">Event management company in Chennai that makes guests say <em>“aaha!”</em></h1>
      <p class="hero-sub speakable">Weddings, receptions, birthdays, housewarmings, baby showers and corporate events, designed, decorated and managed by one Chennai team. Transparent packages from <strong><?= price_label('birthday') ?></strong>.</p>
      <div class="hero-ctas">
        <button type="button" class="btn btn-primary btn-lg" data-open-quote>Get a free quote</button>
        <a class="btn btn-wa btn-lg" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" data-track="whatsapp_hero"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg> WhatsApp</a>
        <a class="btn btn-outline btn-lg" href="#work">See our work</a>
      </div>
      <ul class="hero-chips">
        <li>Free design consultation</li>
        <li>Clear package pricing</li>
        <li>Setup &amp; cleanup included</li>
        <li>All Chennai · OMR · ECR</li>
      </ul>
    </div>
    <div class="collage">
      <figure><?= img('wed-beach-frames', 'lg', ['loading' => 'eager', 'sizes' => '(max-width: 960px) 60vw, 30vw']) ?><figcaption>Beach wedding · ECR</figcaption></figure>
      <figure><?= img('bd-sharvan', 'sm', ['sizes' => '(max-width: 960px) 40vw, 20vw']) ?><figcaption>1st birthday</figcaption></figure>
      <figure><?= img('hw-marigold-door', 'sm', ['sizes' => '(max-width: 960px) 40vw, 20vw']) ?><figcaption>Gruhapravesam</figcaption></figure>
      <div class="float-badge float-badge--price"><span>Birthday décor from</span><strong><?= price_label('birthday') ?></strong></div>
      <div class="float-badge float-badge--stat"><span class="fb-ico" aria-hidden="true">✦</span><span><strong>500+</strong><br>events decorated</span></div>
    </div>
  </div>
</section>

<section class="sec--tight" style="margin-top:-36px;position:relative;z-index:2">
  <div class="container"><?= trust_strip() ?></div>
</section>

<!-- ============ OCCASIONS ============ -->
<section class="sec" id="events">
  <div class="container">
    <?= section_head('What are you celebrating?', 'Event organizers in Chennai for <em>every</em> occasion', 'Pick your event to see real photos from our Chennai setups, package prices and what\'s included.') ?>
    <div class="occasions">
      <?php foreach ($GLOBALS['NAV_EVENTS'] as $i => $ev): ?>
      <a class="occ reveal" href="<?= e($ev['url']) ?>">
        <?= img($ev['img'], ($i < 2 ? 'lg' : 'sm'), ['sizes' => ($i < 2 ? '(max-width: 640px) 100vw, 50vw' : '(max-width: 640px) 50vw, 25vw')]) ?>
        <span class="occ-body">
          <span><span class="occ-title"><?= e($ev['label']) ?></span><br><span class="occ-price">From <?= price_label($ev['key']) ?></span></span>
          <span class="occ-go" aria-hidden="true"><svg viewBox="0 0 24 24"><use href="#i-arrow"/></svg></span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ PRICE AT A GLANCE (AEO) ============ -->
<section class="sec sec--sand" id="prices">
  <div class="container split">
    <div>
      <?= section_head('Transparent pricing', 'How much do event management companies in Chennai charge?', '', 'left') ?>
      <?= answer_box('Quick answer', $costAnswer) ?>
      <div class="inline-cta">
        <a class="btn btn-primary" href="event-decoration-price-list-in-chennai.php">See full 2027 price list</a>
        <button type="button" class="btn btn-ghost" data-open-quote>Get my exact quote</button>
      </div>
    </div>
    <div>
      <div class="table-wrap">
        <table class="ptable">
          <caption>Starting prices – Aaha Decor Events, Chennai (January 2027)</caption>
          <thead><tr><th scope="col">Event / service</th><th scope="col">Starts from</th></tr></thead>
          <tbody>
          <?php foreach ($priceRows as $it): ?>
            <tr><th scope="row"><a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a></th><td><?= e(price_label($it['key'])) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?= price_disclaimer() ?>
    </div>
  </div>
</section>

<!-- ============ GALLERY ============ -->
<section class="sec" id="work">
  <div class="container">
    <?= section_head('Our work', 'Real setups by our event decorators across <em>Chennai</em>', 'Tap any photo to view it full-size. Like a design? Ask for its price on WhatsApp straight from the viewer.') ?>
    <?= gallery($homeGallery, ['id' => 'homeGallery', 'filters' => true, 'groups' => ['wedding' => ['wedding', 'reception', 'engagement'], 'party' => ['birthday', 'anniversary'], 'family' => ['housewarming', 'babyshower', 'puberty'], 'decor' => ['stage', 'flower', 'lighting'], 'corporate' => ['corporate', 'school', 'temple']], 'more_url' => 'gallery.php', 'more_label' => 'View all 130+ photos']) ?>
  </div>
</section>

<!-- ============ SERVICES ============ -->
<section class="sec sec--sand" id="services">
  <div class="container">
    <?= section_head('One team, everything handled', 'Event management services in Chennai under one roof', 'Add only what you need: stage, flowers, lights, DJ, photography, makeup, catering or furniture, all coordinated by Aaha Decor Events.') ?>
    <?= link_cards($GLOBALS['NAV_SERVICES']) ?>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="sec" id="why-us">
  <div class="container">
    <div class="split">
      <div class="split-media reveal">
        <?= img('wed-pavilion-1', 'lg', ['sizes' => '(max-width: 900px) 100vw, 50vw']) ?>
        <div class="badge"><strong>From idea to setup</strong>One coordinator for your whole event</div>
      </div>
      <div>
        <?= section_head('Why families & brands choose us', 'Chennai event organisers with <em>zero</em> event-day stress', '', 'left') ?>
        <div class="prose">
          <p><strong>Aaha Decor Events</strong> is a Chennai <strong>event management and decoration company</strong>. "Aaha" is the Tamil word for <em>wow</em>, and that is the reaction we design for. Our planners, florists and setup crew handle everything from family functions at home to multi-day weddings in marriage halls, resorts and beach venues.</p>
          <p>You get clear package prices, reference photos before you pay, and a team that arrives early and leaves the venue clean.</p>
        </div>
        <ul class="checks">
          <li>Free design consultation</li>
          <li>Fresh &amp; artificial flower options</li>
          <li>Written quote, no hidden costs</li>
          <li>Setup, dismantling &amp; cleanup</li>
          <li>Décor + lights + sound + DJ</li>
          <li>Home, hall, hotel &amp; beach venues</li>
        </ul>
        <div class="inline-cta"><a class="btn btn-ghost" href="about-us.php">About our team</a></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PROCESS ============ -->
<section class="sec sec--dark" id="process">
  <div class="container">
    <?= section_head('How it works', 'Booking our event planners takes 4 simple steps') ?>
    <?= process_steps() ?>
  </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="sec sec--sand" id="reviews">
  <div class="container">
    <?= section_head('Client love', 'What clients say about our event management') ?>
    <?= testimonials() ?>
  </div>
</section>

<!-- ============ ABOUT / SEO CONTENT ============ -->
<section class="sec" id="about">
  <div class="container content-grid">
    <div class="prose">
      <h2>Event companies in Chennai: why one team for everything matters</h2>
      <p>Finding the right <strong>event management company in Chennai</strong> means finding a team that understands both a grand reception and a quiet gruhapravesam at 5 am. Aaha Decor Events plans and decorates celebrations of every size, with stage decoration, flower decoration, balloon décor, lighting, sound and on-the-day coordination handled by one experienced crew.</p>
      <h3>Weddings, receptions &amp; engagements</h3>
      <p>From jasmine-and-marigold muhurtham mandaps to pastel reception stages with monograms, our <a href="wedding-planners-in-chennai.php">wedding planners in Chennai</a> design décor that photographs beautifully. Planning a ring ceremony? See our <a href="engagement-planners-in-chennai.php">engagement event planners</a>.</p>
      <h3>Family functions with tradition at the heart</h3>
      <p>We decorate <a href="house-warming-decoration-in-chennai.php">housewarming (gruhapravesam)</a> entrances with mango-leaf thoranams and banana trees, style <a href="baby-shower-event-planners-in-chennai.php">seemantham and valaikappu</a> stages with brass lamps and oonjals, and create graceful <a href="puberty-function-stage-decoration-in-chennai.php">puberty function (manjal neerattu vizha)</a> stages.</p>
      <h3>Birthdays, anniversaries &amp; private parties</h3>
      <p>Theme <a href="birthday-event-planners-in-chennai.php">birthday parties</a> such as jungle safari, cartoon, princess and boho pastel, plus <a href="anniversary-event-planners-in-chennai.php">anniversary surprises</a> and jubilee celebrations.</p>
      <h3>Corporate, school &amp; community events</h3>
      <p>Office festive décor, conferences and awards nights through our <a href="corporate-event-management-in-chennai.php">corporate event management</a> team, <a href="school-event-organizer-in-chennai.php">school annual day events</a> with sound and lighting, and <a href="temple-and-social-event-planners-in-chennai.php">temple &amp; social events</a>.</p>
      <h3>What the best event management companies in Chennai have in common</h3>
      <p>Real photos of their own work, written itemised quotes, one person in charge on the day, and a crew that knows Chennai venues. Ask any company you shortlist, including us, for all four.</p>
    </div>
    <aside class="sticky-aside">
      <div class="aside-card">
        <h3>Popular right now</h3>
        <ul>
          <li><a href="wedding-planners-in-chennai.php">Wedding &amp; reception <small><?= price_label('wedding') ?>+</small></a></li>
          <li><a href="birthday-event-planners-in-chennai.php">Birthday party <small><?= price_label('birthday') ?>+</small></a></li>
          <li><a href="house-warming-decoration-in-chennai.php">Housewarming <small><?= price_label('housewarming') ?>+</small></a></li>
          <li><a href="stage-decoration-services-in-chennai.php">Stage decoration <small><?= price_label('stage') ?>+</small></a></li>
        </ul>
        <button type="button" class="btn btn-primary" data-open-quote>Get free quote</button>
      </div>
    </aside>
  </div>
</section>

<!-- ============ AREAS ============ -->
<section class="sec sec--sand sec--tight" id="areas">
  <div class="container">
    <?= section_head('Chennai-wide service', 'Event management near you in Chennai') ?>
    <?= areas_block('event management') ?>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="sec" id="faq">
  <div class="container">
    <?= section_head('FAQ', 'Event management in Chennai: questions people ask') ?>
    <div style="max-width:880px;margin:auto"><?= faq_list($faqs) ?></div>
  </div>
</section>

<!-- ============ ENQUIRY ============ -->
<section class="sec sec--sand" id="contact">
  <div class="container">
    <div class="form-shell">
      <div class="form-side">
        <p class="eyebrow">Free consultation</p>
        <h2>Let's design your celebration</h2>
        <p>Share a few details. We'll call you back with design ideas, reference photos and a clear quote.</p>
        <ul>
          <li><i>1</i><span><b>Tell us the basics</b>Event, date, venue &amp; budget</span></li>
          <li><i>2</i><span><b>Get ideas &amp; a quote</b>Photos + written price on WhatsApp</span></li>
          <li><i>3</i><span><b>Relax on the day</b>We set up, manage &amp; clean up</span></li>
        </ul>
        <div class="contact-row">
          <a href="tel:<?= e($BUSINESS['phone']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-phone"/></svg><?= e($BUSINESS['phone_display']) ?></a>
          <a href="mailto:<?= e($BUSINESS['email']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-mail"/></svg><?= e($BUSINESS['email']) ?></a>
        </div>
      </div>
      <div class="form-main">
        <?= enquiry_form(['id' => 'homeForm', 'page' => 'Home page form']) ?>
      </div>
    </div>
  </div>
</section>

<?php page_end($P); ?>
