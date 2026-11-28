<?php

class Department
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = 'SELECT id, name
                FROM departments
                ORDER BY name';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, name
                FROM departments
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $department = $stmt->fetch();

        return $department ?: null;
    }

    public function create(string $name): void
    {
        $sql = 'INSERT INTO departments (name)
                VALUES (:name)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['name' => $name]);
    }

    public function update(int $id, string $name): void
    {
        $sql = 'UPDATE departments
                SET name = :name
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'name' => $name,
            'id' => $id
        ]);
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM departments
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }
}