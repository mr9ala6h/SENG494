<?php

abstract class Controller
{
    /** Render a view inside the shared header/footer layout. */
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = APP_PATH . "/views/{$view}.php";
        require APP_PATH . '/views/layouts/header.php';
        require $viewFile;
        require APP_PATH . '/views/layouts/footer.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    /** Stop guests from reaching protected actions. */
    protected function requireLogin(): void
    {
        if (!Auth::check()) {
            Session::flash('error', 'Please log in first.');
            $this->redirect('login');
        }
    }

    /** Every POST must carry a valid CSRF token. */
    protected function verifyCsrf(): void
    {
        if (!Csrf::check($_POST['_token'] ?? '')) {
            http_response_code(419);
            exit('Invalid or expired form token. Go back and try again.');
        }
    }
}
