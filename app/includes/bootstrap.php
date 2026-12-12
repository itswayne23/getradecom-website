<?php
/**
 * Application bootstrap — site configuration, CSRF helpers, and strict .env-only PDO connection.
 * During static CLI builds (STATIC_BUILD=1), falls back to data/products.json when MySQL is unavailable.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'GE Tradecom Pvt. Ltd.');
define('SITE_SHORT', 'getradeCom');
define('SITE_TAGLINE', 'Apple Authorised General Trade (GT) Distributor — Assam');
define('OFFICIAL_PHONE', '+91 60020 91639');
define('OFFICIAL_WHATSAPP', '916002091639');        // Country code + number, no +
define('OFFICIAL_EMAIL', 'hr@getradecom.in');
define('OFFICIAL_ADDRESS', '4th Floor, Bordoichilla (K), G.S. Road, Bhangaghar, Guwahati, Kamrup, Assam 781005, IN');
// Hidden until the updated address is finalized. Set to true to show it again.
define('SHOW_OFFICIAL_ADDRESS', false);
define('OFFICIAL_HOURS', 'Monday - Saturday, 9:00 AM - 6:00 PM');
define('TERRITORY', 'Assam, India');

// CSRF Token Helper
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
    }
}

if (!function_exists('e')) {
    function e(?string $str): string {
        return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('load_products_fallback')) {
    function load_products_fallback(): array {
        $jsonFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'products.json';
        if (!is_file($jsonFile) || !is_readable($jsonFile)) {
            return [];
        }
        return json_decode((string)file_get_contents($jsonFile), true) ?: [];
    }
}

// Load .env strictly from project root (outside public/)
$envFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$key, $val] = explode('=', $trimmed, 2);
        $key = trim($key);
        $val = trim($val);
        if ((str_starts_with($val, '"') && str_ends_with($val, '"')) || (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
            $val = substr($val, 1, -1);
        }
        if ($key !== '' && getenv($key) === false) {
            putenv("{$key}={$val}");
            $_ENV[$key] = $val;
        }
    }
}

if (getenv('STATIC_BUILD') === '1') {
    $jsonFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'products.json';
    $productsData = is_file($jsonFile) ? (json_decode(file_get_contents($jsonFile), true) ?: []) : [];

    $pdo = new class($productsData) {
        private array $products;
        public function __construct(array $products) { $this->products = $products; }
        public function query(string $sql) { return $this->filterRows($sql, []); }
        public function prepare(string $sql) {
            $self = $this;
            return new class($self, $sql) {
                private $db;
                private string $sql;
                private array $rows = [];
                public function __construct($db, string $sql) { $this->db = $db; $this->sql = $sql; }
                public function execute(array $params = []): bool {
                    $this->rows = $this->db->filterRows($this->sql, $params)->fetchAll();
                    return true;
                }
                public function fetchAll(int $mode = 0): array {
                    if ($mode === PDO::FETCH_COLUMN) {
                        return array_values(array_map(static fn($r) => reset($r), $this->rows));
                    }
                    return $this->rows;
                }
                public function fetch() { return $this->rows[0] ?? false; }
                public function fetchColumn() {
                    $first = $this->rows[0] ?? null;
                    return is_array($first) ? reset($first) : $first;
                }
            };
        }
        public function filterRows(string $sql, array $params) {
            $rows = $this->products;
            if (stripos($sql, 'WHERE is_featured = 1') !== false) {
                $rows = array_values(array_filter($rows, static fn($r) => (int)($r['is_featured'] ?? 0) === 1));
            }
            if (isset($params[':slug'])) {
                $rows = array_values(array_filter($rows, static fn($r) => ($r['slug'] ?? '') === $params[':slug']));
            }
            $catFilter = $params[':category'] ?? $params[':cat'] ?? null;
            if ($catFilter !== null) {
                $rows = array_values(array_filter($rows, static fn($r) => ($r['category'] ?? '') === $catFilter));
            }
            if (isset($params[':id'])) {
                $rows = array_values(array_filter($rows, static fn($r) => (int)($r['id'] ?? 0) !== (int)$params[':id']));
            }
            if (stripos($sql, 'LIMIT 3') !== false) {
                $rows = array_slice($rows, 0, 3);
            }
            return new class($rows) {
                private array $rows;
                public function __construct(array $rows) { $this->rows = $rows; }
                public function fetchAll(int $mode = 0): array {
                    if ($mode === PDO::FETCH_COLUMN) {
                        return array_values(array_map(static fn($r) => reset($r), $this->rows));
                    }
                    return $this->rows;
                }
                public function fetch() { return $this->rows[0] ?? false; }
                public function fetchColumn() {
                    $first = $this->rows[0] ?? null;
                    return is_array($first) ? reset($first) : $first;
                }
            };
        }
    };
    return;
}

// Strictly require database credentials from .env / environment variables (no hardcoded fallbacks)
$requiredEnv = ['DB_HOST', 'DB_NAME', 'DB_USER'];
foreach ($requiredEnv as $var) {
    $val = $_ENV[$var] ?? getenv($var);
    if ($val === false || trim((string)$val) === '') {
        error_log("GE Tradecom DB config error: missing required .env variable {$var}");
        http_response_code(503);
        die('Service temporarily unavailable. Please try again later.');
    }
}

$passEnv = $_ENV['DB_PASS'] ?? getenv('DB_PASS');
if ($passEnv === false) {
    error_log('GE Tradecom DB config error: missing required .env variable DB_PASS');
    http_response_code(503);
    die('Service temporarily unavailable. Please try again later.');
}

$host    = (string)($_ENV['DB_HOST'] ?? getenv('DB_HOST'));
$port    = (string)(($_ENV['DB_PORT'] ?? getenv('DB_PORT')) ?: '3306');
$db      = (string)($_ENV['DB_NAME'] ?? getenv('DB_NAME'));
$user    = (string)($_ENV['DB_USER'] ?? getenv('DB_USER'));
$pass    = (string)$passEnv;
$charset = (string)(($_ENV['DB_CHARSET'] ?? getenv('DB_CHARSET')) ?: 'utf8mb4');

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log('GE Tradecom DB connection failed: ' . $e->getMessage());
    http_response_code(503);
    die('Service temporarily unavailable. Please try again later.');
}
