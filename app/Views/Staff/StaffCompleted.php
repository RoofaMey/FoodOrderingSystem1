<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Completed Orders</title>
  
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
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }
    
    .main-header h1 {
      margin: 0;
      font-size: 2.8rem;
    }
    
    .notification-bell {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      color: var(--brand-dark);
      cursor: pointer;
    }

    .notification-badge {
      position: absolute;
      top: -6px;
      right: -8px;
      min-width: 20px;
      padding: 2px 6px;
      border-radius: 999px;
      background: #FF4D4F;
      color: #fff;
      font-size: 0.65rem;
      line-height: 1;
      font-weight: 700;
      text-align: center;
    }
    
    /* ===== ORDERS TABLE STYLES ===== */
    .orders-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }
    
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }
    
    .orders-table th,
    .orders-table td {
        text-align: left;
        padding: 20px 15px;
        border-right: 2px solid var(--brand-dark);
        vertical-align: middle;
    }
    
    .orders-table th:first-child,
    .orders-table td:first-child {
        padding-left: 0;
    }
    
    .orders-table th:last-child,
    .orders-table td:last-child {
        border-right: none;
        text-align: center;
    }
    
    .orders-table thead tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .orders-table tbody tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .orders-table th {
        font-size: 0.9rem;
        text-transform: uppercase;
        color: var(--brand-dark);
    }
    
    .orders-table td {
        font-size: 1rem;
    }

    .orders-table .items-list,
    .orders-table .date-time {
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .btn-action,
    .btn-details {
        display: block;
        padding: 6px 10px;
        border: none;
        border-radius: 5px;
        font-family: 'Fredoka One', cursive;
        font-size: 0.75rem;
        color: var(--bg-light);
        background: var(--brand-dark);
        cursor: pointer;
        width: 120px;
        margin: 5px auto;
        text-align: center;
        text-decoration: none;
    }
    
    .btn-action[disabled],
    .btn-details[disabled] {
      background-color: #A05246;
      opacity: 0.6;
      cursor: not-allowed;
    }

    .btn-details {
        background-color: #A05246;
    }
    
    .btn-action:hover,
    .btn-details:hover {
        opacity: 0.8;
    }
    
    /* ===== NEW: BASE MODAL STYLES ===== */
    .modal-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 2000;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    
    .modal-content {
      background: var(--bg-light);
      color: var(--brand-dark);
      padding: 30px 40px;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.3);
      position: relative;
      max-width: 500px;
      width: 100%;
      font-family: 'Fredoka One', cursive;
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid rgba(109, 46, 36, 0.2);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    
    .modal-header h2 {
        margin: 0;
        font-size: 1.8rem;
    }
    
    .modal-close {
      font-size: 2.5rem;
      color: var(--brand-dark);
      cursor: pointer;
      line-height: 1;
      transition: color 0.2s ease;
    }
    .modal-close:hover { color: #000; }
    
    .modal-info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .modal-info-list li {
        display: flex;
        justify-content: space-between;
        font-size: 1rem;
        padding: 10px 0;
        border-bottom: 1px solid rgba(109, 46, 36, 0.1);
    }
    .modal-info-list li:last-child {
        border-bottom: none;
    }
    .modal-info-list li strong {
        color: var(--brand-dark);
        margin-right: 20px;
    }
    .modal-info-list li span {
        text-align: right;
        font-weight: 500;
    }
    
    /* ===== NEW: Pickup/Receipt Modal Styles ===== */
    .pickup-modal-body,
    .receipt-modal-body {
      text-align: center;
    }
    .pickup-modal-body p,
    .receipt-modal-body p {
      font-size: 1.2rem;
      line-height: 1.5;
      margin-bottom: 25px;
    }
    .modal-btn {
        background-color: var(--brand-dark);
        color: var(--bg-light);
        padding: 14px 40px;
        border: none;
        border-radius: 30px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 15px;
    }
    .modal-btn:hover { background-color: #5A251E; }
    
    #printable-receipt {
      text-align: left;
      font-size: 0.9rem;
      border: 2px dashed var(--brand-dark);
      padding: 20px;
      border-radius: 10px;
      background: #fff;
    }
    #printable-receipt h3 {
      text-align: center;
      margin-bottom: 15px;
    }
    #printable-receipt p {
      font-size: 0.9rem;
      margin-bottom: 8px;
    }

    /* ===== NEW: Print Styles ===== */
    @media print {
      body * {
        visibility: hidden;
      }
      #printable-receipt, #printable-receipt * {
        visibility: visible;
      }
      #printable-receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: none;
        background: #fff;
        font-size: 12pt;
      }
      #printable-receipt h3 { font-size: 16pt; }
      #printable-receipt p { font-size: 12pt; }
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
      }
      .main-header h1 {
        font-size: 2.2rem;
      }
      .orders-table th,
      .orders-table td {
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
<?php $notificationCount = $notifications ?? 0; ?>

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
           <li ><a href="<?= base_url('StaffHome'); ?>">Home</a></li>
          <li><a href="<?= base_url('StaffActive'); ?>">Active Orders</a></li>
          <li class="active"><a href="<?= base_url('StaffCompleted'); ?>">Completed Orders</a></li>
          <li><a href="<?= base_url('StaffRefund'); ?>">Cancelled / Refunded Orders</a></li>
          <li><a href="<?= base_url('StaffProfile'); ?>">Profile</a></li>
        </ul>
      </nav>
    </aside>
    
    <main class="main-content">
      
      <header class="main-header">
        <h1>Completed Orders</h1>
        <div class="notification-bell">
          <i class="fas fa-bell"></i>
          <?php if ($notificationCount > 0): ?>
            <span class="notification-badge"><?= esc($notificationCount); ?></span>
          <?php else: ?>
            <span class="notification-badge" style="display:none"></span>
          <?php endif; ?>
        </div>
      </header>
      
      <div class="orders-table-wrapper">
        <table class="orders-table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Total</th>
              <th>Date Completed</th>
              <th>Pick Up Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($orders)): ?>
              <?php foreach ($orders as $order): ?>
                <?php
                  $items = $order['items'] ?? [];
                  $itemCount = count($items);
                  $createdAtRaw = $order['created_at'] ?? '';
                  $createdAtDisplay = $createdAtRaw ? date('M d, Y - g:i A', strtotime($createdAtRaw)) : '';
                  $status = $order['status'] ?? 'Completed';
                  $pickupStatus = $status === 'Claimed' ? 'Claimed' : 'Not Yet Picked Up';
                  $isClaimed = $pickupStatus === 'Claimed';
                ?>
                <tr
                  data-order-id="<?= esc($order['id'], 'attr'); ?>"
                  data-order-number="<?= esc($order['order_number'], 'attr'); ?>"
                  data-customer="<?= esc($order['customer_name'], 'attr'); ?>"
                  data-contact="<?= esc($order['customer_contact'] ?? '', 'attr'); ?>"
                  data-items='<?= esc(json_encode($items), 'attr'); ?>'
                  data-total="<?= esc(number_format($order['total'], 2), 'attr'); ?>"
                  data-date-completed="<?= esc($createdAtDisplay, 'attr'); ?>"
                  data-pickup-status="<?= esc($pickupStatus, 'attr'); ?>"
                >
                  <td>#<?= esc($order['order_number']); ?></td>
                  <td><?= esc($order['customer_name']); ?></td>
                  <td class="items-list">
                    <?php if ($itemCount > 0): ?>
                      <?php foreach ($items as $index => $item): ?>
                        <?= esc($item['name']); ?> x<?= esc($item['quantity']); ?><?= $index < $itemCount - 1 ? '<br>' : ''; ?>
                      <?php endforeach; ?>
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td data-role="order-total">₱<?= esc(number_format($order['total'], 2)); ?></td>
                  <td class="date-time" data-role="date-completed"><?= esc($createdAtDisplay); ?></td>
                  <td class="pickup-status-cell" data-role="pickup-status"><?= esc($pickupStatus); ?></td>
                  <td>
                    <button class="btn-action open-pickup-modal" data-state="<?= $isClaimed ? 'claimed' : 'pending'; ?>">View Pickup</button>
                    <button class="btn-details open-details-modal">View Details</button>
                    <button class="btn-action open-receipt-modal">Print Receipt</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr class="empty-row">
                <td colspan="7">No completed orders.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      
    </main>
    
  </div>

  <div id="details-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="details-modal-title">Order Details</h2>
        <span class="modal-close">&times;</span>
      </div>
      <ul class="modal-info-list">
        <li><strong>Customer:</strong> <span id="details-modal-customer"></span></li>
        <li><strong>Items:</strong> <span id="details-modal-items"></span></li>
        <li><strong>Deposit Paid:</strong> <span id="details-modal-deposit"></span></li>
        <li><strong>Date Completed:</strong> <span id="details-modal-date"></span></li>
      </ul>
    </div>
  </div>
  
  <div id="pickup-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="pickup-modal-title">Pickup Status</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="pickup-modal-body">
        <p id="pickup-modal-text">Confirm pickup for order <strong id="pickup-modal-order-id"></strong>?</p>
        <button class="modal-btn" id="confirm-pickup-btn">Mark as Claimed</button>
      </div>
    </div>
  </div>
  
  <div id="receipt-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Print Receipt</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="receipt-modal-body">
        <div id="printable-receipt">
          <h3>Dessert Delight</h3>
          <p><strong>Order ID:</strong> <span id="receipt-order-id"></span></p>
          <p><strong>Customer:</strong> <span id="receipt-customer"></span></p>
          <p><strong>Date:</strong> <span id="receipt-date"></span></p>
          <hr>
          <p><strong>Items:</strong></p>
          <p id="receipt-items"></p>
          <hr>
          <p><strong>Total Paid (Deposit):</strong> <span id="receipt-deposit"></span></p>
        </div>
        <button class="modal-btn" id="print-receipt-btn">Print</button>
      </div>
    </div>
  </div>

  
  <script>
    const updateEndpoint = "<?= base_url('StaffOrders/update-status'); ?>";
    const scroller = document.querySelector('.scroller');
    if (scroller) {
      let pairsHTML = '';
      for (let i = 0; i < 40; i++) {
        pairsHTML += `<div class="pair"><img src="images/cookieLogo.png" alt="cookie"><span>Yummy Delight</span></div>`;
      }
      scroller.innerHTML = pairsHTML + pairsHTML;
    }

    const ordersTable = document.querySelector('.orders-table tbody');
    const detailsModal = document.getElementById('details-modal');
    const pickupModal = document.getElementById('pickup-modal');
    const receiptModal = document.getElementById('receipt-modal');

    const detailsButtons = document.querySelectorAll('.open-details-modal');
    const pickupButtons = document.querySelectorAll('.open-pickup-modal');
    const receiptButtons = document.querySelectorAll('.open-receipt-modal');
    const closeButtons = document.querySelectorAll('.modal-close');

    let rowToUpdate = null;

    ensureEmptyRow();

    detailsButtons.forEach(button => {
      button.addEventListener('click', event => {
        event.preventDefault();
        const row = button.closest('tr');
        if (!row || !detailsModal) {
          return;
        }
        populateDetailsModal(row);
        detailsModal.style.display = 'flex';
      });
    });

    if (pickupModal) {
      const pickupModalText = document.getElementById('pickup-modal-text');
      const pickupModalOrderId = document.getElementById('pickup-modal-order-id');
      const confirmPickupBtn = document.getElementById('confirm-pickup-btn');

      pickupButtons.forEach(button => {
        button.addEventListener('click', event => {
          event.preventDefault();
          rowToUpdate = button.closest('tr');
          if (!rowToUpdate) {
            return;
          }
          const data = rowToUpdate.dataset;

          pickupModalOrderId.textContent = data.orderNumber || '';

          if ((data.pickupStatus || '').toLowerCase() === 'claimed') {
            pickupModalText.innerHTML = `Order <strong>${escapeHtml(data.orderNumber || '')}</strong> has already been claimed.`;
            confirmPickupBtn.style.display = 'none';
          } else {
            pickupModalText.innerHTML = `Confirm pickup for order <strong>${escapeHtml(data.orderNumber || '')}</strong>?`;
            confirmPickupBtn.style.display = 'inline-block';
          }

          pickupModal.style.display = 'flex';
        });
      });

      confirmPickupBtn.addEventListener('click', async () => {
        if (!rowToUpdate) {
          return;
        }
        const orderId = Number(rowToUpdate.dataset.orderId);
        if (!orderId) {
          return;
        }

        confirmPickupBtn.disabled = true;

        try {
          const response = await fetch(updateEndpoint, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            },
            body: JSON.stringify({ order_id: orderId, status: 'Claimed' })
          });

          const result = await response.json();

          if (!response.ok || !result.success) {
            throw new Error(result.message || 'Failed to update order.');
          }

          updatePickupRow(rowToUpdate, result.order);
          pickupModal.style.display = 'none';
          rowToUpdate = null;
        } catch (error) {
          alert(error.message || 'Failed to update order.');
        } finally {
          confirmPickupBtn.disabled = false;
        }
      });
    }

    if (receiptModal) {
      const printReceiptBtn = document.getElementById('print-receipt-btn');

      receiptButtons.forEach(button => {
        button.addEventListener('click', event => {
          event.preventDefault();
          const row = button.closest('tr');
          if (!row) {
            return;
          }
          populateReceiptModal(row);
          receiptModal.style.display = 'flex';
        });
      });

      printReceiptBtn.addEventListener('click', () => {
        window.print();
      });
    }

    closeButtons.forEach(button => {
      button.addEventListener('click', () => {
        const modal = button.closest('.modal-overlay');
        if (modal) {
          modal.style.display = 'none';
        }
      });
    });

    [detailsModal, pickupModal, receiptModal].forEach(modal => {
      if (modal) {
        modal.addEventListener('click', event => {
          if (event.target === modal) {
            modal.style.display = 'none';
          }
        });
      }
    });

    function ensureEmptyRow() {
      if (!ordersTable) {
        return;
      }
      const dataRows = Array.from(ordersTable.querySelectorAll('tr')).filter(row => !row.classList.contains('empty-row'));
      const placeholder = ordersTable.querySelector('.empty-row');

      if (dataRows.length === 0) {
        if (!placeholder) {
          const emptyRow = document.createElement('tr');
          emptyRow.classList.add('empty-row');
          const cell = document.createElement('td');
          cell.colSpan = 7;
          cell.textContent = 'No completed orders.';
          emptyRow.appendChild(cell);
          ordersTable.appendChild(emptyRow);
        }
      } else if (placeholder) {
        placeholder.remove();
      }
    }

    function updatePickupRow(row, order) {
      if (!row || !order) {
        return;
      }

      const totalValue = order.total == null ? 0 : order.total;
      const items = order.items || [];
      const pickupStatus = order.status === 'Claimed' ? 'Claimed' : 'Not Yet Picked Up';

      row.dataset.orderId = String(order.id ?? row.dataset.orderId ?? '');
      row.dataset.orderNumber = order.order_number || '';
      row.dataset.customer = order.customer_name || 'Customer';
      row.dataset.contact = order.customer_contact || '';
      row.dataset.items = JSON.stringify(items);
      row.dataset.total = String(totalValue);
      row.dataset.status = order.status || '';
      row.dataset.pickupStatus = pickupStatus;

      const pickupStatusCell = row.querySelector('[data-role="pickup-status"]');
      if (pickupStatusCell) {
        pickupStatusCell.textContent = pickupStatus;
        pickupStatusCell.dataset.pickupStatus = pickupStatus;
      }

      const itemsCell = row.querySelector('.items-list');
      if (itemsCell) {
        itemsCell.innerHTML = items.length ? buildItemsHtml(items) : '-';
      }

      const totalCell = row.querySelector('[data-role="order-total"]');
      if (totalCell) {
        totalCell.textContent = formatCurrency(totalValue);
      }

      const pickupButton = row.querySelector('.open-pickup-modal');
      if (pickupButton) {
        pickupButton.dataset.state = pickupStatus === 'Claimed' ? 'claimed' : 'pending';
      }
    }

    function populateDetailsModal(row) {
      const data = row.dataset;
      const items = parseItems(data.items);

      const title = document.getElementById('details-modal-title');
      const customer = document.getElementById('details-modal-customer');
      const itemsContainer = document.getElementById('details-modal-items');
      const deposit = document.getElementById('details-modal-deposit');
      const date = document.getElementById('details-modal-date');

      if (title) {
        title.textContent = `Order Details: #${data.orderNumber || ''}`;
      }
      if (customer) {
        customer.textContent = data.customer || 'Customer';
      }
      if (itemsContainer) {
        itemsContainer.innerHTML = items.length ? buildItemsHtml(items) : 'No items';
      }
      if (deposit) {
        deposit.textContent = formatCurrency(data.total);
      }
      if (date) {
        date.textContent = data.dateCompleted || '';
      }
    }

    function populateReceiptModal(row) {
      const data = row.dataset;
      const items = parseItems(data.items);

      const orderId = document.getElementById('receipt-order-id');
      const customer = document.getElementById('receipt-customer');
      const date = document.getElementById('receipt-date');
      const itemsContainer = document.getElementById('receipt-items');
      const deposit = document.getElementById('receipt-deposit');

      if (orderId) {
        orderId.textContent = `#${data.orderNumber || ''}`;
      }
      if (customer) {
        customer.textContent = data.customer || 'Customer';
      }
      if (date) {
        date.textContent = data.dateCompleted || '';
      }
      if (itemsContainer) {
        itemsContainer.innerHTML = items.length ? buildItemsHtml(items) : 'No items';
      }
      if (deposit) {
        deposit.textContent = formatCurrency(data.total);
      }
    }

    function parseItems(items) {
      if (!items) {
        return [];
      }
      try {
        return JSON.parse(items);
      } catch (error) {
        return [];
      }
    }

    function buildItemsHtml(items) {
      return items.map(item => `${escapeHtml(item.name)} x${escapeHtml(String(item.quantity))}`).join('<br>');
    }

    function formatCurrency(value) {
      const amount = Number(value) || 0;
      return `₱${amount.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    function escapeHtml(value) {
      const div = document.createElement('div');
      div.textContent = value ?? '';
      return div.innerHTML;
    }
  </script>
</body>
</html>