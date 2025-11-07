<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Sales / Reports</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  
  <style>
    :root {
      --bg-light: #F6EFE6;
      --brand-dark: #6D2E24;
      --brand-border: #5A251E;
      --input-light: #ECE0D1;
    }
    
    *{
      box-sizing:border-box;
      margin: 0;
      padding: 0;
    }
    
    body{
      font-family:'Fredoka One',cursive;
      background: var(--bg-light);
      color: var(--brand-dark);
      overflow-x:hidden;
    }

    /* ===== TOP BAR (from previous code) ===== */
    .top-bar{
      width:100%;
      background: var(--brand-dark);
      border-bottom:3px solid var(--brand-border);
      overflow:hidden;
      padding:6px 0;
      position:fixed;
      top:0;
      left:0;
      z-index:1001;
      pointer-events:none;
      height:40px;
    }
    .scroller-wrap{ overflow:hidden; width:100%; height:40px; }
    .scroller{
      display:flex; gap:24px; align-items:center;
      animation:scroll-left 60s linear infinite; will-change:transform;
      padding:0 12px; height:40px;
    }
    .pair{
      display:flex; gap:6px; align-items:center; color: var(--bg-light);
      font-size:0.7rem; font-weight:700; white-space:nowrap;
      animation:pair-bounce 3.6s ease-in-out infinite;
    }
    .pair img{
      width:16px;height:16px;object-fit:contain;
      animation:cookie-spin 4s linear infinite;
    }
    @keyframes scroll-left{ 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
    @keyframes pair-bounce{ 0%,100%{transform:translateY(0)} 50%{transform:translateY(-4px)} }
    @keyframes cookie-spin{ 0%{transform:rotate(0deg)} 100%{transform:rotate(360deg)} }
    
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

    .sidebar-nav ul {
      list-style: none;
    }
    
    .sidebar-nav li {
      margin-bottom: 10px;
    }
    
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
    
    /* ===== NEW: Summary Boxes ===== */
    .summary-boxes {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }
    
    .summary-card {
      background: var(--brand-dark);
      color: var(--bg-light);
      padding: 20px 25px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      font-size: 1.3rem;
      font-weight: 700;
    }
    
    /* ===== GENERIC DATA TABLE STYLES ===== */
    .data-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }
    
    .data-table th,
    .data-table td {
        text-align: left;
        padding: 20px 15px;
        border-right: 2px solid var(--brand-dark);
    }
    
    .data-table th:first-child,
    .data-table td:first-child {
        padding-left: 0;
    }
    
    .data-table th:last-child,
    .data-table td:last-child {
        border-right: none;
    }
    
    .data-table thead tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .data-table tbody tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .data-table th {
        font-size: 0.9rem;
        text-transform: uppercase;
        color: var(--brand-dark);
    }
    
    .data-table td {
        font-size: 1rem;
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
      }
      .main-header h1 {
        font-size: 2.2rem;
      }
      .data-table th,
      .data-table td {
        padding: 15px 10px;
      }
    }
    
    @media (max-width: 768px) {
      .dashboard-container {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        min-height: auto;
      }
      .main-content {
        padding: 20px;
      }
      .main-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
    }

  </style>
</head>
<body>

  <div class="top-bar">
    <div class="scroller-wrap">
      <div class="scroller">
        </div>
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
          <li><a href="<?= base_url('AdminHomePage'); ?>">Home</a></li>
          <li ><a href="<?= base_url('AdminMenuManagement'); ?>">Menu Management</a></li>
          <li ><a href="<?= base_url('AdminUserManagement'); ?>">User Management</a></li>
          <li><a href="<?= base_url('AdminTransaction'); ?>">Transaction Records</a></li>
          <li class="active"><a href="<?= base_url('AdminSalesReport'); ?>">Sales / Reports</a></li>
          <li><a href="<?= base_url('AdminSetting'); ?>">Settings</a></li>
        </ul>
      </nav>
    </aside>
    
    <main class="main-content">
      
      <header class="main-header">
        <h1>Sales/Reports</h1>
      </header>
      
      <div class="summary-boxes">
        <div class="summary-card">
          Total Sales Today: ₱<?= number_format((float)($totalSalesToday ?? 0), 2) ?>
        </div>
        <div class="summary-card">
          Total Refunds Today: ₱<?= number_format((float)($totalRefundsToday ?? 0), 2) ?>
        </div>
        <div class="summary-card">
          Cancellation Compensation Today: ₱<?= number_format((float)($totalCompensationToday ?? 0), 2) ?>
        </div>
        <div class="summary-card">
          Total Orders Today: <?= (int)($totalOrdersToday ?? 0) ?>
        </div>
      </div>
      
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Customer</th>
              <th>Income</th>
              <th>Refunds</th>
              <th>Compensation</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($dailySummaries)): ?>
              <?php foreach ($dailySummaries as $summary): ?>
                <tr>
                  <td><?= esc($summary['order_date'] ?? '') ?></td>
                  <td><?= esc($summary['total_customers'] ?? 0) ?></td>
                  <td>₱<?= number_format((float)($summary['total_income'] ?? 0), 2) ?></td>
                  <td>₱<?= number_format((float)($summary['total_refunds'] ?? 0), 2) ?></td>
                  <td>₱<?= number_format((float)($summary['total_compensation'] ?? 0), 2) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5">No sales data available.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      
    </main>
    
  </div>
  
  <script>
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