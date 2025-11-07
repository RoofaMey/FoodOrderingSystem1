<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Menu</title>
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

    /* ===== HEADER (Margin Added) ===== */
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

    /* ===== RESPONSIVE NAVBAR (Replaced original nav styles) ===== */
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

    /* Base desktop navbar */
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

    /* ===== MENU SECTION (Original) ===== */
    .menu-section{
      padding:28px 5%;
      background:#a54d4d;
      border-radius:20px 20px 0 0;
      color:var(--cream);
    }
    .menu-section h3{
      color:var(--cream);
      text-align:center;
      margin-bottom:24px;
    }
    .card{
      background:var(--cream);
      color:#4b2a2a;
      border-radius:12px;
      border:0;
      overflow:hidden;
      transition:transform .3s ease,box-shadow .3s ease;
      animation:cardPop 0.8s ease both;
    }
    .card:hover{
      transform:translateY(-8px) scale(1.05);
      box-shadow:0 14px 26px rgba(0,0,0,0.12);
      animation:cardFloat 2.5s ease-in-out infinite;
    }
    .card img{width:100%;height:140px;object-fit:cover;display:block;}
    .card-body{padding:12px;}
    .card-title{font-size:18px;margin:0 0 8px;font-weight:800;}
    .card-text{font-size:13.5px;line-height:1.4;margin-bottom:10px;}
    .price{font-weight:800;color:#b22a2a;}

    /* ===== CART ICON (Original) ===== */
    .cart-icon {
      right: 22px;
      bottom: 18px;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: var(--cream);
      color: var(--deep);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
      font-size: 26px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: fixed;
      z-index: 999;
    }
    .cart-icon:hover {
      background: var(--accent);
      color: #fff;
      transform: scale(1.15) rotate(8deg);
      box-shadow: 0 0 20px rgba(255, 180, 200, 0.8);
    }

    /* ===== CARD ANIMATIONS (Original) ===== */
    @keyframes cardFloat {
      0% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }
    @keyframes cardPop {
      0% { transform: scale(0.9) rotate(-2deg); opacity: 0; }
      60% { transform: scale(1.05) rotate(2deg); opacity: 1; }
      100% { transform: scale(1) rotate(0deg); opacity: 1; }
    }

    .add-to-cart {
      display: block;
      margin-left: auto;
      margin-top: 8px;
      padding: 6px 16px;
      background: var(--deep);
      color: var(--cream);
      border: none;
      border-radius: 8px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.25s ease;
      font-size: 1.2rem;
      line-height: 1;
    }
    .add-to-cart:hover {
      background: var(--accent);
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    /* ===== RESPONSIVE (Original) ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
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
    }
  </style>
</head>
<body>
  <div class="top-bar">
    <div class="scroller-wrap">
      <div class="scroller"></div>
    </div>
  </div>

  <header>
    <div class="logo">
      <h1>Dessert<br>Delight</h1>
      <img class="cookie-logo" src="images/me22.png" alt="logo">
    </div>

    <!-- NAV: replaced with responsive/hamburger structure -->
    <nav class="navbar">
      <div class="menu-toggle" id="mobile-menu">☰</div>
      <ul class="nav-list">
        <li><a href="<?= base_url('CustomerHomePage'); ?>">Home</a></li>
        <li><a href="<?= base_url('CustomerMenu_Logged_in'); ?>" class="active">Menu</a></li>
        <li><a href="<?= base_url('CustomerCart'); ?>">Your Cart</a></li>
        <li><a href="<?= base_url('CustomerPurchases') ?>">Your Purchases</a></li>
        <li><a href="<?= base_url('CustomerSetting'); ?>">Settings</a></li>
      </ul>
    </nav>
  </header>

  <section class="menu-section">
    <h3>Popular Pastries</h3>
    <div class="row g-4 justify-content-center">
        <?php if (!empty($menuItems)): ?>
            <?php foreach ($menuItems as $item): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card">
                        <img src="<?= esc($item['image'] ?: 'images/default.png'); ?>" alt="<?= esc($item['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($item['name']); ?></h5>
                            <p class="card-text"><?= esc($item['description'] ?? 'Delicious pastry'); ?></p>
                            <div class="price">₱<?= esc($item['price']); ?></div>
                            <button class="add-to-cart"
                                    data-id="<?= esc($item['id']); ?>"
                                    data-name="<?= esc($item['name']); ?>">
                            +
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No menu items available.</p>
        <?php endif; ?>
    </div>
  </section>

  <div class="cart-icon">🛒</div>

  <script>
    // Top scroller
    const scroller = document.querySelector('.scroller');
    let pairsHTML = '';
    for (let i = 0; i < 40; i++) {
      pairsHTML += `<div class="pair"><img src="images/coockie.png" alt="cookie"><span>Yummy Delight</span></div>`;
    }
    if (scroller) scroller.innerHTML = pairsHTML + pairsHTML;

    // Hamburger toggle
    const mobileMenu = document.getElementById('mobile-menu');
    const navList = document.querySelector('.nav-list');
    if (mobileMenu && navList) {
      mobileMenu.addEventListener('click', () => {
        navList.classList.toggle('show');
        // small transform to indicate press
        mobileMenu.style.transform = navList.classList.contains('show') ? 'rotate(90deg)' : 'none';
      });
    }

    // Add to cart handlers (AJAX)
    const baseUrl = "<?= rtrim(base_url(), '/'); ?>";
    const csrfHeader = "<?= config('Security')->headerName; ?>";
    const csrfCookie = "<?= config('Security')->cookieName; ?>";
    const getCookie = (name) => {
      const value = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
      return value ? value.pop() : '';
    };
    document.querySelectorAll('.add-to-cart').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const menuItemId = parseInt(btn.dataset.id, 10);
        if (!menuItemId) {
          return;
        }
        btn.disabled = true;
        try {
          const token = getCookie(csrfCookie);
          const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
          if (token) {
            headers[csrfHeader] = token;
          }
          const response = await fetch(`${baseUrl}/api/cart/add`, {
            method: 'POST',
            headers,
            body: JSON.stringify({ menu_item_id: menuItemId, quantity: 1 })
          });
          const data = await response.json();
          if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to add item.');
          }
          alert(`${btn.dataset.name} added to cart!`);
        } catch (error) {
          alert(error.message);
        } finally {
          btn.disabled = false;
        }
      });
    });

    // Cart icon link
    const cartIcon = document.querySelector('.cart-icon');
    if (cartIcon) {
      cartIcon.addEventListener('click', () => {
        window.location.href = `${baseUrl}/CustomerCart`;
      });
    }

  </script>
</body>
</html>
