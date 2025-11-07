<?php

namespace App\Controllers;

class CustomerSettingController extends BaseController
{
    public function index()
    {
        $session = session();

        
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('CustomerLogin'));
        }

        
        $data = [
            'username' => $session->get('customer_name'),
            'email'    => $session->get('customer_email'),
            'contact'  => $session->get('customer_contact'),
            'created'  => $session->get('created_at') ?? 'N/A'
        ];

        return view('Customer/CustomerSetting', $data);
    }

    public function changePassword()
{
    $session = session();
    $customerId = $session->get('customer_id');

    if (!$session->get('isLoggedIn') || !$customerId) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Not logged in']);
    }

    $oldPassword = $this->request->getPost('oldPassword');
    $newPassword = $this->request->getPost('newPassword');

    $model = new \App\Models\CustomerModel();
    $customer = $model->find($customerId);

    if (!$customer) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Customer not found']);
    }

   
    if (!password_verify($oldPassword, $customer['password'])) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Old password is incorrect']);
    }

    
    $model->update($customerId, [
        'password' => password_hash($newPassword, PASSWORD_DEFAULT)
    ]);

    return $this->response->setJSON(['status' => 'success', 'message' => 'Password changed successfully']);
}
}
