<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Your Purchases</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  <style>
    :root{
      --cream:#fcecd2;
      --bg:#fcecd2;
      --deep:#691b1b;
      --accent:#662222;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:'Fredoka One',cursive;
      background:var(--bg);
      color:#3b0f0f;
      overflow-x:hidden;
    }

    /* ===== TOP BAR ===== */
    .top-bar{
      width:100%;
      background:var(--deep);
      border-bottom:3px solid var(--accent);
      overflow:hidden;
      padding:6px 0;
      position:fixed;
      top:0;
      left:0;
      z-index:1001;
      pointer-events:none;
      height:40px;
    }
    .scroller-wrap{
        overflow:hidden;
        width:100%;
        height:40px;
    }
    .scroller{
      display:flex;
      gap:24px;
      align-items:center;
      animation:scroll-left 60s linear infinite;
      will-change:transform;
      padding:0 12px;
      height:40px;
    }
    .pair{
      display:flex;
      gap:6px;
      align-items:center;
      color:var(--cream);
      font-size:0.7rem;
      font-weight:700;
      white-space:nowrap;
      animation:pair-bounce 3.6s ease-in-out infinite;
    }
    .pair:nth-child(3n){animation-delay:0.25s}
    .pair:nth-child(3n+1){animation-delay:0.5s}
    .pair:nth-child(3n+2){animation-delay:0.9s}
    .pair img{
      width:16px;height:16px;object-fit:contain;
      animation:cookie-spin 4s linear infinite;
      filter:saturate(0.6) brightness(1.2);
    }
    @keyframes scroll-left{
      0%{transform:translateX(0)}
      100%{transform:translateX(-50%)}
    }
    @keyframes pair-bounce{
      0%,100%{transform:translateY(0)}
      50%{transform:translateY(-4px)}
    }
    @keyframes cookie-spin{
      0%{transform:rotate(0deg)}
      100%{transform:rotate(360deg)}
    }

    /* ===== HEADER ===== */
    header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding:14px 24px;
      background:var(--bg);
      margin-top:40px;
      position:relative;
      z-index:1000;
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{margin:0;font-size:52px;color:var(--deep);}
    .cookie-logo{width:140px;height:110px;object-fit:contain;}
/* ===== NAVBAR STYLES ===== */
nav.navbar {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
}

.navbar .menu-toggle {
  display: none;
  font-size: 28px;
  color: var(--deep);
  cursor: pointer;
  background: var(--cream);
  border-radius: 8px;
  padding: 4px 10px;
  transition: background 0.3s ease;
}

.navbar .menu-toggle:hover {
  background: var(--accent);
  color: #fff;
}

.nav-list {
  list-style: none;
  margin: 0;
  padding: 8px 10px;
  display: flex;
  gap: 16px;
  background: var(--deep);
  border-radius: 14px;
  align-items: center;
}

.nav-list a {
  text-decoration: none;
  color: var(--cream);
  font-size: 1.05rem;
  font-weight: 700;
  padding: 4px 10px;
  position: relative;
  display: inline-block;
  transition: transform 0.25s ease, color 0.25s ease;
}

.nav-list a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 100%;
  height: 3px;
  background-color: #ffefe6;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .3s ease;
  border-radius: 2px;
}

.nav-list a:hover {
  transform: translateY(-5px);
  color: #ffefe6;
}

.nav-list a:hover::after,
.nav-list a.active::after {
  transform: scaleX(1);
}

/* ===== MOBILE NAVBAR ===== */
@media (max-width: 768px) {
  .navbar { align-items: flex-end; }
  .navbar .menu-toggle {
    display: block;
    margin-right: 8px;
    margin-bottom: 4px;
    z-index: 1001;
  }
  .nav-list {
    flex-direction: column;
    width: 100%;
    text-align: center;
    display: none;
    border-radius: 0;
    background: var(--deep);
  }
  .nav-list.show {
    display: flex;
    animation: slideDown 0.4s ease forwards;
  }
  @keyframes slideDown {
    0% { opacity: 0; transform: translateY(-10px); }
    100% { opacity: 1; transform: translateY(0); }
  }
  .nav-list a {
    padding: 10px;
    font-size: 1rem;
    width: 100%;
  }
}


    /* ===== PURCHASE HISTORY STYLES ===== */
    .purchase-container {
        padding: 40px 5%;
    }
    .purchase-container h1 {
        font-size: 2.8rem;
        color: var(--deep);
        margin-bottom: 30px;
    }
    .purchase-table-wrapper {
        width: 100%;
        overflow-x: auto;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border-radius: 15px;
        border: 2px solid var(--deep);
        overflow: hidden;
    }
    .purchase-table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }
    .purchase-table th {
        background: var(--deep);
        color: var(--cream);
        font-size: 0.9rem;
        text-transform: uppercase;
        padding: 15px;
    }
    .purchase-table td {
        padding: 15px;
        background: var(--cream);
        color: var(--deep);
        border-bottom: 2px solid var(--deep);
        font-size: 1rem;
        vertical-align: middle;
    }
    .purchase-table tbody tr:last-child td {
        border-bottom: none;
    }
    .purchase-table .items-list {
        font-size: 0.9rem;
        line-height: 1.5;
    }
    /* ===== RESPONSIVE TABLE CARDS (MOBILE) ===== */
@media (max-width: 768px) {
  .purchase-table {
    border: 0;
  }

  .purchase-table thead {
    display: none; /* Hide table header on small screens */
  }

  .purchase-table tr {
    display: block;
    margin-bottom: 12px;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    overflow: hidden;
  }

  .purchase-table td {
    display: flex;
    justify-content: space-between;
    padding: 10px 14px;
    border: none;
    border-bottom: 1px solid #eee;
    font-size: 0.9rem;
  }

  .purchase-table td::before {
    content: attr(data-label);
    font-weight: 700;
    color: var(--deep);
    text-transform: capitalize;
  }

  .purchase-table td:last-child {
    border-bottom: none;
  }

  .btn-view-receipt, .btn-cancel {
    width: 48%;
    font-size: 0.9rem;
  }
}

    .btn-view-receipt, .btn-cancel {
        background: var(--accent);
        color: var(--cream);
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-family: 'Fredoka One', cursive;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        display: block; /* Make buttons stack */
        width: 100%;
        max-width: 140px; /* Set max width */
        margin: 5px auto; /* Center buttons */
    }
    .btn-view-receipt:hover, .btn-cancel:hover {
        background: #8a4a4a;
        transform: translateY(-2px);
    }
    
    .btn-cancel {
        background: #c00; /* Red for cancel */
    }
    .btn-cancel:hover {
        background: #a00; /* Darker red */
    }
    .btn-cancel:disabled {
        background: #aaa;
        cursor: not-allowed;
        opacity: 0.7;
    }


    /* ===== MODAL STYLES ===== */
    .modal-style {
        background-color: var(--deep);
        color: var(--cream);
        border: 2px solid var(--accent);
        border-radius: 15px;
    }
    .modal-header {
        border-bottom: 1px solid var(--accent);
    }
    .modal-footer {
        border-top: 1px solid var(--accent);
    }
    .modal-header .btn-close-white {
        filter: brightness(0) invert(1);
    }
    .modal-btn-primary {
        background-color: var(--cream);
        color: var(--deep);
        border: none;
        font-weight: 700;
    }
    .modal-btn-primary:hover {
        background-color: #fff;
        color: var(--deep);
    }
    .modal-btn-secondary {
        background-color: var(--accent);
        color: var(--cream);
        border: none;
         font-weight: 700;
    }
    .modal-btn-secondary:hover {
        background-color: #8a4a4a;
        color: var(--cream);
    }
    .modal-btn-danger {
        background-color: #c00;
        color: var(--cream);
        border: none;
        font-weight: 700;
    }
    
    /* ===== Receipt Modal Styles ===== */
    .receipt-modal-body {
      text-align: center;
      background: var(--bg);
      color: var(--deep);
    }
    #printable-receipt {
      text-align: left;
      font-size: 0.9rem;
      border: 2px dashed var(--deep);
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
    .modal-btn-print {
      width: 100%;
    }
    
    /* ===== Print Styles ===== */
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
        color: #000;
      }
      #printable-receipt h3 { font-size: 16pt; }
      #printable-receipt p { font-size: 12pt; }
    }


    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
    }
    @media(max-width: 768px) {
        .purchase-table th,
        .purchase-table td {
            padding: 12px 8px;
            font-size: 0.9rem;
        }
    }
    @media(max-width:576px) {
      header {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }
      .logo {
        justify-content: center;
        margin-bottom: 10px;
      }
      nav {
        width: 100%;
        display: flex;
        justify-content: center;
      }
      nav ul {
        display: flex;
        flex-wrap: nowrap;
        justify-content: center;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        margin: 0 auto;
        overflow-x: auto;
      }
      nav a {
        white-space: nowrap;
        text-align: center;
        font-size: 0.9rem;
        padding: 4px 10px;
      }
      .purchase-container h1 {
        font-size: 2.2rem;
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

  <header>
    <div class="logo">
      <h1>Dessert<br>Delight</h1>
      <img class="cookie-logo" src="images/me22.png" alt="logo">
    </div>
    <nav class="navbar">
      <div class="menu-toggle" id="mobile-menu">☰</div>
      <ul class="nav-list">
        <li><a href="<?= base_url('CustomerHomePage'); ?>">Home</a></li>
        <li><a href="<?= base_url('CustomerMenu_Logged_in'); ?>">Menu</a></li>
        <li><a href="<?= base_url('CustomerCart'); ?>">Your Cart</a></li>
        <li><a href="<?= base_url('CustomerPurchases'); ?>" class="active">Your Purchases</a></li>
        <li><a href="<?= base_url('CustomerSetting'); ?>">Settings</a></li>
      </ul>
    </nav>

  </header>

  <main class="purchase-container">
    
    <h1>Your Purchases</h1>
    
  <div class="purchase-table-wrapper">
    <table class="purchase-table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Date</th>
          <th>Items</th>
          <th>Total Paid</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="orders-body">
      </tbody>
    </table>
  </div>

  </main>

  <div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-hidden="true"></div>

  <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-style">
        <div class="modal-header">
          <h5 class="modal-title">Order Receipt</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body receipt-modal-body">
          <div id="printable-receipt">
            <h3>Dessert Delight</h3>
            <p><strong>Order ID:</strong> <span id="receipt-order-id"></span></p>
            <p><strong>Customer:</strong> <span id="receipt-customer"></span></p>
            <p><strong>Date:</strong> <span id="receipt-date"></span></p>
            <p><strong>Status:</strong> <span id="receipt-status"></span></p>
            <hr>
            <p><strong>Items:</strong></p>
            <p id="receipt-items"></p>
            <hr>
            <p><strong>Total:</strong> <span id="receipt-total"></span></p>
          </div>
          <button class="btn modal-btn-primary modal-btn-print" id="print-receipt-btn">Print</button>
        </div>
      </div>
    </div>
  </div>
  
  <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-style">
        <div class="modal-header">
          <h5 class="modal-title">Cancel Order</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to cancel order <strong id="cancel-order-id"></strong>?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn modal-btn-secondary" data-bs-dismiss="modal">No</button>
          <button type="button" class="btn modal-btn-danger" id="confirm-cancel-yes">Yes, Cancel</button>
        </div>
      </div>
    </div>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const scroller = document.querySelector('.scroller');
  if (scroller) {
    let pairsHTML = '';
    for (let i = 0; i < 40; i++) {
      pairsHTML += `<div class="pair"><img src="images/coockie.png" alt="cookie"><span>Yummy Delight</span></div>`;
    }
    scroller.innerHTML = pairsHTML + pairsHTML;
  }

  const baseUrl = "<?= rtrim(base_url(), '/'); ?>";
  const csrfHeader = "<?= config('Security')->headerName; ?>";
  const csrfCookie = "<?= config('Security')->cookieName; ?>";
  const getCookie = (name) => {
    const value = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
    return value ? value.pop() : '';
  };
  const buildHeaders = () => {
    const token = getCookie(csrfCookie);
    const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    if (token) {
      headers[csrfHeader] = token;
    }
    return headers;
  };
  const ordersBody = document.getElementById('orders-body');
  const receiptModalInstance = new bootstrap.Modal(document.getElementById('receiptModal'));
  const cancelOrderModalInstance = new bootstrap.Modal(document.getElementById('cancelOrderModal'));
  const printBtn = document.getElementById('print-receipt-btn');
  const confirmCancelBtn = document.getElementById('confirm-cancel-yes');
  const receiptOrderId = document.getElementById('receipt-order-id');
  const receiptCustomer = document.getElementById('receipt-customer');
  const receiptDate = document.getElementById('receipt-date');
  const receiptStatus = document.getElementById('receipt-status');
  const receiptItems = document.getElementById('receipt-items');
  const receiptTotal = document.getElementById('receipt-total');
  const cancelOrderIdDisplay = document.getElementById('cancel-order-id');
  let orderCache = [];
  let orderIdToCancel = null;
  const formatCurrency = (value) => `₱${Number(value || 0).toFixed(2)}`;
  const formatItemsHtml = (items) => {
    if (!items || !items.length) {
      return '<span>No items</span>';
    }
    return items.map((item) => `${item.name} ×${item.quantity}`).join('<br>');
  };
  const makeActionButtons = (order) => {
    const buttons = [];
    buttons.push(`<button class="btn-view-receipt" data-id="${order.id}">View Details</button>`);
    if (['Pending', 'In Preparation'].includes(order.status)) {
      buttons.push(`<button class="btn-cancel" data-id="${order.id}">Cancel Order</button>`);
    }
    return buttons.join('');
  };
  const renderOrders = () => {
    if (!orderCache.length) {
      ordersBody.innerHTML = '<tr><td colspan="6" class="text-center">No purchases yet.</td></tr>';
      return;
    }
    const rows = orderCache.map((order) => {
      const date = order.created_at ? new Date(order.created_at).toLocaleString() : '';
      const itemsHtml = formatItemsHtml(order.items);
      return `
      <tr data-id="${order.id}">
        <td data-label="Order ID">${order.order_number}</td>
        <td data-label="Date">${date}</td>
        <td data-label="Items" class="items-list">${itemsHtml}</td>
        <td data-label="Total Paid" class="total-cell">${formatCurrency(order.total)}</td>
        <td data-label="Status" class="status-cell">${order.status}</td>
        <td data-label="Actions" class="action-cell">${makeActionButtons(order)}</td>
      </tr>
      `;
    }).join('');
    ordersBody.innerHTML = rows;
  };
  const fetchOrders = async () => {
    try {
      const response = await fetch(`${baseUrl}/api/orders`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Unable to load orders.');
      }
      orderCache = data.orders || [];
      renderOrders();
    } catch (error) {
      ordersBody.innerHTML = `<tr><td colspan="6" class="text-center">${error.message}</td></tr>`;
    }
  };
  const showReceipt = (order) => {
    const date = order.created_at ? new Date(order.created_at).toLocaleString() : new Date().toLocaleString();
    receiptOrderId.textContent = order.order_number;
    receiptCustomer.textContent = "<?= esc(session()->get('customer_name') ?? 'Valued Customer'); ?>";
    receiptDate.textContent = date;
    receiptStatus.textContent = order.status;
    receiptItems.innerHTML = formatItemsHtml(order.items);
    receiptTotal.textContent = formatCurrency(order.total);
    receiptModalInstance.show();
  };
  ordersBody.addEventListener('click', async (event) => {
    const target = event.target;
    const row = target.closest('tr');
    if (!row) {
      return;
    }
    const orderId = parseInt(row.dataset.id, 10);
    if (!orderId) {
      return;
    }
    if (target.classList.contains('btn-view-receipt')) {
      try {
        const response = await fetch(`${baseUrl}/api/orders/${orderId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await response.json();
        if (!response.ok || !data.success) {
          throw new Error(data.message || 'Unable to load order details.');
        }
        showReceipt(data.order);
      } catch (error) {
        alert(error.message);
      }
      return;
    }
    if (target.classList.contains('btn-cancel')) {
      orderIdToCancel = orderId;
      cancelOrderIdDisplay.textContent = orderCache.find((order) => order.id === orderId)?.order_number || orderId;
      cancelOrderModalInstance.show();
    }
  });
  confirmCancelBtn.addEventListener('click', async () => {
    if (!orderIdToCancel) {
      return;
    }
    confirmCancelBtn.disabled = true;
    try {
      const response = await fetch(`${baseUrl}/api/orders/cancel`, {
        method: 'POST',
        headers: buildHeaders(),
        body: JSON.stringify({ order_id: orderIdToCancel })
      });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Unable to cancel order.');
      }
      const orderIndex = orderCache.findIndex((order) => order.id === orderIdToCancel);
      if (orderIndex !== -1) {
        orderCache[orderIndex].status = data.order.status;
      }
      renderOrders();
      cancelOrderModalInstance.hide();
      orderIdToCancel = null;
    } catch (error) {
      alert(error.message);
    } finally {
      confirmCancelBtn.disabled = false;
    }
  });
  printBtn.addEventListener('click', () => {
    window.print();
  });
  fetchOrders();

  const mobileMenu = document.getElementById('mobile-menu');
const navList = document.querySelector('.nav-list');

if (mobileMenu && navList) {
  mobileMenu.addEventListener('click', () => {
    navList.classList.toggle('show');
  });
}

</script>
</body>
</html>