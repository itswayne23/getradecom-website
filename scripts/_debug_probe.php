<?php
require __DIR__ . '/../app/includes/bootstrap.php';
echo 'db=' . $pdo->query('SELECT DATABASE() d')->fetch()['d'] . PHP_EOL;
$sql = "SELECT id, slug, name FROM products WHERE is_featured = 1 AND is_active = 1 ORDER BY FIELD(slug, 'iphone-duo','iphone-18-pro-max','iphone-18-pro','macbook-neo','imac','ipad-pro','apple-watch-ultra-4','airpods-5','apple-homeview'), id ASC LIMIT 9";
foreach ($pdo->query($sql) as $r) {
    echo $r['id'] . "\t" . $r['slug'] . "\t" . $r['name'] . PHP_EOL;
}
echo 'featured=' . $pdo->query('SELECT COUNT(*) c FROM products WHERE is_featured=1 AND is_active=1')->fetch()['c'] . PHP_EOL;
require __DIR__ . '/../app/includes/ui-helpers.php';
$root = dirname(__DIR__) . '/public/';
$missing = 0;
foreach ($pdo->query('SELECT slug, image_url, colors FROM products WHERE is_active=1') as $r) {
    $imgs = get_product_color_images($r['slug']);
    if (!$imgs && !empty($r['image_url']) && !is_file($root . $r['image_url'])) {
        echo "MISSING url {$r['slug']} {$r['image_url']}\n";
        $missing++;
    }
    foreach ($imgs as $color => $path) {
        if (!is_file($root . $path)) {
            echo "MISSING color {$r['slug']} {$color} {$path}\n";
            $missing++;
        }
    }
    if (!$imgs && empty($r['image_url'])) {
        echo "NO IMAGE {$r['slug']}\n";
    }
}
echo "missing_files={$missing}\n";
foreach ($pdo->query('SELECT category, is_active, COUNT(*) c FROM products GROUP BY category, is_active ORDER BY category') as $r) {
    echo $r['category'] . " active=" . $r['is_active'] . " n=" . $r['c'] . "\n";
}
