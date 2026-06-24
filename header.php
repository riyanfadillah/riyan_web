<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Nusantara Teknologi - Company Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="nav-container">
        <div class="nav-logo">
            <span class="logo-icon">⬡</span>
            <span class="logo-text">Nusantara<strong>Tech</strong></span>
        </div>
        <ul class="nav-menu" id="navMenu">
            <li><a href="index.php" class="<?= $current_page=='index.php' ? 'active' : '' ?>">Beranda</a></li>
            <li><a href="about.php" class="<?= $current_page=='about.php' ? 'active' : '' ?>">Tentang Kami</a></li>
            <li><a href="services.php" class="<?= $current_page=='services.php' ? 'active' : '' ?>">Layanan</a></li>
            <li><a href="contact.php" class="<?= $current_page=='contact.php' ? 'active' : '' ?>">Kontak</a></li>
        </ul>
        <button class="nav-toggle" id="navToggle">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
