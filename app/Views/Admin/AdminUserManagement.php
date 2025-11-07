<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - User Management</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">
  
  <link rel="icon" type="image/png" href="images/cookieLogo.png">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  
  <style>
    :root {
      --bg-light: #F6EFE6;
      --brand-dark: #6D2E24;
      --brand-border: #5A251E;
      --input-light: #ECE0D1;
      --btn-warning: #A05246;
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
    
    .btn-add-new {
      background: var(--brand-dark);
      color: var(--bg-light);
      border: none;
      padding: 10px 20px;
      border-radius: 10px;
      font-family: 'Fredoka One', cursive;
      font-size: 1rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: background-color 0.2s ease;
    }
    .btn-add-new:hover {
      background-color: var(--brand-border);
    }
    
    /* ===== GENERIC DATA TABLE STYLES ===== */
    .data-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }
    
    .data-table th,
    .data-table td {
        text-align: left;
        padding: 20px 15px;
        border-right: 2px solid var(--brand-dark);
    }
    
    .data-table th:first-child,
    .data-table td:first-child {
        padding-left: 0;
    }
    
    .data-table th:last-child,
    .data-table td:last-child {
        border-right: none;
        text-align: center;
    }
    
    .data-table thead tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .data-table tbody tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .data-table th {
        font-size: 0.9rem;
        text-transform: uppercase;
        color: var(--brand-dark);
    }
    
    .data-table td {
        font-size: 1rem;
    }

    .btn-action,
    .btn-warning {
        display: block;
        padding: 6px 10px;
        border: none;
        border-radius: 5px;
        font-family: 'Fredoka One', cursive;
        font-size: 0.75rem;
        color: var(--bg-light);
        background: var(--brand-dark);
        cursor: pointer;
        width: 100px;
        margin: 5px auto;
        text-align: center;
        text-decoration: none;
    }

    .btn-warning {
        background-color: var(--btn-warning);
    }
    
    .btn-action:hover,
    .btn-warning:hover {
        opacity: 0.8;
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
      overflow-y: auto;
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
    
    /* ===== Modal Form Styles ===== */
    .modal-body form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .modal-body label {
        display: block;
        text-align: left;
        color: var(--brand-dark);
        font-size: 1.1rem;
        margin-bottom: -5px;
        font-weight: 700;
    }
    
    .modal-body input[type="text"],
    .modal-body input[type="email"],
    .modal-body input[type="password"],
    .modal-body select {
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
        margin-top: 15px;
    }
    .modal-btn:hover {
        background-color: #5A251E;
    }
    
    /* ===== Delete/Deactivate Confirmation Styles ===== */
    .confirm-modal-body {
        text-align: center;
        font-size: 1.3rem;
        line-height: 1.6;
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

    .text-muted {
        color: #999;
        font-style: italic;
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
      }
      .main-header h1 {
        font-size: 2.2rem;
      }
      .data-table th,
      .data-table td {
        padding: 15px 10px;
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
          <li class="active"><a href="<?= base_url('AdminUserManagement'); ?>">User Management</a></li>
          <li ><a href="<?= base_url('AdminTransaction'); ?>">Transaction Records</a></li>
          <li><a href="<?= base_url('AdminSalesReport'); ?>">Sales / Reports</a></li>
          <li ><a href="<?= base_url('AdminSetting'); ?>">Settings</a></li>
        </ul>
      </nav>
    </aside>
    
    <main class="main-content">
      
      <header class="main-header">
        <h1>User Management</h1>
        <button class="btn-add-new" id="add-user-btn">
          <i class="fas fa-plus"></i>
          Add New User
        </button>
      </header>
      
      <div class="data-table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Role</th>
              <th>Email</th>
              <th>Contact</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="staff-table-body">
            <!-- Staff data will be loaded here -->
          </tbody>
        </table>
      </div>
      
    </main>
    
  </div>
  
  <div id="add-user-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Add New User</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="modal-body">
        <form id="add-user-form">
          <label for="user-name">Name</label>
          <input type="text" id="user-name" name="user-name" required>

          <label for="user-email">Email</label>
          <input type="email" id="user-email" name="user-email" required>

          <label for="user-role">Role</label>
          <select id="user-role" name="user-role" required>
            <option value="Staff">Staff</option>
          </select>

          <label for="user-contact">Contact (required for customers)</label>
          <input type="text" id="user-contact" name="user-contact" placeholder="e.g., +1234567890">

          <label for="user-password">Password</label>
          <input type="password" id="user-password" name="user-password" required>

          <button type="submit" class="modal-btn">Save User</button>
        </form>
      </div>
    </div>
  </div>
  
  <div id="deactivate-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="deactivate-title">Deactivate User</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="confirm-modal-body">
        <p>Are you sure you want to <span id="deactivate-action-text">deactivate</span> this user?</p>
        <p><strong><span id="deactivate-user-name"></span></strong></p>
        <div class="confirm-buttons">
          <button class="btn-yes" id="confirm-deactivate-yes">Yes</button>
          <button class="btn-no" id="confirm-deactivate-no">No</button>
        </div>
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
    
    const addUserModal = document.getElementById('add-user-modal');
    const deactivateModal = document.getElementById('deactivate-modal');

    const addUserBtn = document.getElementById('add-user-btn');
    const addUserForm = document.getElementById('add-user-form');
    const staffTableBody = document.getElementById('staff-table-body');

    // Load staff data on page load
    async function loadStaffData() {
      try {
        const response = await fetch('<?= base_url('getStaff'); ?>');
        const result = await response.json();

        if (result.success) {
          displayStaffData(result.staff);
        } else {
          console.error('Failed to load staff data:', result.message);
        }
      } catch (error) {
        console.error('Error loading staff data:', error);
      }
    }

    function displayStaffData(staff) {
      staffTableBody.innerHTML = '';

      if (staff.length === 0) {
        staffTableBody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px;">No users found</td></tr>';
        return;
      }

      staff.forEach(member => {
        const row = document.createElement('tr');
        row.setAttribute('data-user-id', member.id);
        row.setAttribute('data-user-name', member.name);
        row.setAttribute('data-user-status', member.status);
        row.setAttribute('data-user-type', member.role === 'Customer' ? 'customer' : 'staff');

        // Show contact info for customers, empty for staff
        const contactInfo = member.contact || '-';

        // Only show status toggle for staff/admin, not customers
        let actionButton = '';
        if (member.role !== 'Customer') {
          const actionButtonText = member.status === 'Active' ? 'Deactivate' : 'Activate';
          const actionButtonClass = member.status === 'Active' ? 'btn-warning' : 'btn-action';
          actionButton = `<button class="${actionButtonClass} open-deactivate-modal">${actionButtonText}</button>`;
        } else {
          actionButton = '<span class="text-muted">N/A</span>';
        }

        row.innerHTML = `
          <td>${member.id}</td>
          <td>${member.name}</td>
          <td>${member.role}</td>
          <td>${member.email}</td>
          <td>${contactInfo}</td>
          <td class="user-status">${member.status}</td>
          <td>${actionButton}</td>
        `;

        staffTableBody.appendChild(row);
      });
    }

    // Handle role change to show/hide contact field
    const userRoleSelect = document.getElementById('user-role');
    const userContactField = document.getElementById('user-contact');
    const userContactLabel = userContactField.previousElementSibling;

    if (userRoleSelect && userContactField) {
      userRoleSelect.addEventListener('change', (e) => {
        if (e.target.value === 'Customer') {
          userContactField.style.display = 'block';
          userContactLabel.style.display = 'block';
          userContactField.required = true;
        } else {
          userContactField.style.display = 'none';
          userContactLabel.style.display = 'none';
          userContactField.required = false;
          userContactField.value = '';
        }
      });

      // Initially hide contact field for non-customers
      if (userRoleSelect.value !== 'Customer') {
        userContactField.style.display = 'none';
        userContactLabel.style.display = 'none';
        userContactField.required = false;
      }
    }

    if (addUserModal && addUserBtn && addUserForm) {
      addUserBtn.addEventListener('click', (e) => {
        e.preventDefault();
        addUserModal.style.display = 'flex';
      });

      addUserForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData();
        formData.append('name', document.getElementById('user-name').value);
        formData.append('email', document.getElementById('user-email').value);
        formData.append('role', document.getElementById('user-role').value);
        formData.append('password', document.getElementById('user-password').value);

        // Only add contact for customers
        if (document.getElementById('user-role').value === 'Customer') {
          formData.append('contact', document.getElementById('user-contact').value);
        }

        try {
          const response = await fetch('<?= base_url('addStaff'); ?>', {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest'
            }
          });

          const result = await response.json();

          if (result.success) {
            alert(result.message);
            addUserForm.reset();
            addUserModal.style.display = 'none';
            loadStaffData(); // Reload user data
          } else {
            alert('Error: ' + result.message);
          }
        } catch (error) {
          console.error('Error adding user:', error);
          alert('An error occurred while adding the user. Please try again.');
        }
      });
    }

    // Load staff data when page loads
    loadStaffData();

    // Set up close buttons after DOM is ready
    const allCloseButtons = document.querySelectorAll('.modal-close');
    console.log('Found close buttons:', allCloseButtons.length);
    allCloseButtons.forEach((button, index) => {
      console.log('Setting up close button', index);
      button.addEventListener('click', () => {
        console.log('Close button clicked');
        button.closest('.modal-overlay').style.display = 'none';
      });
    });

    let userRowToToggle = null;

    // Deactivate modal elements
    const deactivateModalTitle = document.getElementById('deactivate-title');
    const deactivateActionText = document.getElementById('deactivate-action-text');
    const deactivateUserNameSpan = document.getElementById('deactivate-user-name');
    const confirmDeactivateYes = document.getElementById('confirm-deactivate-yes');
    const confirmDeactivateNo = document.getElementById('confirm-deactivate-no');

    // Use event delegation for dynamically created deactivate buttons
    staffTableBody.addEventListener('click', (e) => {
      console.log('Table clicked, target:', e.target);
      if (e.target.classList.contains('open-deactivate-modal')) {
        console.log('Deactivate button clicked');
        e.preventDefault();
        userRowToToggle = e.target.closest('tr');
        const data = userRowToToggle.dataset;
        const statusCell = userRowToToggle.querySelector('.user-status');
        const isCurrentlyActive = statusCell.innerText === 'Active';

        console.log('Modal elements found:', {
          deactivateModalTitle: !!deactivateModalTitle,
          deactivateActionText: !!deactivateActionText,
          deactivateUserNameSpan: !!deactivateUserNameSpan,
          deactivateModal: !!deactivateModal
        });

        if (deactivateModalTitle && deactivateActionText && deactivateUserNameSpan && deactivateModal) {
          deactivateModalTitle.innerText = isCurrentlyActive ? 'Deactivate User' : 'Activate User';
          deactivateActionText.innerText = isCurrentlyActive ? 'deactivate' : 'activate';
          deactivateUserNameSpan.innerText = data.userName;

          deactivateModal.style.display = 'flex';
          console.log('Modal should be visible now');
        } else {
          console.error('Some modal elements not found');
        }
      }
    });

    // Handle deactivate confirmation
    if (confirmDeactivateYes && confirmDeactivateNo) {
      confirmDeactivateYes.addEventListener('click', async () => {
        if (userRowToToggle) {
          const userId = userRowToToggle.dataset.userId;
          const userType = userRowToToggle.dataset.userType;

          try {
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('user_type', userType);

            const response = await fetch('<?= base_url('toggleStaffStatus'); ?>', {
              method: 'POST',
              body: formData,
              headers: {
                'X-Requested-With': 'XMLHttpRequest'
              }
            });

            const result = await response.json();

            if (result.success) {
              // Update the UI
              const statusCell = userRowToToggle.querySelector('.user-status');
              const button = userRowToToggle.querySelector('.open-deactivate-modal');

              statusCell.innerText = result.new_status;
              userRowToToggle.dataset.userStatus = result.new_status;

              if (result.new_status === 'Active') {
                button.innerText = 'Deactivate';
                button.classList.remove('btn-action');
                button.classList.add('btn-warning');
              } else {
                button.innerText = 'Activate';
                button.classList.remove('btn-warning');
                button.classList.add('btn-action');
              }

              alert(result.message);
            } else {
              alert('Error: ' + result.message);
            }
          } catch (error) {
            console.error('Error toggling user status:', error);
            alert('An error occurred while updating the user status. Please try again.');
          }
        }
        userRowToToggle = null;
        deactivateModal.style.display = 'none';
      });

      confirmDeactivateNo.addEventListener('click', () => {
        userRowToToggle = null;
        deactivateModal.style.display = 'none';
      });
    }

    [addUserModal, deactivateModal].forEach(modal => {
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