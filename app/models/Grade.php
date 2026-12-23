<?php

class Grade
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findCurriculumForTeacher(
        int $curriculumId,
        int $teacherId
    ): ?array
    {
        $sql = "
            SELECT
                c.id,
                c.group_id,
                c.subject_id,
                c.teacher_id,
                c.semester,
                c.control_type,
                c.hours,
                g.name AS group_name,
                s.name AS subject_name,
                d.name AS department_name
            FROM curriculum c

            JOIN study_groups g
                ON g.id = c.group_id

            JOIN subjects s
                ON s.id = c.subject_id

            JOIN departments d
                ON d.id = s.department_id

            WHERE c.id = :curriculum_id
                AND c.teacher_id = :teacher_id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'curriculum_id' => $curriculumId,
            'teacher_id' => $teacherId
        ]);

        $result = $stmt->fetch();

        return $result ?: null;
    }
    
    public function getStudentsWithGrades(
        int $curriculumId,
        int $teacherId
        ): array
        {
            $sql = "
        SELECT
            s.id AS student_id,
            s.last_name,
            s.first_name,
            s.middle_name,
            s.record_book_number,
            gr.id AS grade_id,
            gr.semester_points,
            gr.assessment_points,
            gr.grade,
            gr.credit_result,
            gr.is_automatic,
            gr.assessment_date,
            gr.unexcused_absence_date
                
        FROM curriculum c
                
        JOIN students s
            ON s.group_id = c.group_id
                
        LEFT JOIN grades gr
            ON gr.student_id = s.id
            AND gr.curriculum_id = c.id
                
        WHERE c.id = :curriculum_id
            AND c.teacher_id = :teacher_id
                
        ORDER BY
            s.last_name,
            s.first_name,
            s.middle_name
    ";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'curriculum_id' => $curriculumId,
                'teacher_id' => $teacherId
            ]);
            
            return $stmt->fetchAll();
    }
    
    public function findStudentWithGrade(
        int $studentId,
        int $curriculumId,
        int $teacherId
        ): ?array
        {
            $sql = "
        SELECT
            s.id AS student_id,
            s.last_name,
            s.first_name,
            s.middle_name,
            s.record_book_number,
            gr.id AS grade_id,
            gr.semester_points,
            gr.assessment_points,
            gr.grade,
            gr.credit_result,
            gr.is_automatic,
            gr.assessment_date,
            gr.unexcused_absence_date
                
        FROM curriculum c
                
        JOIN students s
            ON s.group_id = c.group_id
                
        LEFT JOIN grades gr
            ON gr.student_id = s.id
            AND gr.curriculum_id = c.id
                
        WHERE s.id = :student_id
            AND c.id = :curriculum_id
            AND c.teacher_id = :teacher_id
    ";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'student_id' => $studentId,
                'curriculum_id' => $curriculumId,
                'teacher_id' => $teacherId
            ]);
            
            $result = $stmt->fetch();
            
            return $result ?: null;
    }
    
    public static function curriculumSignature(array $curriculum): string
    {
        return hash('sha256', implode('|', [
            $curriculum['group_id'],
            $curriculum['subject_id'],
            $curriculum['teacher_id'],
            $curriculum['semester'],
            $curriculum['control_type']
        ]));
    }
    
    public function save(
        int $studentId,
        int $curriculumId,
        int $teacherId,
        array $data,
        string $expectedSignature
        ): bool
        {
            $this->db->beginTransaction();
            
            try {
                
                $checkSql = '
    SELECT group_id, subject_id, teacher_id,
           semester, control_type
    FROM curriculum
    WHERE id = :curriculum_id
    FOR UPDATE
';
                
                $checkStmt = $this->db->prepare($checkSql);
                
                $checkStmt->execute([
                    'curriculum_id' => $curriculumId
                ]);
                
                $curriculum = $checkStmt->fetch();
                
                if (
                    !$curriculum
                    || (int) $curriculum['teacher_id'] !== $teacherId
                    ) {
                        $this->db->rollBack();
                        return false;
                    }
                    
                    if (
                        self::curriculumSignature($curriculum)
                        !== $expectedSignature
                        ) {
                            throw new DomainException(
                                'Учебный план был изменён. Откройте ведомость повторно.'
                                );
                        }
                        
                        $checkStmt = $this->db->prepare(
                            'SELECT id FROM students
     WHERE id = :student_id
       AND group_id = :group_id
     FOR UPDATE'
                            );
                        
                        $checkStmt->execute([
                            'student_id' => $studentId,
                            'group_id' => $curriculum['group_id']
                        ]);
                        
                        if ($checkStmt->fetchColumn() === false) {
                            $this->db->rollBack();
                            return false;
                        }
                
                        $sql = "
                    INSERT INTO grades (
                        student_id,
                        curriculum_id,
                        semester_points,
                        assessment_points,
                        grade,
                        credit_result,
                        is_automatic,
                        assessment_date,
                        unexcused_absence_date
                    )
                    VALUES (
                        :student_id,
                        :curriculum_id,
                        :semester_points,
                        :assessment_points,
                        :grade,
                        :credit_result,
                        :is_automatic,
                        :assessment_date,
                        :unexcused_absence_date
                    )
                    ON DUPLICATE KEY UPDATE
                        semester_points = VALUES(semester_points),
                        assessment_points = VALUES(assessment_points),
                        grade = VALUES(grade),
                        credit_result = VALUES(credit_result),
                        is_automatic = VALUES(is_automatic),
                        assessment_date = VALUES(assessment_date),
                        unexcused_absence_date = VALUES(unexcused_absence_date)
                ";
                
                $stmt = $this->db->prepare($sql);
                        
                $stmt->execute([
                    'student_id' => $studentId,
                    'curriculum_id' => $curriculumId,
                    'semester_points' => $data['semester_points'],
                    'assessment_points' => $data['assessment_points'],
                    'grade' => $data['grade'],
                    'credit_result' => $data['credit_result'],
                    'is_automatic' => (int) $data['is_automatic'],
                    'assessment_date' => $data['assessment_date'],
                    'unexcused_absence_date' => $data['unexcused_absence_date'] ?? null
                ]);
                
                $this->db->commit();
                
                return true;
                
            } catch (Throwable $e) {
                
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                
                throw $e;
            }
    }
}