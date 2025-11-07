<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\AdminModel;
use App\Models\MenuItemModel;
use App\Models\OrderModel;

class AdminLoggedController extends Controller
{
    public function index()
    {
        return view('Admin/AdminMenuManagement');
    }
    public function sales()
    {
        $orderModel = new OrderModel();

        $dailySummaries = $orderModel->select("DATE(created_at) as order_date,
                COUNT(*) as total_orders,
                COUNT(DISTINCT customer_id) as total_customers,
                SUM(CASE
                        WHEN LOWER(status) IN ('cancelled','canceled') THEN GREATEST(total - 10, 0)
                        WHEN LOWER(status) = 'refunded' THEN total
                        ELSE 0
                    END) as total_refunds,
                SUM(CASE
                        WHEN LOWER(status) NOT IN ('refunded','cancelled','canceled') THEN total
                        ELSE 0
                    END) as total_income,
                SUM(CASE WHEN LOWER(status) IN ('cancelled','canceled') THEN 10 ELSE 0 END) as total_compensation")
            ->groupBy('DATE(created_at)')
            ->orderBy('order_date', 'DESC')
            ->findAll();

        $today = date('Y-m-d');

        $todayMetrics = $orderModel->select("COALESCE(SUM(CASE
                    WHEN LOWER(status) NOT IN ('refunded','cancelled','canceled') THEN total
                    ELSE 0
                END), 0) as total_sales,
                COALESCE(SUM(CASE
                    WHEN LOWER(status) IN ('cancelled','canceled') THEN GREATEST(total - 10, 0)
                    WHEN LOWER(status) = 'refunded' THEN total
                    ELSE 0
                END), 0) as total_refunds,
                COALESCE(SUM(CASE WHEN LOWER(status) IN ('cancelled','canceled') THEN 10 ELSE 0 END), 0) as total_compensation,
                COUNT(*) as total_orders")
            ->where('DATE(created_at)', $today)
            ->first();

        return view('Admin/AdminSalesReport', [
            'dailySummaries' => $dailySummaries,
            'totalSalesToday' => $todayMetrics['total_sales'] ?? 0,
            'totalRefundsToday' => $todayMetrics['total_refunds'] ?? 0,
            'totalCompensationToday' => $todayMetrics['total_compensation'] ?? 0,
            'totalOrdersToday' => $todayMetrics['total_orders'] ?? 0,
        ]);
    }
    public function setting()
    {
        return view('Admin/AdminSetting');
    }

    public function users()
    {
        return view('Admin/AdminUserManagement');
    }

    public function transaction()
    {
        $orderModel = new OrderModel();

        $orders = $orderModel->select('orders.id, orders.order_number, orders.total, orders.status, orders.created_at, customers.username as customer_name')
            ->join('customers', 'customers.id = orders.customer_id', 'left')
            ->orderBy('orders.created_at', 'DESC')
            ->findAll();

        $totalIncome = 0;
        $totalCompensation = 0;

        foreach ($orders as &$order) {
            $status = strtolower($order['status'] ?? '');
            $total = (float) ($order['total'] ?? 0);
            $compensation = 0;

            if ($status === 'cancelled' || $status === 'canceled') {
                $compensation = 10;
                $totalCompensation += $compensation;
            } elseif ($status !== 'refunded') {
                $totalIncome += $total;
            }

            $order['compensation'] = $compensation;
        }
        unset($order);

        return view('Admin/AdminTransaction', [
            'orders' => $orders,
            'totalIncome' => $totalIncome,
            'totalCompensation' => $totalCompensation,
        ]);
    }

    public function updateSettings()
    {
        $session = session();
        $model = new AdminModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $adminId = $session->get('admin_id');
        $currentPassword = $this->request->getPost('current_password');

        // Verify current password
        $admin = $model->find($adminId);
        if (!$admin || !password_verify($currentPassword, $admin['password'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Current password is incorrect'])->setStatusCode(400);
        }

        $data = [];

        // Handle email update
        $newEmail = $this->request->getPost('email');
        if ($newEmail && $newEmail !== $admin['email']) {
            // Check if email already exists
            $existingAdmin = $model->where('email', $newEmail)->where('id !=', $adminId)->first();
            if ($existingAdmin) {
                return $this->response->setJSON(['success' => false, 'message' => 'Email already exists'])->setStatusCode(400);
            }
            $data['email'] = $newEmail;
        }

        // Handle password update
        $newPassword = $this->request->getPost('password');
        if ($newPassword) {
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        // Handle name update
        $newName = $this->request->getPost('name');
        if ($newName && $newName !== $admin['name']) {
            $data['name'] = $newName;
        }

        if (empty($data)) {
            return $this->response->setJSON(['success' => false, 'message' => 'No changes to update'])->setStatusCode(400);
        }

        // Update admin data
        if ($model->update($adminId, $data)) {
            // Update session data if email or name changed
            if (isset($data['email'])) {
                $session->set('admin_email', $data['email']);
            }
            if (isset($data['name'])) {
                $session->set('admin_name', $data['name']);
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Settings updated successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update settings'])->setStatusCode(500);
        }
    }

    public function getStaff()
    {
        $session = session();
        $model = new AdminModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        // Get all staff users (role = 'Staff')
        $staff = $model->where('role', 'Staff')->findAll();

        // Get all customers and format them to match the expected structure
        $customerModel = new \App\Models\CustomerModel();
        $customers = $customerModel->findAll();

        // Format customers to match the expected structure
        $formattedCustomers = [];
        foreach ($customers as $customer) {
            $formattedCustomers[] = [
                'id' => $customer['id'],
                'name' => $customer['username'], // Use username as name for customers
                'email' => $customer['email'],
                'role' => 'Customer',
                'status' => 'Active', // Customers don't have status field, assume active
                'contact' => $customer['contact'],
                'created_at' => $customer['created_at']
            ];
        }

        // Combine staff and customers
        $allUsers = array_merge($staff, $formattedCustomers);

        return $this->response->setJSON(['success' => true, 'staff' => $allUsers]);
    }

    public function addStaff()
    {
        $session = session();
        $adminModel = new AdminModel();
        $customerModel = new \App\Models\CustomerModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $role = $this->request->getPost('role') ?: 'Staff';
        $contact = $this->request->getPost('contact');

        // Validation
        if (!$name || !$email || !$password) {
            return $this->response->setJSON(['success' => false, 'message' => 'Name, email, and password are required'])->setStatusCode(400);
        }

        // Check if email already exists in either table
        $existingAdmin = $adminModel->where('email', $email)->first();
        $existingCustomer = $customerModel->where('email', $email)->first();

        if ($existingAdmin || $existingCustomer) {
            return $this->response->setJSON(['success' => false, 'message' => 'Email already exists'])->setStatusCode(400);
        }

        if ($role === 'Customer') {
            // Add to customers table
            if (!$contact) {
                return $this->response->setJSON(['success' => false, 'message' => 'Contact number is required for customers'])->setStatusCode(400);
            }

            $data = [
                'email' => $email,
                'username' => $name, // Use name as username for customers
                'contact' => $contact,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            if ($customerModel->insert($data)) {
                return $this->response->setJSON(['success' => true, 'message' => 'Customer added successfully']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Failed to add customer'])->setStatusCode(500);
            }
        } else {
            // Add to admins table (Staff or Admin)
            $data = [
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $role,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s')
            ];

            if ($adminModel->insert($data)) {
                return $this->response->setJSON(['success' => true, 'message' => 'Staff member added successfully']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Failed to add staff member'])->setStatusCode(500);
            }
        }
    }

    public function toggleStaffStatus()
    {
        $session = session();
        $adminModel = new AdminModel();
        $customerModel = new \App\Models\CustomerModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $userId = $this->request->getPost('user_id');
        $userType = $this->request->getPost('user_type'); // 'staff' or 'customer'

        if (!$userId || !$userType) {
            return $this->response->setJSON(['success' => false, 'message' => 'User ID and type are required'])->setStatusCode(400);
        }

        if ($userType === 'customer') {
            // For customers, we don't have status management yet
            // Could implement this by adding a status field to customers table
            return $this->response->setJSON(['success' => false, 'message' => 'Customer status management not implemented yet'])->setStatusCode(400);
        }

        // Handle staff/admin status toggle
        $user = $adminModel->find($userId);
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found'])->setStatusCode(404);
        }

        // Only allow toggling status for Staff and Admin roles
        if (!in_array($user['role'], ['Staff', 'Admin'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Can only toggle status for staff and admin members'])->setStatusCode(400);
        }

        $newStatus = $user['status'] === 'Active' ? 'Inactive' : 'Active';

        if ($adminModel->update($userId, ['status' => $newStatus])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'User status updated successfully',
                'new_status' => $newStatus
            ]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update user status'])->setStatusCode(500);
        }
    }

    public function getMenuItems()
    {
        $session = session();
        $model = new MenuItemModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $menuItems = $model->findAll();

        return $this->response->setJSON(['success' => true, 'menu_items' => $menuItems]);
    }

    public function addMenuItem()
    {
        $session = session();
        $model = new MenuItemModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        $category = $this->request->getPost('category');
        $price = $this->request->getPost('price');
        $status = $this->request->getPost('status') ?: 'active';

        // Validation
        if (!$name || !$description || !$category || !$price) {
            return $this->response->setJSON(['success' => false, 'message' => 'All fields are required'])->setStatusCode(400);
        }

        // Handle image upload
        $imagePath = null;
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/menu_items', $newName);
            $imagePath = 'uploads/menu_items/' . $newName;
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'category' => $category,
            'price' => $price,
            'status' => $status,
            'image' => $imagePath
        ];

        if ($model->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Menu item added successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to add menu item'])->setStatusCode(500);
        }
    }

    public function updateMenuItem()
    {
        $session = session();
        $model = new MenuItemModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');
        $description = $this->request->getPost('description');
        $category = $this->request->getPost('category');
        $price = $this->request->getPost('price');
        $status = $this->request->getPost('status');

        // Validation
        if (!$id || !$name || !$description || !$category || !$price) {
            return $this->response->setJSON(['success' => false, 'message' => 'All fields are required'])->setStatusCode(400);
        }

        $menuItem = $model->find($id);
        if (!$menuItem) {
            return $this->response->setJSON(['success' => false, 'message' => 'Menu item not found'])->setStatusCode(404);
        }

        // Handle image upload
        $imagePath = $menuItem['image']; // Keep existing image by default
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/menu_items', $newName);
            $imagePath = 'uploads/menu_items/' . $newName;

            // Delete old image if it exists
            if ($menuItem['image'] && file_exists(ROOTPATH . 'public/' . $menuItem['image'])) {
                unlink(ROOTPATH . 'public/' . $menuItem['image']);
            }
        }

        $data = [
            'name' => $name,
            'description' => $description,
            'category' => $category,
            'price' => $price,
            'status' => $status,
            'image' => $imagePath
        ];

        if ($model->update($id, $data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Menu item updated successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update menu item'])->setStatusCode(500);
        }
    }

    public function deleteMenuItem()
    {
        $session = session();
        $model = new MenuItemModel();

        // Check if admin is logged in
        if (!$session->get('isAdminLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON(['success' => false, 'message' => 'Menu item ID is required'])->setStatusCode(400);
        }

        $menuItem = $model->find($id);
        if (!$menuItem) {
            return $this->response->setJSON(['success' => false, 'message' => 'Menu item not found'])->setStatusCode(404);
        }

        // Delete image file if it exists
        if ($menuItem['image'] && file_exists(ROOTPATH . 'public/' . $menuItem['image'])) {
            unlink(ROOTPATH . 'public/' . $menuItem['image']);
        }

        if ($model->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Menu item deleted successfully']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete menu item'])->setStatusCode(500);
        }
    }


}
