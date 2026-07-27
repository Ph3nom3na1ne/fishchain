<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$currentRole = $_SESSION['user_role'] ?? 'Guest';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FishChain System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/fishchain/dashboard.php">🐟 FishChain</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/fishchain/dashboard.php">Dashboard</a>
                </li>
                
                <!-- Show Procurement Link to Supplier & Admin -->
                <?php if (in_array(strtolower($currentRole), ['supplier', 'admin'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-info" href="/fishchain/procurement.php">Procurement</a>
                    </li>
                <?php endif; ?>

                <!-- Show Transporter Link to Transporter & Admin -->
                <?php if (in_array(strtolower($currentRole), ['transporter', 'admin'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-warning" href="/fishchain/logistics.php">Transporter</a>
                    </li>
                <?php endif; ?>

                <!-- Shared Views -->
                <li class="nav-item">
                    <a class="nav-link" href="/fishchain/inventory.php">Inventory</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/fishchain/sales.php">Sales</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">
                    <?= htmlspecialchars($_SESSION['full_name'] ?? ''); ?> 
                    <span class="badge bg-primary ms-1"><?= htmlspecialchars($currentRole); ?></span>
                </span>
                <a href="/fishchain/auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container pb-5">