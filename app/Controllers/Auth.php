<?php

namespace App\Controllers;

use App\Models\FarmRecordModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', ['errors' => [], 'email' => '']);
    }

    public function attemptLogin()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        $loginKey = 'login_' . hash('sha256', $this->request->getIPAddress());
        $throttler = service('throttler');
        if (! $throttler->check($loginKey, 10, 300)) {
            return $this->response->setStatusCode(429)->setBody(view('auth/login', [
                'errors' => ['credentials' => 'Trop de tentatives. Réessayez dans quelques minutes.'],
                'email'  => (string) $this->request->getPost('email'),
            ]));
        }

        $rules = [
            'email'    => 'required|valid_email|max_length[190]',
            'password' => 'required|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'errors' => $this->validator->getErrors(),
                'email'  => (string) $this->request->getPost('email'),
            ]);
        }

        $email = mb_strtolower(trim((string) $this->request->getPost('email')));
        $user  = (new UserModel())->where('email', $email)->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return view('auth/login', [
                'errors' => ['credentials' => 'Adresse e-mail ou mot de passe incorrect.'],
                'email'  => $email,
            ]);
        }

        $throttler->remove($loginKey);
        session()->regenerate(true);
        session()->set('user_id', (int) $user['id']);

        return redirect()->to(site_url('dashboard'));
    }

    public function register()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/register', ['errors' => []]);
    }

    public function createAccount()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        $rules = [
            'name'                  => 'required|min_length[2]|max_length[100]',
            'email'                 => 'required|valid_email|max_length[190]|is_unique[users.email]',
            'farm_name'             => 'permit_empty|max_length[120]',
            'password'              => 'required|min_length[12]|max_length[255]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', ['errors' => $this->validator->getErrors()]);
        }

        $users = new UserModel();
        $userId = $users->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => mb_strtolower(trim((string) $this->request->getPost('email'))),
            'farm_name'     => trim((string) $this->request->getPost('farm_name')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        if ($userId === false) {
            return view('auth/register', [
                'errors' => $users->errors() ?: ['account' => 'Le compte n’a pas pu être créé. Réessayez.'],
            ]);
        }

        session()->regenerate(true);
        session()->set('user_id', (int) $userId);

        return redirect()->to(site_url('dashboard'));
    }

    public function profile()
    {
        $user = $this->currentUser();

        return view('auth/profile', [
            'user'   => $user,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function updateProfile()
    {
        $userId = (int) session()->get('user_id');
        $rules  = [
            'name'      => 'required|min_length[2]|max_length[100]',
            'email'     => "required|valid_email|max_length[190]|is_unique[users.email,id,{$userId}]",
            'farm_name' => 'permit_empty|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('account/profile'))
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }

        $users = new UserModel();
        if (! $users->update($userId, [
            'name'      => trim((string) $this->request->getPost('name')),
            'email'     => mb_strtolower(trim((string) $this->request->getPost('email'))),
            'farm_name' => trim((string) $this->request->getPost('farm_name')) ?: null,
        ])) {
            return redirect()->to(site_url('account/profile'))
                ->with('errors', $users->errors() ?: ['profile' => 'Le profil n’a pas pu être mis à jour.'])
                ->withInput();
        }

        return redirect()->to(site_url('account/profile'))->with('message', 'Profil mis à jour.');
    }

    public function security()
    {
        return view('auth/security', ['errors' => session()->getFlashdata('errors') ?? []]);
    }

    public function updatePassword()
    {
        $user = $this->currentUser();
        $rules = [
            'current_password'      => 'required|max_length[255]',
            'password'              => 'required|min_length[12]|max_length[255]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('account/security'))
                ->with('errors', $this->validator->getErrors());
        }

        if (! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->to(site_url('account/security'))
                ->with('errors', ['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $users = new UserModel();
        if (! $users->update((int) $user['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ])) {
            return redirect()->to(site_url('account/security'))
                ->with('errors', $users->errors() ?: ['password' => 'Le mot de passe n’a pas pu être modifié.']);
        }

        session()->regenerate(true);

        return redirect()->to(site_url('account/security'))->with('message', 'Mot de passe modifié.');
    }

    public function deleteAccount()
    {
        $user = $this->currentUser();

        if (! $this->validate(['current_password' => 'required|max_length[255]'])) {
            return redirect()->to(site_url('account/security'))
                ->with('errors', $this->validator->getErrors());
        }

        if (! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->to(site_url('account/security'))
                ->with('errors', ['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $farmRecords = new FarmRecordModel();
        $farmRecords->where('user_id', (int) $user['id'])->delete();

        $users = new UserModel();
        if (! $users->delete((int) $user['id'])) {
            return redirect()->to(site_url('account/security'))
                ->with('errors', ['account' => 'Le compte n’a pas pu être supprimé. Réessayez.']);
        }

        session()->destroy();

        return redirect()->to(site_url('login'))->with('message', 'Votre compte a été supprimé.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))->with('message', 'Vous êtes déconnecté.');
    }

    private function currentUser(): array
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));

        if ($user === null) {
            session()->destroy();
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $user;
    }
}
