<?php
// Shared bootstrap for HTTP and CLI. No secrets in source control.
foreach (is_file(__DIR__.'/../.env') ? file(__DIR__.'/../.env', FILE_IGNORE_NEW_LINES) : [] as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
    [$key,$value] = explode('=', $line, 2);
    if (preg_match('/^[A-Z][A-Z0-9_]*$/', $key) && getenv($key) === false) putenv($key.'='.trim($value, " \t\n\r\0\x0B\"'"));
}
function env(string $key, string $default = ''): string { $v=getenv($key); return $v===false?$default:$v; }
date_default_timezone_set('Asia/Ho_Chi_Minh');
ini_set('display_errors','0'); ini_set('log_errors','1');
set_exception_handler(function(Throwable $e) {
    $ref=bin2hex(random_bytes(6));
    error_log('Application error '.$ref.' '.get_class($e));
    http_response_code(500); echo 'Không thể xử lý yêu cầu. Mã hỗ trợ: '.$ref;
});
if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'self'");
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store');
    ini_set('session.use_strict_mode','1'); ini_set('session.use_only_cookies','1');
    session_set_cookie_params(['httponly'=>true,'secure'=>env('APP_ENV')==='production' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off'),'samesite'=>'Lax','path'=>'/']);
    if(session_status()!==PHP_SESSION_ACTIVE) session_start();
}
