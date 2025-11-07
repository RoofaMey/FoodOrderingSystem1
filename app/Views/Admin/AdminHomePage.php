<?php
$totalSalesToday = $totalSalesToday ?? 0;
$totalOrdersToday = $totalOrdersToday ?? 0;
$totalRefundsToday = $totalRefundsToday ?? 0;
$totalCancellationsToday = $totalCancellationsToday ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Admin Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  <style>
    :root {
      --bg-light: #F6EFE6;
      --brand-dark: #6D2E24;
      --brand-border: #5A251E;
      --btn-red: #E55858;
      --btn-red-hover: #D94B4B;
    }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Fredoka One', cursive;
      background: var(--bg-light);
      color: var(--brand-dark);
      overflow-x: hidden;
    }

    /* ===== TOP BAR ===== */
    .top-bar {
      width: 100%;
      background: var(--brand-dark);
      border-bottom: 3px solid var(--brand-border);
      overflow: hidden;
      padding: 6px 0;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1001;
      pointer-events: none;
      height: 40px;
    }
    .scroller-wrap { overflow: hidden; width: 100%; height: 40px; }
    .scroller {
      display: flex;
      gap: 24px;
      align-items: center;
      animation: scroll-left 60s linear infinite;
      will-change: transform;
      padding: 0 12px;
      height: 40px;
    }
    .pair {
      display: flex;
      gap: 6px;
      align-items: center;
      color: var(--bg-light);
      font-size: 0.7rem;
      font-weight: 700;
      white-space: nowrap;
      animation: pair-bounce 3.6s ease-in-out infinite;
    }
    .pair img {
      width: 16px;
      height: 16px;
      object-fit: contain;
      animation: cookie-spin 4s linear infinite;
    }
    @keyframes scroll-left { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
    @keyframes pair-bounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-4px)} }
    @keyframes cookie-spin { 0%{transform:rotate(0deg)} 100%{transform:rotate(360deg)} }

    /* ===== DASHBOARD LAYOUT ===== */
    .dashboard-container {
      display: flex;
      margin-top: 40px;
      min-height: calc(100vh - 40px);
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width: 280px;
      background: var(--brand-dark);
      color: var(--bg-light);
      padding: 25px;
      flex-shrink: 0;
    }
    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 15px;
      padding-bottom: 20px;
      margin-bottom: 20px;
      border-bottom: 2px solid rgba(246, 239, 230, 0.2);
    }
    .sidebar-logo img {
      width: 40px;
      height: 40px;
    }
    .sidebar-logo h2 {
      margin: 0;
      font-size: 1.5rem;
    }
    .sidebar-nav ul { list-style: none; }
    .sidebar-nav li { margin-bottom: 10px; }
    .sidebar-nav a {
      display: block;
      text-decoration: none;
      color: var(--bg-light);
      font-size: 1.1rem;
      padding: 15px 20px;
      border-radius: 10px;
      transition: background-color 0.2s ease;
    }
    .sidebar-nav a:hover {
      background-color: rgba(246, 239, 230, 0.1);
    }
    .sidebar-nav li.active a {
      background-color: var(--bg-light);
      color: var(--brand-dark);
      font-weight: 700;
    }

    /* ===== MAIN CONTENT ===== */
    .main-content {
      flex-grow: 1;
      padding: 40px;
    }
    .main-header {
      margin-bottom: 40px;
    }
    .main-header h1 {
      margin: 0;
      font-size: 2.8rem;
    }

    /* ===== SUMMARY GRID ===== */
    .summary-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
    }
    .summary-card {
      background: var(--brand-dark);
      color: var(--bg-light);
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      text-align: center;
    }
    .summary-card h3 {
      font-size: 1.4rem;
      margin-bottom: 10px;
    }
    .summary-card p {
      font-size: 2rem;
      font-weight: bold;
      margin: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
      .sidebar { width: 220px; }
      .main-header h1 { font-size: 2.2rem; }
      .summary-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
      .dashboard-container { flex-direction: column; }
      .sidebar { width: 100%; min-height: auto; }
      .main-content { padding: 20px; }
    }
  </style>
</head>
<body>
  <div class="top-bar">
    <div class="scroller-wrap">
      <div class="scroller"></div>
    </div>
  </div>

  <div class="dashboard-container">
    <aside class="sidebar">
      <div class="sidebar-logo">
        <img src="images/cookieLogo.png" alt="Logo">
        <h2>Dessert Delight</h2>
      </div>

      <nav class="sidebar-nav">
        <ul>
          <li class="active"><a href="<?= base_url('AdminHomePage'); ?>">Home</a></li>
          <li><a href="<?= base_url('AdminMenuManagement'); ?>">Menu Management</a></li>
          <li><a href="<?= base_url('AdminUserManagement'); ?>">User Management</a></li>
          <li><a href="<?= base_url('AdminTransaction'); ?>">Transaction Records</a></li>
          <li><a href="<?= base_url('AdminSalesReport'); ?>">Sales / Reports</a></li>
          <li><a href="<?= base_url('AdminSetting'); ?>">Settings</a></li>
        </ul>
      </nav>
    </aside>

    <main class="main-content">
      <header class="main-header">
        <h1>Home Dashboard</h1>
      </header>

      <div class="summary-grid">
        <div class="summary-card">
          <h3>Total Sales Today</h3>
          <p>₱<?= number_format((float) $totalSalesToday, 2) ?></p>
        </div>

        <div class="summary-card">
          <h3>Total Orders Today</h3>
          <p><?= number_format((int) $totalOrdersToday) ?></p>
        </div>

        <div class="summary-card">
          <h3>Total Refunds Today</h3>
          <p>₱<?= number_format((float) $totalRefundsToday, 2) ?></p>
        </div>

        <div class="summary-card">
          <h3>Total Cancellations Today</h3>
          <p><?= number_format((int) $totalCancellationsToday) ?></p>
        </div>
      </div>
    </main>
  </div>

  <script>
    // --- Scroller Script ---
    const scroller = document.querySelector('.scroller');
    if (scroller) {
      let pairsHTML = '';
      for (let i = 0; i < 40; i++) {
        pairsHTML += `<div class="pair"><img src="images/cookieLogo.png" alt="cookie"><span>Yummy Delight</span></div>`;
      }
      scroller.innerHTML = pairsHTML + pairsHTML;
    }
  </script>
</body>
</html>
