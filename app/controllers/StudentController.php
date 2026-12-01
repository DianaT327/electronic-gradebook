<?php

class StudentController
{
    private Auth $auth;
    private Student $studentModel;
    private StudyGroup $groupModel;

    public function __construct(
        Auth $auth,
        Student $studentModel,
        StudyGroup $groupModel
    ) {
        $this->auth = $auth;
        $this->studentModel = $studentModel;
        $this->groupModel = $groupModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Студенты';
        $activePage = 'students';
        $csrfToken = Csrf::token();

        $students = $this->studentModel->getAll();

        $success = Session::get('success');
        $error = Session::get('error');

        Session::remove('success');
        Session::remove('error');

        require __DIR__ . '/../views/admin/students.php';
    }

    public function showCreate(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Добавление студента';
        $activePage = 'students';
        $csrfToken = Csrf::token();

        $student = [
            'last_name' => '',
            'first_name' => '',
            'middle_name' => '',
            'login' => '',
            'record_book_number' => '',
            'group_id' => '',
            'is_active' => 1
        ];

        $groups = $this->groupModel->getAll();
        $hasGrades = false;

        $action = 'admin/students/create';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/student_form.php';
    }

    public function showEdit(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $id = $this->validateId($_GET['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        $student = $this->studentModel->findById($id);

        if ($student === null) {
            Session::set('error', 'Студент не найден.');
            $this->redirect();
        }

        $title = 'Редактирование студента';
        $activePage = 'students';
        $csrfToken = Csrf::token();

        $groups = $this->groupModel->getAll();
        $hasGrades = $this->studentModel->hasGrades($id);

        $action = 'admin/students/update';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/student_form.php';
    }

    public function create(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $data = $this->validateData($_POST, true);

        if ($data === null) {
            $this->redirect('admin/students/create');
        }

        try {
            $this->studentModel->create($data);

            Session::set(
                'success',
                'Студент успешно добавлен.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Логин или номер зачётной книжки уже используется.'
                );

                $this->redirect('admin/students/create');
            }

            throw $e;
        }

        $this->redirect();
    }

    public function update(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $id = $this->validateId($_POST['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        $student = $this->studentModel->findById($id);

        if ($student === null) {
            Session::set('error', 'Студент не найден.');
            $this->redirect();
        }

        $editRoute = 'admin/students/edit&id=' . $id;

        $data = $this->validateData($_POST, false);

        if ($data === null) {
            $this->redirect($editRoute);
        }

        if (
            (int) $student['group_id'] !== $data['group_id']
            && $this->studentModel->hasGrades($id)
        ) {
            Session::set(
                'error',
                'Нельзя изменить группу студента, имеющего записи об успеваемости.'
            );

            $this->redirect($editRoute);
        }

        try {
            $this->studentModel->update($id, $data);

            Session::set(
                'success',
                'Данные студента успешно изменены.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Логин или номер зачётной книжки уже используется.'
                );

                $this->redirect($editRoute);
            }

            throw $e;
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

        if ($this->studentModel->findById($id) === null) {
            Session::set('error', 'Студент не найден.');
            $this->redirect();
        }

        try {
            $this->studentModel->delete($id);

            Session::set(
                'success',
                'Студент успешно удалён.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                Session::set(
                    'error',
                    'Нельзя удалить студента, имеющего записи об успеваемости.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    private function validateData(
        array $input,
        bool $isCreate
    ): ?array {

        $fields = [
            'last_name' => 50,
            'first_name' => 50,
            'login' => 50,
            'record_book_number' => 30
        ];

        $data = [];

        foreach ($fields as $field => $maxLength) {
            $value = $input[$field] ?? '';

            if (!is_string($value)) {
                Session::set('error', 'Некорректные данные.');
                return null;
            }

            $value = trim($value);

            if (
                $value === ''
                || mb_strlen($value, 'UTF-8') > $maxLength
            ) {
                Session::set(
                    'error',
                    'Заполните обязательные поля и проверьте их длину.'
                );

                return null;
            }

            $data[$field] = $value;
        }

        $middleName = $input['middle_name'] ?? '';

        if (!is_string($middleName)) {
            Session::set('error', 'Некорректное отчество.');
            return null;
        }

        $middleName = trim($middleName);

        if (mb_strlen($middleName, 'UTF-8') > 50) {
            Session::set(
                'error',
                'Отчество не должно превышать 50 символов.'
            );

            return null;
        }

        $data['middle_name'] =
            $middleName === '' ? null : $middleName;

        $password = $input['password'] ?? '';

        if (!is_string($password)) {
            Session::set('error', 'Некорректный пароль.');
            return null;
        }

        if ($isCreate || $password !== '') {
            if (
                mb_strlen($password, 'UTF-8') < 8
                || strlen($password) > 72
                || str_contains($password, "\0")
            ) {
                Session::set(
                    'error',
                    'Пароль должен содержать не менее 8 символов и не более 72 байт, без нулевых байтов.'
                );

                return null;
            }
        }

        $data['password'] = $password;

        $status = $input['is_active'] ?? '0';

        if (!in_array($status, ['0', '1'], true)) {
            Session::set(
                'error',
                'Некорректный статус учётной записи.'
            );

            return null;
        }

        $data['is_active'] = (int) $status;

        $groupId = filter_var(
            $input['group_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (
            $groupId === false
            || $this->groupModel->findById($groupId) === null
        ) {
            Session::set(
                'error',
                'Выберите существующую учебную группу.'
            );

            return null;
        }

        $data['group_id'] = $groupId;

        return $data;
    }

    private function validateId(mixed $id): ?int
    {
        $id = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            Session::set(
                'error',
                'Некорректный идентификатор студента.'
            );

            return null;
        }

        return $id;
    }

    private function redirect(
        string $route = 'admin/students'
    ): never {
        header(
            'Location: index.php?route=' . $route,
            true,
            303
        );

        exit;
    }
}