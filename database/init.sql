-- Создание базы данных --
CREATE DATABASE IF NOT EXISTS electronic_gradebook
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE electronic_gradebook;


-- Пользователи --
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('ADMIN', 'TEACHER', 'STUDENT') NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- Кафедры --
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE
);


-- Учебные группы --
CREATE TABLE IF NOT EXISTS study_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL UNIQUE,
    specialty_code VARCHAR(20) NOT NULL,
    specialty_name VARCHAR(150) NOT NULL,
    admission_year SMALLINT UNSIGNED NOT NULL,
    study_duration TINYINT UNSIGNED NOT NULL,

    CHECK (study_duration > 0)
);


-- Студенты --
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    group_id INT NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    record_book_number VARCHAR(30) NOT NULL UNIQUE,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT,

    FOREIGN KEY (group_id)
        REFERENCES study_groups(id)
        ON DELETE RESTRICT
);


-- Преподаватели --
CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    last_name VARCHAR(50) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
);


-- Принадлежность преподавателей к кафедрам --
CREATE TABLE IF NOT EXISTS teacher_departments (
    teacher_id INT NOT NULL,
    department_id INT NOT NULL,

    PRIMARY KEY (teacher_id, department_id),

    FOREIGN KEY (teacher_id)
        REFERENCES teachers(id)
        ON DELETE RESTRICT,

    FOREIGN KEY (department_id)
        REFERENCES departments(id)
        ON DELETE RESTRICT
);


-- Учебные дисциплины --
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,

    UNIQUE (department_id, name),

    FOREIGN KEY (department_id)
        REFERENCES departments(id)
        ON DELETE RESTRICT
);


-- Учебный план --
CREATE TABLE IF NOT EXISTS curriculum (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    semester TINYINT UNSIGNED NOT NULL,

    control_type ENUM(
        'EXAM',
        'CREDIT',
        'DIFF_CREDIT',
        'COURSEWORK'
    ) NOT NULL,

    hours SMALLINT UNSIGNED NOT NULL,

    UNIQUE (
        group_id,
        subject_id,
        semester,
        control_type
    ),

    FOREIGN KEY (group_id)
        REFERENCES study_groups(id)
        ON DELETE RESTRICT,

    FOREIGN KEY (subject_id)
        REFERENCES subjects(id)
        ON DELETE RESTRICT,

    FOREIGN KEY (teacher_id)
        REFERENCES teachers(id)
        ON DELETE RESTRICT,

    CHECK (semester > 0),
    CHECK (hours > 0)
);


-- Итоговые оценки и баллы --
CREATE TABLE IF NOT EXISTS grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    curriculum_id INT NOT NULL,

    semester_points TINYINT UNSIGNED DEFAULT NULL,
    assessment_points TINYINT UNSIGNED DEFAULT NULL,

    grade TINYINT UNSIGNED DEFAULT NULL,
    credit_result BOOLEAN DEFAULT NULL,
    is_automatic BOOLEAN NOT NULL DEFAULT FALSE,

    assessment_date DATE DEFAULT NULL,
    unexcused_absence_date DATE DEFAULT NULL,

    created_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE (student_id, curriculum_id),

    FOREIGN KEY (student_id)
        REFERENCES students(id)
        ON DELETE RESTRICT,

    FOREIGN KEY (curriculum_id)
        REFERENCES curriculum(id)
        ON DELETE RESTRICT,

    CHECK (semester_points BETWEEN 0 AND 70),
    CHECK (assessment_points BETWEEN 0 AND 30),
    CHECK (grade BETWEEN 2 AND 5),
    CHECK (credit_result IN (0, 1)),
    CHECK (is_automatic IN (0, 1)),
    CONSTRAINT chk_grades_unexcused_absence
	CHECK (
	    unexcused_absence_date IS NULL
	    OR (
	        grade IS NULL
	        AND credit_result IS NULL
	        AND assessment_points IS NULL
	        AND is_automatic = FALSE
	        AND assessment_date IS NULL
	    )
	),

    CHECK (
        grade IS NULL OR credit_result IS NULL
    ),

    CHECK (
        assessment_points IS NULL
        OR semester_points IS NOT NULL
    ),

    CHECK (
        is_automatic = FALSE
        OR (
            semester_points IS NOT NULL
            AND semester_points >= 40
            AND assessment_points IS NULL
            AND (
                grade IS NOT NULL
                OR credit_result IS NOT NULL
            )
        )
    ),

    CHECK (
        (
            grade IS NULL
            AND credit_result IS NULL
            AND assessment_date IS NULL
        )
        OR (
            (grade IS NOT NULL OR credit_result IS NOT NULL)
            AND assessment_date IS NOT NULL
        )
    )
);