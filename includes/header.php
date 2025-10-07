<?php
// Shared header include for Charusat Travel
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Charusat Travel</title>
    <meta name="description" content="Charusat Travel - Your trusted travel agency for tours, bookings, and adventures.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/k/assets/css/styles.css">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/k/index.php" class="logo" aria-label="Charusat Travel Home">
                <img src="/k/assets/img/logo.svg" alt="Charusat Travel logo" onerror="this.style.display='none'">
                <span>Charusat Travel</span>
            </a>
            <button class="nav-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="Toggle navigation">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
            <nav id="primary-nav" class="primary-nav" aria-label="Primary">
                <ul>
                    <li><a href="/k/index.php">Home</a></li>
                    <li><a href="/k/about.php">About</a></li>
                    <li><a href="/k/destinations.php">Destinations</a></li>
                    <li><a href="/k/tours.php">Tours</a></li>
                    <li><a href="/k/events.php">Events</a></li>
                    <li><a href="/k/contact.php">Contact</a></li>
                    <li><a href="/k/faq.php">FAQ</a></li>
                    <li class="has-submenu">
                        <a href="/k/login.php">Account</a>
                        <ul class="submenu" aria-label="Account submenu">
                            <li><a href="/k/login.php">Login</a></li>
                            <li><a href="/k/register.php">Register</a></li>
                            <li><a href="/k/dashboard.php">Dashboard</a></li>
                            <li><a href="/k/profile.php">Profile</a></li>
                        </ul>
                    </li>
                    <li class="highlight"><a href="/k/admin.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main id="main" class="site-main container">

