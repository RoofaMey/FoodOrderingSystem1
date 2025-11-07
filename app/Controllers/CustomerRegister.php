<?php

namespace App\Controllers;
use App\Models\CustomerModel;
use CodeIgniter\Controller;

class CustomerRegister extends Controller
{
    public function index()
    {
        helper(['form']);
        // Load your nested view file
        echo view('Customer/CustomerAuth/CustomerRegister');
    }

    public function store()
    {
        helper(['form']);
        $validation = \Config\Services::validation();

        $rules = [
            'email'    => 'required|valid_email|is_unique[customers.email]',
            'username' => 'required|min_length[3]|max_length[20]|is_unique[customers.username]',
            'contact'  => 'required|numeric',
            'password' => 'required|min_length[6]'
        ];

        if (! $this->validate($rules)) {
            // return to the same form with validation errors
            return redirect()->back()->withInput()->with('error', $validation->listErrors());
        }

        $customerModel = new CustomerModel();

        $data = [
            'email'    => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'contact'  => $this->request->getPost('contact'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $customerModel->insert($data);

        return redirect()->to(base_url('CustomerLogin'))->with('success', 'Registration successful! Please log in.');
    }
}
