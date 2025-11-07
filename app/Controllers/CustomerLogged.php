<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\MenuItemModel;

class CustomerLogged extends Controller
{
    public function index()
    {
        $menuModel = new MenuItemModel();
        $data['menuItems'] = $menuModel->whereIn('status', ['active', 'Available'])->limit(3)->findAll();
        return view('Customer/CustomerHomePage', $data);
    }
   public function menu()
    {
        $menuModel = new MenuItemModel();
        $data['menuItems'] = $menuModel->whereIn('status', ['active', 'Available'])->findAll();
        return view('Customer/CustomerMenu_Logged_in', $data);
    }
    public function cart()
    {
        return view('Customer/CustomerCart');
    }
    public function purchase()
    {
        return view('Customer/CustomerPurchases');
    }
}
