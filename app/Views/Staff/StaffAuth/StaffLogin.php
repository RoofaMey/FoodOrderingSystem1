<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Staff Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  <style>
    :root {
      --bg-light: #F6EFE6;
      --brand-dark: #6D2E24;
      --input-light: #ECE0D1;
    }
    *{box-sizing:border-box}
    body{
      margin:0;
      font-family:'Fredoka One',cursive;
      background: var(--bg-light);
      color: var(--brand-dark);
      overflow-x:hidden;
      position: relative;
      min-height: 100vh;
    }

    /* ===== TOP BAR (Fixed) ===== */
    .top-bar{
      width:100%;
      background: var(--brand-dark);
      border-bottom:3px solid #5A251E;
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

    /* ===== HEADER ===== */
    header{
      display:flex; align-items:center; justify-content: space-between;
      padding:14px 4%;
      background: var(--bg-light);
      margin-top:40px; position:relative; z-index:1000;
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{ margin:0; font-size:52px; color: var(--brand-dark); }
    .cookie-logo{width:140px;height:110px;object-fit:contain;}

    /* ===== Floating Cookies (Page Background) ===== */
    .floating-cookie {
        position: absolute;
        width: 60px;
        height: 60px;
        background-color: var(--brand-dark);
        border-radius: 50%;
        box-shadow: inset 2px 2px 5px rgba(0,0,0,0.2);
        animation: float-rotate 10s ease-in-out infinite alternate;
    }
     .floating-cookie::before,
     .floating-cookie::after {
        content: '';
        position: absolute;
        background-color: rgba(246, 239, 230, 0.7);
        border-radius: 50%;
        box-shadow: 1px 1px 2px rgba(0,0,0,0.1);
     }
     .floating-cookie::before { width: 10px; height: 10px; top: 15px; left: 15px; }
     .floating-cookie::after { width: 8px; height: 8px; bottom: 20px; right: 18px; }

    .cookie-top-right { top: 70px; right: 4%; width: 50px; height: 50px; animation-delay: -2s;}
    .cookie-mid-right { top: 120px; right: 10%; width: 70px; height: 70px; }
    .cookie-bottom-right { bottom: 5%; right: 8%; width: 80px; height: 80px; animation-delay: -5s;}

    @keyframes float-rotate {
        0% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(180deg); }
        100% { transform: translateY(0) rotate(360deg); }
    }


    /* ===== LOGIN FORM SECTION ===== */
    .login-container-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 60px 20px;
        min-height: calc(100vh - 40px - 140px);
    }
    .login-box {
        background-color: var(--brand-dark);
        border-radius: 30px;
        padding: 50px 70px;
        width: 100%;
        max-width: 700px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    /* ===== NEW: Individual Cookie Logos on the right side of the login box ===== */
    .login-box .cookie-decoration {
        position: absolute;
        background-image: url('images/cookieLogo.png');
        background-size: contain;
        background-repeat: no-repeat;
        opacity: 0.2;
        pointer-events: none;
        z-index: 1;
    }

    .login-box .cookie-large {
        width: 200px;
        height: 200px;
        top: 20px;
        right: -10px;
        transform: rotate(20deg);
    }

    .login-box .cookie-medium {
        width: 60px;
        height: 100px;
        bottom: 100px;
        right: -30px;
        transform: rotate(-15deg);
    }

    .login-box .cookie-small {
        width: 150px;
        height: 150px;
        bottom: -20px;
        right: -40px;
        transform: rotate(30deg);
    }


    .login-box h2 {
        color: var(--bg-light);
        font-size: 2.8rem;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }
    
    .login-box label {
        display: block;
        text-align: left;
        color: var(--bg-light);
        font-size: 1.1rem;
        margin-top: 25px;
        margin-bottom: 10px;
        font-weight: 700;
        position: relative;
        z-index: 2;
    }

    .login-box input[type="email"],
    .login-box input[type="password"] {
        width: 100%;
        padding: 15px 25px;
        border: none;
        background-color: var(--input-light);
        border-radius: 30px;
        color: var(--brand-dark);
        font-family: 'Fredoka One', cursive;
        font-size: 1rem;
        outline: none;
        box-shadow: inset 0 3px 6px rgba(0,0,0,0.15);
        position: relative;
        z-index: 2;
    }
    .login-box input::placeholder {
        color: rgba(109, 46, 36, 0.5);
    }

    .login-box .register-link {
        display: block;
        margin-top: 15px;
        color: var(--bg-light);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.2s ease;
        text-align: left;
        position: relative;
        z-index: 2;
    }
    .login-box .register-link:hover {
        color: #fff;
    }

    .login-btn {
        background-color: var(--bg-light);
        color: var(--brand-dark);
        padding: 14px 50px;
        border: none;
        border-radius: 30px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.2rem;
        cursor: pointer;
        margin-top: 40px;
        transition: background-color 0.3s ease, transform 0.2s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        position: relative;
        z-index: 2;
    }
    .login-btn:hover {
        background-color: #fff;
        transform: translateY(-3px);
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
      .login-box { padding: 40px 50px; max-width: 550px; }
      .login-box h2 { font-size: 2.5rem; }
      .floating-cookie { display: none; }
      .login-box .cookie-decoration {
          display: none;
      }
    }
    
    @media(max-width:576px) {
      header { flex-direction: column; align-items: center; text-align: center; }
      .logo { justify-content: center; margin-bottom: 10px; }
      .login-box { padding: 30px 25px; border-radius: 20px; }
      .login-box h2 { font-size: 2.2rem; margin-bottom: 30px; }
      .login-box label { font-size: 1rem; }
      .login-box input { padding: 12px 20px; }
      .login-btn { padding: 12px 40px; font-size: 1.1rem; }
      .cookie-top-right, .cookie-mid-right, .cookie-bottom-right { display: none; }
    }
    
    /* ===== NEW: MODAL STYLES ===== */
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
    }
    
    .modal-content {
      background: var(--bg-light);
      color: var(--brand-dark);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.3);
      position: relative;
      max-width: 450px;
      width: 90%;
      text-align: center;
      font-family: 'Fredoka One', cursive;
    }

    .modal-content p {
      font-size: 1.3rem;
      line-height: 1.6;
      margin: 0;
    }
    
    .modal-close {
      position: absolute;
      top: 10px;
      right: 20px;
      font-size: 2.5rem;
      color: var(--brand-dark);
      cursor: pointer;
      line-height: 1;
      transition: color 0.2s ease;
    }

    .modal-close:hover {
      color: #000;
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
    </header>

  <main class="login-container-wrapper">
    <div class="login-box">
        <div class="cookie-decoration cookie-small"></div>
        <div class="cookie-decoration cookie-medium"></div>
        <div class="cookie-decoration cookie-large"></div>

        <h2>Get Started Now!</h2>
        <form form action="<?= base_url('StaffLogin') ?>" method="post" >
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <a href="#" id="register-link" class="register-link">Don't have an account? Register</a>
            
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>
  </main>
  
  <div id="register-modal" class="modal-overlay">
    <div class="modal-content">
      <span id="modal-close-btn" class="modal-close">&times;</span>
      <p>The admin will be the only one to register the account of the company staff.</p>
    </div>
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

    const registerLink = document.getElementById('register-link');
    const modal = document.getElementById('register-modal');
    const closeModalBtn = document.getElementById('modal-close-btn');

    if (registerLink && modal && closeModalBtn) {
      
      registerLink.addEventListener('click', function(e) {
        e.preventDefault();
        modal.style.display = 'flex';
      });

      closeModalBtn.addEventListener('click', function() {
        modal.style.display = 'none';
      });

      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          modal.style.display = 'none';
        }
      });
    }

  </script>
</body>
</html>