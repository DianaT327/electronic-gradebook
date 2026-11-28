<?php

class DepartmentController
{
    private Auth $auth;
    private Department $departmentModel;

    public function __construct(
        Auth $auth,
        Department $departmentModel
    ) {
        $this->auth = $auth;
        $this->departmentModel = $departmentModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Кафедры';
        $activePage = 'departments';
        $csrfToken = Csrf::token();

        $departments = $this->departmentModel->getAll();

        $success = Session::get('success');
        $error = Session::get('error');

        Session::remove('success');
        Session::remove('error');

        require __DIR__ . '/../views/admin/departments.php';
    }

    public function create(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $name = $this->validateName($_POST['name'] ?? '');

        if ($name === null) {
            $this->redirect();
        }

        try {
            $this->departmentModel->create($name);

            Session::set('success', 'Кафедра успешно добавлена.');

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Кафедра с таким названием уже существует.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    public function update(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = $this->validateId($_POST['id'] ?? null);
        $name = $this->validateName($_POST['name'] ?? '');

        if ($id === null || $name === null) {
            $this->redirect();
        }

        if ($this->departmentModel->findById($id) === null) {
            Session::set('error', 'Кафедра не найдена.');
            $this->redirect();
        }

        try {
            $this->departmentModel->update($id, $name);

            Session::set('success', 'Кафедра успешно изменена.');

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Кафедра с таким названием уже существует.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    public function delete(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = $this->validateId($_POST['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        if ($this->departmentModel->findById($id) === null) {
            Session::set('error', 'Кафедра не найдена.');
            $this->redirect();
        }

        try {
            $this->departmentModel->delete($id);

            Session::set('success', 'Кафедра успешно удалена.');

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                Session::set(
                    'error',
                    'Нельзя удалить кафедру, связанную с преподавателями или дисциплинами.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    private function validateName(mixed $name): ?string
    {
        if (!is_string($name)) {
            Session::set('error', 'Некорректное название кафедры.');
            return null;
        }

        $name = trim($name);

        if ($name === '') {
            Session::set('error', 'Введите название кафедры.');
            return null;
        }

        if (mb_strlen($name, 'UTF-8') > 150) {
            Session::set(
                'error',
                'Название кафедры не должно превышать 150 символов.'
            );
            return null;
        }

        return $name;
    }

    private function validateId(mixed $id): ?int
    {
        $id = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            Session::set('error', 'Некорректный идентификатор кафедры.');
            return null;
        }

        return $id;
    }

    private function redirect(): never
    {
        header(
            'Location: index.php?route=admin/departments',
            true,
            303
        );

        exit;
    }
}