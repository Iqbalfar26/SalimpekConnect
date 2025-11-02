<?php
// --- File: logout.php ---

// Mulai session
session_start();

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Redirect ke halaman utama
header("Location: index.php");
exit();
?>