<?php
session_start();

// Hapus semua session user
session_unset();
session_destroy();

// Redirect ke halaman utama
header("Location: views/home.php");
exit;
