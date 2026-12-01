<?php

class StudyGroup
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = 'SELECT id, name, specialty_code,
                       specialty_name, admission_year,
                       study_duration
                FROM study_groups
                ORDER BY name';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, name, specialty_code,
                       specialty_name, admission_year,
                       study_duration
                FROM study_groups
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $group = $stmt->fetch();

        return $group ?: null;
    }

    public function create(array $data): void
    {
        $sql = 'INSERT INTO study_groups (
                    name,
                    specialty_code,
                    specialty_name,
                    admission_year,
                    study_duration
                ) VALUES (
                    :name,
                    :specialty_code,
                    :specialty_name,
                    :admission_year,
                    :study_duration
                )';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'name' => $data['name'],
            'specialty_code' => $data['specialty_code'],
            'specialty_name' => $data['specialty_name'],
            'admission_year' => $data['admission_year'],
            'study_duration' => $data['study_duration']
        ]);
    }

    public function update(int $id, array $data): void
    {
        $sql = 'UPDATE study_groups
                SET name = :name,
                    specialty_code = :specialty_code,
                    specialty_name = :specialty_name,
                    admission_year = :admission_year,
                    study_duration = :study_duration
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'name' => $data['name'],
            'specialty_code' => $data['specialty_code'],
            'specialty_name' => $data['specialty_name'],
            'admission_year' => $data['admission_year'],
            'study_duration' => $data['study_duration'],
            'id' => $id
        ]);
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM study_groups
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public function getMaxSemester(int $id): int
    {
        $sql = 'SELECT COALESCE(MAX(semester), 0)
                FROM curriculum
                WHERE group_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn();
    }
}