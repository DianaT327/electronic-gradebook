<?php

class Statistics
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getOverview(): array
    {
        $sql = 'SELECT
            (SELECT COUNT(*) FROM students) AS students_count,
            (SELECT COUNT(*) FROM teachers) AS teachers_count,
            (SELECT COUNT(*) FROM study_groups) AS groups_count,
            (SELECT COUNT(*) FROM departments) AS departments_count,
            (SELECT COUNT(*) FROM subjects) AS subjects_count,
            (SELECT COUNT(*) FROM curriculum) AS curriculum_count';

        $stmt = $this->db->query($sql);

        return $stmt->fetch();
    }
}