<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('CustomerRegister', 'CustomerRegister::index');
$routes->post('CustomerRegister', 'CustomerRegister::store');

$routes->get('CustomerLogin', 'CustomerLogin::index');
$routes->post('CustomerLogin', 'CustomerLogin::auth');
//customer not logged
$routes->get('CustomerHomepage_not_login', 'CustomerNotLog::index');
$routes->get('CustomerMenu_not_Login', 'CustomerNotLog::menu');
$routes->get('customerAboutUS', 'CustomerNotLog::about');

//custtomer logged 
$routes->get('CustomerHomePage', 'CustomerLogged::index');
$routes->get('CustomerMenu_Logged_in', 'CustomerLogged::menu');
$routes->get('CustomerCart', 'CustomerLogged::cart');
$routes->get('CustomerPurchases', 'CustomerLogged::purchase');

$routes->get('api/cart', 'CustomerCartController::index');
$routes->post('api/cart/add', 'CustomerCartController::add');
$routes->post('api/cart/update-quantity', 'CustomerCartController::updateQuantity');
$routes->post('api/cart/toggle', 'CustomerCartController::toggleSelect');
$routes->post('api/cart/select-all', 'CustomerCartController::selectAll');
$routes->post('api/cart/remove', 'CustomerCartController::remove');
$routes->post('api/cart/checkout', 'CustomerCartController::checkout');
$routes->get('api/orders', 'CustomerCartController::orders');
$routes->get('api/orders/(:num)', 'CustomerCartController::orderDetails/$1');
$routes->post('api/orders/cancel', 'CustomerCartController::cancel');

//for the setting 
$routes->get('CustomerSetting', 'CustomerSettingController::index');
$routes->post('CustomerSetting', 'CustomerSettingController::changePassword');


//for login admin
$routes->get('AdminLogin', 'AdminLoginController::index');
$routes->post('AdminLogin', 'AdminLoginController::auth');
$routes->get('AdminLogout', 'AdminLoginController::logout');
$routes->get('AdminHomePage', 'AdminHomePageController::index');

//for login staff
$routes->get('StaffLogin', 'StaffLoginController::index');
$routes->post('StaffLogin', 'StaffLoginController::auth');
$routes->get('StaffLogout', 'StaffLoginController::logout');

//for logged staff
$routes->get('StaffHome', 'StaffLoggedController::index');
$routes->get('StaffActive', 'StaffLoggedController::active');
$routes->get('StaffCompleted', 'StaffLoggedController::completed');
$routes->get('StaffProfile', 'StaffLoggedController::profile');
$routes->get('StaffRefund', 'StaffLoggedController::refund');
$routes->post('StaffOrders/update-status', 'StaffLoggedController::updateStatus');

//for Logged admin
$routes->get('AdminMenuManagement', 'AdminLoggedController::index');
$routes->get('getMenuItems', 'AdminLoggedController::getMenuItems');
$routes->post('addMenuItem', 'AdminLoggedController::addMenuItem');
$routes->post('updateMenuItem', 'AdminLoggedController::updateMenuItem');
$routes->post('deleteMenuItem', 'AdminLoggedController::deleteMenuItem');
$routes->get('AdminSalesReport', 'AdminLoggedController::sales');
$routes->get('AdminSetting', 'AdminLoggedController::setting');
$routes->post('AdminSetting', 'AdminLoggedController::updateSettings');
$routes->get('AdminUserManagement', 'AdminLoggedController::users');
$routes->get('getStaff', 'AdminLoggedController::getStaff');
$routes->post('addStaff', 'AdminLoggedController::addStaff');
$routes->post('toggleStaffStatus', 'AdminLoggedController::toggleStaffStatus');
$routes->get('AdminTransaction', 'AdminLoggedController::transaction');


