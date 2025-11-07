<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Dessert Delight - Menu Management</title>
  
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
    
    /* ===== MENU TABLE STYLES ===== */
    .menu-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }
    
    .menu-table {
        width: 100%;
        border-collapse: collapse;
        border-spacing: 0;
    }
    
    .menu-table th,
    .menu-table td {
        text-align: left;
        padding: 20px 15px;
        border-right: 2px solid var(--brand-dark);
    }
    
    .menu-table th:first-child,
    .menu-table td:first-child {
        padding-left: 0;
    }
    
    .menu-table th:last-child,
    .menu-table td:last-child {
        border-right: none;
        text-align: center;
    }
    
    .menu-table thead tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .menu-table tbody tr {
        border-bottom: 2px solid var(--brand-dark);
    }
    
    .menu-table th {
        font-size: 0.9rem;
        text-transform: uppercase;
        color: var(--brand-dark);
    }
    
    .menu-table td {
        font-size: 1rem;
    }

    .btn-edit,
    .btn-delete {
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

    .btn-delete {
        background-color: #A05246;
    }
    
    .btn-edit:hover,
    .btn-delete:hover {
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
    .modal-body input[type="number"],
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
    
    .modal-body .file-input-hidden {
        display: none;
    }
    
    .modal-body .btn-file-upload {
        background-color: var(--input-light);
        color: var(--brand-dark);
        padding: 12px 20px;
        border-radius: 30px;
        text-align: center;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.2s ease;
        box-shadow: inset 0 3px 6px rgba(0,0,0,0.15);
    }
    .modal-body .btn-file-upload:hover {
        background-color: #e0d1c4;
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
    
    /* ===== Delete Confirmation Styles ===== */
    .delete-modal-body {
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

    
    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
      }
      .main-header h1 {
        font-size: 2.2rem;
      }
      .menu-table th,
      .menu-table td {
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
          <li class="active"><a href="<?= base_url('AdminMenuManagement'); ?>">Menu Management</a></li>
          <li><a href="<?= base_url('AdminUserManagement'); ?>">User Management</a></li>
          <li><a href="<?= base_url('AdminTransaction'); ?>">Transaction Records</a></li>
          <li><a href="<?= base_url('AdminSalesReport'); ?>">Sales / Reports</a></li>
          <li><a href="<?= base_url('AdminSetting'); ?>">Settings</a></li>
        </ul>
      </nav>
    </aside>
    
    <main class="main-content">
      
      <header class="main-header">
        <h1>Menu Management</h1>
        <button class="btn-add-new" id="add-item-btn">
          <i class="fas fa-plus"></i>
          Add New Item
        </button>
      </header>
      
      <div class="menu-table-wrapper">
        <table class="menu-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Item Name</th>
              <th>Category</th>
              <th>Price</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="menu-table-body">
            <!-- Menu items will be loaded here -->
          </tbody>
        </table>
      </div>
      
    </main>
    
  </div>
  
  <div id="add-item-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Add New Menu Item</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="modal-body">
        <form id="add-item-form">
          <label for="item-name">Item Name</label>
          <input type="text" id="item-name" name="item-name" required>

          <label for="item-description">Item Description</label>
          <input type="text" id="description-name" name="item-description" required>

          <label for="item-category">Category</label>
          <select id="item-category" name="item-category" required>
            <option value="Dessert">Dessert</option>
            <option value="Pastry">Pastry</option>
          </select>

          <label for="item-price">Price (₱)</label>
          <input type="number" id="item-price" name="item-price" min="0" required>

          <label for="item-status">Status</label>
          <select id="item-status" name="item-status" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
          </select>
          
          <label>Item Image</label>
          <input type="file" id="item-image" name="item-image" accept="image/*" class="file-input-hidden">
          <label for="item-image" class="btn-file-upload">
            <i class="fas fa-upload"></i> Choose Image
          </label>

          <button type="submit" class="modal-btn">Save Item</button>
        </form>
      </div>
    </div>
  </div>
  
  <div id="edit-item-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Edit Menu Item</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="modal-body">
        <form id="edit-item-form">
          <input type="hidden" id="edit-item-id" name="item-id">

          <label for="edit-item-name">Item Name</label>
          <input type="text" id="edit-item-name" name="item-name" required>

          <label for="edit-item-description">Item Description</label>
          <input type="text" id="edit-item-description" name="item-description" required>

          <label for="edit-item-category">Category</label>
          <select id="edit-item-category" name="item-category" required>
            <option value="Dessert">Dessert</option>
            <option value="Pastry">Pastry</option>
          </select>

          <label for="edit-item-price">Price (₱)</label>
          <input type="number" id="edit-item-price" name="item-price" min="0" required>

          <label for="edit-item-status">Status</label>
          <select id="edit-item-status" name="item-status" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
          </select>

          <label>Item Image (leave empty to keep current image)</label>
          <input type="file" id="edit-item-image" name="item-image" accept="image/*" class="file-input-hidden">
          <label for="edit-item-image" class="btn-file-upload">
            <i class="fas fa-upload"></i> Change Image
          </label>

          <button type="submit" class="modal-btn">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
  
  <div id="delete-item-modal" class="modal-overlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Delete Item</h2>
        <span class="modal-close">&times;</span>
      </div>
      <div class="delete-modal-body">
        <p>Are you sure you want to delete this dessert/pastry?</p>
        <p><strong><span id="delete-item-name"></span></strong></p>
        <div class="confirm-buttons">
          <button class="btn-yes" id="confirm-delete-yes">Yes</button>
          <button class="btn-no" id="confirm-delete-no">No</button>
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

    // Modal and form elements
    const addItemModal = document.getElementById('add-item-modal');
    const editItemModal = document.getElementById('edit-item-modal');
    const deleteItemModal = document.getElementById('delete-item-modal');

    const addItemBtn = document.getElementById('add-item-btn');
    const addItemForm = document.getElementById('add-item-form');
    const editItemForm = document.getElementById('edit-item-form');
    const menuTableBody = document.getElementById('menu-table-body');

    // Delete modal elements
    const deleteItemNameSpan = document.getElementById('delete-item-name');
    const confirmDeleteYes = document.getElementById('confirm-delete-yes');
    const confirmDeleteNo = document.getElementById('confirm-delete-no');
    let itemToDelete = null;

    // Load menu items on page load
    async function loadMenuItems() {
      try {
        const response = await fetch('<?= base_url('getMenuItems'); ?>');
        const result = await response.json();

        if (result.success) {
          displayMenuItems(result.menu_items);
        } else {
          console.error('Failed to load menu items:', result.message);
        }
      } catch (error) {
        console.error('Error loading menu items:', error);
      }
    }

    function displayMenuItems(items) {
      menuTableBody.innerHTML = '';

      if (items.length === 0) {
        menuTableBody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px;">No menu items found</td></tr>';
        return;
      }

      items.forEach(item => {
        const row = document.createElement('tr');
        row.setAttribute('data-item-id', item.id);
        row.setAttribute('data-item-name', item.name);
        row.setAttribute('data-item-description', item.description);
        row.setAttribute('data-item-category', item.category);
        row.setAttribute('data-item-price', item.price);
        row.setAttribute('data-item-status', item.status);

        row.innerHTML = `
          <td>${item.id}</td>
          <td>${item.name}</td>
          <td>${item.category}</td>
          <td>₱${parseFloat(item.price).toFixed(2)}</td>
          <td>${item.status}</td>
          <td>
            <button class="btn-edit open-edit-modal">Edit</button>
            <button class="btn-delete open-delete-modal">Delete</button>
          </td>
        `;

        menuTableBody.appendChild(row);
      });
    }

    // Add item functionality
    if (addItemBtn && addItemModal && addItemForm) {
      addItemBtn.addEventListener('click', (e) => {
        e.preventDefault();
        addItemModal.style.display = 'flex';
      });

      addItemForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData();
        formData.append('name', document.getElementById('item-name').value);
        formData.append('description', document.getElementById('description-name').value);
        formData.append('category', document.getElementById('item-category').value);
        formData.append('price', document.getElementById('item-price').value);
        formData.append('status', document.getElementById('item-status').value);

        // Handle image upload
        const imageFile = document.getElementById('item-image').files[0];
        if (imageFile) {
          formData.append('image', imageFile);
        }

        try {
          const response = await fetch('<?= base_url('addMenuItem'); ?>', {
            method: 'POST',
            body: formData
          });

          const result = await response.json();

          if (result.success) {
            alert(result.message);
            addItemForm.reset();
            addItemModal.style.display = 'none';
            loadMenuItems(); // Reload menu items
          } else {
            alert('Error: ' + result.message);
          }
        } catch (error) {
          console.error('Error adding menu item:', error);
          alert('An error occurred while adding the menu item. Please try again.');
        }
      });
    }

    // Edit item functionality (event delegation)
    menuTableBody.addEventListener('click', (e) => {
      if (e.target.classList.contains('open-edit-modal')) {
        e.preventDefault();
        const row = e.target.closest('tr');
        const data = row.dataset;

        // Populate edit form
        document.getElementById('edit-item-id').value = data.itemId;
        document.getElementById('edit-item-name').value = data.itemName;
        document.getElementById('edit-item-description').value = data.itemDescription;
        document.getElementById('edit-item-category').value = data.itemCategory;
        document.getElementById('edit-item-price').value = data.itemPrice;
        document.getElementById('edit-item-status').value = data.itemStatus;

        editItemModal.style.display = 'flex';
      }

      if (e.target.classList.contains('open-delete-modal')) {
        e.preventDefault();
        const row = e.target.closest('tr');
        const data = row.dataset;

        itemToDelete = data.itemId;
        deleteItemNameSpan.innerText = data.itemName;
        deleteItemModal.style.display = 'flex';
      }
    });

    // Edit form submission
    if (editItemForm) {
      editItemForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData();
        formData.append('id', document.getElementById('edit-item-id').value);
        formData.append('name', document.getElementById('edit-item-name').value);
        formData.append('description', document.getElementById('edit-item-description').value);
        formData.append('category', document.getElementById('edit-item-category').value);
        formData.append('price', document.getElementById('edit-item-price').value);
        formData.append('status', document.getElementById('edit-item-status').value);

        // Handle image upload
        const imageFile = document.getElementById('edit-item-image').files[0];
        if (imageFile) {
          formData.append('image', imageFile);
        }

        try {
          const response = await fetch('<?= base_url('updateMenuItem'); ?>', {
            method: 'POST',
            body: formData
          });

          const result = await response.json();

          if (result.success) {
            alert(result.message);
            editItemModal.style.display = 'none';
            loadMenuItems(); // Reload menu items
          } else {
            alert('Error: ' + result.message);
          }
        } catch (error) {
          console.error('Error updating menu item:', error);
          alert('An error occurred while updating the menu item. Please try again.');
        }
      });
    }

    // Delete confirmation
    if (confirmDeleteYes && confirmDeleteNo) {
      confirmDeleteYes.addEventListener('click', async () => {
        if (itemToDelete) {
          try {
            const formData = new FormData();
            formData.append('id', itemToDelete);

            const response = await fetch('<?= base_url('deleteMenuItem'); ?>', {
              method: 'POST',
              body: formData
            });

            const result = await response.json();

            if (result.success) {
              alert(result.message);
              loadMenuItems(); // Reload menu items
            } else {
              alert('Error: ' + result.message);
            }
          } catch (error) {
            console.error('Error deleting menu item:', error);
            alert('An error occurred while deleting the menu item. Please try again.');
          }
        }
        itemToDelete = null;
        deleteItemModal.style.display = 'none';
      });

      confirmDeleteNo.addEventListener('click', () => {
        itemToDelete = null;
        deleteItemModal.style.display = 'none';
      });
    }

    // Close buttons
    const allCloseButtons = document.querySelectorAll('.modal-close');
    allCloseButtons.forEach(button => {
      button.addEventListener('click', () => {
        button.closest('.modal-overlay').style.display = 'none';
      });
    });

    // Modal overlay clicks
    [addItemModal, editItemModal, deleteItemModal].forEach(modal => {
      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            modal.style.display = 'none';
          }
        });
      }
    });

    // Load menu items when page loads
    loadMenuItems();

  </script>
</body>
</html>