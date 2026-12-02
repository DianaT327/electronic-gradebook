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
    
    public function gradebook(): void
    {
        $user = $this->auth->requireRole('STUDENT');
        $student = $this->getStudent($user);
        
        $title = 'Электронная зачётная книжка';
        $activePage = 'gradebook';
        $csrfToken = Csrf::token();
        
        $semesters = array_map(
            'intval',
            $this->student->getSemesters((int) $student['id'])
            );
        
        $selectedSemester = null;
        $results = [];
        
        if (!empty($semesters)) {
            
            $selectedSemester = max($semesters);
            
            if (isset($_GET['semester'])) {
                
                $semester = filter_var(
                    $_GET['semester'],
                    FILTER_VALIDATE_INT
                    );
                
                if (
                    $semester === false ||
                    !in_array($semester, $semesters, true)
                    ) {
                        http_response_code(400);
                        exit('Некорректный номер семестра.');
                    }
                    
                    $selectedSemester = $semester;
            }
            
            $results = $this->student->getGradebook(
                (int) $student['id'],
                $selectedSemester
                );
        }
        
        $controlTypes = [
            'EXAM' => 'Экзамен',
            'CREDIT' => 'Зачёт',
            'DIFF_CREDIT' => 'Дифференцированный зачёт',
            'COURSEWORK' => 'Курсовая работа'
        ];
        
        require __DIR__ . '/../views/student/gradebook.php';
    }

    public function debts(): void
    {
        $user = $this->auth->requireRole('STUDENT');
        $student = $this->getStudent($user);
        
        $title = 'Академические задолженности';
        $activePage = 'debts';
        $csrfToken = Csrf::token();
        
        $debts = $this->student->getDebts(
            (int) $student['id']
            );
        
        $controlTypes = [
            'EXAM' => 'Экзамен',
            'CREDIT' => 'Зачёт',
            'DIFF_CREDIT' => 'Дифференцированный зачёт',
            'COURSEWORK' => 'Курсовая работа'
        ];
        
        require __DIR__ . '/../views/student/debts.php';
    }
    
    public function profile(): void
    {
        $user = $this->auth->requireRole('STUDENT');
        $student = $this->getStudent($user);
        
        $title = 'Профиль студента';
        $activePage = 'profile';
        $csrfToken = Csrf::token();
        
        require __DIR__ . '/../views/student/profile.php';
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