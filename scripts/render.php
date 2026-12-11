<?php
/**
 * Render a single PHP page to a static HTML file for the GitHub Pages export.
 *
 * Usage: php scripts/render.php <page.php> <out.html> [query]
 * Example: php scripts/render.php products.php docs/products-mac.html "category=Mac"
 *
 * Runs in its own process so each page gets a fresh require_once/session state,
 * then rewrites .php links to their static .html equivalents.
 */

$root   = dirname(__DIR__);
$public = $root . '/public';
$page   = $argv[1] ?? '';
$out    = $argv[2] ?? '';
$query  = $argv[3] ?? '';

if ($page === '' || $out === '') {
    fwrite(STDERR, "Usage: php render.php <page.php> <out.html> [query]\n");
    exit(2);
}

putenv('STATIC_BUILD=1');
chdir($public);

$_GET = [];
if ($query !== '') {
    // Query is passed base64-encoded so Windows' escapeshellarg() cannot
    // mangle percent signs in URL-encoded values (e.g. "TV %26 Home").
    if (str_starts_with($query, 'b64:')) {
        $decoded = base64_decode(substr($query, 4), true);
        if ($decoded !== false && $decoded !== '') {
            parse_str($decoded, $_GET);
        }
    } else {
        parse_str($query, $_GET);
    }
}

$_SERVER['PHP_SELF'] = '/' . $page;
$_SERVER['SCRIPT_NAME'] = '/' . $page;
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_URI'] = '/' . $page . ($query !== '' ? '?' . $query : '');
$_SERVER['DOCUMENT_ROOT'] = $public;
$_SERVER['HTTPS'] = '';

ini_set('display_errors', '0');
ini_set('html_errors', '0');
error_reporting(E_ALL);

ob_start();
try {
    require $public . '/' . $page;
} catch (Throwable $e) {
    ob_end_clean();
    fwrite(STDERR, "Render failed for {$page}: " . $e->getMessage() . "\n");
    exit(1);
}
$html = ob_get_clean();

$html = rewrite_links($html);

if (file_put_contents($out, $html) === false) {
    fwrite(STDERR, "Cannot write {$out}\n");
    exit(1);
}

echo strlen($html);

/**
 * Rewrite dynamic PHP URLs to the static file layout used by docs/.
 */
function rewrite_links(string $html): string
{
    // Static hosting has no PHP backend: disable the enquiry endpoint gracefully.
    $html = str_replace(
        'action="api/submit-enquiry.php"',
        'action="#" onsubmit="alert(\'This is a static GitHub Pages preview. Please email hr@getradecom.in or WhatsApp +91 60020 91639 to submit your enquiry.\'); return false;"',
        $html
    );

    // Visible notice on the static export so visitors know forms are inactive.
    $notice = '<div class="static-preview-notice" role="status" style="background:#fff8e6;border-bottom:1px solid #f0d58c;color:#6b4d00;font-size:13px;line-height:1.5;padding:10px 16px;text-align:center">'
        . 'This is a static preview. Online forms are disabled &mdash; please email '
        . '<a href="mailto:hr@getradecom.in" style="color:#0071e3;text-decoration:underline">hr@getradecom.in</a> or '
        . '<a href="https://wa.me/916002091639" style="color:#0071e3;text-decoration:underline">WhatsApp +91 60020 91639</a>.'
        . '</div>';
    $html = preg_replace('#<body([^>]*)>#', '<body$1>' . $notice, $html, 1);

    // product-details.php?slug=xxx -> product-xxx.html
    $html = preg_replace_callback(
        '#product-details\.php\?slug=([A-Za-z0-9._-]+)#',
        static fn(array $m): string => 'product-' . $m[1] . '.html',
        $html
    );

    // Client-side compare modal builds this URL in JavaScript.
    $html = str_replace(
        'product-details.php?slug=${encodeURIComponent(p.slug)}',
        'product-${encodeURIComponent(p.slug)}.html',
        $html
    );

    // products.php?category=xxx -> one static listing page per category.
    $categoryFiles = [
        'All'       => 'products.html',
        'iPhone'    => 'products-iphone.html',
        'Mac'       => 'products-mac.html',
        'iPad'      => 'products-ipad.html',
        'Watch'     => 'products-watch.html',
        'AirPods'   => 'products-airpods.html',
        'TV & Home' => 'products-tv-home.html',
    ];

    $html = preg_replace_callback(
        '#products\.php\?category=([^"\'&<>\s]+)#',
        static function (array $m) use ($categoryFiles): string {
            $category = urldecode($m[1]);
            return $categoryFiles[$category] ?? 'products.html';
        },
        $html
    );

    // Remaining top-level .php pages -> .html (keeps #anchors intact).
    $html = preg_replace(
        '#\b(index|about|services|business|contact|careers|achievements|products|product-details)\.php\b#',
        '$1.html',
        $html
    );

    return $html;
}
