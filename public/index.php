<?php

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

try {
    require_once __DIR__ . '/../app/core/Router.php';
    require_once __DIR__ . '/../app/core/Session.php';
    require_once __DIR__ . '/../app/core/Csrf.php';
    require_once __DIR__ . '/../app/core/Auth.php';
    
    require_once __DIR__ . '/../app/models/User.php';
    require_once __DIR__ . '/../app/models/Statistics.php';
    require_once __DIR__ . '/../app/models/Department.php';
    require_once __DIR__ . '/../app/models/StudyGroup.php';
    require_once __DIR__ . '/../app/models/Teacher.php';
    require_once __DIR__ . '/../app/models/Student.php';
    require_once __DIR__ . '/../app/models/Subject.php';
    require_once __DIR__ . '/../app/models/Curriculum.php';
    require_once __DIR__ . '/../app/models/Grade.php';
    require_once __DIR__ . '/../app/services/GradeService.php';
    
    require_once __DIR__ . '/../app/controllers/HomeController.php';
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    require_once __DIR__ . '/../app/controllers/DashboardController.php';
    require_once __DIR__ . '/../app/controllers/AdminController.php';
    require_once __DIR__ . '/../app/controllers/DepartmentController.php';
    require_once __DIR__ . '/../app/controllers/StudyGroupController.php';
    require_once __DIR__ . '/../app/controllers/TeacherController.php';
    require_once __DIR__ . '/../app/controllers/TeacherCabinetController.php';
    require_once __DIR__ . '/../app/controllers/TeacherGradeController.php';
    require_once __DIR__ . '/../app/controllers/StudentController.php';
    require_once __DIR__ . '/../app/controllers/SubjectController.php';
    require_once __DIR__ . '/../app/controllers/CurriculumController.php';
    require_once __DIR__ . '/../app/controllers/StudentCabinetController.php';
    
    Session::start();
    
    $db = require __DIR__ . '/../config/connection.php';
    
    $router = new Router();
    
    $userModel = new User($db);
    $statisticsModel = new Statistics($db);
    $departmentModel = new Department($db);
    $groupModel = new StudyGroup($db);
    $teacherModel = new Teacher($db);
    $studentModel = new Student($db);
    $subjectModel = new Subject($db);
    $curriculumModel = new Curriculum($db);
    $gradeModel = new Grade($db);
    $gradeService = new GradeService();
    
    $auth = new Auth($userModel);
    
    $homeController = new HomeController();
    $authController = new AuthController($userModel);
    $dashboardController = new DashboardController($auth);
    $adminController = new AdminController(
        $auth,
        $statisticsModel
        );
    $departmentController = new DepartmentController(
        $auth,
        $departmentModel
        );
    $groupController = new StudyGroupController(
        $auth,
        $groupModel
        );
    $teacherController = new TeacherController(
        $auth,
        $teacherModel,
        $departmentModel
        );
    $teacherCabinetController = new TeacherCabinetController(
        $auth,
        $teacherModel
        );
    $teacherGradeController = new TeacherGradeController(
        $auth,
        $teacherModel,
        $gradeModel,
        $gradeService
        );
    $studentController = new StudentController(
        $auth,
        $studentModel,
        $groupModel
        );
    $subjectController = new SubjectController(
        $auth,
        $subjectModel,
        $departmentModel
        );
    $curriculumController = new CurriculumController(
        $auth,
        $curriculumModel,
        $groupModel,
        $subjectModel,
        $teacherModel
        );
    $studentCabinetController = new StudentCabinetController(
        $auth,
        $studentModel
        );
    
    $router->add('GET', 'home', [$homeController, 'index']);
    $router->add('GET', 'login', [$authController, 'showLogin']);
    $router->add('POST', 'login', [$authController, 'login']);
    $router->add('POST', 'logout', [$authController, 'logout']);
    $router->add('GET', 'dashboard', [$dashboardController, 'index']);
    $router->add('GET', 'admin', [$adminController, 'index']);
    $router->add('GET', 'admin/departments',
        [$departmentController, 'index']);
    
    $router->add('POST', 'admin/departments/create',
        [$departmentController, 'create']);
    
    $router->add('POST', 'admin/departments/update',
        [$departmentController, 'update']);
    
    $router->add('POST', 'admin/departments/delete',
        [$departmentController, 'delete']);
    $router->add('GET', 'teacher', [$teacherCabinetController, 'index']);
    $router->add('GET', 'teacher/workload', [$teacherCabinetController, 'workload']);
    
    $router->add(
        'GET',
        'teacher/profile',
        [$teacherCabinetController, 'profile']
        );
    
    $router->add(
        'GET',
        'teacher/grades',
        [$teacherGradeController, 'index']
        );
    
    $router->add(
        'GET',
        'teacher/grades/edit',
        [$teacherGradeController, 'showEdit']
        );
    
    $router->add(
        'POST',
        'teacher/grades/save',
        [$teacherGradeController, 'save']
        );
    
    $router->add('GET', 'student', [$studentCabinetController, 'index']);
    $router->add(
        'GET',
        'student/gradebook',
        [$studentCabinetController, 'gradebook']
        );
    $router->add(
        'GET',
        'student/debts',
        [$studentCabinetController, 'debts']
        );
    $router->add(
        'GET',
        'student/profile',
        [$studentCabinetController, 'profile']
        );
    $router->add('GET', 'admin/groups',
        [$groupController, 'index']);
    
    $router->add('GET', 'admin/groups/create',
        [$groupController, 'showCreate']);
    
    $router->add('POST', 'admin/groups/create',
        [$groupController, 'create']);
    
    $router->add('GET', 'admin/groups/edit',
        [$groupController, 'showEdit']);
    
    $router->add('POST', 'admin/groups/update',
        [$groupController, 'update']);
    
    $router->add('POST', 'admin/groups/delete',
        [$groupController, 'delete']);
    
    $router->add('GET', 'admin/teachers', [$teacherController, 'index']);
    $router->add('GET', 'admin/teachers/create', [$teacherController, 'showCreate']);
    $router->add('POST', 'admin/teachers/create', [$teacherController, 'create']);
    $router->add('GET', 'admin/teachers/edit', [$teacherController, 'showEdit']);
    $router->add('POST', 'admin/teachers/update', [$teacherController, 'update']);
    $router->add('POST', 'admin/teachers/delete', [$teacherController, 'delete']);
    
    $router->add('GET', 'admin/students', [$studentController, 'index']);
    $router->add('GET', 'admin/students/create', [$studentController, 'showCreate']);
    $router->add('POST', 'admin/students/create', [$studentController, 'create']);
    $router->add('GET', 'admin/students/edit', [$studentController, 'showEdit']);
    $router->add('POST', 'admin/students/update', [$studentController, 'update']);
    $router->add('POST', 'admin/students/delete', [$studentController, 'delete']);
    
    $router->add('GET', 'admin/subjects', [$subjectController, 'index']);
    $router->add('GET', 'admin/subjects/create', [$subjectController, 'showCreate']);
    $router->add('POST', 'admin/subjects/create', [$subjectController, 'create']);
    $router->add('GET', 'admin/subjects/edit', [$subjectController, 'showEdit']);
    $router->add('POST', 'admin/subjects/update', [$subjectController, 'update']);
    $router->add('POST', 'admin/subjects/delete', [$subjectController, 'delete']);
    
    $router->add('GET', 'admin/curriculum',
        [$curriculumController, 'index']);
    
    $router->add('GET', 'admin/curriculum/create',
        [$curriculumController, 'showCreate']);
    
    $router->add('POST', 'admin/curriculum/create',
        [$curriculumController, 'create']);
    
    $router->add('GET', 'admin/curriculum/edit',
        [$curriculumController, 'showEdit']);
    
    $router->add('POST', 'admin/curriculum/update',
        [$curriculumController, 'update']);
    
    $router->add('POST', 'admin/curriculum/delete',
        [$curriculumController, 'delete']);
    
    $router->add('GET', 'admin/statistics',
        [$adminController, 'statistics']);
    
    $method = $_SERVER['REQUEST_METHOD'];
    $route = $_GET['route'] ?? 'dashboard';
    
    if (!is_string($route)) {
        http_response_code(400);
        exit('Некорректный запрос');
    }
    
    $router->dispatch($method, $route);    
    
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo 'Внутренняя ошибка сервера. Попробуйте позже.';
}