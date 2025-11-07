<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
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
    .scroller-wrap{ overflow:hidden; width:100%; height:40px; }
    .scroller{
      display:flex; gap:24px; align-items:center;
      animation:scroll-left 60s linear infinite; will-change:transform;
      padding:0 12px; height:40px;
    }
    .pair{
      display:flex; gap:6px; align-items:center; color: #662222;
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

    /* ===== HEADER ===== */
    header{
      display:flex; align-items:center; justify-content:space-between;
      padding:14px 24px; background: #662222;
      margin-top:40px; position:relative; z-index:1000;
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{ margin:0; font-size:52px; color: #E6D8C3; }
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

    /* ===== REGISTER FORM SECTION ===== */
    .register-container { display: flex; justify-content: center; align-items: center; min-height: calc(100vh - 40px - 140px); padding: 40px 20px; position: relative; }
    .register-box { background-color: #E6D8C3; border-radius: 30px; padding: 40px 60px; width: 100%; max-width: 600px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); text-align: center; position: relative; overflow: hidden; }
    .register-box::before { content: ''; position: absolute; width: 150px; height: 150px; background-color: #662222; border-radius: 50%; top: -30px; right: -30px; box-shadow: inset 5px 5px 15px rgba(0,0,0,0.3); }
    .register-box::after { content: '...'; position: absolute; color: #E6D8C3; font-size: 5rem; font-family: Arial, sans-serif; line-height: 0; top: 60px; right: 35px; transform: rotate(30deg); z-index: 1; }
    .register-box h2 { color: #662222; font-size: 3.5rem; margin-bottom: 30px; position: relative; z-index: 2; }
    .register-box label { display: block; text-align: left; color: #662222; font-size: 1.1rem; margin-top: 20px; margin-bottom: 8px; font-weight: 700; position: relative; z-index: 2; }
    .register-box input[type="email"], .register-box input[type="password"], .register-box input[type="text"] { width: 100%; padding: 12px 20px; border: none; background-color: #662222; border-radius: 20px; color: #E6D8C3; font-family: 'Fredoka One', cursive; font-size: 1rem; outline: none; box-shadow: inset 0 2px 5px rgba(0,0,0,0.2); position: relative; z-index: 2; }
    .register-box input::placeholder { color: rgba(230, 216, 195, 0.7); }
    .register-box input:focus { background-color: #441111; }
    .register-box .login-link { display: block; margin-top: 25px; color: #662222; text-decoration: none; font-size: 0.95rem; transition: color 0.2s ease; text-align: left; position: relative; z-index: 2; }
    .register-box .login-link:hover { color: #441111; }
    .register-btn { background-color: #662222; color: #E6D8C3; padding: 14px 40px; border: none; border-radius: 12px; font-family: 'Fredoka One', cursive; font-size: 1.2rem; cursor: pointer; margin-top: 30px; transition: background-color 0.3s ease, transform 0.2s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.2); position: relative; z-index: 2; }
    .register-btn:hover { background-color: #441111; transform: translateY(-3px); }

    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){ .logo h1{font-size:46px} .register-box { padding: 30px 40px; max-width: 500px; } .register-box h2 { font-size: 3rem; } }
    @media(max-width:576px) { header { flex-direction: column; align-items: center; text-align: center; } .logo { justify-content: center; margin-bottom: 10px; } nav { width: 100%; display: flex; justify-content: center; } nav ul { gap: 10px; padding: 8px 10px; flex-wrap: center; justify-content: center;} nav a { font-size: 0.9rem; padding: 4px 10px; } nav a.nav-button { padding: 6px 15px; margin-left: 0;} .register-box { padding: 25px; border-radius: 20px; margin-top: 20px; } .register-box h2 { font-size: 2.5rem; margin-bottom: 20px; } .register-box label { font-size: 1rem; } .register-box input { padding: 10px 15px; } .register-btn { padding: 12px 30px; font-size: 1rem; } .register-box::before { width: 100px; height: 100px; top: -20px; right: -20px; } .register-box::after { font-size: 4rem; top: 40px; right: 15px; } }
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
         <li><a href="<?= base_url('CustomerHomepage_not_login'); ?>">Home</a></li>
    <li><a href="<?= base_url('CustomerMenu_not_Login'); ?>">Menu</a></li>
    <li><a href="<?= base_url('customerAboutUS'); ?>">About Us</a></li>
    <li><a href="<?= base_url('CustomerRegister'); ?>" class="active">Register</a></li>
      </ul>
    </nav>
    </header>

  <main class="register-container">
    <div class="register-box">
        <h2>REGISTER</h2>
      <form action = "<?php echo base_url('CustomerRegister'); ?>" method = "post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="contact">Contact Number</label>
            <input type="text" id="contact" name="contact" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <a href="<?= base_url('CustomerLogin'); ?>" class="login-link">Already have an account? Login</a>
            <button type="submit" class="register-btn">Register</button>
        </form>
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