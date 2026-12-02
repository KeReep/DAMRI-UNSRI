<?php

session_start();
require_once __DIR__ . '/../config/database.php';

$loginPage = '../../frontend/loginPage.php';

function backWithError(string $msg, string $page): void {
    $_SESSION['flash_error'] = $msg;
    header("Location: $page");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $loginPage"); 
    exit;
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if ($email === '' || $pass === '') {
    backWithError('Email dan password wajib diisi.', $loginPage);
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

// Cek password user
$passwordValid = false;

if ($user) {
    $stored   = $user['password'];
    $sudahHash = password_get_info($stored)['algo'] !== null;

    if ($sudahHash) {
        // Akun normal: password sudah berupa hash
        $passwordValid = password_verify($pass, $stored);
        if ($passwordValid && password_needs_rehash($stored, PASSWORD_DEFAULT)) {
            $upd = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $upd->execute([password_hash($pass, PASSWORD_DEFAULT), $user['id']]);
        }
    } else {
        // Akun yang didaftarkan manual di database dengan password teks biasa.
        // Kalau cocok, langsung ubah jadi hash supaya tidak tersimpan polos lagi.
        $passwordValid = hash_equals($stored, $pass);
        if ($passwordValid) {
            $upd = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $upd->execute([password_hash($pass, PASSWORD_DEFAULT), $user['id']]);
        }
    }
}

if (!$passwordValid) {
    backWithError('Email atau password salah.', $loginPage);
}

// Ganti session id
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['nama']    = $user['nama'];
$_SESSION['role']    = $user['role'];

// Arahkan sesuai role: supir ke dashboard supir, mahasiswa ke beranda
if ($user['role'] === 'driver') {
    header('Location: ../../frontend/dashboardSupir.php');
} else {
    header('Location: ../../frontend/index.php');
}
exit;