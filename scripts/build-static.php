<?php
/**
 * Build the static GitHub Pages export into docs/.
 *
 * Requirements: local XAMPP MySQL with getradecom_db imported (same as the site).
 * Run: php scripts/build-static.php
 *
 * Every page is rendered by scripts/render.php in a separate PHP process,
 * links are rewritten to .html, and assets are copied alongside.
 */

$root   = dirname(__DIR__);
$docs   = $root . '/docs';
$php    = PHP_BINARY;
$render = __DIR__ . '/render.php';

require $root . '/config/db.php';

$slugs = $pdo->query("SELECT slug FROM products WHERE is_active = 1 ORDER BY id")
    ->fetchAll(PDO::FETCH_COLUMN);

function rrmdir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dir);
}

function copyDir(string $src, string $dst): void
{
    if (!is_dir($src)) {
        return;
    }
    @mkdir($dst, 0777, true);
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($items as $item) {
        $target = $dst . DIRECTORY_SEPARATOR . $items->getSubPathName();
        if ($item->isDir()) {
            @mkdir($target, 0777, true);
        } else {
            @mkdir(dirname($target), 0777, true);
            copy($item->getPathname(), $target);
        }
    }
}

echo "Cleaning docs/ ...\n";
rrmdir($docs);
mkdir($docs, 0777, true);

echo "Copying assets/ ...\n";
copyDir($root . '/assets', $docs . '/assets');
file_put_contents($docs . '/.nojekyll', '');

$routes = [
    ['index.php', 'index.html', ''],
    ['about.php', 'about.html', ''],
    ['products.php', 'products.html', 'category=All'],
    ['products.php', 'products-iphone.html', 'category=iPhone'],
    ['products.php', 'products-mac.html', 'category=Mac'],
    ['products.php', 'products-ipad.html', 'category=iPad'],
    ['products.php', 'products-watch.html', 'category=Watch'],
    ['products.php', 'products-airpods.html', 'category=AirPods'],
    ['products.php', 'products-tv-home.html', 'category=' . rawurlencode('TV & Home')],
    ['services.php', 'services.html', ''],
    ['business.php', 'business.html', ''],
    ['contact.php', 'contact.html', ''],
    ['careers.php', 'careers.html', ''],
    ['achievements.php', 'achievements.html', ''],
];

foreach ($slugs as $slug) {
    $routes[] = ['product-details.php', 'product-' . $slug . '.html', 'slug=' . rawurlencode($slug)];
}

$failed = 0;
foreach ($routes as [$page, $outName, $query]) {
    $outFile = $docs . '/' . $outName;
    // Base64 keeps %/&/spaces out of the shell argument on Windows.
    $encodedQuery = $query === '' ? '' : 'b64:' . base64_encode($query);
    $command = escapeshellarg($php) . ' '
        . escapeshellarg($render) . ' '
        . escapeshellarg($page) . ' '
        . escapeshellarg($outFile) . ' '
        . escapeshellarg($encodedQuery) . ' 2>&1';

    $output = [];
    $code = 0;
    exec($command, $output, $code);

    if ($code !== 0 || !is_file($outFile)) {
        $failed++;
        fwrite(STDERR, "FAILED: {$page} -> {$outName} (exit {$code}) " . implode(' ', $output) . "\n");
        continue;
    }
    echo "built {$outName} (" . filesize($outFile) . " bytes)\n";
}

// Client-side search fallback for the static product listings.
$searchScript = <<<'HTML'
<script>
(function () {
    var params = new URLSearchParams(location.search);
    var q = (params.get('q') || '').trim().toLowerCase();
    var cat = (params.get('category') || '').trim();
    if (!q && (!cat || cat === 'All')) return;
    document.querySelectorAll('article').forEach(function (card) {
        var badge = card.querySelector('span');
        var cardCat = badge ? badge.textContent.trim() : '';
        var matchesQuery = !q || card.textContent.toLowerCase().indexOf(q) !== -1;
        var matchesCategory = !cat || cat === 'All' || cardCat === cat;
        if (!matchesQuery || !matchesCategory) card.style.display = 'none';
    });
})();
</script>
</body>
HTML;

foreach (glob($docs . '/products*.html') as $file) {
    $html = file_get_contents($file);
    $html = str_replace('</body>', $searchScript, $html);
    file_put_contents($file, $html);
}

// Sitemap, robots and a GitHub Pages 404 page.
$baseUrl = 'https://itswayne23.github.io/getradecom-website/';
$sitemapEntries = '';
foreach ($routes as $route) {
    $outName = $route[1];
    if ($outName === '404.html') {
        continue;
    }
    $url = $baseUrl . ($outName === 'index.html' ? '' : $outName);
    $sitemapEntries .= "    <url><loc>" . htmlspecialchars($url, ENT_XML1) . "</loc></url>\n";
}
file_put_contents(
    $docs . '/sitemap.xml',
    "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
    . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
    . $sitemapEntries
    . "</urlset>\n"
);
file_put_contents(
    $docs . '/robots.txt',
    "User-agent: *\nAllow: /\n\nSitemap: {$baseUrl}sitemap.xml\n"
);

$notFound = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Page not found | GE Tradecom Pvt. Ltd.</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/png" href="assets/images/getradecom-logo.png">
<style>
  body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f5f5f7;color:#1d1d1f;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;text-align:center;padding:24px}
  .card{max-width:560px}
  h1{font-size:40px;line-height:1.1;letter-spacing:-0.02em;margin:0 0 12px}
  p{color:#6e6e73;font-size:16px;line-height:1.6;margin:0 0 26px}
  a{display:inline-block;padding:12px 24px;border-radius:999px;background:#0071e3;color:#fff;text-decoration:none;font-size:14px;font-weight:500}
  a:hover{background:#0077ed}
  img{height:36px;width:auto;margin-bottom:22px}
</style>
</head>
<body>
<div class="card">
  <img src="assets/images/getradecom-logo.png" alt="GE Tradecom Pvt. Ltd.">
  <h1>Page not found.</h1>
  <p>The page you were looking for is not part of the GE Tradecom portfolio. Explore our Apple product range or contact our Assam General Trade team.</p>
  <a href="./">Return to portfolio</a>
</div>
</body>
</html>
HTML;
file_put_contents($docs . '/404.html', $notFound);

echo "\nDone. " . count($routes) . " routes, {$failed} failed. Output: docs/\n";
exit($failed === 0 ? 0 : 1);
