<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - About Us</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  <style>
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
    
    /* ===== Updated Active Nav Link Style ===== */
    nav a.active {
      transform:translateY(-5px);
      color: #000000;
    }
    nav a.active::after {
      transform:scaleX(1);
      display: block;
    }
    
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
    
    /* ===== NEW ABOUT US CONTENT ===== */
    .about-container {
        padding: 40px 5%;
        position: relative;
    }
    .about-box {
        background: #E6D8C3;
        color: #662222;
        padding: 25px;
        border-radius: 20px;
        line-height: 1.6;
        font-size: 0.95rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        position: relative;
        z-index: 2;
    }
    .top-left { max-width: 45%; margin-right: auto; }
    .mid-right { max-width: 40%; margin-left: auto; margin-top: -100px; }
    .bottom-left { max-width: 60%; margin-right: auto; }
    
    .center-logo {
        text-align: center;
        color: #E6D8C3;
        font-size: 6rem;
        font-weight: 700;
        line-height: 1;
        margin: -80px 0 -60px 0;
        z-index: 1;
        position: relative;
    }
    .center-logo img {
        width: 100px;
        height: auto;
        vertical-align: middle;
        margin: 0 -15px;
    }
    .socials {
        text-align: right;
        margin-top: -30px;
        position: relative;
        z-index: 2;
    }
    .social-icon {
        display: inline-block;
        background: #E6D8C3;
        color: #662222;
        width: 45px;
        height: 45px;
        border-radius: 10px;
        line-height: 45px;
        text-align: center;
        text-decoration: none;
        margin-left: 10px;
        font-size: 22px;
        transition: all 0.2s ease;
    }
    .social-icon:hover {
        background: #fff;
        transform: translateY(-3px);
    }
    
    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
      
      .top-left, .mid-right, .bottom-left {
          max-width: 80%;
          margin-left: auto;
          margin-right: auto;
          margin-top: 0;
      }
      .center-logo {
          font-size: 4rem;
          margin: 20px 0;
      }
      .socials {
          text-align: center;
          margin-top: 20px;
          padding-right: 0;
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
        gap: 16px;
        padding: 8px 0;
        margin: 0;
        flex-wrap: center;
      }
      nav a {
        font-size: 0.9rem;
        padding: 4px 10px;
      }
      nav a.active {
          padding: 4px 10px;
      }
      .info-bar {
          font-size: 0.8rem;
          width: 95%;
      }
      
      .top-left, .mid-right, .bottom-left {
          max-width: 100%;
      }
      .center-logo { font-size: 3.5rem; }
      .center-logo img { width: 60px; margin: 0 -10px; }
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
        <li><a href="<?= base_url('CustomerHomepage_not_login'); ?>" >Home</a></li>
         <li><a href="<?= base_url('CustomerMenu_not_Login'); ?>">Menu</a></li>
        <li><a href="<?= base_url('customerAboutUS'); ?>" class="active">About Us</a></li>
        <li><a href="<?= base_url('CustomerRegister'); ?>" >Register</a></li>
    </ul>
    </nav>
  </header>

  <div class="info-bar">
    At Dessert Delight, we believe that dessert time should always be a stress-free and satisfying experience.
    <br>
    Experience the sweetest way to order – only here at Dessert Delight!
  </div>

  <main class="about-container">
    
      <div class="about-box top-left">
          <p>We are the Dessert Delight Team, a group of passionate individuals dedicated to combining technology and sweetness into one delightful experience. Our mission is to make dessert ordering faster, easier, and more enjoyable for everyone — from customers craving a quick treat to restaurant owners managing daily operations.</p>
      </div>

      <div class="center-logo">
          Dessert<img src="images/cookieLogo.png" alt="cookie">Delight
      </div>

      <div class="about-box mid-right">
          <p>At Dessert Delight, we don't just serve desserts — we serve happiness in every bite and innovation in every click.</p>
      </div>

      <div class="about-box bottom-left">
          <p>Through our Dessert Delight System, we aim to bring convenience and efficiency to dessert lovers and sellers alike. We believe that every dessert tells a story, and with our system, each order is handled with care, accuracy, and a sprinkle of delight.</p>
      </div>

      <div class="socials">
          <a href="https://youtu.be/dQw4w9WgXcQ?si=_X1N3Jr_FK8jGYj_" class="social-icon"><i class="fab fa-facebook-f"></i></a>
          <a href="https://youtu.be/ueNY30Cs8Lk?si=qReOiWcxzCKN9mOl" class="social-icon"><i class="fab fa-instagram"></i></a>
          <a href="https://youtu.be/CBEvfZu4HE4?si=GcR2T-5JIbq8db2k" class="social-icon"><i class="fab fa-twitter"></i></a>
      </div>

  </main>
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