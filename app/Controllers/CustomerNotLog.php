<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class CustomerNotLog extends Controller
{
    public function index()
    {
        return view('Customer/CustomerHomepage_not_login');
    }
    public function menu()
    {
        return view('Customer/CustomerMenu_not_Login');
    }
    public function about()
    {
        return view('Customer/customerAboutUS');
    }
}
