<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Settings</title>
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
    0% {opacity: 0; transform: translateY(-10px);}
    100% {opacity: 1; transform: translateY(0);}
  }
  .nav-list a {
    padding: 10px;
    font-size: 1rem;
    width: 100%;
  }
}


    /* ===== SETTINGS PAGE STYLES ===== */
    .settings-container {
        padding: 50px 5%;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
    }
    .profile-card {
        background-color: var(--deep);
        color: var(--cream);
        border-radius: 25px;
        padding: 40px;
        width: 100%;
        max-width: 850px;
        display: flex;
        gap: 30px;
        align-items: center;
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        animation: card-pop-in 0.6s ease-out;
    }
    @keyframes card-pop-in {
        0% { transform: scale(0.9) translateY(20px); opacity: 0; }
        100% { transform: scale(1) translateY(0); opacity: 1; }
    }
    .profile-left {
        flex: 0 0 160px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }
    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background-color: var(--cream);
        border: 4px solid var(--accent);
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }
    .profile-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-card-btn {
        background-color: var(--cream);
        color: var(--deep);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-family: 'Fredoka One', cursive;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        width: 100%;
    }
    .profile-card-btn:hover {
        background-color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .divider {
        width: 3px;
        background-color: var(--cream);
        align-self: stretch;
        min-height: 250px;
        border-radius: 2px;
        opacity: 0.6;
    }
    .profile-right {
        flex: 1;
        padding-left: 25px;
    }
    .profile-right h2 {
        font-size: 2.2rem;
        margin-top: 0;
        margin-bottom: 25px;
    }
    .profile-info p {
        margin: 12px 0;
        font-size: 1.15rem;
        line-height: 1.6;
        color: var(--cream);
    }

    .profile-right .change-password-btn {
        margin-top: 15px;
        max-width: initial;
        width: auto;
        display: inline-block;
        margin-right: 10px;
    }
    .profile-right .logout-btn {
         margin-top: 15px;
         max-width: initial;
         width: auto;
         display: inline-block;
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
    .modal-style .form-label {
        color: var(--cream);
    }
    .modal-style .form-control-style {
        background-color: var(--accent);
        border: 1px solid var(--deep);
        color: var(--cream);
        border-radius: 8px;
    }
    .modal-style .form-control-style:focus {
        background-color: var(--accent);
        color: var(--cream);
        border-color: var(--cream);
        box-shadow: 0 0 0 0.25rem rgba(252, 236, 210, 0.25);
    }
    .modal-style .form-control-style::placeholder {
        color: rgba(252, 236, 210, 0.7);
    }
    .modal-style .form-control-style.is-invalid {
        border-color: #ff8080;
    }


    /* ===== RESPONSIVE ===== */
    @media(max-width:992px){
      .logo h1{font-size:46px}
    }
    @media(max-width: 768px) {
        .profile-card {
            flex-direction: column;
            padding: 30px 25px;
            max-width: 500px;
        }
        .divider {
            width: 80%;
            height: 3px;
            min-height: 0;
            margin: 20px 0;
        }
        .profile-right {
            padding-left: 0;
            text-align: center;
            width: 100%;
        }
        .profile-right .change-password-btn,
        .profile-right .logout-btn {
           display: block;
           width: 100%;
           margin-right: 0;
           margin-bottom: 10px;
           max-width: 100%;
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
        gap: 16px;
        padding: 8px 0;
        margin: 0 auto;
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
    <div class="menu-toggle" id="mobile-menu">☰</div>
    <ul class="nav-list">
      <li><a href="<?= base_url('CustomerHomePage'); ?>" class="active">Home</a></li>
      <li><a href="<?= base_url('CustomerMenu_Logged_in'); ?>">Menu</a></li>
      <li><a href="<?= base_url('CustomerCart'); ?>">Your Cart</a></li>
      <li><a href="<?= base_url('CustomerPurchases'); ?>">Your Purchases</a></li>
      <li><a href="<?= base_url('CustomerSetting'); ?>">Settings</a></li>
    </ul>
  </nav>

  </header>

  <main class="settings-container">
    <div class="profile-card">

      <div class="profile-left">
        <div class="profile-photo" id="profilePhotoPreview">
        </div>
        <input type="file" id="profilePhotoInput" accept="image/*" style="display: none;">
        <button class="profile-card-btn" id="changePhotoButton">Change Photo</button>
      </div>

      <div class="divider"></div>

      <div class="profile-right">
        <h2>Personal Information</h2>
        <div class="profile-info">
          <p>Username: <?= esc($username) ?></p>
          <p>Email: <?= esc($email) ?></p>
          <p>Contact: <?= esc($contact) ?></p>
          <p>Date Joined: <?= esc($created) ?></p>
        </div>
        <button class="profile-card-btn change-password-btn" data-bs-toggle="modal" data-bs-target="#changePasswordModal">Change Password</button>
        <button class="profile-card-btn logout-btn" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal">Logout</button>
      </div>

    </div>
  </main>

  <div class="modal fade" id="logoutConfirmModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-style">
        <div class="modal-header">
          <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to logout your account?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary modal-btn-secondary" data-bs-dismiss="modal">No</button>
          <a href="<?= base_url('CustomerHomepage_not_login') ?>" class="btn modal-btn-primary">Yes</a> </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-style">
        <div class="modal-header">
          <h5 class="modal-title" id="passwordModalLabel">Change Password</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="changePasswordForm">
            <div class="mb-3">
              <label for="oldPassword" class="form-label">Old Password</label>
              <input type="password" class="form-control form-control-style" id="oldPassword" required>
            </div>
            <div class="mb-3">
              <label for="newPassword" class="form-label">New Password</label>
              <input type="password" class="form-control form-control-style" id="newPassword" required>
            </div>
            <div class="mb-3">
              <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
              <input type="password" class="form-control form-control-style" id="confirmNewPassword" required>
              <div class="invalid-feedback" id="passwordMismatchError" style="display: none; color: #ffdddd; margin-top: 5px;">
                New passwords do not match.
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary modal-btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn modal-btn-primary" id="submitPasswordChange">Submit</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="passwordSuccessModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-style">
        <div class="modal-header">
          <h5 class="modal-title" id="successModalLabel">Success</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Password has been changed successfully.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn modal-btn-primary" data-bs-dismiss="modal">OK</button>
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

  const changePhotoButton = document.getElementById('changePhotoButton');
  const profilePhotoInput = document.getElementById('profilePhotoInput');
  const profilePhotoPreview = document.getElementById('profilePhotoPreview');

  changePhotoButton.addEventListener('click', () => {
    profilePhotoInput.click();
  });

  profilePhotoInput.addEventListener('change', (event) => {
    const file = event.target.files[0];
    if (file && file.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = (e) => {
        profilePhotoPreview.innerHTML = `<img src="${e.target.result}" alt="Profile Photo Preview">`;
        console.log("File selected:", file.name);
      }
      reader.readAsDataURL(file);
    } else {
      alert("Please select a valid image file.");
    }
  });

  
  const changePasswordModalEl = document.getElementById('changePasswordModal');
  const changePasswordModal = new bootstrap.Modal(changePasswordModalEl);
  const passwordSuccessModalEl = document.getElementById('passwordSuccessModal');
  const passwordSuccessModal = new bootstrap.Modal(passwordSuccessModalEl);
  const submitPasswordButton = document.getElementById('submitPasswordChange');
  const newPasswordInput = document.getElementById('newPassword');
  const confirmNewPasswordInput = document.getElementById('confirmNewPassword');
  const passwordMismatchError = document.getElementById('passwordMismatchError');
  const changePasswordForm = document.getElementById('changePasswordForm');
  const oldPasswordInput = document.getElementById('oldPassword');

  submitPasswordButton.addEventListener('click', () => {
    const oldPassword = oldPasswordInput.value.trim();
    const newPassword = newPasswordInput.value.trim();
    const confirmNewPassword = confirmNewPasswordInput.value.trim();

    passwordMismatchError.style.display = 'none';
    confirmNewPasswordInput.classList.remove('is-invalid');

    if (!oldPassword || !newPassword || !confirmNewPassword) {
      alert("Please fill in all password fields.");
      return;
    }

    if (newPassword !== confirmNewPassword) {
      passwordMismatchError.style.display = 'block';
      confirmNewPasswordInput.classList.add('is-invalid');
      return;
    }

    fetch("<?= base_url('CustomerSetting'); ?>", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: new URLSearchParams({
        oldPassword: oldPassword,
        newPassword: newPassword
      })
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        changePasswordModal.hide();
        passwordSuccessModal.show();
        changePasswordForm.reset();
      } else {
        alert(data.message);
      }
    })
    .catch(err => {
      console.error(err);
      alert("An error occurred while changing password.");
    });
  });

  
  confirmNewPasswordInput.addEventListener('input', () => {
    if (newPasswordInput.value === confirmNewPasswordInput.value) {
      passwordMismatchError.style.display = 'none';
      confirmNewPasswordInput.classList.remove('is-invalid');
    }
  });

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