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
      background: #662222;
      color: #E6D8C3;
      overflow-x:hidden;
    }

    /* ===== TOP BAR (Fixed) ===== */
    .top-bar{
      width:100%;
      background: #E6D8C3;
      border-bottom:3px solid #662222;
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
      color: #662222;
      font-size:0.7rem;
      font-weight:700;
      white-space:nowrap;
      animation:pair-bounce 3.6s ease-in-out infinite;
    }
    .pair img{
      width:16px;height:16px;object-fit:contain;
      animation:cookie-spin 4s linear infinite;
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
      background: #662222;
      margin-top:40px;
      position:relative;
      z-index:1000;
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{
        margin:0;
        font-size:52px;
        color: #E6D8C3;
    }
    .cookie-logo{width:140px;height:110px;object-fit:contain;}
    
    /* ===== NAV BAR STYLES ===== */
    nav ul{
      list-style:none;
      margin:0;
      padding:8px 10px;
      display:flex;
      gap:16px;
      background: #E6D8C3;
      border-radius:14px;
      align-items:center;
    }
    nav a{
      text-decoration:none;
      color: #662222;
      font-size:1.05rem;
      font-weight:700;
      padding:4px 8px;
      position:relative;
      display:inline-block;
      transition:transform .25s ease,color .25s ease;
    }
    nav a::after {
      content:'';
      position:absolute;
      left:0;
      bottom:-4px;
      width:100%;
      height:3px;
      background-color: #662222;
      transform:scaleX(0);
      transform-origin:left;
      transition:transform .3s ease;
      border-radius:2px;
    }
    nav a:hover {
        transform:translateY(-5px);
        color: #000000;
    }
    nav a:hover::after {transform:scaleX(1);}
    nav a.active {
        transform:translateY(-5px);
        color: #000000;
    }
    nav a.active::after {transform:scaleX(1);}
    
    /* ===== INFO BAR ===== */
    .info-bar {
        background: #E6D8C3;
        color: #662222;
        text-align: center;
        padding: 10px 20px;
        margin: -10px auto 20px auto;
        border-radius: 10px;
        font-size: 0.9rem;
        width: 90%;
        max-width: 1000px;
        position: relative;
        z-index: 999;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    /* ===== HOME CONTENT ===== */
    .home-content {
        display: flex;
        gap: 20px;
        padding: 20px 5%;
        width: 100%;
        align-items: stretch;
    }
    
    .image-card {
        flex: 1;
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        min-height: 600px;
        display: flex;
        animation: card-pop-in 0.8s ease-out;
    }
    
    .image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    
    .image-card:hover img {
        transform: scale(1.05);
    }
    
    .image-card .text-overlay {
        position: absolute;
        bottom: 40px;
        left: 40px;
        color: #662222;
        text-shadow: none;
        font-size: 4rem;
        line-height: 1.1;
    }

    .image-card .text-overlay.right {
        left: auto;
        right: 40px;
        text-align: right;
        color: #E6D8C3;
        text-shadow: 0 2px 8px rgba(0,0,0,0.7);
    }

    .text-overlay .line-1 {
        font-size: 5rem;
    }
    .text-overlay .line-2 {
        font-size: 3.5rem;
    }

    .text-overlay.right .line-1 {
        font-size: 3.5rem;
    }
     .text-overlay.right .line-2 {
        font-size: 5rem;
    }
    
    .divider-bar {
        flex: 0 0 30px;
        background-color: #E6D8C3;
        border: 4px solid #E6D8C3;
        border-radius: 15px;
        opacity: 0.8;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
        animation: card-pop-in 0.8s ease-out 0.2s both;
    }
    
    @keyframes card-pop-in {
        0% { transform: scale(0.9) translateY(20px); opacity: 0; }
        100% { transform: scale(1) translateY(0); opacity: 1; }
    }

    /* ===== FOOTER TEXT ===== */
    .footer-text {
        padding: 30px 5%;
        font-size: 0.95rem;
        line-height: 1.6;
        color: #E6D8C3;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
      .home-content {
          flex-direction: column;
      }
      .divider-bar {
          width: 80%;
          height: 15px;
          margin: 10px auto;
          flex: 0 0 15px;
      }
      .image-card {
          min-height: 400px;
      }
       .image-card .text-overlay {
           font-size: 3rem;
      }
       .text-overlay .line-1 { font-size: 4rem; }
       .text-overlay .line-2 { font-size: 2.5rem; }
       .text-overlay.right .line-1 { font-size: 2.5rem; }
       .text-overlay.right .line-2 { font-size: 4rem; }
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
        gap: 16px;
        padding: 8px 0;
        margin: 0;
        flex-wrap: center;
      }
      nav a {
        font-size: 0.9rem;
        padding: 4px 10px;
      }
      .info-bar {
          font-size: 0.8rem;
          width: 95%;
      }
      .image-card .text-overlay {
           font-size: 2rem;
           bottom: 20px;
           left: 20px;
      }
       .text-overlay .line-1 { font-size: 2.5rem; }
       .text-overlay .line-2 { font-size: 1.8rem; }
       .text-overlay.right {
           right: 20px;
      }
       .text-overlay.right .line-1 { font-size: 1.8rem; }
       .text-overlay.right .line-2 { font-size: 2.5rem; }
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
      <img class="cookie-logo" src="images/cookieLogo.png" alt="logo">
    </div>
    <nav>
      <ul>
         <li><a href="<?= base_url('CustomerHomepage_not_login'); ?>" class="active">Home</a></li>
         <li><a href="<?= base_url('CustomerMenu_not_Login'); ?>">Menu</a></li>
        <li><a href="<?= base_url('customerAboutUS'); ?>">About Us</a></li>
        <li><a href="<?= base_url('CustomerRegister'); ?>" >Register</a></li>

        
      </ul>
    </nav>
  </header>

  <div class="info-bar">
    At Dessert Delight, we believe that dessert time should always be a stress-free and satisfying experience.
    <br>
    Experience the sweetest way to order – only here at Dessert Delight!
  </div>

  <main class="home-content">
      
      <div class="image-card">
          <img src="images/creamytart.jpg" alt="Creamy Tart">
          <div class="text-overlay">
              <span class="line-1">Dessert</span><br>
              <span class="line-2">Delight</span>
          </div>
      </div>
      
      <div class="divider-bar"></div>
      
      <div class="image-card">
          <img src="images/eclairpastrycream.webp" alt="Eclair">
          <div class="text-overlay right">
              <span class="line-1">Delight</span><br>
              <span class="line-2">Dessert</span>
          </div>
      </div>

  </main>
  
  <footer class="footer-text">
      <p>
          Satisfy your sweet cravings with just a few clicks. Dessert Delight is a convenient dessert ordering system designed to bring your favorite treats closer to you — quickly, securely, and deliciously.
      </p>
      <p>
          Browse our wide selection of mouthwatering desserts, from creamy cheesecakes and decadent brownies to refreshing ice cream cups and classic Filipino sweets. Place your orders online, make easy deposits, and track every step of your order — from preparation to pickup — all within one simple, delightful platform.
      </p>
  </footer>


  <script>
    const scroller = document.querySelector('.scroller');
    if (scroller) {
      let pairsHTML = '';
      for (let i = 0; i < 40; i++) {
        pairsHTML += `<div class="pair"><img src="images/me22.png" alt="cookie"><span>Yummy Delight</span></div>`;
      }
      scroller.innerHTML = pairsHTML + pairsHTML;
    }
  </script>
</body>
</html>