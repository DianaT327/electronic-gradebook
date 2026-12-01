<?php

class CurriculumController
{
    private Auth $auth;
    private Curriculum $curriculumModel;
    private StudyGroup $groupModel;
    private Subject $subjectModel;
    private Teacher $teacherModel;

    public function __construct(
        Auth $auth,
        Curriculum $curriculumModel,
        StudyGroup $groupModel,
        Subject $subjectModel,
        Teacher $teacherModel
    ) {
        $this->auth = $auth;
        $this->curriculumModel = $curriculumModel;
        $this->groupModel = $groupModel;
        $this->subjectModel = $subjectModel;
        $this->teacherModel = $teacherModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Учебные планы';
        $activePage = 'curriculum';
        $csrfToken = Csrf::token();

        $curriculum = $this->curriculumModel->getAll();
        $controlTypes = $this->getControlTypes();

        $success = Session::get('success');
        $error = Session::get('error');

        Session::remove('success');
        Session::remove('error');

        require __DIR__ . '/../views/admin/curriculum.php';
    }

    public function showCreate(): void
    {
        $entry = [
            'group_id' => '',
            'subject_id' => '',
            'teacher_id' => '',
            'semester' => 1,
            'control_type' => 'EXAM',
            'hours' => ''
        ];

        $this->showForm(
            $entry,
            false,
            'Добавление записи учебного плана',
            'admin/curriculum/create'
        );
    }

    public function showEdit(): void
    {
        $this->auth->requireRole('ADMIN');

        $id = $this->validateId($_GET['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        $entry = $this->curriculumModel->findById($id);

        if ($entry === null) {
            Session::set('error', 'Запись учебного плана не найдена.');
            $this->redirect();
        }

        $hasGrades = $this->curriculumModel->hasGrades($id);

        $this->showForm(
            $entry,
            $hasGrades,
            'Редактирование учебного плана',
            'admin/curriculum/update'
        );
    }

    private function showForm(
        array $entry,
        bool $hasGrades,
        string $title,
        string $action
    ): void {
        $user = $this->auth->requireRole('ADMIN');

        $activePage = 'curriculum';
        $csrfToken = Csrf::token();

        $groups = $this->groupModel->getAll();
        $subjects = $this->subjectModel->getAll();
        $teachers = $this->teacherModel->getAll();

        foreach ($teachers as $key => $teacher) {
            $teachers[$key]['department_ids'] =
                $this->teacherModel->getDepartmentIds(
                    (int) $teacher['id']
                );
        }

        $controlTypes = $this->getControlTypes();

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/curriculum_form.php';
    }

    public function create(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);

        $data = $this->validateData($_POST);

        if ($data === null) {
            $this->redirect('admin/curriculum/create');
        }

        try {
            $this->curriculumModel->create($data);

            Session::set(
                'success',
                'Запись учебного плана успешно добавлена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Такая запись учебного плана уже существует.'
                );

                $this->redirect('admin/curriculum/create');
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

        $entry = $this->curriculumModel->findById($id);

        if ($entry === null) {
            Session::set('error', 'Запись учебного плана не найдена.');
            $this->redirect();
        }

        $editRoute = 'admin/curriculum/edit&id=' . $id;

        $data = $this->validateData($_POST);

        if ($data === null) {
            $this->redirect($editRoute);
        }

        if ($this->curriculumModel->hasGrades($id)) {
            if (
                (int) $entry['group_id'] !== $data['group_id']
                || (int) $entry['subject_id'] !== $data['subject_id']
                || (int) $entry['semester'] !== $data['semester']
                || $entry['control_type'] !== $data['control_type']
            ) {
                Session::set(
                    'error',
                    'Нельзя изменить группу, дисциплину, семестр или форму контроля при наличии записей успеваемости.'
                );

                $this->redirect($editRoute);
            }
        }

        try {
            $this->curriculumModel->update($id, $data);

            Session::set(
                'success',
                'Запись учебного плана успешно изменена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Такая запись учебного плана уже существует.'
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

        if ($this->curriculumModel->findById($id) === null) {
            Session::set('error', 'Запись учебного плана не найдена.');
            $this->redirect();
        }

        try {
            $this->curriculumModel->delete($id);

            Session::set(
                'success',
                'Запись учебного плана успешно удалена.'
            );

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                Session::set(
                    'error',
                    'Нельзя удалить запись учебного плана при наличии записей успеваемости.'
                );
            } else {
                throw $e;
            }
        }

        $this->redirect();
    }

    private function validateData(array $input): ?array
    {
        $data = [];

        foreach (
            ['group_id', 'subject_id', 'teacher_id', 'semester', 'hours']
            as $field
        ) {
            $value = filter_var(
                $input[$field] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($value === false) {
                Session::set(
                    'error',
                    'Заполните все обязательные поля корректными значениями.'
                );

                return null;
            }

            $data[$field] = $value;
        }

        $group = $this->groupModel->findById($data['group_id']);

        if ($group === null) {
            Session::set('error', 'Учебная группа не найдена.');
            return null;
        }

        if (
            $this->subjectModel->findById($data['subject_id']) === null
        ) {
            Session::set('error', 'Дисциплина не найдена.');
            return null;
        }

        if (
            $this->teacherModel->findById($data['teacher_id']) === null
        ) {
            Session::set('error', 'Преподаватель не найден.');
            return null;
        }

        if ($data['semester'] > (int) $group['study_duration']) {
            Session::set(
                'error',
                'Номер семестра превышает срок обучения группы.'
            );

            return null;
        }

        if ($data['hours'] > 65535) {
            Session::set(
                'error',
                'Количество часов должно быть от 1 до 65535.'
            );

            return null;
        }

        $controlType = $input['control_type'] ?? '';

        if (
            !is_string($controlType)
            || !array_key_exists($controlType, $this->getControlTypes())
        ) {
            Session::set('error', 'Выберите корректную форму контроля.');
            return null;
        }

        if (
            !$this->curriculumModel->isTeacherAllowed(
                $data['teacher_id'],
                $data['subject_id']
            )
        ) {
            Session::set(
                'error',
                'Преподаватель не относится к кафедре выбранной дисциплины.'
            );

            return null;
        }

        $data['control_type'] = $controlType;

        return $data;
    }

    private function getControlTypes(): array
    {
        return [
            'EXAM' => 'Экзамен',
            'CREDIT' => 'Зачёт',
            'DIFF_CREDIT' => 'Дифференцированный зачёт',
            'COURSEWORK' => 'Курсовая работа'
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
                'Некорректный идентификатор учебного плана.'
            );

            return null;
        }

        return $id;
    }

    private function redirect(
        string $route = 'admin/curriculum'
    ): never {
        header(
            'Location: index.php?route=' . $route,
            true,
            303
        );

        exit;
    }
}