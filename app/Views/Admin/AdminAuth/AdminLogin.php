<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Admin Login</title>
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
      display:flex; align-items:center; justify-content: flex-start;
      padding:14px 4%;
      margin-top:40px;
      position:relative;
      z-index:1000;
    }
    .logo{display:flex;align-items:center;gap:18px;}
    .logo h1{ margin:0; font-size:52px; color: var(--brand-dark); }
    .cookie-logo{width:80px;height:80px;object-fit:contain;}

    /* ===== Floating Cookies ===== */
    .floating-cookie {
        position: absolute;
        background-image: url('images/cookieLogo.png');
        background-size: contain;
        background-repeat: no-repeat;
        animation: float-rotate 10s ease-in-out infinite alternate;
        z-index: 1;
    }
    .cookie-top-right { top: 60px; right: 8%; width: 40px; height: 40px; animation-delay: -2s;}
    .cookie-mid-right { top: 70px; right: 2%; width: 30px; height: 30px; animation-delay: -5s;}

    @keyframes float-rotate {
        0% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(180deg); }
        100% { transform: translateY(0) rotate(360deg); }
    }

    /* ===== LOGIN FORM SECTION ===== */
    .login-container-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 20px;
    }
    .login-box {
        background-color: var(--brand-dark);
        border-radius: 30px;
        width: 100%;
        max-width: 800px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
        display: flex;
        min-height: 500px;
    }

    .login-form-content {
        width: 60%;
        padding: 50px 60px;
        position: relative;
        z-index: 2;
    }

    .login-box::after {
        content: '';
        position: absolute;
        top: -10%;
        right: -12%;
        width: 400px;
        height: 120%;
        background-color: var(--bg-light);
        border-radius: 50%;
        z-index: 1;

        background-image:
            radial-gradient(circle at 20% 30%, var(--brand-dark) 20px, transparent 20.5px),
            radial-gradient(circle at 50% 50%, var(--brand-dark) 30px, transparent 30.5px),
            radial-gradient(circle at 60% 80%, var(--brand-dark) 25px, transparent 25.5px),
            radial-gradient(circle at 30% 70%, var(--brand-dark) 15px, transparent 15.5px),
            radial-gradient(circle at 75% 25%, var(--brand-dark) 10px, transparent 10.5px);
    }


    .login-box h2 {
        color: var(--bg-light);
        font-size: 2.8rem;
        margin-bottom: 40px;
    }

    .login-box label {
        display: block;
        text-align: left;
        color: var(--bg-light);
        font-size: 1.1rem;
        margin-top: 25px;
        margin-bottom: 10px;
        font-weight: 700;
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
    }

    .login-box .forgot-link {
        display: block;
        margin-top: 15px;
        color: var(--bg-light);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.2s ease;
        text-align: right;
        cursor: pointer;
    }
    .login-box .forgot-link:hover {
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
        margin-top: 30px;
        transition: background-color 0.3s ease, transform 0.2s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .login-btn:hover {
        background-color: #fff;
        transform: translateY(-3px);
    }

    /* ===== MODAL STYLES ===== */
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

    .modal-body p {
        font-size: 1rem;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .modal-body label {
        display: block;
        text-align: left;
        color: var(--brand-dark);
        font-size: 1.1rem;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .modal-body input[type="email"] {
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
    }
    .modal-btn:hover {
        background-color: #5A251E;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
      .logo .cookie-logo{width: 60px; height: 60px;}
      .login-box { max-width: 650px; }
      .login-box::after {
        right: -20%;
        width: 350px;
      }
    }

    @media(max-width:768px) {
      .login-form-content { width: 100%; }
      .login-box {
        flex-direction: column;
        max-width: 450px;
      }
      .login-box::after {
        display: none;
      }
      .login-form-content {
        padding: 40px 30px;
      }
      .login-box h2 {
        font-size: 2.2rem;
      }
      .floating-cookie {
        display: none;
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
      <img class="cookie-logo" src="images/cookieLogo.png" alt="logo">
    </div>
  </header>

  <div class="floating-cookie cookie-top-right"></div>
  <div class="floating-cookie cookie-mid-right"></div>

  <main class="login-container-wrapper">
    <div class="login-box">
      <div class="login-form-content">
        <h2>WELCOME BACK!</h2>
        <?php if(session()->getFlashdata('error')): ?>
            <div style="color: #E55858; background: rgba(229, 88, 88, 0.1); padding: 10px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; text-align: center;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
       <form action="<?= base_url('AdminLogin') ?>" method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <a id="forgot-link" class="forgot-link">Forgot Password?</a>

            <button type="submit" class="login-btn">Sign in</button>
        </form>
      </div>
    </div>
  </main>

  <div id="forgot-password-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Reset Password</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="modal-body">
        <p>Enter the email associated with your account, and we'll send you a link to reset your password.</p>
        <form id="reset-form">
          <label for="reset-email">Email</label>
          <input type="email" id="reset-email" name="reset-email" required>
          <button type="submit" class="modal-btn">Send Reset Link</button>
        </form>
      </div>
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

    const forgotLink = document.getElementById('forgot-link');
    const forgotModal = document.getElementById('forgot-password-modal');

    if (forgotModal) {
      const forgotModalClose = forgotModal.querySelector('.modal-close');
      const resetForm = document.getElementById('reset-form');

      if (forgotLink && forgotModalClose && resetForm) {

        forgotLink.addEventListener('click', (e) => {
          e.preventDefault();
          forgotModal.style.display = 'flex';
        });

        forgotModalClose.addEventListener('click', () => {
          forgotModal.style.display = 'none';
        });

        forgotModal.addEventListener('click', (e) => {
          if (e.target === forgotModal) {
            forgotModal.style.display = 'none';
          }
        });

        resetForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const email = document.getElementById('reset-email').value;
          alert('If an account with email ' + email + ' exists, a reset link will be sent.');
          forgotModal.style.display = 'none';
        });
      }
    }

  </script>
</body>
</html>