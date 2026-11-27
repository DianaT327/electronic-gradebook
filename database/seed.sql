USE electronic_gradebook;

START TRANSACTION;

-- Создание учётных записей --
SET @password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

INSERT INTO users (id, login, password_hash, role) VALUES
(1, 'admin', @password_hash, 'ADMIN'),

(2, 'teacher1', @password_hash, 'TEACHER'),
(3, 'teacher2', @password_hash, 'TEACHER'),
(4, 'teacher3', @password_hash, 'TEACHER'),
(5, 'teacher4', @password_hash, 'TEACHER'),

(6, 'student1', @password_hash, 'STUDENT'),
(7, 'student2', @password_hash, 'STUDENT'),
(8, 'student3', @password_hash, 'STUDENT'),
(9, 'student4', @password_hash, 'STUDENT'),
(10, 'student5', @password_hash, 'STUDENT'),
(11, 'student6', @password_hash, 'STUDENT'),
(12, 'student7', @password_hash, 'STUDENT'),
(13, 'student8', @password_hash, 'STUDENT'),
(14, 'student9', @password_hash, 'STUDENT'),
(15, 'student10', @password_hash, 'STUDENT'),
(16, 'student11', @password_hash, 'STUDENT'),
(17, 'student12', @password_hash, 'STUDENT');


-- Кафедры --
INSERT INTO departments (id, name) VALUES
(1, 'Кафедра программной инженерии'),
(2, 'Кафедра информационных систем'),
(3, 'Кафедра высшей математики');


-- Учебные группы --
INSERT INTO study_groups
(id, name, specialty_code, specialty_name,
 admission_year, study_duration) VALUES

(1, 'ИКБО-01-24', '09.03.04',
 'Программная инженерия', 2024, 8),

(2, 'ИКБО-02-24', '09.03.04',
 'Программная инженерия', 2024, 8),

(3, 'ИВБО-01-25', '09.03.01',
 'Информатика и вычислительная техника', 2025, 8);


-- Преподаватели --
INSERT INTO teachers
(id, user_id, last_name, first_name, middle_name) VALUES

(1, 2, 'Смирнов', 'Алексей', 'Викторович'),
(2, 3, 'Волков', 'Дмитрий', 'Андреевич'),
(3, 4, 'Кузнецова', 'Елена', 'Сергеевна'),
(4, 5, 'Соколова', 'Мария', 'Игоревна');


-- Принадлежность преподавателей к кафедрам --
INSERT INTO teacher_departments
(teacher_id, department_id) VALUES

(1, 1),
(1, 2),
(2, 1),
(3, 2),
(4, 3);


-- Студенты --
INSERT INTO students
(id, user_id, group_id, last_name, first_name,
 middle_name, record_book_number) VALUES

(1, 6, 1, 'Иванов', 'Иван', 'Иванович', '240001'),
(2, 7, 1, 'Петрова', 'Анна', 'Сергеевна', '240002'),
(3, 8, 1, 'Сидоров', 'Максим', 'Олегович', '240003'),
(4, 9, 1, 'Орлова', 'Алина', 'Дмитриевна', '240004'),

(5, 10, 2, 'Попов', 'Артём', 'Алексеевич', '240005'),
(6, 11, 2, 'Васильева', 'Софья', 'Игоревна', '240006'),
(7, 12, 2, 'Морозов', 'Даниил', 'Павлович', '240007'),
(8, 13, 2, 'Новикова', 'Полина', 'Андреевна', '240008'),

(9, 14, 3, 'Фёдоров', 'Михаил', 'Романович', '250001'),
(10, 15, 3, 'Лебедева', 'Дарья', 'Олеговна', '250002'),
(11, 16, 3, 'Козлов', 'Никита', 'Сергеевич', '250003'),
(12, 17, 3, 'Павлова', 'Виктория', 'Максимовна', '250004');


-- Учебные дисциплины --
INSERT INTO subjects
(id, department_id, name, description) VALUES

(1, 1, 'Разработка баз данных',
 'Проектирование баз данных и работа с SQL'),

(2, 1, 'Разработка серверных приложений',
 'Разработка серверной логики веб-приложений'),

(3, 1, 'Тестирование программного обеспечения',
 'Методы и инструменты тестирования ПО'),

(4, 1, 'Программирование',
 'Основы разработки программного обеспечения'),

(5, 2, 'Программирование',
 'Программирование информационных систем'),

(6, 2, 'Информационные системы',
 'Проектирование информационных систем'),

(7, 3, 'Высшая математика',
 'Основы математического анализа'),

(8, 1, 'Учебная практика',
 'Получение практических навыков разработки ПО');


-- Учебный план --
INSERT INTO curriculum
(id, group_id, subject_id, teacher_id,
 semester, control_type, hours) VALUES

(1, 1, 4, 2, 4, 'EXAM', 144),
(2, 1, 7, 4, 4, 'EXAM', 144),
(3, 1, 8, 2, 4, 'DIFF_CREDIT', 108),

(4, 1, 1, 1, 5, 'EXAM', 144),
(5, 1, 2, 2, 5, 'EXAM', 144),
(6, 1, 3, 2, 5, 'CREDIT', 108),
(7, 1, 2, 2, 5, 'COURSEWORK', 36),

(8, 2, 4, 2, 4, 'EXAM', 144),
(9, 2, 7, 4, 4, 'EXAM', 144),
(10, 2, 8, 2, 4, 'DIFF_CREDIT', 108),

(11, 2, 1, 1, 5, 'EXAM', 144),
(12, 2, 2, 2, 5, 'EXAM', 144),
(13, 2, 3, 2, 5, 'CREDIT', 108),
(14, 2, 2, 2, 5, 'COURSEWORK', 36),

(15, 3, 5, 1, 2, 'EXAM', 144),
(16, 3, 7, 4, 2, 'EXAM', 144),
(17, 3, 6, 3, 3, 'CREDIT', 108),
(18, 3, 5, 1, 3, 'EXAM', 144);


-- Итоговые оценки и баллы --
INSERT INTO grades
(student_id, curriculum_id, semester_points,
 assessment_points, grade, credit_result,
 is_automatic, assessment_date) VALUES

(1, 1, 65, 20, 5, NULL, 0, '2026-06-15'),
(1, 2, 62, NULL, 4, NULL, 1, '2026-06-18'),
(1, 3, NULL, NULL, 5, NULL, 0, '2026-06-25'),
(1, 4, 68, 20, 5, NULL, 0, '2026-11-20'),
(1, 5, 65, NULL, 4, NULL, 1, '2026-11-21'),
(1, 6, 58, NULL, NULL, 1, 1, '2026-11-22'),
(1, 7, NULL, NULL, 5, NULL, 0, '2026-11-23'),

(2, 1, 25, 10, 2, NULL, 0, '2026-06-15'),
(2, 2, 45, NULL, 3, NULL, 1, '2026-06-18'),
(2, 3, NULL, NULL, 4, NULL, 0, '2026-06-25'),
(2, 4, 20, 15, 2, NULL, 0, '2026-11-20'),
(2, 5, 48, 15, 4, NULL, 0, '2026-11-21'),
(2, 6, 25, 10, NULL, 0, 0, '2026-11-22'),
(2, 7, NULL, NULL, 3, NULL, 0, '2026-11-23'),

(3, 1, 60, NULL, 4, NULL, 1, '2026-06-15'),
(3, 2, 55, 20, 4, NULL, 0, '2026-06-18'),
(3, 3, NULL, NULL, 5, NULL, 0, '2026-06-25'),
(3, 4, 62, NULL, NULL, NULL, 0, NULL),
(3, 5, 45, NULL, NULL, NULL, 0, NULL),
(3, 6, 38, NULL, NULL, NULL, 0, NULL),

(4, 1, 70, 25, 5, NULL, 0, '2026-06-15'),
(4, 2, 68, 20, 5, NULL, 0, '2026-06-18'),
(4, 3, NULL, NULL, 5, NULL, 0, '2026-06-25'),
(4, 4, 70, NULL, NULL, NULL, 0, NULL),

(5, 8, 64, 20, 5, NULL, 0, '2026-06-15'),
(5, 9, 60, NULL, 4, NULL, 1, '2026-06-18'),
(5, 10, NULL, NULL, 5, NULL, 0, '2026-06-25'),
(5, 11, 65, NULL, NULL, NULL, 0, NULL),

(6, 8, 45, NULL, 3, NULL, 1, '2026-06-15'),
(6, 9, 50, 20, 4, NULL, 0, '2026-06-18'),
(6, 10, NULL, NULL, 4, NULL, 0, '2026-06-25'),

(7, 8, 55, 25, 5, NULL, 0, '2026-06-15'),
(7, 9, 42, NULL, 3, NULL, 1, '2026-06-18'),

(8, 8, 60, 25, 5, NULL, 0, '2026-06-15'),

(9, 15, 65, 20, 5, NULL, 0, '2026-06-15'),
(9, 16, 62, NULL, 4, NULL, 1, '2026-06-18'),
(9, 17, 55, NULL, NULL, 1, 1, '2026-11-20'),

(10, 15, 50, 15, 4, NULL, 0, '2026-06-15'),

(11, 15, 45, NULL, 3, NULL, 1, '2026-06-15'),

(12, 15, 30, 5, 2, NULL, 0, '2026-06-15');

COMMIT;