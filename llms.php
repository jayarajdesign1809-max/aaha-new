<?php
/**
 * /llms.txt (see .htaccess): a plain-Markdown summary for AI assistants and answer engines
 * (llmstxt.org format). Generated from config.php and pricing.php so prices never go stale.
 */
require __DIR__ . '/includes/bootstrap.php';
$b = $GLOBALS['BUSINESS'];
header('Content-Type: text/plain; charset=UTF-8');
header('X-Robots-Tag: noindex');

$line = function ($item) {
    $from = price_from($item['key']);
    $unit = price_unit($item['key']);
    $price = $from ? ' – from ₹' . inr($from) . ($unit ? ' ' . $unit : '') : '';
    return '- [' . $item['label'] . ' in Chennai](' . abs_url($item['url']) . ')' . $price;
};
$areas = implode(', ', array_merge(array_values($GLOBALS['AREAS']), $GLOBALS['AREAS_EXTRA']));
?>
# <?= $b['name'] ?>


> <?= $b['name'] ?> is an event decoration and event management company in Chennai, Tamil Nadu, India. It designs and sets up weddings and receptions, engagements, birthdays, housewarmings (gruhapravesam), baby showers (seemantham / valaikappu), puberty functions, anniversaries, corporate events, school annual days and temple functions, and also provides stage and flower decoration, lighting and sound, DJ, entertainment, photography, bridal makeup, catering and event furniture.

Key facts:
- Service area: all of Chennai and nearby suburbs, including <?= $areas ?>.
- Phone / WhatsApp: <?= $b['phone_display'] ?> · Email: <?= $b['email'] ?>

- Website: <?= SITE_URL ?>/
- Prices below are starting prices in Indian Rupees (INR). Final prices vary with requirements: venue size, flowers (fresh or artificial), design, date and location. A written, itemised quote is given before booking.
- Full price list: <?= abs_url('event-decoration-price-list-in-chennai.php') ?>


## Events

<?php foreach ($GLOBALS['NAV_EVENTS'] as $n) echo $line($n) . "\n"; ?>

## Services

<?php foreach ($GLOBALS['NAV_SERVICES'] as $n) echo $line($n) . "\n"; ?>

## Photos & information

- [Decoration photo gallery](<?= abs_url('gallery.php') ?>): real décor photos by event type
- [Wedding décor gallery](<?= abs_url('wedding-gallery.php') ?>)
- [Event decoration price list 2027](<?= abs_url('event-decoration-price-list-in-chennai.php') ?>): all packages and what affects cost
- [About us](<?= abs_url('about-us.php') ?>)
- [Contact & free quote](<?= abs_url('contact-us.php') ?>)
- [Blog: decoration ideas & planning guides](<?= abs_url('blogs.php') ?>)

## Optional

- Area pages follow the pattern <?= SITE_URL ?>/wedding-planners-in-{area}.php, for example <?= abs_url('wedding-planners-in-anna-nagar.php') ?>

- [Sitemap](<?= abs_url('sitemap.xml') ?>)
