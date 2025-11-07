<?php

namespace App\Controllers;

use App\Models\AdminModel;
use CodeIgniter\Controller;

class AdminLoginController extends BaseController
{
    public function index()
    {
        return view('Admin/AdminAuth/AdminLogin');
    }

    public function auth()
    {
        $session = session();
        $model = new AdminModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $model->where('email', $email)->first();

        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                if ($admin['role'] !== 'Admin' || $admin['status'] !== 'Active') {
                    $session->setFlashdata('error', 'Invalid role or inactive account.');
                    return redirect()->back();
                }

                $session->set([
                    'admin_id'      => $admin['id'],
                    'admin_name'    => $admin['name'],
                    'admin_email'   => $admin['email'],
                    'created_at'    => $admin['created_at'],
                    'isAdminLoggedIn' => true
                ]);


                return redirect()->to(base_url('AdminHomePage'));
            } else {

                $session->setFlashdata('error', 'Invalid password.');
                return redirect()->back();
            }
        } else {

            $session->setFlashdata('error', 'Email not found.');
            return redirect()->back();
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url('AdminLogin'));
    }
}
