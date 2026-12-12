<?php
/**
 * Front controller for hosts whose web root is the project root.
 *
 * Preferred hosting setup: point DocumentRoot to /public and this file is unused.
 * Fallback setup (shared hosting): root .htaccess rewrites public assets/pages
 * into public/ and sends "/" here, which boots the real public/index.php.
 */
require __DIR__ . '/public/index.php';
