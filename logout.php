<?php
// 1. Mulai session yang sedang aktif
session_start();

// 2. Hapus semua data session/login
session_unset();
session_destroy();

// 3. Lempar kembali user ke halaman login (index.php)
header("Location: index.php");
exit;
?>