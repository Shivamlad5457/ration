<?php require_once __DIR__ . '/auth.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ration Distribution System</title>
<link rel="stylesheet" href="../css/style.css">
<script defer src="../js/validation.js"></script>

<style>
     
        </style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <h2>Ration Distribution System</h2>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="beneficiaries.php">Beneficiaries</a>
      <a href="stock.php">Stock</a>
      <a href="distribute.php">Distribute</a>
      <a href="reports.php">Reports</a>
      <a href="logout.php" class="logout">Logout</a>
    </nav>
  </aside>
  <main class="main">
    <header class="topbar">
      <span>Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
    </header>
    <section class="content">
