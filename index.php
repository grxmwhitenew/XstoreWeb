<?php
session_start();
require_once 'core/config.php';

// Simple Router
$page = $_GET['page'] ?? 'home';
$page = str_replace(['..', '/', '\\'], '', $page);

// Header
require_once 'core/header.php';

$file = "pages/$page.php";
if (file_exists($file)) {
    include $file;
} else {
    include 'pages/home.php';
}

// Footer
require_once 'core/footer.php';
?>
