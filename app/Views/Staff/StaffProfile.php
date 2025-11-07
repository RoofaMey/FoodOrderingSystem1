<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Staff Profile</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  
  <link rel="icon" type="image/png" href="<?= base_url('images/cookieLogo.png'); ?>">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  
  <style>
    :root {
      --bg-light: #F6EFE6;
      --brand-dark: #6D2E24;
      --brand-border: #5A251E;
      --profile-blue-border: #80BFFF;
    }
    
    *{
      box-sizing:border-box;
      margin: 0;
      padding: 0;
    }
    
    body{
      font-family:'Fredoka One',cursive;
      background: var(--bg-light);
      color: var(--brand-dark);
      overflow-x:hidden;
    }

    /* ===== TOP BAR (from previous code) ===== */
    .top-bar{
      width:100%;
      background: var(--brand-dark);
      border-bottom:3px solid var(--brand-border);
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
    
    /* ===== DASHBOARD LAYOUT ===== */
    .dashboard-container {
      display: flex;
      margin-top: 40px;
      min-height: calc(100vh - 40px);
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width: 280px;
      background: var(--brand-dark);
      color: var(--bg-light);
      padding: 25px;
      flex-shrink: 0;
    }
    
    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 15px;
      padding-bottom: 20px;
      margin-bottom: 20px;
      border-bottom: 2px solid rgba(246, 239, 230, 0.2);
    }
    
    .sidebar-logo img {
      width: 40px;
      height: 40px;
    }
    
    .sidebar-logo h2 {
      margin: 0;
      font-size: 1.5rem;
    }

    .sidebar-nav ul {
      list-style: none;
    }
    
    .sidebar-nav li {
      margin-bottom: 10px;
    }
    
    .sidebar-nav a {
      display: block;
      text-decoration: none;
      color: var(--bg-light);
      font-size: 1.1rem;
      padding: 15px 20px;
      border-radius: 10px;
      transition: background-color 0.2s ease;
    }
    
    .sidebar-nav a:hover {
      background-color: rgba(246, 239, 230, 0.1);
    }
    
    .sidebar-nav li.active a {
      background-color: var(--bg-light);
      color: var(--brand-dark);
      font-weight: 700;
    }

    /* ===== MAIN CONTENT ===== */
    .main-content {
      flex-grow: 1;
      padding: 40px;
    }
    
    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }
    
    .main-header h1 {
      margin: 0;
      font-size: 2.8rem;
    }
    
    .notification-bell {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      color: var(--brand-dark);
      cursor: pointer;
    }
    .notification-badge {
      position: absolute;
      top: -6px;
      right: -8px;
      min-width: 20px;
      padding: 2px 6px;
      border-radius: 999px;
      background: #FF4D4F;
      color: #fff;
      font-size: 0.65rem;
      line-height: 1;
      font-weight: 700;
      text-align: center;
    }
    
    /* ===== NEW: PROFILE SECTION STYLES ===== */
    .profile-card {
      background: var(--brand-dark);
      color: var(--bg-light);
      padding: 30px 50px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      display: flex;
      gap: 50px;
      align-items: flex-start;
      max-width: 800px;
      margin: 0 auto;
      border: 3px solid var(--profile-blue-border);
    }

    .profile-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    .profile-photo-container {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background-color: var(--bg-light);
        border: 4px solid var(--profile-blue-border);
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        position: relative;
    }

    .profile-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .btn-change-photo {
        background-color: var(--profile-blue-border);
        color: var(--brand-dark);
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        font-family: 'Fredoka One', cursive;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    .btn-change-photo:hover {
        background-color: #6DA3FF;
    }

    .profile-right {
        flex-grow: 1;
        padding-left: 30px;
        border-left: 2px solid rgba(246, 239, 230, 0.3);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .profile-right h2 {
        font-size: 1.8rem;
        margin-bottom: 20px;
        color: var(--profile-blue-border);
    }

    .profile-info {
        list-style: none;
        margin-bottom: 30px;
        padding: 0;
    }
    .profile-info li {
        margin-bottom: 10px;
        font-size: 1.1rem;
        display: flex;
        gap: 10px;
    }
    .profile-info li strong {
        width: 120px;
        flex-shrink: 0;
    }
    .profile-info li span {
        flex-grow: 1;
    }

    .btn-logout {
        background-color: var(--bg-light);
        color: var(--brand-dark);
        padding: 12px 30px;
        border: none;
        border-radius: 10px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
        margin-top: 20px;
        align-self: flex-start;
    }
    .btn-logout:hover {
        background-color: #fff;
        transform: translateY(-2px);
    }
    
    /* ===== NEW: LOGOUT MODAL STYLES ===== */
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
      max-width: 550px;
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
    
    #logout-modal .modal-content {
        max-width: 400px;
        text-align: center;
    }
    #logout-modal .modal-header {
        justify-content: center;
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    #logout-modal .modal-header h2 {
        font-size: 2rem;
        color: var(--brand-dark);
    }
    #logout-modal .modal-close {
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 2.5rem;
    }
    .logout-buttons {
        margin-top: 30px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    .logout-buttons button {
        padding: 12px 30px;
        border-radius: 10px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.2s ease;
        border: none;
    }
    .logout-buttons .btn-yes {
        background-color: var(--brand-dark);
        color: var(--bg-light);
    }
    .logout-buttons .btn-yes:hover {
        background-color: #4A1E18;
    }
    .logout-buttons .btn-no {
        background-color: var(--bg-light);
        color: var(--brand-dark);
    }
    .logout-buttons .btn-no:hover {
        background-color: #E0D1C4;
    }


    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
      }
      .main-header h1 {
        font-size: 2.2rem;
      }
      .profile-card {
        padding: 25px 30px;
        gap: 30px;
      }
      .profile-photo-container {
        width: 120px;
        height: 120px;
      }
      .profile-right h2 {
        font-size: 1.6rem;
      }
      .profile-info li {
        font-size: 1rem;
      }
    }
    
    @media (max-width: 768px) {
      .dashboard-container {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        min-height: auto;
      }
      .main-content {
        padding: 20px;
      }
      .main-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      .profile-card {
        flex-direction: column;
        align-items: center;
        gap: 30px;
        padding: 30px 20px;
      }
      .profile-right {
        border-left: none;
        padding-left: 0;
        border-top: 2px solid rgba(246, 239, 230, 0.3);
        padding-top: 30px;
        margin-top: 20px;
        width: 100%;
        align-items: center;
      }
      .profile-right h2 {
        text-align: center;
      }
      .profile-info {
        width: 100%;
        max-width: 300px;
      }
      .profile-info li {
        flex-direction: column;
        align-items: flex-start;
        margin-bottom: 15px;
      }
      .profile-info li strong {
        width: auto;
        margin-bottom: 5px;
      }
      .btn-logout {
        align-self: center;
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

<?php
  $notificationCount = $notifications ?? 0;
?>

  <div class="dashboard-container">
    
    <aside class="sidebar">
      <div class="sidebar-logo">
        <img src="<?= base_url('images/cookieLogo.png'); ?>" alt="Logo">
        <h2>Dessert Delight</h2>
      </div>
      
      <nav class="sidebar-nav">
        <ul>
          <li><a href="<?= base_url('StaffHome'); ?>">Home</a></li>
          <li><a href="<?= base_url('StaffActive'); ?>">Active Orders</a></li>
          <li><a href="<?= base_url('StaffCompleted'); ?>">Completed Orders</a></li>
          <li><a href="<?= base_url('StaffRefund'); ?>">Cancelled / Refunded Orders</a></li>
          <li class="active"><a href="<?= base_url('StaffProfile'); ?>">Profile</a></li>
        </ul>
      </nav>
    </aside>
    
    <main class="main-content">
      
      <header class="main-header">
        <h1>Staff Profile</h1>
        <div class="notification-bell">
          <i class="fas fa-bell"></i>
          <?php if ($notificationCount > 0): ?>
            <span class="notification-badge"><?= esc($notificationCount); ?></span>
          <?php else: ?>
            <span class="notification-badge" style="display:none"></span>
          <?php endif; ?>
        </div>
      </header>
      
      <div class="profile-card">
        <div class="profile-left">
          <div class="profile-photo-container">
            <img id="profile-picture" class="profile-photo" src="<?= base_url('images/default-profile.png'); ?>" alt="Profile Picture">
          </div>
          <input type="file" id="photo-upload" accept="image/*" style="display: none;">
          <button class="btn-change-photo" id="change-photo-btn">Change Photo</button>
        </div>
        
        <div class="profile-right">
          <h2>Personal Information</h2>
          <ul class="profile-info">
            <li><strong>Name:</strong> <span><?= esc($staff_name ?? 'Unknown'); ?></span></li>
            <li><strong>Email:</strong> <span><?= esc($staff_email ?? 'Unknown'); ?></span></li>
            <li><strong>Role:</strong> <span><?= esc($staff_role ?? 'Staff'); ?></span></li>
            <li><strong>Status:</strong> <span><?= esc($staff_status ?? 'Active'); ?></span></li>
            <li><strong>Date Joined:</strong> <span><?= esc($created_at ?? 'N/A'); ?></span></li>
          </ul>
          <button class="btn-logout" id="logout-btn">Logout</button>
        </div>
      </div>
      
    </main>
    
  </div>

  <div id="logout-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Are you sure you want to logout?</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="logout-buttons">
        <button class="btn-yes" id="confirm-logout-yes">Yes</button>
        <button class="btn-no" id="confirm-logout-no">No</button>
      </div>
    </div>
  </div>

  
<script>
    const scroller = document.querySelector('.scroller');
    if (scroller) {
      let pairsHTML = '';
      for (let i = 0; i < 40; i++) {
        pairsHTML += `<div class="pair"><img src="<?= base_url('images/cookieLogo.png'); ?>" alt="cookie"><span>Yummy Delight</span></div>`;
      }
      scroller.innerHTML = pairsHTML + pairsHTML;
    }

    const changePhotoBtn = document.getElementById('change-photo-btn');
    const photoUploadInput = document.getElementById('photo-upload');
    const profilePictureImg = document.getElementById('profile-picture');

    if (changePhotoBtn && photoUploadInput && profilePictureImg) {
      changePhotoBtn.addEventListener('click', () => {
        photoUploadInput.click();
      });

      photoUploadInput.addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = (e) => {
            profilePictureImg.src = e.target.result;
          };
          reader.readAsDataURL(file);
        }
      });
    }

    const logoutBtn = document.getElementById('logout-btn');
    const logoutModal = document.getElementById('logout-modal');
    const confirmLogoutYes = document.getElementById('confirm-logout-yes');
    const confirmLogoutNo = document.getElementById('confirm-logout-no');
    
    const allCloseButtons = document.querySelectorAll('.modal-close');

    if (logoutBtn && logoutModal) {
      logoutBtn.addEventListener('click', () => {
        logoutModal.style.display = 'flex';
      });
    }

    if (confirmLogoutYes) {
      confirmLogoutYes.addEventListener('click', () => {
        window.location.href = "<?= base_url('StaffLogout'); ?>";
        logoutModal.style.display = 'none';
      });
    }

    if (confirmLogoutNo) {
      confirmLogoutNo.addEventListener('click', () => {
        logoutModal.style.display = 'none';
      });
    }

    allCloseButtons.forEach(button => {
      button.addEventListener('click', () => {
        button.closest('.modal-overlay').style.display = 'none';
      });
    });
    
    if (logoutModal) {
      logoutModal.addEventListener('click', (e) => {
        if (e.target === logoutModal) {
          logoutModal.style.display = 'none';
        }
      });
    }
    
  </script>
</body>
</html>