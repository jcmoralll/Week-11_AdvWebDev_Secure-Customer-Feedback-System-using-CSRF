<?php

namespace App\Controllers;

class SecurityController extends BaseController
{
    public function index()
    {
        return view('security_form');
    }

    public function submit()
    {
        $validation = $this->validate([
            'fullname' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'message' => 'required|min_length[5]',
        ]);

        if (!$validation) {
            return redirect()->back()->withInput();
        }

        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'message' => $this->request->getPost('message'),
        ];

        return view('security_form', $data);
    }
}