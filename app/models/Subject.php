<?php

class Subject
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
                    s.department_id,
                    s.name,
                    s.description,
                    d.name AS department_name
                FROM subjects s
                JOIN departments d
                    ON d.id = s.department_id
                ORDER BY s.name, d.name';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT
                    id,
                    department_id,
                    name,
                    description
                FROM subjects
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $subject = $stmt->fetch();

        return $subject ?: null;
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO subjects (
                    department_id,
                    name,
                    description
                ) VALUES (
                    :department_id,
                    :name,
                    :description
                )';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'department_id' => $data['department_id'],
            'name' => $data['name'],
            'description' => $data['description']
        ]);
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE subjects
                SET department_id = :department_id,
                    name = :name,
                    description = :description
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'department_id' => $data['department_id'],
            'name' => $data['name'],
            'description' => $data['description'],
            'id' => $id
        ]);
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM subjects
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public function hasCurriculum(int $id): bool
    {
        $sql = 'SELECT COUNT(*)
                FROM curriculum
                WHERE subject_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }
}