<?php

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function showLogin(): void
    {
        $this->render('auth/login');
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
            return;
        }

        if (!CsrfToken::verify($_POST['_token'] ?? null)) {
            $this->render('auth/login', ['error' => 'Token CSRF invalide.', 'errors' => []]);
            return;
        }

        $result = $this->authService->login($_POST);

        if ($result['success']) {
            $this->redirect('/');
            return;
        }

        $errors = $result['errors'] ?? [];
        $generalError = implode(' ', $errors['general'] ?? []);
        $this->render('auth/login', ['error' => $generalError, 'errors' => $errors]);
    }

    public function showRegister(): void
    {
        $this->render('auth/register');
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
            return;
        }

        if (!CsrfToken::verify($_POST['_token'] ?? null)) {
            $this->render('auth/register', ['error' => 'Token CSRF invalide.', 'errors' => []]);
            return;
        }

        $result = $this->authService->register($_POST);

        if ($result['success']) {
            $this->redirect('/login');
            return;
        }

        $errors = $result['errors'] ?? [];
        $generalError = implode(' ', $errors['general'] ?? []);
        $this->render('auth/register', ['error' => $generalError, 'errors' => $errors]);
    }

    public function logout(): void
    {
        $this->authService->logout();
        $this->redirect('/login');
    }
}

