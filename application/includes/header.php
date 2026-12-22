<?php
/**
 * Shared Header & Navigation Layout
 * Expected variables before include:
 *   $pageTitle (string)
 *   $activePage (string: home|campuses|courses|register|records|about)
 *   $bgVariant (string: campus|portal)
 */

$pageTitle  = $pageTitle  ?? SITE_NAME;
$activePage = $activePage ?? 'home';
$bgVariant  = $bgVariant  ?? 'campus';
$bgImage    = $bgVariant === 'portal'
    ? 'assets/images/bg-3d-portal.jpg'
    : 'assets/images/bg-3d-campus.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
    <meta name="description" content="Unified college website and student registration portal for Hassan Engineering, Medical, and Science & Degree institutions with 3D background and PHP backend storage.">
    <link rel="stylesheet" href="assets/css/style.css">
    <script>window.PORTAL_CSRF = <?= json_encode(csrf_token()) ?>;</script>
</head>
<body class="theme-dark bg-<?= e($bgVariant) ?>">
    <!-- Interactive 3D Background Stage -->
    <div class="bg-3d-stage" aria-hidden="true">
        <div class="bg-3d-layer" id="bg3dLayer" style="background-image: url('<?= e($bgImage) ?>');"></div>
        <div class="bg-3d-grid"></div>
        <div class="bg-3d-vignette"></div>
        <div class="bg-orb orb-1"></div>
        <div class="bg-orb orb-2"></div>
        <div class="bg-orb orb-3"></div>
    </div>

    <!-- Top Navigation Bar -->
    <header class="site-header" id="siteHeader">
        <div class="container nav-inner">
            <a href="index.php" class="brand" aria-label="<?= e(SITE_NAME) ?> Home">
                <span class="brand-mark">
                    <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" width="32" height="32">
                        <path d="M18 4L33 11.5L18 19L3 11.5L18 4Z" fill="url(#capGrad)" stroke="rgba(255,255,255,0.4)" stroke-width="1"/>
                        <path d="M9 15.5V24C9 24 13 28 18 28C23 28 27 24 27 24V15.5L18 20L9 15.5Z" fill="rgba(59,130,246,0.35)" stroke="#93c5fd" stroke-width="1.2"/>
                        <path d="M31 12.5V23" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="capGrad" x1="3" y1="4" x2="33" y2="19" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#60a5fa"/>
                                <stop offset="1" stop-color="#06b6d4"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong>Hassan Academic</strong>
                    <small>College Registration Portal</small>
                </span>
            </a>

            <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="site-nav" id="siteNav" aria-label="Primary">
                <a href="index.php" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>">Home</a>
                <a href="campuses.php" class="nav-link <?= $activePage === 'campuses' ? 'active' : '' ?>">Campuses</a>
                <a href="courses.php" class="nav-link <?= $activePage === 'courses' ? 'active' : '' ?>">Courses</a>
                <a href="records.php" class="nav-link <?= $activePage === 'records' ? 'active' : '' ?>">Records</a>
                <a href="about.php" class="nav-link <?= $activePage === 'about' ? 'active' : '' ?>">About</a>
                <a href="register.php" class="btn btn-primary btn-nav <?= $activePage === 'register' ? 'active' : '' ?>">Register Now</a>
            </nav>
        </div>
    </header>

    <main class="page-main">
