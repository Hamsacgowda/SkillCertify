<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= SITE_NAME ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (CDN) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3 sticky-top">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center fw-bold fs-5"
           href="<?= BASE_URL ?>index.php?page=home"
           style="color: var(--primary);">

            <img src="<?= BASE_URL ?>assets/images/logo.png"
                 alt="SkillCertify Logo"
                 style="height:40px;"
                 class="me-2">

            SkillCertify
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">

            <ul class="navbar-nav align-items-center gap-lg-4">

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>index.php?page=home"
                       class="nav-link custom-link">
                       Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>index.php?page=courses"
                       class="nav-link custom-link">
                       Certifications
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>index.php?page=about"
                       class="nav-link custom-link">
                       About
                    </a>
                </li>

                <?php if (Auth::check()): ?>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>index.php?page=dashboard"
                           class="btn btn-primary-custom ms-lg-3">
                           Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>index.php?page=logout"
                           class="btn btn-outline-custom ms-lg-2">
                           Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>index.php?page=login"
                           class="btn btn-outline-custom ms-lg-3">
                           Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>index.php?page=register"
                           class="btn btn-primary-custom ms-lg-2">
                           Sign Up
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
