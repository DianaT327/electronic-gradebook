<?php

class DashboardController
{
    private Auth $auth;

    public function __construct(Auth $auth)
    {
        $this->auth = $auth;
    }

    public function index(): void
    {
        $user = $this->auth->requireLogin();

        $route = match ($user['role']) {
            'ADMIN' => 'admin',
            'TEACHER' => 'teacher',
            'STUDENT' => 'student',
            default => null
        };

        if ($route === null) {
            http_response_code(403);
            exit('Доступ запрещён');
        }

        header('Location: index.php?route=' . $route, true, 303);
        exit;
    }

    public function admin(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Панель администратора';
        $csrfToken = Csrf::token();

        require __DIR__ . '/../views/dashboard.php';
    }

    public function teacher(): void
    {
        $user = $this->auth->requireRole('TEACHER');

        $title = 'Кабинет преподавателя';
        $csrfToken = Csrf::token();

        require __DIR__ . '/../views/dashboard.php';
    }

    public function student(): void
    {
        $user = $this->auth->requireRole('STUDENT');

        $title = 'Кабинет студента';
        $csrfToken = Csrf::token();

        require __DIR__ . '/../views/dashboard.php';
    }
}