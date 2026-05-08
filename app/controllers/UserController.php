<?php

class UserController extends Controller
{
    public function profile(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return;
        }

        $user = User::findById((int)$_SESSION['user_id']);
        $this->render('users/profile', ['user' => $user]);
    }
}
