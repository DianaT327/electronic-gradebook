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
                    (SELECT COUNT(*) FROM students)
                        AS students_count,
                    (SELECT COUNT(*) FROM teachers)
                        AS teachers_count,
                    (SELECT COUNT(*) FROM study_groups)
                        AS groups_count,
                    (SELECT COUNT(*) FROM departments)
                        AS departments_count,
                    (SELECT COUNT(*) FROM subjects)
                        AS subjects_count,
                    (SELECT COUNT(*) FROM curriculum)
                        AS curriculum_count';
        
        return $this->db->query($sql)->fetch();
    }
    
    public function getPerformance(): array
    {
        $sql = 'SELECT
                    ROUND(AVG(grade), 2) AS average_grade,
            
                    COUNT(
                        CASE
                            WHEN grade IS NOT NULL
                                OR credit_result IS NOT NULL
                                OR unexcused_absence_date IS NOT NULL
                            THEN 1
                        END
                    ) AS completed_count,
            
                    COUNT(
                        CASE
                            WHEN grade = 2
                                OR credit_result = 0
                                OR unexcused_absence_date IS NOT NULL
                            THEN 1
                        END
                    ) AS debts_count,
            
                    COUNT(
                        DISTINCT CASE
                            WHEN grade = 2
                                OR credit_result = 0
                                OR unexcused_absence_date IS NOT NULL
                            THEN student_id
                        END
                    ) AS students_with_debts
            
                FROM grades';
        
        return $this->db->query($sql)->fetch();
    }
    
    public function getGroupStatistics(): array
    {
        $sql = 'SELECT
                    g.id,
                    g.name AS group_name,
                    COUNT(DISTINCT s.id) AS students_count,
                    ROUND(AVG(gr.grade), 2) AS average_grade,
            
                    COUNT(
                        CASE
                            WHEN gr.grade = 2
                                OR gr.credit_result = 0
                                OR gr.unexcused_absence_date IS NOT NULL
                            THEN 1
                        END
                    ) AS debts_count
            
                FROM study_groups g
            
                LEFT JOIN students s
                    ON s.group_id = g.id
            
                LEFT JOIN grades gr
                    ON gr.student_id = s.id
            
                GROUP BY g.id, g.name
            
                ORDER BY g.name';
        
        return $this->db->query($sql)->fetchAll();
    }
    
    public function getGradeDistribution(): array
    {
        $sql = 'SELECT
                    grade,
                    COUNT(*) AS grade_count
                FROM grades
                WHERE grade IS NOT NULL
                GROUP BY grade
                ORDER BY grade DESC';
        
        $rows = $this->db->query($sql)->fetchAll();
        
        $distribution = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0
        ];
        
        foreach ($rows as $row) {
            $distribution[(int) $row['grade']] =
            (int) $row['grade_count'];
        }
        
        return $distribution;
    }
    
    public function getStudentsWithDebts(): array
    {
        $sql = 'SELECT
                    s.id,
                    s.last_name,
                    s.first_name,
                    s.middle_name,
                    s.record_book_number,
                    g.name AS group_name,
                    COUNT(gr.id) AS debts_count
            
                FROM students s
            
                JOIN study_groups g
                    ON g.id = s.group_id
            
                JOIN grades gr
                    ON gr.student_id = s.id
            
                WHERE gr.grade = 2
                    OR gr.credit_result = 0
                    OR gr.unexcused_absence_date IS NOT NULL
                            
                GROUP BY
                    s.id,
                    s.last_name,
                    s.first_name,
                    s.middle_name,
                    s.record_book_number,
                    g.name
            
                ORDER BY
                    debts_count DESC,
                    g.name,
                    s.last_name,
                    s.first_name';
        
        return $this->db->query($sql)->fetchAll();
    }
}