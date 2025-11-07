<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Settings</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  
  <style>
    :root {
      --bg-light: #F6EFE6;
      --brand-dark: #6D2E24;
      --brand-border: #5A251E;
      --input-light: #ECE0D1;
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
    
    .btn-logout {
      background: var(--brand-dark);
      color: var(--bg-light);
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      font-family: 'Fredoka One', cursive;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    .btn-logout:hover {
      background-color: var(--brand-border);
    }
    
    /* ===== Settings Form ===== */
    .settings-form-wrapper {
      max-width: 600px;
    }
    
    .settings-form-wrapper label {
      font-size: 1.2rem;
      font-weight: 700;
      display: block;
      margin-top: 25px;
      margin-bottom: 10px;
    }
    
    .settings-form-wrapper input[type="text"],
    .settings-form-wrapper input[type="email"],
    .settings-form-wrapper input[type="password"] {
      width: 100%;
      padding: 15px 20px;
      background: var(--brand-dark);
      color: var(--bg-light);
      border: none;
      border-radius: 10px;
      font-family: 'Fredoka One', cursive;
      font-size: 1.1rem;
      outline: none;
    }
    
    .settings-form-wrapper input::placeholder {
      color: rgba(246, 239, 230, 0.6);
    }
    
    .btn-save-changes {
      width: 100%;
      padding: 18px 20px;
      background: var(--brand-dark);
      color: var(--bg-light);
      border: none;
      border-radius: 10px;
      font-family: 'Fredoka One', cursive;
      font-size: 1.5rem;
      cursor: pointer;
      margin-top: 40px;
      transition: background-color 0.2s ease;
    }
    .btn-save-changes:hover {
      background-color: var(--brand-border);
    }

    /* ===== BASE MODAL STYLES ===== */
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
    
    /* ===== Confirmation Modal Styles (Logout/Save) ===== */
    .confirm-modal-body {
        text-align: center;
        font-size: 1.3rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }
    .confirm-buttons {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }
    .confirm-buttons button {
        padding: 12px 30px;
        border-radius: 10px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.2s ease;
        border: none;
    }
    .confirm-buttons .btn-yes {
        background-color: var(--brand-dark);
        color: var(--bg-light);
    }
    .confirm-buttons .btn-yes:hover { background-color: #4A1E18; }
    .confirm-buttons .btn-no {
        background-color: var(--bg-light);
        color: var(--brand-dark);
    }
    .confirm-buttons .btn-no:hover { background-color: #E0D1C4; }
    
    /* ===== NEW: Authentication Modal Styles ===== */
    #auth-modal .modal-body label {
        display: block;
        text-align: left;
        color: var(--brand-dark);
        font-size: 1.1rem;
        margin-bottom: 10px;
        font-weight: 700;
    }
    #auth-modal .modal-body input[type="password"] {
        width: 100%;
        padding: 12px 20px;
        border: none;
        background-color: var(--input-light);
        border-radius: 30px;
        color: var(--brand-dark);
        font-family: 'Fredoka One', cursive;
        font-size: 1rem;
        outline: none;
        box-shadow: inset 0 3px 6px rgba(0,0,0,0.15);
        margin-bottom: 20px;
    }
    #auth-modal .modal-btn {
        background-color: var(--brand-dark);
        color: var(--bg-light);
        padding: 14px 40px;
        border: none;
        border-radius: 30px;
        font-family: 'Fredoka One', cursive;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 15px;
    }
    #auth-modal .modal-btn:hover { background-color: #5A251E; }
    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
      }
      .main-header h1 {
        font-size: 2.2rem;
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
      .btn-logout {
        align-self: flex-start;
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

  <div class="dashboard-container">
    
    <aside class="sidebar">
      <div class="sidebar-logo">
        <img src="images/cookieLogo.png" alt="Logo">
        <h2>Dessert Delight</h2>
      </div>
      
      <nav class="sidebar-nav">
        <ul>
           <li><a href="<?= base_url('AdminHomePage'); ?>">Home</a></li>
          <li ><a href="<?= base_url('AdminMenuManagement'); ?>">Menu Management</a></li>
          <li ><a href="<?= base_url('AdminUserManagement'); ?>">User Management</a></li>
          <li ><a href="<?= base_url('AdminTransaction'); ?>">Transaction Records</a></li>
          <li><a href="<?= base_url('AdminSalesReport'); ?>">Sales / Reports</a></li>
          <li class="active"><a href="<?= base_url('AdminSetting'); ?>">Settings</a></li>
        </ul>
      </nav>
    </aside>
    
    <main class="main-content">
      
      <header class="main-header">
        <h1>Settings</h1>
        <button class="btn-logout" id="logout-btn">Log Out</button>
      </header>
      
      <div class="settings-form-wrapper">
        <form id="settings-form">
          <label for="admin-name">Admin Name:</label>
          <input type="text" id="admin-name" name="admin-name" value="<?= session()->get('admin_name') ?? 'Administrator' ?>">

          <label for="admin-email">Email:</label>
          <input type="email" id="admin-email" name="admin-email" value="<?= session()->get('admin_email') ?? 'admin@example.com' ?>">
          
          <label for="admin-password">Change Password:</label>
          <input type="password" id="admin-password" name="admin-password" placeholder="Enter new password">
          
         
          
          <button type="button" class="btn-save-changes" id="save-changes-btn">Save Changes</button>
        </form>
      </div>
      
    </main>
    
  </div>
  
  <div id="logout-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Are you sure you want to logout?</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="confirm-modal-body"> <div class="confirm-buttons"> <button class="btn-yes" id="confirm-logout-yes">Yes</button>
          <button class="btn-no" id="confirm-logout-no">No</button>
        </div>
      </div>
    </div>
  </div>
  
  <div id="save-confirm-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Confirm Save</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="confirm-modal-body">
        <p>Are you sure you want to save these changes?</p>
        <div class="confirm-buttons">
          <button class="btn-yes" id="confirm-save-yes">Yes</button>
          <button class="btn-no" id="confirm-save-no">No</button>
        </div>
      </div>
    </div>
  </div>
  
  <div id="auth-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Admin Authentication</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="modal-body">
        <form id="auth-form">
          <label for="auth-password">Enter your current password to confirm changes:</label>
          <input type="password" id="auth-password" name="auth-password" required>
          <button type="submit" class="modal-btn">Confirm Changes</button>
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
    
    const logoutModal = document.getElementById('logout-modal');
    const saveConfirmModal = document.getElementById('save-confirm-modal');
    const authModal = document.getElementById('auth-modal');
    
    const allCloseButtons = document.querySelectorAll('.modal-close');
    
    const settingsForm = document.getElementById('settings-form');
    const saveChangesBtn = document.getElementById('save-changes-btn');
    const confirmSaveYes = document.getElementById('confirm-save-yes');
    const confirmSaveNo = document.getElementById('confirm-save-no');
    const authForm = document.getElementById('auth-form');
    const authPasswordInput = document.getElementById('auth-password');

    if (settingsForm && saveChangesBtn && saveConfirmModal && authModal) {
      saveChangesBtn.addEventListener('click', () => {
        saveConfirmModal.style.display = 'flex';
      });

      confirmSaveYes.addEventListener('click', () => {
        saveConfirmModal.style.display = 'none';
        authModal.style.display = 'flex';
        authPasswordInput.value = '';
        authPasswordInput.focus();
      });
      
      confirmSaveNo.addEventListener('click', () => {
        saveConfirmModal.style.display = 'none';
      });

      authForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const enteredPassword = authPasswordInput.value;

        if (!enteredPassword) {
          alert('Please enter your password to confirm.');
          return;
        }

        // Collect form data
        const formData = new FormData();
        formData.append('current_password', enteredPassword);

        // Get values from the settings form
        const adminName = document.getElementById('admin-name').value;
        const adminEmail = document.getElementById('admin-email').value;
        const adminPassword = document.getElementById('admin-password').value;

        if (adminName) formData.append('name', adminName);
        if (adminEmail) formData.append('email', adminEmail);
        if (adminPassword) formData.append('password', adminPassword);

        try {
          const response = await fetch('<?= base_url('AdminSetting'); ?>', {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });

          const result = await response.json();

          if (result.success) {
            alert('Settings updated successfully!');

            // Clear password fields
            document.getElementById('admin-password').value = '';
            authPasswordInput.value = '';

            // Close modal
            authModal.style.display = 'none';
          } else {
            alert('Error: ' + result.message);
          }
        } catch (error) {
          console.error('Error updating settings:', error);
          alert('An error occurred while updating settings. Please try again.');
        }
      });
    }

    const logoutBtn = document.getElementById('logout-btn');
    if (logoutModal) { 
      const confirmLogoutYes = document.getElementById('confirm-logout-yes');
      const confirmLogoutNo = document.getElementById('confirm-logout-no');
      
      if(logoutBtn && confirmLogoutYes && confirmLogoutNo) {
        logoutBtn.addEventListener('click', () => {
          logoutModal.style.display = 'flex';
        });
        confirmLogoutYes.addEventListener('click', () => {
          console.log('Logging out...');
          window.location.href = '<?= base_url('AdminLogout'); ?>';
          logoutModal.style.display = 'none';
        });
        confirmLogoutNo.addEventListener('click', () => {
          logoutModal.style.display = 'none';
        });
      }
    }

    allCloseButtons.forEach(button => {
      button.addEventListener('click', () => {
        button.closest('.modal-overlay').style.display = 'none';
      });
    });
    
    [logoutModal, saveConfirmModal, authModal].forEach(modal => {
      if (modal) { 
        modal.addEventListener('click', (e) => {
          if (e.target === modal) { 
            modal.style.display = 'none';
          }
        });
      }
    });

  </script>
</body>
</html>