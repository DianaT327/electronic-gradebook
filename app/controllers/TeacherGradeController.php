<?php

class TeacherGradeController
{
    private Auth $auth;
    private Teacher $teacherModel;
    private Grade $gradeModel;
    private GradeService $gradeService;
    
    public function __construct(
        Auth $auth,
        Teacher $teacherModel,
        Grade $gradeModel,
        GradeService $gradeService
        )
    {
        $this->auth = $auth;
        $this->teacherModel = $teacherModel;
        $this->gradeModel = $gradeModel;
        $this->gradeService = $gradeService;
    }
    
    public function index(): void
    {
        $user = $this->auth->requireRole('TEACHER');
        $teacher = $this->getTeacher($user);
        $teacherId = (int) $teacher['id'];
        
        $title = 'Успеваемость';
        $activePage = 'grades';
        $csrfToken = Csrf::token();
        
        $workload = $this->teacherModel->getWorkload(
            $teacherId
            );
        
        $controlTypes = $this->getControlTypes();
        
        $curriculum = null;
        $curriculumId = null;
        $students = [];
        
        if (isset($_GET['curriculum_id'])) {
            
            $curriculumId = $this->getId(
                $_GET['curriculum_id']
                );
            
            $curriculum =
            $this->gradeModel->findCurriculumForTeacher(
                $curriculumId,
                $teacherId
                );
            
            if ($curriculum === null) {
                http_response_code(404);
                exit('Ведомость не найдена или недоступна.');
            }
            
            $students = $this->gradeModel->getStudentsWithGrades(
                $curriculumId,
                $teacherId
                );
        }
        
        $success = Session::get('grade_success');
        Session::remove('grade_success');
        
        require __DIR__ . '/../views/teacher/grades.php';
    }
    
    public function showEdit(): void
    {
        $user = $this->auth->requireRole('TEACHER');
        $teacher = $this->getTeacher($user);
        $teacherId = (int) $teacher['id'];
        
        $curriculumId = $this->getId(
            $_GET['curriculum_id'] ?? null
            );
        
        $studentId = $this->getId(
            $_GET['student_id'] ?? null
            );
        
        $curriculum =
        $this->gradeModel->findCurriculumForTeacher(
            $curriculumId,
            $teacherId
            );
        
        if ($curriculum === null) {
            http_response_code(404);
            exit('Ведомость не найдена или недоступна.');
        }
        
        $student = $this->gradeModel->findStudentWithGrade(
            $studentId,
            $curriculumId,
            $teacherId
            );
        
        if ($student === null) {
            http_response_code(404);
            exit('Студент не найден или недоступен.');
        }
        
        $title = 'Редактирование результата';
        $activePage = 'grades';
        $csrfToken = Csrf::token();
        $controlTypes = $this->getControlTypes();
        
        $error = Session::get('grade_error');
        Session::remove('grade_error');
        
        $old = Session::get('grade_old', []);
        Session::remove('grade_old');
        
        $curriculumSignature = Grade::curriculumSignature($curriculum);
        
        require __DIR__ . '/../views/teacher/grade_form.php';
    }
    
    public function save(): void
    {
        $user = $this->auth->requireRole('TEACHER');
        Csrf::verify($_POST['csrf_token'] ?? null);
        
        $teacher = $this->getTeacher($user);
        $teacherId = (int) $teacher['id'];
        
        $curriculumId = $this->getId(
            $_POST['curriculum_id'] ?? null
            );
        
        $studentId = $this->getId(
            $_POST['student_id'] ?? null
            );
        
        $curriculum =
        $this->gradeModel->findCurriculumForTeacher(
            $curriculumId,
            $teacherId
            );
        
        if ($curriculum === null) {
            http_response_code(404);
            exit('Ведомость не найдена или недоступна.');
        }
        
        $student = $this->gradeModel->findStudentWithGrade(
            $studentId,
            $curriculumId,
            $teacherId
            );
        
        if ($student === null) {
            http_response_code(404);
            exit('Студент не найден или недоступен.');
        }
        
        $expectedSignature = $_POST['curriculum_signature'] ?? null;
        
        if (
            !is_string($expectedSignature)
            || $expectedSignature !== Grade::curriculumSignature($curriculum)
            ) {
                http_response_code(409);
                exit('Учебный план был изменён. Откройте ведомость повторно.');
            }
        
        $controlType = $curriculum['control_type'];
        $mode = $_POST['mode'] ?? '';
        
        $semesterPoints = $_POST['semester_points'] ?? null;
        $assessmentPoints = $_POST['assessment_points'] ?? null;
        $grade = $_POST['grade'] ?? null;
        
        try {
            
            if (!in_array(
                $mode,
                ['semester', 'normal', 'automatic', 'direct', 'absent'],
                true
                )) {
                    throw new InvalidArgumentException(
                        'Выберите способ выставления результата.'
                        );
                }
                
                if ($mode === 'absent') {
                    $data = $this->gradeService->prepareAbsenceResult(
                        $controlType,
                        $semesterPoints
                        );
                    
                } elseif ($mode === 'semester') {
                    
                    if (
                        $student['grade'] !== null ||
                        $student['credit_result'] !== null ||
                        $student['unexcused_absence_date'] !== null
                        ) {
                            throw new InvalidArgumentException(
                                'Аттестация уже завершена. Отредактируйте итоговый результат.'
                                );
                        }
                        
                        $data = $this->gradeService->prepareSemesterResult(
                            $controlType,
                            $semesterPoints
                            );
                        
                } elseif ($mode === 'normal') {
                    
                    $data = $this->gradeService->prepareAssessmentResult(
                        $controlType,
                        $semesterPoints,
                        $assessmentPoints,
                        false
                        );
                    
                } elseif ($mode === 'automatic') {
                    
                    $data = $this->gradeService->prepareAssessmentResult(
                        $controlType,
                        $semesterPoints,
                        $assessmentPoints,
                        true
                        );
                    
                } else {
                    
                    $data = $this->gradeService->prepareDirectResult(
                        $controlType,
                        $grade
                        );
                }
                
                $saved = $this->gradeModel->save(
                    $studentId,
                    $curriculumId,
                    $teacherId,
                    $data,
                    $expectedSignature
                    );
                
                if (!$saved) {
                    http_response_code(403);
                    exit('Сохранение результата недоступно.');
                }
                
                Session::set(
                    'grade_success',
                    'Результат успешно сохранён.'
                    );
                
                header(
                    'Location: index.php?route=teacher/grades'
                    . '&curriculum_id=' . $curriculumId,
                    true,
                    303
                    );
                
                exit;
                
        } catch (DomainException $e) {
            http_response_code(409);
            exit('Учебный план был изменён. Откройте ведомость повторно.');
            
        } catch (InvalidArgumentException $e) {
            
            Session::set('grade_error', $e->getMessage());
            
            Session::set('grade_old', [
                'mode' => is_string($mode) ? $mode : '',
                'semester_points' => is_scalar($semesterPoints)
                ? $semesterPoints : '',
                'assessment_points' => is_scalar($assessmentPoints)
                ? $assessmentPoints : '',
                'grade' => is_scalar($grade) ? $grade : ''
            ]);
            
            $this->redirectToEdit(
                $curriculumId,
                $studentId
                );
        }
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
    
    private function getId(mixed $value): int
    {
        if (!is_string($value) && !is_int($value)) {
            http_response_code(400);
            exit('Некорректный идентификатор.');
        }
        
        $id = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 2147483647
                ]
            ]
            );
        
        if ($id === false) {
            http_response_code(400);
            exit('Некорректный идентификатор.');
        }
        
        return $id;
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
    
    private function redirectToEdit(
        int $curriculumId,
        int $studentId
        ): void
        {
            header(
                'Location: index.php?route=teacher/grades/edit'
                . '&curriculum_id=' . $curriculumId
                . '&student_id=' . $studentId,
                true,
                303
                );
            
            exit;
    }
}