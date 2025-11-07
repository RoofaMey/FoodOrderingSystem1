<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Home</title>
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

nav.navbar {
  position: relative;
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
  transition: all 0.3s ease;
}

/* Nav Links */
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

/* --- MOBILE RESPONSIVE --- */
@media (max-width: 768px) {
  .navbar {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
  }

  .navbar .menu-toggle {
    display: block;
    margin-bottom: 6px;
    margin-right: 8px;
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
    0% {opacity: 0; transform: translateY(-10px);}
    100% {opacity: 1; transform: translateY(0);}
  }

  .nav-list a {
    padding: 10px;
    font-size: 1rem;
    width: 100%;
  }
}


    /* ===== HERO (Original) ===== */
    .hero{
      display:flex;
      gap:24px;
      align-items:center;
      justify-content:space-between;
      padding:50px 5%;
      flex-wrap:wrap;
    }
    .hero-text{flex:1 1 420px;min-width:260px;animation:bounce-in-left .9s ease-out;}
    .hero-text h2{margin:0 0 8px;font-size:20px;color:var(--deep);}
    .hero-text h1{margin:0;font-size:44px;color:var(--deep);line-height:1.02;}
    .hero-text h1 span{display:block;font-size:74px;color:#3b0f0f;margin-top:6px;}
    .hero-text p{margin:18px 0;font-size:14.5px;color:#4b2a2a;line-height:1.6;}
    .cta {
        display: inline-block;
        background: var(--deep);
        color: var(--cream);
        padding: 12px 30px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 4px 0 #3a0f0f;
        transition: all 0.2s ease-in-out;
        animation: cta-pop .9s ease-out .6s both;
      }
      .cta:hover {
        background: #8a2c2c;
        transform: translateY(-3px);
        box-shadow: 0 6px 0 #3a0f0f;
      }
      .cta:active {
        transform: translateY(2px);
        box-shadow: 0 2px 0 #3a0f0f;
      }
    @keyframes bounce-in-left{
      0%{transform:translateX(-80px);opacity:0}
      60%{transform:translateX(18px);opacity:1}
      80%{transform:translateX(-8px)}
      100%{transform:translateX(0)}
    }
    @keyframes cta-pop{
      0%{transform:scale(.6);opacity:0}
      60%{transform:scale(1.12);opacity:1}
      100%{transform:scale(1)}
    }

    /* ===== MENU CARDS (Original) ===== */
    .menu-section{padding:28px 5%;}
    .menu-section h3{color:#4b2a2a;margin-bottom:16px}
    .card {
      background: #AB4848;
      color: var(--cream);
      border-radius: 12px;
      border: 0;
      overflow: hidden;
      box-shadow: 0 8px 18px rgba(0,0,0,0.08);
      transition: transform .3s ease, box-shadow .3s ease;
      animation: cardPop 0.8s ease both;
    }
    .card:hover {
      transform: translateY(-8px) scale(1.05);
      box-shadow: 0 14px 26px rgba(0,0,0,0.12);
      animation: cardFloat 2.5s ease-in-out infinite;
    }
    .card img{width:100%;height:140px;object-fit:cover;display:block;}
    .card-body{padding:12px;}
    .card-title{font-size:18px;margin:0 0 8px;font-weight:800;}

    /* ===== ORDER BUTTON (Original + Animation + Link Styles) ===== */
    @keyframes orderPop {
      0% { transform: scale(0.8); opacity: 0; }
      60% { transform: scale(1.1); opacity: 1; }
      100% { transform: scale(1); }
    }
    .order-btn {
      display: inline-block;
      text-decoration: none;
      animation: orderPop 0.6s ease-in-out;
      text-align: center;

      background: linear-gradient(135deg, #8a2c2c, #662222);
      color: var(--cream);
      border: none;
      padding: 8px 18px;
      border-radius: 25px;
      font-weight: 800;
      font-size: 0.9rem;
      transition: all 0.3s ease-in-out;
      cursor: pointer;
      box-shadow: 0 4px 0 #3a0f0f;
      position: relative;
      overflow: hidden;
    }
    .order-btn::before {
      content: "";
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
      transition: all 0.5s ease;
    }
    .order-btn:hover::before {
      left: 100%;
    }
    .order-btn:hover {
      transform: translateY(-4px) scale(1.05);
      background: linear-gradient(135deg, #a63a3a, #7b2424);
      box-shadow: 0 6px 0 #3a0f0f;
      color: var(--cream);
    }
    .order-btn:active {
      transform: translateY(2px) scale(0.98);
      box-shadow: 0 2px 0 #3a0f0f;
    }
    @keyframes card-entrance{
      0%{transform:translateY(30px);opacity:0}
      60%{transform:translateY(-8px);opacity:1}
      100%{transform:translateY(0)}
    }

    /* ===== CART ICON (Original) ===== */
    .cart-icon {
      position: fixed;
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
    }
    .cart-icon:hover {
      background: var(--accent);
      color: #fff;
      transform: scale(1.15) rotate(8deg);
      box-shadow: 0 0 20px rgba(255, 180, 200, 0.8);
    }
    .cart-icon:active {
      transform: scale(0.95);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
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

    /* ===== RESPONSIVE (Original) ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
      .hero-text h1{font-size:36px}
      .hero-text h1 span{font-size:56px}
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
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 16px;
        padding: 8px 10px;
        margin: 0;
      }
      nav a {
        white-space: nowrap;
        text-align: center;
        font-size: 0.9rem;
        padding: 4px 10px;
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
      <div class="menu-toggle" id="mobile-menu">
        ☰
      </div>
      <ul class="nav-list">
        <li><a href="<?= base_url('CustomerHomePage'); ?>" class="active">Home</a></li>
        <li><a href="<?= base_url('CustomerMenu_Logged_in'); ?>">Menu</a></li>
        <li><a href="<?= base_url('CustomerCart'); ?>">Your Cart</a></li>
        <li><a href="<?= base_url('CustomerPurchases') ?>">Your Purchases</a></li>
        <li><a href="<?= base_url('CustomerSetting'); ?>">Settings</a></li>
      </ul>
    </nav>

  </header>

  <section class="hero">
    <div class="hero-text">
      <h2>Pastries you will love to munch every craving!</h2>
      <h1>The <strong>BEST</strong><br><span>PASTRY SHOP</span></h1>
      <p>
        Satisfy your sweet cravings with just a few clicks. Dessert Delight is a convenient dessert ordering system designed to bring your favorite treats closer to you — quickly, securely, and deliciously.
        <br><br>
        Browse our wide selection of mouthwatering desserts, from creamy cheesecakes and decadent brownies to refreshing ice cream cups and classic Filipino sweets. Place your orders online, make easy deposits, and track every step of your order — from preparation to pickup — all within one simple, delightful platform.
      </p>
      <a class="cta" href="<?= base_url('CustomerMenu_Logged_in'); ?>">Order Now!</a>
    </div>
    <div class="hero-art">
      <img src="images/pixel.png" alt="muffin art">
    </div>
  </section>

  <section class="menu-section">
      <h3>Popular Pastries</h3>
      <div class="row g-3 justify-content-center">
          <?php if (!empty($menuItems)): ?>
              <?php foreach ($menuItems as $item): ?>
                  <div class="col-6 col-md-4 col-lg-3">
                      <div class="card">
                          <img src="<?= esc($item['image'] ?: 'images/default.png'); ?>" alt="<?= esc($item['name']); ?>">
                          <div class="card-body">
                              <h5 class="card-title"><?= esc($item['name']); ?></h5>
                              <a href="<?= base_url('CustomerMenu_Logged_in'); ?>" class="order-btn">Order</a>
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
    const scroller = document.querySelector('.scroller');
    if (scroller) {
      let pairsHTML = '';
      for (let i = 0; i < 40; i++) {
        pairsHTML += `<div class="pair"><img src="images/coockie.png" alt="cookie"><span>Yummy Delight</span></div>`;
      }
      scroller.innerHTML = pairsHTML + pairsHTML;
    }

    const cartIcon = document.querySelector('.cart-icon');
    if (cartIcon) {
        cartIcon.addEventListener('click', () => {
            window.location.href = '<?= base_url('CustomerCart'); ?>';
        });
    }

    const mobileMenu = document.getElementById('mobile-menu');
    const navList = document.querySelector('.nav-list');

    mobileMenu.addEventListener('click', () => {
      navList.classList.toggle('show');
    });

  </script>
</body>
</html>