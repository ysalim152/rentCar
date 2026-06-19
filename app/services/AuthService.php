<?php

class AuthService
{
    public function register(array $data): array
    {
        $validator = new Validator();

        $rules = [
            'name' => [
                'required' => true,
                'minLength' => 2,
                'maxLength' => 100,
            ],
            'email' => [
                'required' => true,
                'email' => true,
                'unique' => 'users.email',
            ],
            'password' => [
                'required' => true,
                'minLength' => 8,
            ],
            'confirm_password' => [
                'required' => true,
            ],
        ];

        if (!$validator->validate($data, $rules)) {
            return ['success' => false, 'errors' => $validator->getErrors()];
        }

        if ($data['password'] !== $data['confirm_password']) {
            return ['success' => false, 'errors' => ['confirm_password' => ['Les mots de passe ne correspondent pas.']]];
        }

        if (User::findOne(['email' => $data['email']])) {
            return ['success' => false, 'errors' => ['email' => ['Cette adresse email est déjà utilisée.']]];
        }

        $user = new User();
        $success = $user->create([
            'name' => Validator::sanitize($data['name']),
            'email' => Validator::sanitize($data['email']),
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (!$success) {
            return ['success' => false, 'errors' => ['general' => ['Erreur lors de l\'inscription. Veuillez réessayer.']]];
        }

        return ['success' => true, 'message' => 'Inscription réussie. Veuillez vous connecter.'];
    }

    public function login(array $data): array
    {
        $validator = new Validator();

        $rules = [
            'email' => [
                'required' => true,
                'email' => true,
            ],
            'password' => [
                'required' => true,
            ],
        ];

        if (!$validator->validate($data, $rules)) {
            return ['success' => false, 'errors' => $validator->getErrors()];
        }

        $user = User::findOne(['email' => Validator::sanitize($data['email'])]);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            return ['success' => false, 'errors' => ['general' => ['Email ou mot de passe incorrect.']]];
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        return ['success' => true, 'message' => 'Connexion réussie.'];
    }

    public function logout(): void
    {
        session_destroy();
    }

    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function getAuthenticatedUser(): ?array
    {
        if (!$this->isAuthenticated()) {
            return null;
        }

        return User::findById((int)$_SESSION['user_id']);
    }
}
