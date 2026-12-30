<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/blog.php';

$posts = blog_all();
$cats = [];
foreach ($posts as $p) { $c = trim(isset($p['Category']) ? $p['Category'] : ''); if ($c !== '') $cats[$c] = true; }

$items = [];
foreach ($posts as $i => $p) {
    $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => abs_url(blog_url($p)), 'name' => $p['blogtite']];
}

$P = [
  'path'        => 'blogs.php',
  'nav'         => 'blog',
  'title'       => 'Event Decoration Ideas & Planning Tips Blog | Aaha Decor Events Chennai',
  'description' => 'Wedding, birthday, housewarming and function decoration ideas, cost guides and planning tips for Chennai celebrations, from the Aaha Decor Events team.',
  'crumbs'      => [['Home', '/'], ['Blog', null]],
  'page_type'   => 'CollectionPage',
  'no_preload'  => true,
  'extra_schema'=> $items ? [['@type' => 'ItemList', '@id' => abs_url('blogs.php') . '#posts', 'itemListElement' => $items]] : [],
];
page_start($P);
?>
<section class="page-hero-simple">
  <div class="container">
    <?= breadcrumbs($P['crumbs']) ?>
    <p class="eyebrow">Ideas &amp; guides</p>
    <h1>Decoration ideas &amp; planning tips</h1>
    <p class="lead">Practical guides for planning weddings, family functions and parties in Chennai: décor trends, cost breakdowns, checklists and real examples from our events.</p>
  </div>
</section>

<section class="sec sec--tight" style="padding-top:8px">
  <div class="container">
    <?php if (!$posts): ?>
      <div class="aside-card" style="max-width:640px;margin:0 auto;text-align:center">
        <h2 class="sec-title" style="font-size:26px">New articles coming soon</h2>
        <p>Meanwhile, explore our <a href="gallery.php">décor gallery</a> and <a href="event-decoration-price-list-in-chennai.php">2027 price list</a>.</p>
      </div>
    <?php else: ?>
      <?php if (count($cats) > 1): ?>
      <div class="chips" data-blog-filter>
        <button type="button" class="chip is-active" data-filter="all">All <span><?= count($posts) ?></span></button>
        <?php foreach (array_keys($cats) as $c): ?><button type="button" class="chip" data-filter="<?= e(strtolower($c)) ?>"><?= e($c) ?></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div class="post-grid">
        <?php foreach ($posts as $i => $p): $t = blog_date($p); ?>
        <article class="post-card" data-cat="<?= e(strtolower(trim(isset($p['Category']) ? $p['Category'] : ''))) ?>">
          <a class="post-media" href="<?= e(blog_url($p)) ?>" tabindex="-1" aria-hidden="true"><?= blog_cover($p['imagepath'], $p['blogtite'], $i < 2) ?></a>
          <div class="post-body">
            <p class="post-meta"><?php if (!empty($p['Category'])): ?><span class="m-tag"><?= e($p['Category']) ?></span><?php endif; ?><?= $t ? '<time datetime="' . date('Y-m-d', $t) . '">' . date('j M Y', $t) . '</time> · ' : '' ?><?= blog_read_mins($p) ?> min read</p>
            <h2 class="post-title"><a href="<?= e(blog_url($p)) ?>"><?= e($p['blogtite']) ?></a></h2>
            <p class="post-excerpt"><?= e(blog_excerpt($p)) ?></p>
            <a class="post-more" href="<?= e(blog_url($p)) ?>">Read article <span aria-hidden="true">→</span></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Plan with us', 'Explore packages &amp; prices') ?>
    <?= link_cards($GLOBALS['NAV_EVENTS']) ?>
  </div>
</section>

<?= cta_band() ?>
<script>
document.addEventListener('click', function (e) {
  var c = e.target.closest('[data-blog-filter] .chip'); if (!c) return;
  var f = c.getAttribute('data-filter');
  document.querySelectorAll('[data-blog-filter] .chip').forEach(function (x) { x.classList.toggle('is-active', x === c); });
  document.querySelectorAll('.post-card').forEach(function (p) { p.hidden = !(f === 'all' || p.getAttribute('data-cat') === f); });
});
</script>
<?php page_end($P);
