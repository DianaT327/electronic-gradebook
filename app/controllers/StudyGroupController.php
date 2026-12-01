<?php

class StudyGroupController
{
    private Auth $auth;
    private StudyGroup $groupModel;

    public function __construct(
        Auth $auth,
        StudyGroup $groupModel
    ) {
        $this->auth = $auth;
        $this->groupModel = $groupModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Учебные группы';
        $activePage = 'groups';
        $csrfToken = Csrf::token();

        $groups = $this->groupModel->getAll();

        $success = Session::get('success');
        $error = Session::get('error');

        Session::remove('success');
        Session::remove('error');

        require __DIR__ . '/../views/admin/groups.php';
    }

    public function showCreate(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Добавление учебной группы';
        $activePage = 'groups';
        $csrfToken = Csrf::token();

        $group = [
            'name' => '',
            'specialty_code' => '',
            'specialty_name' => '',
            'admission_year' => (int) date('Y'),
            'study_duration' => 8
        ];

        $action = 'admin/groups/create';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/group_form.php';
    }

    public function showEdit(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $id = $this->validateId($_GET['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        $group = $this->groupModel->findById($id);

        if ($group === null) {
            Session::set('error', 'Учебная группа не найдена.');
            $this->redirect();
        }

        $title = 'Редактирование учебной группы';
        $activePage = 'groups';
        $csrfToken = Csrf::token();

        $action = 'admin/groups/update';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/group_form.php';
    }

    public function create(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $data = $this->validateData($_POST);

        if ($data === null) {
            $this->redirect('admin/groups/create');
        }

        try {
            $this->groupModel->create($data);

            Session::set(
                'success',
                'Учебная группа успешно добавлена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Группа с таким номером уже существует.'
                );

                $this->redirect('admin/groups/create');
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

        if ($this->groupModel->findById($id) === null) {
            Session::set('error', 'Учебная группа не найдена.');
            $this->redirect();
        }

        $editRoute = 'admin/groups/edit&id=' . $id;

        $data = $this->validateData($_POST);

        if ($data === null) {
            $this->redirect($editRoute);
        }

        $maxSemester = $this->groupModel->getMaxSemester($id);

        if ($data['study_duration'] < $maxSemester) {
            Session::set(
                'error',
                'Срок обучения не может быть меньше последнего семестра учебного плана.'
            );

            $this->redirect($editRoute);
        }

        try {
            $this->groupModel->update($id, $data);

            Session::set(
                'success',
                'Учебная группа успешно изменена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Группа с таким номером уже существует.'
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

        if ($this->groupModel->findById($id) === null) {
            Session::set('error', 'Учебная группа не найдена.');
            $this->redirect();
        }

        try {
            $this->groupModel->delete($id);

            Session::set(
                'success',
                'Учебная группа успешно удалена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                Session::set(
                    'error',
                    'Нельзя удалить группу, связанную со студентами или учебным планом.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    private function validateData(array $input): ?array
    {
        $fields = [
            'name' => 30,
            'specialty_code' => 20,
            'specialty_name' => 150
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
                    'Заполните все текстовые поля с учётом допустимой длины.'
                );

                return null;
            }

            $data[$field] = $value;
        }

        $year = filter_var(
            $input['admission_year'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 2000,
                    'max_range' => (int) date('Y') + 1
                ]
            ]
        );

        if ($year === false) {
            Session::set(
                'error',
                'Укажите корректный год поступления.'
            );

            return null;
        }

        $duration = filter_var(
            $input['study_duration'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 12
                ]
            ]
        );

        if ($duration === false) {
            Session::set(
                'error',
                'Срок обучения должен составлять от 1 до 12 семестров.'
            );

            return null;
        }

        $data['admission_year'] = $year;
        $data['study_duration'] = $duration;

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
                'Некорректный идентификатор группы.'
            );

            return null;
        }

        return $id;
    }

    private function redirect(
        string $route = 'admin/groups'
    ): never {
        header(
            'Location: index.php?route=' . $route,
            true,
            303
        );

        exit;
    }
}