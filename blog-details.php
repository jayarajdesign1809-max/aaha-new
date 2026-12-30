<?php
/**
 * Single blog post. Served at /blog/{slug}.php via .htaccess rewrite → blog-details.php?blogslug={slug}
 * Layout links are made root-relative (rootify) because the URL lives under /blog/.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/blog.php';

$slug = isset($_GET['blogslug']) ? (string)$_GET['blogslug'] : '';
$slug = preg_replace('/[^A-Za-z0-9._-]/', '', $slug);
$post = $slug !== '' ? blog_find($slug) : null;

if (!$post) {
    http_response_code(404);
    $P = ['path' => 'blogs.php', 'title' => 'Article not found | Aaha Decor Events', 'description' => 'This article could not be found.', 'robots' => 'noindex, follow', 'no_preload' => true];
    ob_start(); page_start($P); echo rootify(ob_get_clean());
    echo '<section class="ty-wrap"><div class="container"><div class="ty-card"><h1 class="thanks-title">Article not found</h1><p class="thanks-msg">The article may have moved. Browse our latest ideas instead.</p><div class="thanks-actions"><a class="btn btn-primary" href="/blogs.php">See all articles</a><a class="btn btn-ghost" href="/gallery.php">Décor gallery</a></div></div></div></section>';
    ob_start(); page_end($P); echo rootify(ob_get_clean());
    exit;
}

$path  = blog_url($post);
$url   = abs_url($path);
$title = trim(!empty($post['pagetitle']) ? $post['pagetitle'] : $post['blogtite']);
$desc  = blog_excerpt($post, 158);
$date  = blog_date($post);
$cover = '';
$coverUrl = null;
if (!empty($post['imagepath'])) {
    $base = pathinfo($post['imagepath'], PATHINFO_FILENAME);
    $rel = is_file(__DIR__ . '/blog/opt/' . $base . '-1400.webp') ? 'blog/opt/' . $base . '-1400.webp' : 'blog/' . $post['imagepath'];
    $coverUrl = abs_url(implode('/', array_map('rawurlencode', explode('/', $rel))));
}

// Related posts (latest 3 others)
$related = [];
foreach (blog_all() as $r) { if ($r['pagename'] !== $post['pagename']) $related[] = $r; if (count($related) === 3) break; }

$article = [
    '@type' => 'BlogPosting',
    '@id' => $url . '#article',
    'headline' => function_exists('mb_substr') ? mb_substr($post['blogtite'], 0, 110, 'UTF-8') : substr($post['blogtite'], 0, 110),
    'description' => $desc,
    'url' => $url,
    'mainEntityOfPage' => ['@id' => $url . '#webpage'],
    'inLanguage' => 'en-IN',
    'author' => ['@type' => 'Organization', '@id' => SITE_URL . '/#business', 'name' => $BUSINESS['name'], 'url' => SITE_URL . '/'],
    'publisher' => ['@id' => SITE_URL . '/#business'],
    'isPartOf' => ['@id' => SITE_URL . '/#website'],
    'wordCount' => str_word_count(strip_tags($post['blogcontent'])),
];
if ($coverUrl) $article['image'] = $coverUrl;
if ($date) $article['datePublished'] = date('c', $date);
if (!empty($post['Category'])) $article['articleSection'] = $post['Category'];
if (!empty($post['keyword'])) $article['keywords'] = $post['keyword'];

$P = [
  'path'        => $path,
  'nav'         => 'blog',
  'title'       => $title . ' | Aaha Decor Events',
  'description' => $desc,
  'crumbs'      => [['Home', '/'], ['Blog', 'blogs.php'], [$post['blogtite'], null]],
  'og_type'     => 'article',
  'no_preload'  => true,
  'extra_schema'=> [$article],
];
if ($coverUrl) $P['og_image_url'] = $coverUrl;

ob_start(); page_start($P); echo rootify(ob_get_clean());
?>
<article class="post">
  <header class="post-head">
    <div class="container" style="max-width:860px">
      <?= rootify(breadcrumbs($P['crumbs'])) ?>
      <?php if (!empty($post['Category'])): ?><p class="eyebrow"><?= e($post['Category']) ?></p><?php endif; ?>
      <h1><?= e($post['blogtite']) ?></h1>
      <p class="post-meta">By <a href="/about-us.php"><?= e($BUSINESS['name']) ?></a><?= $date ? ' · <time datetime="' . date('Y-m-d', $date) . '">' . date('j F Y', $date) . '</time>' : '' ?> · <?= blog_read_mins($post) ?> min read</p>
    </div>
  </header>
  <?php if (!empty($post['imagepath'])): ?>
  <div class="container" style="max-width:1000px"><figure class="post-cover"><?= blog_cover($post['imagepath'], $post['blogtite'], true) ?></figure></div>
  <?php endif; ?>
  <div class="container post-layout">
    <div class="prose post-content">
      <?= $post['blogcontent'] /* trusted HTML from the Admin editor */ ?>
    </div>
    <aside class="sticky-aside">
      <div class="aside-card">
        <h3>Planning an event?</h3>
        <p>Get design ideas and a clear quote from our Chennai team.</p>
        <button type="button" class="btn btn-primary" data-open-quote data-package="Blog: <?= e($post['blogtite']) ?>">Get free quote</button>
        <a class="btn btn-wa" href="<?= e(wa_link('Hi Aaha Decor Events, I read your article "' . $post['blogtite'] . '" and would like a quote.')) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 32 32" aria-hidden="true"><use href="#i-wa"/></svg> WhatsApp</a>
      </div>
      <div class="aside-card">
        <h3>Popular packages</h3>
        <ul>
          <?php foreach (array_slice($GLOBALS['NAV_EVENTS'], 0, 6) as $it): ?>
          <li><a href="/<?= e($it['url']) ?>"><?= e($it['label']) ?> <small>₹<?= inr(price_from($it['key'])) ?>+</small></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</article>

<?php if ($related): ?>
<section class="sec sec--sand">
  <div class="container">
    <?= section_head('Keep reading', 'More ideas from our blog') ?>
    <div class="post-grid">
      <?php foreach ($related as $r): ?>
      <article class="post-card">
        <a class="post-media" href="/<?= e(blog_url($r)) ?>" tabindex="-1" aria-hidden="true"><?= blog_cover($r['imagepath'], $r['blogtite']) ?></a>
        <div class="post-body">
          <h3 class="post-title"><a href="/<?= e(blog_url($r)) ?>"><?= e($r['blogtite']) ?></a></h3>
          <p class="post-excerpt"><?= e(blog_excerpt($r, 120)) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php ob_start(); echo cta_band(); page_end($P); echo rootify(ob_get_clean());
