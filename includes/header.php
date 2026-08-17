<?php require_once __DIR__ . "/auth.php"; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? "Inventory System") ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
<aside class="sidebar">
    <div class="brand">📦 <span>Inventory</span></div>
    <nav>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="dashboard.php"?"active":"" ?>" href="dashboard.php">📊 Dashboard</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="products.php"?"active":"" ?>" href="products.php">📦 Products</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="categories.php"?"active":"" ?>" href="categories.php">🏷️ Categories</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="suppliers.php"?"active":"" ?>" href="suppliers.php">🚚 Suppliers</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="purchases.php"?"active":"" ?>" href="purchases.php">🛒 Purchases</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="sales.php"?"active":"" ?>" href="sales.php">💰 Sales</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="transactions.php"?"active":"" ?>" href="transactions.php">🔄 Transactions</a>
        <a class="<?= basename($_SERVER["PHP_SELF"])=="reports.php"?"active":"" ?>" href="reports.php">📈 Reports</a>
    </nav>
    <div class="userbox">
        <b><?= htmlspecialchars($_SESSION["username"]) ?></b>
        <small><?= htmlspecialchars($_SESSION["role"]) ?></small>
        <a href="logout.php">Logout</a>
    </div>
</aside>
<main class="main">
<header class="topbar">
    <div><h1><?= htmlspecialchars($pageTitle ?? "Inventory System") ?></h1><p>Inventory Management System</p></div>
    <div><?= date("F j, Y") ?></div>
</header>
<div class="content">