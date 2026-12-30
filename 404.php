<?php
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$P = [
  'path'        => '404.php',
  'title'       => 'Page not found | Aaha Decor Events',
  'description' => 'The page you are looking for could not be found.',
  'robots'      => 'noindex, follow',
  'no_preload'  => true,
];
// Served for any missing URL (including sub-folders), so make layout links root-relative.
ob_start(); page_start($P); echo rootify(ob_get_clean());
?>
<section class="ty-wrap">
  <div class="container">
    <div class="ty-card">
      <p class="eyebrow">Error 404</p>
      <h1 class="thanks-title">This page took a day off</h1>
      <p class="thanks-msg">The page may have moved. Here are the most popular places to start.</p>
      <div class="thanks-actions">
        <a class="btn btn-primary" href="/">Go to homepage</a>
        <a class="btn btn-ghost" href="/gallery.php">Décor gallery</a>
        <a class="btn btn-ghost" href="/event-decoration-price-list-in-chennai.php">2027 price list</a>
      </div>
    </div>
    <div class="mt-4"><?= rootify(link_cards($GLOBALS['NAV_EVENTS'])) ?></div>
  </div>
</section>
<?php ob_start(); page_end($P); echo rootify(ob_get_clean());
