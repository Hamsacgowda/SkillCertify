<?php
require_once 'core/Auth.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= SITE_NAME ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-certificate me-2"></i> SkillCertify
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if (Auth::check()): ?>
                        <?php if (Auth::user()['role'] === 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=admin_dashboard">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=admin_courses">Courses</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=admin_quizzes">Quizzes</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=admin_users">Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=admin_payments">Payments</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarReports" role="button" data-bs-toggle="dropdown">Reports</a>
                                <ul class="dropdown-menu dropdown-menu-dark">
                                    <li><a class="dropdown-item" href="index.php?page=admin_results">Quiz Attempts</a></li>
                                    <li><a class="dropdown-item" href="index.php?page=admin_certificates">Issued Certificates</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=courses">Courses</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=quizzes">Quizzes</a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=certificates">Certificates</a></li>
                        <?php endif; ?>
                        <li class="nav-item ms-lg-3">
                            <a href="index.php?page=logout" class="btn btn-danger btn-sm rounded-pill px-4">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=login">Login</a></li>
                        <li class="nav-item ms-lg-3">
                            <a href="index.php?page=register" class="btn btn-success btn-sm rounded-pill px-4">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
    </div>
</nav>
