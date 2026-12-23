<?php

class Curriculum
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = 'SELECT
                    c.id,
                    c.group_id,
                    c.subject_id,
                    c.teacher_id,
                    c.semester,
                    c.control_type,
                    c.hours,
                    g.name AS group_name,
                    s.name AS subject_name,
                    d.name AS department_name,
                    t.last_name,
                    t.first_name,
                    t.middle_name
                FROM curriculum c
                JOIN study_groups g
                    ON g.id = c.group_id
                JOIN subjects s
                    ON s.id = c.subject_id
                JOIN departments d
                    ON d.id = s.department_id
                JOIN teachers t
                    ON t.id = c.teacher_id
                ORDER BY
                    g.name,
                    c.semester,
                    s.name,
                    c.control_type';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT
                    id,
                    group_id,
                    subject_id,
                    teacher_id,
                    semester,
                    control_type,
                    hours
                FROM curriculum
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $curriculum = $stmt->fetch();

        return $curriculum ?: null;
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO curriculum (
                    group_id,
                    subject_id,
                    teacher_id,
                    semester,
                    control_type,
                    hours
                ) VALUES (
                    :group_id,
                    :subject_id,
                    :teacher_id,
                    :semester,
                    :control_type,
                    :hours
                )';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'group_id' => $data['group_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => $data['teacher_id'],
            'semester' => $data['semester'],
            'control_type' => $data['control_type'],
            'hours' => $data['hours']
        ]);
    }

    public function update(int $id, array $data): void
    {
        $this->db->beginTransaction();
        
        try {
            $stmt = $this->db->prepare(
                'SELECT group_id, subject_id, semester, control_type
             FROM curriculum
             WHERE id = :id
             FOR UPDATE'
                );
            
            $stmt->execute(['id' => $id]);
            $entry = $stmt->fetch();
            
            if (!$entry) {
                throw new DomainException(
                    'Запись учебного плана не найдена.'
                    );
            }
            
            $changed =
            (int) $entry['group_id'] !== $data['group_id']
            || (int) $entry['subject_id'] !== $data['subject_id']
            || (int) $entry['semester'] !== $data['semester']
            || $entry['control_type'] !== $data['control_type'];
            
            if ($changed) {
                $stmt = $this->db->prepare(
                    'SELECT id FROM grades
                 WHERE curriculum_id = :id
                 LIMIT 1
                 FOR UPDATE'
                    );
                
                $stmt->execute(['id' => $id]);
                
                if ($stmt->fetchColumn() !== false) {
                    throw new DomainException(
                        'Нельзя изменить группу, дисциплину, семестр или форму контроля при наличии записей успеваемости.'
                        );
                }
            }
            
            $sql = 'UPDATE curriculum
                SET group_id = :group_id,
                    subject_id = :subject_id,
                    teacher_id = :teacher_id,
                    semester = :semester,
                    control_type = :control_type,
                    hours = :hours
                WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'group_id' => $data['group_id'],
                'subject_id' => $data['subject_id'],
                'teacher_id' => $data['teacher_id'],
                'semester' => $data['semester'],
                'control_type' => $data['control_type'],
                'hours' => $data['hours'],
                'id' => $id
            ]);
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM curriculum
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public function hasGrades(int $id): bool
    {
        $sql = 'SELECT COUNT(*)
                FROM grades
                WHERE curriculum_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function isTeacherAllowed(
        int $teacherId,
        int $subjectId
    ): bool {
        $sql = 'SELECT COUNT(*)
                FROM subjects s
                JOIN teacher_departments td
                    ON td.department_id = s.department_id
                WHERE s.id = :subject_id
                    AND td.teacher_id = :teacher_id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'subject_id' => $subjectId,
            'teacher_id' => $teacherId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
}