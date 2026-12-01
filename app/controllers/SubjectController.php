<?php

class SubjectController
{
    private Auth $auth;
    private Subject $subjectModel;
    private Department $departmentModel;

    public function __construct(
        Auth $auth,
        Subject $subjectModel,
        Department $departmentModel
    ) {
        $this->auth = $auth;
        $this->subjectModel = $subjectModel;
        $this->departmentModel = $departmentModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Дисциплины';
        $activePage = 'subjects';
        $csrfToken = Csrf::token();

        $subjects = $this->subjectModel->getAll();

        $success = Session::get('success');
        $error = Session::get('error');

        Session::remove('success');
        Session::remove('error');

        require __DIR__ . '/../views/admin/subjects.php';
    }

    public function showCreate(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Добавление дисциплины';
        $activePage = 'subjects';
        $csrfToken = Csrf::token();

        $subject = [
            'name' => '',
            'description' => '',
            'department_id' => ''
        ];

        $departments = $this->departmentModel->getAll();
        $hasCurriculum = false;

        $action = 'admin/subjects/create';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/subject_form.php';
    }

    public function showEdit(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $id = $this->validateId($_GET['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        $subject = $this->subjectModel->findById($id);

        if ($subject === null) {
            Session::set('error', 'Дисциплина не найдена.');
            $this->redirect();
        }

        $title = 'Редактирование дисциплины';
        $activePage = 'subjects';
        $csrfToken = Csrf::token();

        $departments = $this->departmentModel->getAll();
        $hasCurriculum = $this->subjectModel->hasCurriculum($id);

        $action = 'admin/subjects/update';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/subject_form.php';
    }

    public function create(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $data = $this->validateData($_POST);

        if ($data === null) {
            $this->redirect('admin/subjects/create');
        }

        try {
            $this->subjectModel->create($data);

            Session::set(
                'success',
                'Дисциплина успешно добавлена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'На выбранной кафедре уже существует дисциплина с таким названием.'
                );

                $this->redirect('admin/subjects/create');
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

        $subject = $this->subjectModel->findById($id);

        if ($subject === null) {
            Session::set('error', 'Дисциплина не найдена.');
            $this->redirect();
        }

        $editRoute = 'admin/subjects/edit&id=' . $id;

        $data = $this->validateData($_POST);

        if ($data === null) {
            $this->redirect($editRoute);
        }

        if (
            (int) $subject['department_id'] !== $data['department_id']
            && $this->subjectModel->hasCurriculum($id)
        ) {
            Session::set(
                'error',
                'Нельзя изменить кафедру дисциплины, используемой в учебном плане.'
            );

            $this->redirect($editRoute);
        }

        try {
            $this->subjectModel->update($id, $data);

            Session::set(
                'success',
                'Дисциплина успешно изменена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'На выбранной кафедре уже существует дисциплина с таким названием.'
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

        if ($this->subjectModel->findById($id) === null) {
            Session::set('error', 'Дисциплина не найдена.');
            $this->redirect();
        }

        try {
            $this->subjectModel->delete($id);

            Session::set(
                'success',
                'Дисциплина успешно удалена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                Session::set(
                    'error',
                    'Нельзя удалить дисциплину, используемую в учебном плане.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    private function validateData(array $input): ?array
    {
        $name = $input['name'] ?? '';

        if (!is_string($name)) {
            Session::set('error', 'Некорректное название.');
            return null;
        }

        $name = trim($name);

        if (
            $name === ''
            || mb_strlen($name, 'UTF-8') > 150
        ) {
            Session::set(
                'error',
                'Название должно содержать от 1 до 150 символов.'
            );

            return null;
        }

        $description = $input['description'] ?? '';

        if (!is_string($description)) {
            Session::set('error', 'Некорректное описание.');
            return null;
        }

        $description = trim($description);

        if (mb_strlen($description, 'UTF-8') > 2000) {
            Session::set(
                'error',
                'Описание не должно превышать 2000 символов.'
            );

            return null;
        }

        $departmentId = filter_var(
            $input['department_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if (
            $departmentId === false
            || $this->departmentModel->findById($departmentId) === null
        ) {
            Session::set(
                'error',
                'Выберите существующую кафедру.'
            );

            return null;
        }

        return [
            'name' => $name,
            'description' => $description === '' ? null : $description,
            'department_id' => $departmentId
        ];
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
                'Некорректный идентификатор дисциплины.'
            );

            return null;
        }

        return $id;
    }

    private function redirect(
        string $route = 'admin/subjects'
    ): never {
        header(
            'Location: index.php?route=' . $route,
            true,
            303
        );

        exit;
    }
}