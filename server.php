<?php
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
// Real files in public/ (CSS, logo, etc.) are served directly
if ($path !== '/' && is_file(__DIR__.'/public'.$path)) {
    return false;
}
// Everything else, including /storage/..., goes to Laravel
require __DIR__.'/public/index.php';
