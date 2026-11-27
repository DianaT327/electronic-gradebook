<?php

class AuthController
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    public function showLogin(): void
    {
        $title = 'Вход в систему';
        $error = null;
        $login = '';
        $csrfToken = Csrf::token();

        require __DIR__ . '/../views/login.php';
    }

    public function login(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);

        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!is_string($login) || !is_string($password)) {
            http_response_code(400);
            exit('Некорректный запрос');
        }

        $login = trim($login);

        if ($login === '' || $password === '') {
            $this->showError(
                'Введите логин и пароль.',
                $login
            );
            return;
        }

        $user = $this->userModel->findByLogin($login);

        if (
            $user === null
            || !password_verify($password, $user['password_hash'])
            || !(bool) $user['is_active']
        ) {
            $this->showError(
                'Неверный логин или пароль.',
                $login
            );
            return;
        }

        Session::regenerate();

        Session::set('user_id', (int) $user['id']);
        Session::set('role', $user['role']);

        Session::remove('csrf_token');

        header('Location: index.php?route=dashboard', true, 303);
        exit;
    }

    private function showError(
        string $error,
        string $login
    ): void
    {
        $title = 'Вход в систему';
        $csrfToken = Csrf::token();

        require __DIR__ . '/../views/login.php';
    }

    public function logout(): void
    {
        Csrf::verify($_POST['csrf_token'] ?? null);

        Session::destroy();

        header('Location: index.php?route=login', true, 303);
        exit;
    }
}