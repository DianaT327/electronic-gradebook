<?php

class TeacherController
{
    private Auth $auth;
    private Teacher $teacherModel;
    private Department $departmentModel;

    public function __construct(
        Auth $auth,
        Teacher $teacherModel,
        Department $departmentModel
    ) {
        $this->auth = $auth;
        $this->teacherModel = $teacherModel;
        $this->departmentModel = $departmentModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Преподаватели';
        $activePage = 'teachers';
        $csrfToken = Csrf::token();

        $teachers = $this->teacherModel->getAll();

        $success = Session::get('success');
        $error = Session::get('error');

        Session::remove('success');
        Session::remove('error');

        require __DIR__ . '/../views/admin/teachers.php';
    }

    public function showCreate(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $title = 'Добавление преподавателя';
        $activePage = 'teachers';
        $csrfToken = Csrf::token();

        $teacher = [
            'last_name' => '',
            'first_name' => '',
            'middle_name' => '',
            'login' => '',
            'is_active' => 1
        ];

        $departments = $this->departmentModel->getAll();
        $selectedDepartments = [];

        $action = 'admin/teachers/create';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/teacher_form.php';
    }

    public function showEdit(): void
    {
        $user = $this->auth->requireRole('ADMIN');

        $id = $this->validateId($_GET['id'] ?? null);

        if ($id === null) {
            $this->redirect();
        }

        $teacher = $this->teacherModel->findById($id);

        if ($teacher === null) {
            Session::set('error', 'Преподаватель не найден.');
            $this->redirect();
        }

        $title = 'Редактирование преподавателя';
        $activePage = 'teachers';
        $csrfToken = Csrf::token();

        $departments = $this->departmentModel->getAll();

        $selectedDepartments =
            $this->teacherModel->getDepartmentIds($id);

        $action = 'admin/teachers/update';

        $error = Session::get('error');
        Session::remove('error');

        require __DIR__ . '/../views/admin/teacher_form.php';
    }
    public function create(): void
    {
        $this->auth->requireRole('ADMIN');
        Csrf::verify($_POST['csrf_token'] ?? null);
        
        $data = $this->validateData($_POST, true);
        
        if ($data === null) {
            $this->redirect('admin/teachers/create');
        }
        
        try {
            $this->teacherModel->create($data);
            
            Session::set(
                'success',
                'Преподаватель успешно добавлен.'
                );
            
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Пользователь с таким логином уже существует.'
                    );
                
                $this->redirect('admin/teachers/create');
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
        
        if ($this->teacherModel->findById($id) === null) {
            Session::set('error', 'Преподаватель не найден.');
            $this->redirect();
        }
        
        $editRoute = 'admin/teachers/edit&id=' . $id;
        
        $data = $this->validateData($_POST, false);
        
        if ($data === null) {
            $this->redirect($editRoute);
        }
        
        $requiredDepartments =
        $this->teacherModel->getRequiredDepartmentIds($id);
        
        $missingDepartments = array_diff(
            $requiredDepartments,
            $data['department_ids']
            );
        
        if (!empty($missingDepartments)) {
            Session::set(
                'error',
                'Нельзя исключить преподавателя из кафедры, по которой ему назначены дисциплины.'
                );
            
            $this->redirect($editRoute);
        }
        
        try {
            $this->teacherModel->update($id, $data);
            
            Session::set(
                'success',
                'Данные преподавателя успешно изменены.'
                );
            
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                Session::set(
                    'error',
                    'Пользователь с таким логином уже существует.'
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
        
        if ($this->teacherModel->findById($id) === null) {
            Session::set('error', 'Преподаватель не найден.');
            $this->redirect();
        }
        
        try {
            $this->teacherModel->delete($id);
            
            Session::set(
                'success',
                'Преподаватель успешно удалён.'
                );
            
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                Session::set(
                    'error',
                    'Нельзя удалить преподавателя, которому назначены дисциплины.'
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
                'login' => 50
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
                            'Заполните обязательные поля. Максимальная длина — 50 символов.'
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
            
            $departmentIds = $input['department_ids'] ?? [];
            
            if (!is_array($departmentIds) || empty($departmentIds)) {
                Session::set(
                    'error',
                    'Выберите хотя бы одну кафедру.'
                    );
                
                return null;
            }
            
            $validIds = [];
            
            foreach ($departmentIds as $departmentId) {
                $departmentId = filter_var(
                    $departmentId,
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                    );
                
                if ($departmentId === false) {
                    Session::set(
                        'error',
                        'Некорректный идентификатор кафедры.'
                        );
                    
                    return null;
                }
                
                if (
                    $this->departmentModel->findById(
                        $departmentId
                        ) === null
                    ) {
                        Session::set(
                            'error',
                            'Выбранная кафедра не существует.'
                            );
                        
                        return null;
                    }
                    
                    $validIds[] = $departmentId;
            }
            
            $data['department_ids'] = array_values(
                array_unique($validIds)
                );
            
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
                'Некорректный идентификатор преподавателя.'
                );
            
            return null;
        }
        
        return $id;
    }
    
    private function redirect(
        string $route = 'admin/teachers'
        ): never {
            header(
                'Location: index.php?route=' . $route,
                true,
                303
                );
            
            exit;
    }
}