<?php

class Auth
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    public function user(): ?array
    {
        $userId = Session::get('user_id');

        if (!is_int($userId)) {
            return null;
        }

        $user = $this->userModel->findById($userId);

        if ($user === null || !(bool) $user['is_active']) {
            Session::destroy();
            return null;
        }

        Session::set('role', $user['role']);

        return $user;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function requireLogin(): array
    {
        $user = $this->user();

        if ($user === null) {
            header('Location: index.php?route=login', true, 303);
            exit;
        }

        return $user;
    }

    public function requireRole(string $role): array
    {
        $user = $this->requireLogin();

        if ($user['role'] !== $role) {
            http_response_code(403);
            exit('Доступ запрещён');
        }

        return $user;
    }
}