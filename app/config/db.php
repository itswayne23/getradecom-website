<?php
/**
 * Database bootstrap — loads configuration from project-root .env (outside public/).
 * During static CLI builds (STATIC_BUILD=1), falls back to data/products.json if MySQL is unavailable.
 */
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

$host    = getenv('DB_HOST') ?: 'localhost';
$port    = getenv('DB_PORT') ?: '3306';
$db      = getenv('DB_NAME') ?: 'getradecom_db';
$user    = getenv('DB_USER') ?: 'root';
$pass    = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';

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
