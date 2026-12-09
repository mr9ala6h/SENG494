<?php

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('appointments');
        }
        $this->view('auth/login', [
            'title'  => 'Log in',
            'errors' => Session::pull('errors', []),
        ]);
    }

    public function login(): void
    {
        $this->verifyCsrf();

        $data = [
            'email'    => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
        ];

        $v = new Validator($data, ['email' => 'required|email', 'password' => 'required']);
        if (!$v->passes()) {
            Session::flash('errors', $v->errors());
            Session::flash('old', ['email' => $data['email']]);
            $this->redirect('login');
        }

        if (!Auth::attempt($data['email'], $data['password'])) {
            // Same message whether the email or the password is wrong.
            Session::flash('errors', ['email' => 'These credentials do not match our records.']);
            Session::flash('old', ['email' => $data['email']]);
            $this->redirect('login');
        }

        Session::flash('success', 'Welcome back, ' . Auth::user()['name'] . '.');
        $this->redirect('appointments');
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        Auth::logout();
        Session::flash('success', 'You have been logged out.');
        $this->redirect('login');
    }
}
