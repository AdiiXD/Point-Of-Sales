<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Sederhana</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar no-print">
        <h2>🛒 POS Sederhana</h2>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php">Dashboard</a>
                <a href="merchant.php">Merchant</a>
                <a href="warehouse.php">Warehouse</a>
                <a href="sales.php">Sales</a>
                <a href="stock_monitor.php">📦 Monitoring Stok</a>
                <a href="sales_journal.php">📖 Jurnal Penjualan</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container no-print">