<?php

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login');
    }

    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = User::findOne(['email' => $email]);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $this->redirect('/');
            return;
        }

        $this->render('auth/login', ['error' => 'Adresse e-mail ou mot de passe incorrect']);
    }

    public function showRegister(): void
    {
        $this->render('auth/register');
    }

    public function register(): void
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($password !== $confirm) {
            $this->render('auth/register', ['error' => 'Les mots de passe ne correspondent pas.']);
            return;
        }

        if (User::findOne(['email' => $email])) {
            $this->render('auth/register', ['error' => 'Cette adresse e-mail est déjà utilisée.']);
            return;
        }

        $user = new User();
        $user->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->redirect('/login');
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/login');
    }
}
