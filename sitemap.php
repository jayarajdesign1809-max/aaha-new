<?php
/**
 * XML sitemap, served at /sitemap.xml (see .htaccess). Built on every request so that
 * new area pages and blog posts added in /Admin appear automatically.
 * Static pages use the file's modification time as <lastmod>.
 */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/blog.php';

$urls = [];
$add = function ($path, $lastmod, $images = []) use (&$urls) {
    $urls[$path] = ['loc' => abs_url($path), 'lastmod' => $lastmod ? gmdate('Y-m-d', $lastmod) : null, 'images' => $images];
};
$mt = function ($file) { $f = AAHA_ROOT . '/' . $file; return is_file($f) ? filemtime($f) : null; };
$tpl = max($mt('includes/templates/service-page.php'), $mt('includes/data/pricing.php'), $mt('includes/layout.php'));
$img = function ($key) { $i = image($key); return $i ? [abs_url($i['lg'])] : []; };
// Image sitemap: every photo is listed under the page it belongs to (by category), all photos under the gallery.
$byCat = [];
foreach (images() as $k => $i) $byCat[$i['cat']][] = abs_url($i['lg']);
$catImgs = function ($cats, $first = null) use ($byCat, $img) {
    $out = $first ? $img($first) : [];
    foreach ($cats as $c) if (isset($byCat[$c])) $out = array_merge($out, $byCat[$c]);
    return array_values(array_unique($out));
};

// 1. Core pages (path => hero image key)
$core = [
  ''                                          => 'wed-pavilion-2',
  'wedding-planners-in-chennai.php'           => 'wed-pavilion-1',
  'event-decoration-price-list-in-chennai.php'=> 'stage-floral-wall',
  'gallery.php'                               => 'wed-monogram-ring',
  'wedding-gallery.php'                       => 'wed-beach-frames',
  'about-us.php'                              => null,
  'contact-us.php'                            => null,
  'blogs.php'                                 => null,
];
foreach ($core as $p => $k) {
    $file = $p === '' ? 'index.php' : $p;
    $add($p, max($mt($file), $tpl), $k ? $img($k) : []);
}
$urls['gallery.php']['images'] = $catImgs(array_keys($byCat), 'wed-monogram-ring');
$urls['wedding-gallery.php']['images'] = $catImgs(['wedding', 'reception', 'engagement'], 'wed-beach-frames');
$urls['wedding-planners-in-chennai.php']['images'] = $catImgs(['wedding', 'reception'], 'wed-pavilion-1');
// 2. Event & service pages (from the navigation, so nothing is missed)
foreach (array_merge($GLOBALS['NAV_EVENTS'], $GLOBALS['NAV_SERVICES']) as $n) {
    if (isset($urls[$n['url']]) || !is_file(AAHA_ROOT . '/' . $n['url'])) continue;
    $add($n['url'], max($mt($n['url']), $tpl), $catImgs($n['key'] === 'wedding' ? ['wedding', 'reception'] : [$n['key']], !empty($n['img']) ? $n['img'] : null));
}
// 3. Area pages (database, active only)
$db = aaha_db();
$areaMod = max($mt('landingpage.php'), $tpl);
if ($db) {
    try {
        foreach ($db->query('SELECT pagename FROM duplicatepage WHERE status = 1 ORDER BY id')->fetchAll(PDO::FETCH_COLUMN) as $slug) {
            $slug = strtolower(preg_replace('/[^A-Za-z0-9-]/', '', $slug));
            if ($slug !== '' && $slug !== 'chennai') $add('wedding-planners-in-' . $slug . '.php', $areaMod);
        }
    } catch (Throwable $e) { error_log('[aaha] sitemap areas: ' . $e->getMessage()); }
} else {
    foreach ($GLOBALS['AREAS'] as $slug => $name) $add('wedding-planners-in-' . $slug . '.php', $areaMod);
}
// 4. Blog posts
foreach (blog_all() as $row) {
    if (empty($row['pagename'])) continue;
    $d = blog_date($row);
    $images = [];
    if (!empty($row['imagepath'])) $images[] = abs_url('blog/' . rawurlencode(basename($row['imagepath'])));
    $add(blog_url($row), $d ?: $mt('blog-details.php'), $images);
}

header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    if ($u['lastmod']) echo '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
    foreach ($u['images'] as $i) echo '    <image:image><image:loc>' . htmlspecialchars($i, ENT_XML1, 'UTF-8') . "</image:loc></image:image>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
