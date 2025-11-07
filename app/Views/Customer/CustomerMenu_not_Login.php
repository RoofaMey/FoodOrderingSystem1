<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Menu</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

    /* ===== TOP BAR (Your Code) ===== */
    .top-bar{
      width:100%;
      background:var(--deep);
      border-bottom:3px solid var(--accent);
      overflow:hidden;
      padding:6px 0;
    }
    .scroller-wrap{overflow:hidden;width:100%;}
    .scroller{
      display:flex;
      gap:24px;
      align-items:center;
      animation:scroll-left 60s linear infinite;
      will-change:transform;
      padding:0 12px;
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

    /* ===== HEADER (Your Code) ===== */
    header{
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding:14px 24px;
      background:var(--bg);
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{margin:0;font-size:52px;color:var(--deep);}
    .cookie-logo{width:140px;height:110px;object-fit:contain;}
    nav ul{
      list-style:none;margin:0;padding:8px 10px;
      display:flex;gap:16px;background:var(--deep);
      border-radius:14px;align-items:center;
    }
    nav a{
      text-decoration:none;
      color:var(--cream);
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
      background-color:#ffefe6;
      transform:scaleX(0);
      transform-origin:left;
      transition:transform .3s ease;
      border-radius:2px;
    }
    nav a:hover {
      transform:translateY(-5px);
      color:#ffefe6;
    }
    nav a:hover::after {
      transform:scaleX(1);
    }
    
    /* ===== Active class for 'Menu' link ===== */
    nav a.active {
        transform:translateY(-5px);
        color:#ffefe6;
        background-color: var(--accent);
        border-radius: 8px;
    }
    nav a.active::after {
       transform:scaleX(1);
    }
    
    /* ===== INFO BAR (New from image, using your colors) ===== */
    .info-bar {
        background: var(--deep);
        color: var(--cream);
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

    /* ===== NEW MENU STYLES (Based on image) ===== */
    .menu-title {
      text-align: center;
      font-size: 3rem;
      color: var(--deep);
      margin: 20px 0 30px 0;
    }

    .menu-grid {
      padding: 0 5%;
      padding-bottom: 50px;
    }

    .menu-card {
      background-color: var(--cream);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      margin-bottom: 20px;
      display: flex;
      flex-direction: column;
      height: 100%;
      animation: card-pop-in 0.8s ease-out;
    }

    .menu-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
    }
    
    .menu-card-header {
      background-color: var(--deep);
      color: var(--cream);
      padding: 15px 20px;
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .menu-card-header .number {
      background-color: var(--accent);
      padding: 5px 12px;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 700;
    }

    .menu-card-header .name {
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0;
    }
    
    .menu-card-body {
      padding: 20px;
      color: var(--deep);
      font-size: 0.95rem;
      line-height: 1.6;
      flex-grow: 1;
    }

    @keyframes card-pop-in {
        0% { transform: scale(0.9) translateY(20px); opacity: 0; }
        100% { transform: scale(1) translateY(0); opacity: 1; }
    }

    /* ===== RESPONSIVE (Your Code) ===== */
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
      nav {
        width: 100%;
        display: flex;
        justify-content: center;
      }
      nav ul {
        display: flex;
        flex-wrap: center;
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
      .info-bar {
          font-size: 0.8rem;
          width: 95%;
      }
      .menu-title {
          font-size: 2.5rem;
      }
      .menu-card-header .name {
          font-size: 1.2rem;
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
    <nav>
      <ul>
         <li><a href="<?= base_url('CustomerHomepage_not_login'); ?>" >Home</a></li>
         <li><a href="<?= base_url('CustomerMenu_not_Login'); ?>" class="active">Menu</a></li>
        <li><a href="<?= base_url('customerAboutUS'); ?>" >About Us</a></li>
        <li><a href="<?= base_url('CustomerRegister'); ?>" >Register</a></li>
      </ul>
    </nav>
  </header>

  <div class="info-bar">
    At Dessert Delight, we believe that dessert time should always be a stress-free and satisfying experience.
    <br>
    Experience the sweetest way to order – only here at Dessert Delight!
  </div>

  <main>
    <h2 class="menu-title">Menu</h2>
    
    <div class="menu-grid">
      <div class="row g-4 justify-content-center">
        
        <div class="col-lg-4 col-md-6">
          <div class="menu-card">
            <img src="images/croissant.png" alt="Croissant">
            <div class="menu-card-header">
              <span class="number">No. 1</span>
              <h3 class="name">Croissant</h3>
            </div>
            <div class="menu-card-body">
              <p>A French Viennoiserie in a crescent shape made from a laminated yeast dough that sits between a bread and a puff pastry.</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="menu-card">
            <img src="images/churros.png" alt="Churros">
            <div class="menu-card-header">
              <span class="number">No. 2</span>
              <h3 class="name">Churros</h3>
            </div>
            <div class="menu-card-body">
              <p>A sweet snack consisting of a strip of fried dough dusted with sugar or cinnamon.</p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="menu-card">
            <img src="images/puffpastry.png" alt="Puff Pastry">
            <div class="menu-card-header">
              <span class="number">No. 3</span>
              <h3 class="name">Puff Pastry</h3>
            </div>
            <div class="menu-card-body">
              <p>A laminated dough that rises into many thin, crisp layers when baked, produced by repeatedly folding and rolling a dough-enclosed block of fat.</p>
            </div>
          </div>
        </div>

      </div> </div> </main>
  <script>
    const scroller = document.querySelector('.scroller');
    let pairsHTML = '';
    for (let i = 0; i < 40; i++) {
      pairsHTML += `<div class="pair"><img src="images/coockie.png" alt="cookie"><span>Yummy Delight</span></div>`;
    }
    scroller.innerHTML = pairsHTML + pairsHTML;
  </script>
</body>
</html>