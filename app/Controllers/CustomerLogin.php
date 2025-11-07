<?php

namespace App\Controllers;
use App\Models\CustomerModel;

class CustomerLogin extends BaseController
{
    public function index()
    {
        return view('Customer/CustomerAuth/CustomerLogin');
    }

   public function auth()
{
    $session = session();
    $model = new CustomerModel();

    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $customer = $model->where('email', $email)->first();

    if ($customer) {
        if (password_verify($password, $customer['password'])) {
            
            $session->set([
                'customer_id'      => $customer['id'],
                'customer_name'    => $customer['username'],
                'customer_email'   => $customer['email'],
                'customer_contact' => $customer['contact'],
                'created_at'       => $customer['created_at'],
                'isLoggedIn'       => true
            ]);

            
            return redirect()->to(base_url('CustomerHomePage'));
        } else {
            
            $session->setFlashdata('error', 'Invalid password.');
            return redirect()->to(base_url('CustomerLogin'))->withInput();
        }
    } else {
        
        $session->setFlashdata('error', 'Email not found.');
        return redirect()->to(base_url('CustomerLogin'))->withInput();
    }
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('CustomerLogin'));
    }
}
