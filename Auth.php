<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function signup()
    {
        return view('auth/signup');
    }

    public function register()
    {
        $model = new UserModel();

        $name = trim($this->request->getPost('name'));
        $email = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'password' => 'required|min_length[8]|max_length[72]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        if ($model->where('email', $email)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'This email is already registered!');
        }

        $model->save([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        return redirect()->to('/login')
            ->with('message', 'Account created successfully!');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $email = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');

        $throttler = service('throttler');

        if (!$throttler->check('login-' . hash('sha256', $email), 5, 60)) {
            return redirect()->back()
                ->with('error', 'Too many login attempts. Please try again in one minute.');
        }

        $model = new UserModel();
        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->regenerate();

            session()->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_role' => $user['role'],
                'isLoggedIn' => true
            ]);

            return redirect()->to('/news');
        }

        return redirect()->back()
            ->withInput()
            ->with('error', 'Invalid email or password.');
    }

    public function forgot()
    {
        return view('auth/forgot');
    }

    public function sendResetLink()
    {
        $email = strtolower(trim($this->request->getPost('email')));

        $user = (new UserModel())->where('email', $email)->first();

        if ($user) {
            $token = bin2hex(random_bytes(32));

            $db = \Config\Database::connect();

            $db->table('password_resets')
                ->where('email', $email)
                ->delete();

            $db->table('password_resets')->insert([
                'email' => $email,
                'token' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + 1800)
            ]);

            $link = site_url('reset-password/' . $token);

            $emailService = \Config\Services::email();

            $emailService->setTo($email);
            $emailService->setSubject('TechNews Password Reset');
            $emailService->setMessage(
                'Click this link to reset your password: ' . $link .
                '<br>This link expires in 30 minutes.'
            );

            $emailService->send();
        }

        return redirect()->to('/forgot-password')
            ->with('message', 'If the email is registered, a reset link will be sent.');
    }

    public function resetPassword($token)
    {
        $db = \Config\Database::connect();

        $reset = $db->table('password_resets')
            ->where('token', hash('sha256', $token))
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$reset) {
            return redirect()->to('/forgot-password')
                ->with('error', 'This reset link is invalid or expired.');
        }

        return view('auth/reset', ['token' => $token]);
    }

    public function updatePassword()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');

        if (strlen($password) < 8 || strlen($password) > 72) {
            return redirect()->back()
                ->with('error', 'Password must be between 8 and 72 characters.');
        }

        $db = \Config\Database::connect();

        $reset = $db->table('password_resets')
            ->where('token', hash('sha256', $token))
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$reset) {
            return redirect()->to('/forgot-password')
                ->with('error', 'Invalid or expired reset link.');
        }

        (new UserModel())
            ->where('email', $reset['email'])
            ->set('password', password_hash($password, PASSWORD_DEFAULT))
            ->update();

        $db->table('password_resets')
            ->where('email', $reset['email'])
            ->delete();

        return redirect()->to('/login')
            ->with('message', 'Password changed successfully!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
