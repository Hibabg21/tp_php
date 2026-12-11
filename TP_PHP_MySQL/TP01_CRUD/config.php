<?php
session_start();
$env = @parse_ini_file(__DIR__ . '/../.env') ?: [];
function db(): PDO {
    static $p;
    global $env;
    return $p ??= new PDO('mysql:host='.($env['DB_HOST'] ?? 'localhost').';dbname='.($env['DB_NAME'] ?? 'tp_php').';charset=utf8mb4', $env['DB_USER'] ?? 'root', $env['DB_PASS'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function post(string $k): string { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) {
    http_response_code(403);
    exit('Requête refusée : rechargez la page (ou fichier trop volumineux).');
}
function top(string $t): void {
    echo '<!doctype html><html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($t).'</title><link rel="stylesheet" href="style.css"><main><h1>'.e($t).'</h1>';
}