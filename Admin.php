<?php

namespace App\Controllers;

use App\Models\NewsModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        if (!session()->get('isLoggedIn') ||
            session()->get('user_role') !== 'admin') {
            return redirect()->to('/login');
        }

        $newsModel = new NewsModel();
        $userModel = new UserModel();

        $data = [
            'totalNews' => $newsModel->countAll(),
            'totalUsers' => $userModel->countAll()
        ];

        return view('admin/dashboard', $data);
    }
}