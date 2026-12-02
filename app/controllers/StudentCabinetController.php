<?php

class StudentCabinetController
{
    private Auth $auth;
    private Student $student;

    public function __construct(Auth $auth, Student $student)
    {
        $this->auth = $auth;
        $this->student = $student;
    }

    public function index(): void
    {
        $user = $this->auth->requireRole('STUDENT');
        $student = $this->getStudent($user);

        $title = 'Личный кабинет студента';
        $activePage = 'dashboard';
        $csrfToken = Csrf::token();

        $stats = $this->student->getDashboardStatistics(
            (int) $student['id']
        );

        require __DIR__ . '/../views/student/dashboard.php';
    }

    private function getStudent(array $user): array
    {
        $student = $this->student->findByUserId(
            (int) $user['id']
        );

        if ($student === null) {
            http_response_code(403);
            exit('Профиль студента не найден.');
        }

        return $student;
    }
}