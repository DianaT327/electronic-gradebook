<?php

class TeacherCabinetController
{
    private Auth $auth;
    private Teacher $teacherModel;

    public function __construct(
        Auth $auth,
        Teacher $teacherModel
    ) {
        $this->auth = $auth;
        $this->teacherModel = $teacherModel;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('TEACHER');

        $teacher = $this->getTeacher($user);

        $title = 'Личный кабинет преподавателя';
        $activePage = 'dashboard';
        $csrfToken = Csrf::token();

        $stats = $this->teacherModel->getDashboardStatistics(
            (int) $teacher['id']
        );

        $workload = $this->teacherModel->getWorkload(
            (int) $teacher['id']
        );

        require __DIR__ . '/../views/teacher/dashboard.php';
    }
    
    public function profile(): void
    {
        $user = $this->auth->requireRole('TEACHER');
        $teacher = $this->getTeacher($user);
        
        $title = 'Профиль преподавателя';
        $activePage = 'profile';
        $csrfToken = Csrf::token();
        
        require __DIR__ . '/../views/teacher/profile.php';
    }

    private function getTeacher(array $user): array
    {
        $teacher = $this->teacherModel->findByUserId(
            (int) $user['id']
        );

        if ($teacher === null) {
            http_response_code(403);

            exit('Профиль преподавателя не найден.');
        }

        return $teacher;
    }
    
    public function workload(): void
    {
        $user = $this->auth->requireRole('TEACHER');
        
        $teacher = $this->getTeacher($user);
        
        $title = 'Учебная нагрузка';
        $activePage = 'workload';
        $csrfToken = Csrf::token();
        
        $workload = $this->teacherModel->getWorkload(
            (int) $teacher['id']
            );
        
        $controlTypes = [
            'EXAM' => 'Экзамен',
            'CREDIT' => 'Зачёт',
            'DIFF_CREDIT' => 'Дифференцированный зачёт',
            'COURSEWORK' => 'Курсовая работа'
        ];
        
        require __DIR__ . '/../views/teacher/workload.php';
    }
}