<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// Sesuaikan dengan server Anda
$db = new mysqli('localhost', 'root', '', 'nusatix');
$db->set_charset('utf8mb4');
const ADMIN_PASSWORD = 'admin123';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
$_SESSION['token'] ??= bin2hex(random_bytes(16));
function token_field() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }
function cek_token() {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) exit('Sesi tidak valid. Muat ulang halaman.');
}
function kepala($judul) {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . e($judul) . ' | NusaTix</title><link rel="stylesheet" href="style.css"></head><body>'
       . '<header><a href="index.php"><b>NusaTix</b></a><a href="admin.php">Admin</a></header><main><h1>' . e($judul) . '</h1>';
}
function kaki() { echo '</main></body></html>'; }
