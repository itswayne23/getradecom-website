<?php
/**
 * Build the static export into docs/ AND generate public/robots.txt & public/sitemap.xml.
 *
 * Uses data/products.json as the build source of truth (no MySQL required in CI).
 * Run: php scripts/build-static.php
 */

$root   = dirname(__DIR__);
$public = $root . '/public';
$docs   = $root . '/docs';
$php    = PHP_BINARY;
$render = __DIR__ . '/render.php';

$productsJson = $root . '/data/products.json';
if (!is_file($productsJson)) {
    fwrite(STDERR, "Missing data/products.json\n");
    exit(1);
}
$products = json_decode(file_get_contents($productsJson), true) ?: [];
$slugs = array_values(array_filter(array_map(static fn($p) => $p['slug'] ?? '', $products)));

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

echo "Copying public/assets/ -> docs/assets/ ...\n";
copyDir($public . '/assets', $docs . '/assets');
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
];

foreach ($slugs as $slug) {
    $routes[] = ['product-details.php', 'product-' . $slug . '.html', 'slug=' . rawurlencode($slug)];
}

$failed = 0;
foreach ($routes as [$page, $outName, $query]) {
    $outFile = $docs . '/' . $outName;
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

// Client-side search fallback for static product listings.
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

// Sitemap, robots.txt for both public/ (PHP host) and docs/ (static export).
$baseUrl = rtrim(getenv('SITE_URL') ?: 'https://getradecom.com', '/') . '/';

$staticSitemapEntries = '';
$phpSitemapEntries = '';
foreach ($routes as [$page, $outName, $query]) {
    $staticUrl = $baseUrl . ($outName === 'index.html' ? '' : $outName);
    $staticSitemapEntries .= "    <url><loc>" . htmlspecialchars($staticUrl, ENT_XML1) . "</loc></url>\n";

    $phpPath = ($page === 'index.php') ? '' : ($query !== '' && $query !== 'category=All' ? "{$page}?{$query}" : $page);
    $phpUrl = $baseUrl . $phpPath;
    $phpSitemapEntries .= "    <url><loc>" . htmlspecialchars($phpUrl, ENT_XML1) . "</loc></url>\n";
}

$robotsContent = "User-agent: *\nAllow: /\n\nSitemap: {$baseUrl}sitemap.xml\n";

file_put_contents(
    $docs . '/sitemap.xml',
    "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$staticSitemapEntries}</urlset>\n"
);
file_put_contents($docs . '/robots.txt', $robotsContent);

file_put_contents(
    $public . '/sitemap.xml',
    "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n{$phpSitemapEntries}</urlset>\n"
);
file_put_contents($public . '/robots.txt', $robotsContent);

$notFound = <<<'HTML'
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Page not found | GE Tradecom Pvt. Ltd.</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/png" href="assets/images/brand/getradecom-logo.png">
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
  <img src="assets/images/brand/getradecom-logo.png" alt="GE Tradecom Pvt. Ltd.">
  <h1>Page not found.</h1>
  <p>The page you were looking for is not part of the GE Tradecom portfolio. Explore our Apple product range or contact our Assam General Trade team.</p>
  <a href="./">Return to portfolio</a>
</div>
</body>
</html>
HTML;
file_put_contents($docs . '/404.html', $notFound);

echo "\nDone. " . count($routes) . " routes, {$failed} failed. Output: docs/ + public/{robots.txt,sitemap.xml}\n";
exit($failed === 0 ? 0 : 1);
