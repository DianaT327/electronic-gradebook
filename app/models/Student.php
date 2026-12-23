<?php

class Student
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = 'SELECT
                    s.id,
                    s.user_id,
                    s.group_id,
                    s.last_name,
                    s.first_name,
                    s.middle_name,
                    s.record_book_number,
                    u.login,
                    u.is_active,
                    g.name AS group_name
                FROM students s
                JOIN users u ON u.id = s.user_id
                JOIN study_groups g ON g.id = s.group_id
                ORDER BY
                    g.name,
                    s.last_name,
                    s.first_name,
                    s.middle_name';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT
                    s.id,
                    s.user_id,
                    s.group_id,
                    s.last_name,
                    s.first_name,
                    s.middle_name,
                    s.record_book_number,
                    u.login,
                    u.is_active
                FROM students s
                JOIN users u ON u.id = s.user_id
                WHERE s.id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public function hasGrades(int $id): bool
    {
        $sql = 'SELECT COUNT(*)
                FROM grades
                WHERE student_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }
    public function create(array $data): void
    {
        $this->db->beginTransaction();
        
        try {
            $sql = "INSERT INTO users (
                        login,
                        password_hash,
                        role,
                        is_active
                    ) VALUES (
                        :login,
                        :password_hash,
                        'STUDENT',
                        :is_active
                    )";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'login' => $data['login'],
                'password_hash' => password_hash(
                    $data['password'],
                    PASSWORD_BCRYPT
                    ),
                'is_active' => $data['is_active']
            ]);
            
            $userId = (int) $this->db->lastInsertId();
            
            $sql = 'INSERT INTO students (
                        user_id,
                        group_id,
                        last_name,
                        first_name,
                        middle_name,
                        record_book_number
                    ) VALUES (
                        :user_id,
                        :group_id,
                        :last_name,
                        :first_name,
                        :middle_name,
                        :record_book_number
                    )';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'user_id' => $userId,
                'group_id' => $data['group_id'],
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'],
                'record_book_number' =>
                $data['record_book_number']
            ]);
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function update(int $id, array $data): void
    {
        $student = $this->findById($id);
        
        if ($student === null) {
            throw new RuntimeException(
                'Студент не найден.'
                );
        }
        
        $this->db->beginTransaction();
        
        try {
            $sql = 'UPDATE users
                    SET login = :login,
                        is_active = :is_active
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'login' => $data['login'],
                'is_active' => $data['is_active'],
                'id' => $student['user_id']
            ]);
            
            if ($data['password'] !== '') {
                $sql = 'UPDATE users
                        SET password_hash = :password_hash
                        WHERE id = :id';
                
                $stmt = $this->db->prepare($sql);
                
                $stmt->execute([
                    'password_hash' => password_hash(
                        $data['password'],
                        PASSWORD_BCRYPT
                        ),
                    'id' => $student['user_id']
                ]);
            }
            
            $sql = 'UPDATE students
                    SET group_id = :group_id,
                        last_name = :last_name,
                        first_name = :first_name,
                        middle_name = :middle_name,
                        record_book_number = :record_book_number
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'group_id' => $data['group_id'],
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'],
                'record_book_number' =>
                $data['record_book_number'],
                'id' => $id
            ]);
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function delete(int $id): void
    {
        $student = $this->findById($id);
        
        if ($student === null) {
            throw new RuntimeException(
                'Студент не найден.'
                );
        }
        
        $this->db->beginTransaction();
        
        try {
            $sql = 'DELETE FROM students
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            $sql = 'DELETE FROM users
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'id' => $student['user_id']
            ]);
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function findByUserId(int $userId): ?array
    {
        $sql = "
        SELECT
            s.*,
            u.login,
            u.is_active,
            g.name AS group_name,
            g.specialty_code,
            g.specialty_name,
            g.admission_year,
            g.study_duration
        FROM students s
        JOIN users u ON u.id = s.user_id
        JOIN study_groups g ON g.id = s.group_id
        WHERE s.user_id = :user_id
    ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        
        $result = $stmt->fetch();
        
        return $result ?: null;
    }
    
    
    public function getDashboardStatistics(int $studentId): array
    {
        $sql = "
        SELECT
            ROUND(AVG(gr.grade), 2) AS average_grade,
            
            COUNT(CASE
                WHEN gr.grade IS NOT NULL
                  OR gr.credit_result IS NOT NULL
                  OR gr.unexcused_absence_date IS NOT NULL
                THEN 1
            END) AS completed_count,
            
            COUNT(CASE
                WHEN gr.grade >= 3
                  OR gr.credit_result = 1
                THEN 1
            END) AS passed_count,
            
            COUNT(CASE
                WHEN gr.grade = 2
                  OR gr.credit_result = 0
                  OR gr.unexcused_absence_date IS NOT NULL
                THEN 1
            END) AS debts_count
            
        FROM grades gr
        WHERE gr.student_id = :student_id
    ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        
        return $stmt->fetch();
    }
    
    
    public function getSemesters(int $studentId): array
    {
        $sql = "
        SELECT DISTINCT c.semester
        FROM students s
        JOIN curriculum c ON c.group_id = s.group_id
        WHERE s.id = :student_id
        ORDER BY c.semester
    ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    
    public function getGradebook(
        int $studentId,
        int $semester
        ): array
        {
            $sql = "
        SELECT
            c.id AS curriculum_id,
            c.semester,
            c.control_type,
            c.hours,
            sub.name AS subject_name,
            d.name AS department_name,
                
            t.last_name AS teacher_last_name,
            t.first_name AS teacher_first_name,
            t.middle_name AS teacher_middle_name,
                
            gr.semester_points,
            gr.assessment_points,
            gr.grade,
            gr.credit_result,
            gr.is_automatic,
            gr.assessment_date,
            gr.unexcused_absence_date
                
        FROM students s
                
        JOIN curriculum c
            ON c.group_id = s.group_id
                
        JOIN subjects sub
            ON sub.id = c.subject_id
                
        JOIN departments d
            ON d.id = sub.department_id
                
        JOIN teachers t
            ON t.id = c.teacher_id
                
        LEFT JOIN grades gr
            ON gr.curriculum_id = c.id
            AND gr.student_id = s.id
                
        WHERE s.id = :student_id
          AND c.semester = :semester
                
        ORDER BY sub.name, c.control_type
    ";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'student_id' => $studentId,
                'semester' => $semester
            ]);
            
            return $stmt->fetchAll();
    }
    
    
    public function getDebts(int $studentId): array
    {
        $sql = "
        SELECT
            c.semester,
            c.control_type,
            sub.name AS subject_name,
            d.name AS department_name,
            
            t.last_name AS teacher_last_name,
            t.first_name AS teacher_first_name,
            t.middle_name AS teacher_middle_name,
            
            gr.semester_points,
            gr.assessment_points,
            gr.grade,
            gr.credit_result,
            gr.assessment_date,
            gr.unexcused_absence_date
            
        FROM grades gr
            
        JOIN curriculum c
            ON c.id = gr.curriculum_id
            
        JOIN subjects sub
            ON sub.id = c.subject_id
            
        JOIN departments d
            ON d.id = sub.department_id
            
        JOIN teachers t
            ON t.id = c.teacher_id
            
        WHERE gr.student_id = :student_id
          AND (
              gr.grade = 2
              OR gr.credit_result = 0
              OR gr.unexcused_absence_date IS NOT NULL
          )
            
        ORDER BY c.semester, sub.name, c.control_type
    ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        
        return $stmt->fetchAll();
    }
}