<?php

namespace App\Controllers;

use App\Models\AdminModel;
use CodeIgniter\Controller;

class StaffLoginController extends BaseController
{
    public function index()
    {
        return view('Staff/StaffAuth/StaffLogin');
    }

    public function auth()
    {
        $session = session();
        $model = new AdminModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $staff = $model->where('email', $email)->first();

        if (!$staff) {
            $session->setFlashdata('error', ' Email not found.');
            return redirect()->to(site_url('StaffLogin')); // Always clean URL
        }

        if (!password_verify($password, $staff['password'])) {
            $session->setFlashdata('error', ' Incorrect password.');
            return redirect()->to(site_url('StaffLogin')); // Always clean URL
        }

        if ($staff['role'] !== 'Staff' || $staff['status'] !== 'Active') {
            $session->setFlashdata('error', ' Invalid role or inactive account.');
            return redirect()->to(site_url('StaffLogin')); // Always clean URL
        }

        //  Success
        $session->set([
            'staff_id'        => $staff['id'],
            'staff_name'      => $staff['name'],
            'staff_email'     => $staff['email'],
            'staff_role'      => $staff['role'],
            'staff_status'    => $staff['status'],
            'created_at'      => $staff['created_at'],
            'isStaffLoggedIn' => true
        ]);

        // Always redirect cleanly 
        return redirect()->to(site_url('StaffHome'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('StaffLogin'));
    }
}
