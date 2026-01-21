<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Nutrition Office - Cabuyao'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button id="menu-toggle" class="menu-toggle" aria-label="Toggle menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-section">
                <div class="logo-images">
                    <img src="assets/images/logo1.png" alt="Logo 1" class="logo-img logo-1">
                    <img src="assets/images/logo2.png" alt="Logo 2" class="logo-img logo-2">
                </div>
                <h1>Nutrition Office</h1>
                <p>City of Cabuyao, Laguna</p>
            </div>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li>
                    <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="household_form.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'household_form.php' ? 'active' : ''; ?>">
                        <span class="nav-icon">🏠</span>
                        <span class="nav-text">Household Profile</span>
                    </a>
                </li>
                <li>
                    <a href="summary_form.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'summary_form.php' ? 'active' : ''; ?>">
                        <span class="nav-icon">📋</span>
                        <span class="nav-text">Survey Summary</span>
                    </a>
                </li>
                <li>
                    <a href="view_households.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view_households.php' ? 'active' : ''; ?>">
                        <span class="nav-icon">👁️</span>
                        <span class="nav-text">View Households</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <main class="container">