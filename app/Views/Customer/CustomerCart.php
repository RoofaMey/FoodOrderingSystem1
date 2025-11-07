<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Your Cart</title>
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

    /* ===== TOP BAR (Fixed Position Added) ===== */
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
    .pair img{
      width:16px;height:16px;object-fit:contain;
      animation:cookie-spin 4s linear infinite;
      filter:saturate(0.6) brightness(1.2);
    }
    @keyframes scroll-left{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
    @keyframes pair-bounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-4px)}}
    @keyframes cookie-spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}

    /* ===== HEADER (Margin Added) ===== */
    header{
      display:flex;align-items:center;justify-content:space-between;
      padding:14px 24px;
      background:var(--bg);
      margin-top:40px;
      position:relative;
      z-index:1000;
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{margin:0;font-size:52px;color:var(--deep);}
    .cookie-logo{width:140px;height:110px;object-fit:contain;}

    /* ===== RESPONSIVE NAVBAR (Replaces old nav ul styles) ===== */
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
      transition: background 0.3s ease, transform 0.15s ease;
      user-select: none;
      z-index: 1100;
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

    .nav-list li { margin: 0; padding: 0; }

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

    /* Mobile responsive navbar */
    @media (max-width: 768px) {
      .navbar {
        align-items: flex-end;
        width: 100%;
      }

      .navbar .menu-toggle {
        display: block;
        margin-right: 8px;
        margin-bottom: 4px;
      }

      .nav-list {
        flex-direction: column;
        width: 100%;
        text-align: center;
        display: none;
        border-radius: 0;
        background: var(--deep);
        gap: 0;
        padding: 8px 0;
      }

      .nav-list.show {
        display: flex;
        animation: slideDown 0.25s ease forwards;
      }

      @keyframes slideDown {
        0% {opacity: 0; transform: translateY(-10px);}
        100% {opacity: 1; transform: translateY(0);}
      }

      .nav-list a {
        padding: 12px 10px;
        font-size: 1rem;
        width: 100%;
        border-top: 1px solid rgba(255, 239, 230, 0.06);
      }
    }

    /* ===== CART SECTION (Original) ===== */
    .cart-section {
      padding: 30px 5%;
      margin-bottom: 120px;
      color: #3b0f0f;
    }
    .cart-item{
      display:flex;align-items:center;
      background:#fff;
      color: #3b0f0f;
      border-radius:12px;
      margin-bottom:15px;padding:15px;
      box-shadow:0 2px 8px rgba(0,0,0,0.1);
    }
    .cart-item img{width:80px;height:80px;border-radius:8px;object-fit:cover;margin:0 15px;}
    .cart-item h5{margin:0;font-size:18px;}
    .price{color:var(--deep);font-weight:700;}
    .quantity{display:flex;align-items:center;gap:8px;margin-top:8px;}
    .quantity button{
        background:var(--deep);
        color:#fff;
        border:none;border-radius:5px;width:28px;height:28px;font-weight:bold;
    }
    .quantity input{
        width:45px;text-align:center;
        border:1px solid #ccc;
        border-radius:5px;
        background: #fff;
        color: #3b0f0f;
    }
    .delete-btn{color:#a00;font-weight:bold;cursor:pointer;margin-left:auto;}

    /* ===== BOTTOM BAR (Original) ===== */
    .bottom-bar {
      position: fixed;bottom: 0;left: 0;width: 100%;
      background: var(--deep);color: var(--cream);
      display: flex;justify-content: space-between;align-items: center;
      padding: 12px 24px;font-size: 1rem;z-index: 1000;
    }
    .bottom-bar button{
      background:var(--cream);color:var(--deep);
      border:none;border-radius:8px;padding:8px 18px;font-weight:700;
      transition: background-color 0.2s ease;
    }
     .bottom-bar button:hover {
        background: #fff;
    }
    .bottom-bar input[type="checkbox"] {
        margin-right: 8px;
    }

    /* ===== Modal Styles ===== */
    .modal-content {
      background-color: var(--cream);
      color: var(--deep);
      border: 2px solid var(--deep);
    }
    .modal-header {
      background-color: var(--deep);
      color: var(--cream);
      border-bottom: none;
    }
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    .modal-footer {
        border-top: 1px solid var(--accent);
    }
     .modal-footer button {
         background-color: var(--deep);
         color: var(--cream);
     }
      .modal-footer button:hover {
         background-color: var(--accent);
     }

    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){.logo h1{font-size:46px}}
    @media(max-width:576px){
      header{flex-direction:column;align-items:center;text-align:center;}
      .logo{justify-content:center;margin-bottom:10px;}
      /* keep nav centered, mobile menu handled by JS */
      nav{width:100%;display:flex;justify-content:center;}
      .cart-item{ flex-direction: column; text-align: center;}
      .cart-item img{ margin: 0 auto 10px auto;}
      .delete-btn { margin-left: 0; margin-top: 10px;}
      .bottom-bar { flex-direction: column; gap: 10px; text-align: center;}
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <div class="scroller-wrap"><div class="scroller"></div></div>
  </div>

  <header>
    <div class="logo">
      <h1>Dessert<br>Delight</h1>
      <img class="cookie-logo" src="images/me22.png" alt="logo">
    </div>

    <!-- NAV: responsive/hamburger structure (only this block replaced) -->
    <nav class="navbar">
      <div class="menu-toggle" id="mobile-menu">☰</div>
      <ul class="nav-list">
        <li><a href="<?= base_url('CustomerHomePage'); ?>" >Home</a></li>
        <li><a href="<?= base_url('CustomerMenu_Logged_in'); ?>" >Menu</a></li>
        <li><a href="<?= base_url('CustomerCart'); ?>" class="active">Your Cart</a></li>
        <li><a href="<?= base_url('CustomerPurchases') ?>">Your Purchases</a></li>
        <li><a href="<?= base_url('CustomerSetting'); ?>">Settings</a></li>
      </ul>
    </nav>
  </header>

  <section class="cart-section">
    <h3>Your Cart</h3>
    <div id="cart-list"></div>
  </section>

  <div class="bottom-bar">
    <div><label><input type="checkbox" id="selectAll"> Select All</label></div>
    <div>Total: ₱<span id="total">0.00</span>
      <button id="checkout">Checkout (0)</button>
    </div>
  </div>

  <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Payment Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p><strong>Customer Name:</strong> <span id="customerName">Customer Name</span></p>
          <p><strong>Order Type:</strong> Dine In Only</p>
          <p><strong>Date/Time:</strong> <span id="payDate"></span></p>
          <hr>
          <p><strong>Subtotal:</strong> ₱<span id="paySubtotal">0.00</span></p>
          <p><strong>Tax (5%):</strong> ₱<span id="payTax">0.00</span></p>
          <p><strong>Total:</strong> ₱<span id="payTotal">0.00</span></p>
        </div>
        <div class="modal-footer">
          <button type="button" id="confirmPay" class="btn w-100">Pay Now</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
       <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Order Receipt</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="receiptContent">
        </div>
        <div class="modal-footer">
           <button type="button" id="confirmCounter" class="btn w-100">Confirm to Counter</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const scroller = document.querySelector('.scroller');
    let pairsHTML = '';
    for (let i = 0; i < 40; i++) {
      pairsHTML += `<div class="pair"><img src="images/coockie.png" alt="cookie"><span>Yummy Delight</span></div>`;
    }
    scroller.innerHTML = pairsHTML + pairsHTML;

    // === NAV TOGGLE (small JS added, no other behavior changed) ===
    const mobileMenu = document.getElementById('mobile-menu');
    const navList = document.querySelector('.nav-list');
    if (mobileMenu && navList) {
      mobileMenu.addEventListener('click', () => {
        navList.classList.toggle('show');
        // subtle indicator for press (no layout change)
        mobileMenu.style.transform = navList.classList.contains('show') ? 'scale(0.98)' : 'none';
      });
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
    const cartList = document.getElementById('cart-list');
    const totalDisplay = document.getElementById('total');
    const checkoutBtn = document.getElementById('checkout');
    const selectAll = document.getElementById('selectAll');
    const payModalEl = document.getElementById('paymentModal');
    const payModal = new bootstrap.Modal(payModalEl);
    const receiptModalEl = document.getElementById('receiptModal');
    const receiptModal = new bootstrap.Modal(receiptModalEl);
    const customerNameValue = "<?= esc(session()->get('customer_name') ?? 'Valued Customer'); ?>";
    const customerNameDisplay = document.getElementById('customerName');
    customerNameDisplay.textContent = customerNameValue;
    const payDateDisplay = document.getElementById('payDate');
    const paySubtotalDisplay = document.getElementById('paySubtotal');
    const payTaxDisplay = document.getElementById('payTax');
    const payTotalDisplay = document.getElementById('payTotal');
    const receiptContent = document.getElementById('receiptContent');
    const confirmPayBtn = document.getElementById('confirmPay');
    const confirmCounterBtn = document.getElementById('confirmCounter');
    let cart = [];

    const formatCurrency = (value) => Number(value || 0).toFixed(2);
    const findItem = (id) => cart.find((item) => item.id === id);
    const postJson = async (url, payload = {}) => {
      const response = await fetch(url, { method: 'POST', headers: buildHeaders(), body: JSON.stringify(payload) });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Request failed.');
      }
      return data;
    };
    const loadCart = async () => {
      try {
        const response = await fetch(`${baseUrl}/api/cart`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await response.json();
        if (!response.ok || !data.success) {
          throw new Error(data.message || 'Unable to load cart.');
        }
        cart = data.items || [];
      } catch (error) {
        cart = [];
        alert(error.message);
      }
      renderCart();
    };
    const renderCart = () => {
      cartList.innerHTML = '';
      if (!cart.length) {
        cartList.innerHTML = '<p class="text-center mt-3">Your cart is empty 🍪</p>';
        updateTotals();
        checkSelectAllState();
        return;
      }
      cart.forEach((item) => {
        const div = document.createElement('div');
        div.classList.add('cart-item');
        const imageSrc = item.image ? item.image : 'images/placeholder.png';
        div.innerHTML = `
          <input type="checkbox" class="item-check" data-id="${item.id}" ${item.selected ? 'checked' : ''}>
          <img src="${imageSrc}" alt="${item.name}">
          <div class="info flex-fill">
            <h5>${item.name}</h5>
            <div class="price">₱${formatCurrency(item.price)}</div>
            <div class="quantity">
              <button class="minus" data-id="${item.id}">-</button>
              <input type="number" min="1" value="${item.quantity}" data-id="${item.id}">
              <button class="plus" data-id="${item.id}">+</button>
            </div>
          </div>
          <span class="delete-btn" data-id="${item.id}">🗑️</span>`;
        cartList.appendChild(div);
      });
      updateTotals();
      checkSelectAllState();
    };
    const updateTotals = () => {
      let total = 0;
      let count = 0;
      cart.forEach((item) => {
        if (item.selected) {
          total += Number(item.price) * Number(item.quantity);
          count += Number(item.quantity);
        }
      });
      totalDisplay.textContent = formatCurrency(total);
      checkoutBtn.textContent = `Checkout (${count})`;
      checkoutBtn.disabled = count === 0;
    };
    const checkSelectAllState = () => {
      if (!cart.length) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
        return;
      }
      const allSelected = cart.every((item) => item.selected);
      const someSelected = cart.some((item) => item.selected);
      selectAll.checked = allSelected;
      selectAll.indeterminate = !allSelected && someSelected;
    };
    const changeQuantity = async (id, quantity) => {
      try {
        const data = await postJson(`${baseUrl}/api/cart/update-quantity`, { item_id: id, quantity });
        cart = data.items || [];
        renderCart();
      } catch (error) {
        alert(error.message);
      }
    };
    const deleteItem = async (id) => {
      try {
        const data = await postJson(`${baseUrl}/api/cart/remove`, { item_id: id });
        cart = data.items || [];
        renderCart();
      } catch (error) {
        alert(error.message);
      }
    };
    const toggleSelect = async (id, selected) => {
      try {
        const data = await postJson(`${baseUrl}/api/cart/toggle`, { item_id: id, selected: selected ? 1 : 0 });
        cart = data.items || [];
        renderCart();
      } catch (error) {
        alert(error.message);
      }
    };

    cartList.addEventListener('click', async (event) => {
      const target = event.target;
      const id = parseInt(target.dataset.id, 10);
      if (!id) {
        return;
      }
      const item = findItem(id);
      if (!item) {
        return;
      }
      if (target.classList.contains('plus')) {
        await changeQuantity(id, item.quantity + 1);
      } else if (target.classList.contains('minus')) {
        if (item.quantity > 1) {
          await changeQuantity(id, item.quantity - 1);
        }
      } else if (target.classList.contains('delete-btn')) {
        await deleteItem(id);
      }
    });

    cartList.addEventListener('input', async (event) => {
      if (event.target.type === 'number') {
        const id = parseInt(event.target.dataset.id, 10);
        let quantity = parseInt(event.target.value, 10);
        if (!id) {
          return;
        }
        if (!Number.isInteger(quantity) || quantity < 1) {
          quantity = 1;
          event.target.value = 1;
        }
        await changeQuantity(id, quantity);
      }
    });

    cartList.addEventListener('change', async (event) => {
      if (event.target.classList.contains('item-check')) {
        const id = parseInt(event.target.dataset.id, 10);
        if (!id) {
          return;
        }
        await toggleSelect(id, event.target.checked);
      }
    });

    selectAll.addEventListener('change', async () => {
      try {
        const data = await postJson(`${baseUrl}/api/cart/select-all`, { selected: selectAll.checked ? 1 : 0 });
        cart = data.items || [];
        renderCart();
      } catch (error) {
        alert(error.message);
        selectAll.checked = false;
      }
    });

    checkoutBtn.addEventListener('click', () => {
      const itemsToCheckout = cart.filter((item) => item.selected);
      if (!itemsToCheckout.length) {
        alert('Please select at least one item to checkout 🍪');
        return;
      }
      const subtotal = itemsToCheckout.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);
      const tax = subtotal * 0.05;
      const total = subtotal + tax;
      customerNameDisplay.textContent = customerNameValue;
      payDateDisplay.textContent = new Date().toLocaleString();
      paySubtotalDisplay.textContent = formatCurrency(subtotal);
      payTaxDisplay.textContent = formatCurrency(tax);
      payTotalDisplay.textContent = formatCurrency(total);
      payModal.show();
    });

    confirmPayBtn.addEventListener('click', async () => {
      confirmPayBtn.disabled = true;
      try {
        const data = await postJson(`${baseUrl}/api/cart/checkout`, {});
        payModal.hide();
        const order = data.order;
        const itemsHtml = (order.items || []).map((item) => {
          const total = Number(item.unit_price) * Number(item.quantity);
          return `<div>${item.name} ×${item.quantity} - ₱${formatCurrency(total)}</div>`;
        }).join('');
        const receiptHtml = `
          <p><strong>Customer Name:</strong> ${order.customer_name}</p>
          <p><strong>Order Type:</strong> Dine In Only</p>
          <p><strong>Date / Time:</strong> ${order.created_at || new Date().toLocaleString()}</p>
          <hr>
          <p><strong>Transaction Details:</strong></p>
          ${itemsHtml || '<div>No items</div>'}
          <hr>
          <p>Subtotal: ₱${formatCurrency(order.subtotal)}</p>
          <p>Tax (5%): ₱${formatCurrency(order.tax)}</p>
          <p><strong>Total: ₱${formatCurrency(order.total)}</strong></p>
          <hr>
          <p><strong>Confirm to Counter</strong></p>
          <p>Order ID: <strong>${order.order_number}</strong></p>
        `;
        receiptContent.innerHTML = receiptHtml;
        receiptModal.show();
        await loadCart();
      } catch (error) {
        alert(error.message);
      } finally {
        confirmPayBtn.disabled = false;
      }
    });

    confirmCounterBtn.addEventListener('click', () => {
      receiptModal.hide();
    });

    loadCart();
  </script>
</body>
</html>
