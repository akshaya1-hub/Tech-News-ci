<?php

namespace App\Controllers;

use App\Models\NewsModel;

class News extends BaseController
{
    private function checkAdmin()
    {
        if (
            !session()->get('isLoggedIn') ||
            session()->get('user_role') !== 'admin'
        ) {
            return redirect()->to('/login')
                ->with('error', 'Admin access required.');
        }

        return null;
    }

    public function index()
    {
        $model = new NewsModel();

        $search = $this->request->getGet('search');

        if ($search) {
            $news = $model
                ->groupStart()
                    ->like('title', $search)
                    ->orLike('content', $search)
                ->groupEnd()
                ->findAll();
        } else {
            $news = $model->findAll();
        }

        return view('news/home', [
            'news' => $news,
            'search' => $search
        ]);
    }

    // View one complete article
    public function view($id)
    {
        $model = new NewsModel();
        $news = $model->find($id);

        if (!$news) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('news/view', ['news' => $news]);
    }

    public function add()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        return view('news/add');
    }

    public function save()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $model = new NewsModel();

        $model->save([
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'image' => $this->request->getPost('image')
        ]);

        return redirect()->to('/news/manage');
    }

    public function manage()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $model = new NewsModel();
        $news = $model->findAll();

        return view('news/manage', ['news' => $news]);
    }

    public function edit($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $model = new NewsModel();
        $news = $model->find($id);

        if (!$news) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('news/edit', ['news' => $news]);
    }

    public function update($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $model = new NewsModel();

        $model->update($id, [
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'category' => $this->request->getPost('category'),
            'image' => $this->request->getPost('image')
        ]);

        return redirect()->to('/news/manage');
    }

    public function delete($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $model = new NewsModel();
        $model->delete($id);

        return redirect()->to('/news/manage');
    }

    public function subscribe()
    {
        $model = new \App\Models\SubscriberModel();

        $email = $this->request->getPost('email');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to('/news')
                ->with('message', 'Please enter a valid email.');
        }

        $existing = $model->where('email', $email)->first();

        if ($existing) {
            return redirect()->to('/news')
                ->with('message', 'You are already subscribed!');
        }

        $model->save([
            'email' => $email
        ]);

        return redirect()->to('/news')
            ->with('message', 'Successfully subscribed!');
    }
}
