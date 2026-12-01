<?php

class Teacher
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $sql = "SELECT
                    t.id,
                    t.user_id,
                    t.last_name,
                    t.first_name,
                    t.middle_name,
                    u.login,
                    u.is_active,
                    GROUP_CONCAT(
                        d.name
                        ORDER BY d.name
                        SEPARATOR ', '
                    ) AS departments
                FROM teachers t
                JOIN users u ON u.id = t.user_id
                LEFT JOIN teacher_departments td
                    ON td.teacher_id = t.id
                LEFT JOIN departments d
                    ON d.id = td.department_id
                GROUP BY
                    t.id,
                    t.user_id,
                    t.last_name,
                    t.first_name,
                    t.middle_name,
                    u.login,
                    u.is_active
                ORDER BY
                    t.last_name,
                    t.first_name,
                    t.middle_name";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT
                    t.id,
                    t.user_id,
                    t.last_name,
                    t.first_name,
                    t.middle_name,
                    u.login,
                    u.is_active
                FROM teachers t
                JOIN users u ON u.id = t.user_id
                WHERE t.id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $teacher = $stmt->fetch();

        return $teacher ?: null;
    }

    public function getDepartmentIds(int $id): array
    {
        $sql = 'SELECT department_id
                FROM teacher_departments
                WHERE teacher_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return array_map(
            'intval',
            $stmt->fetchAll(PDO::FETCH_COLUMN)
        );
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
                        'TEACHER',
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
            
            $sql = 'INSERT INTO teachers (
                        user_id,
                        last_name,
                        first_name,
                        middle_name
                    ) VALUES (
                        :user_id,
                        :last_name,
                        :first_name,
                        :middle_name
                    )';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'user_id' => $userId,
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name']
            ]);
            
            $teacherId = (int) $this->db->lastInsertId();
            
            $this->saveDepartments(
                $teacherId,
                $data['department_ids']
                );
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function update(int $id, array $data): void
    {
        $teacher = $this->findById($id);
        
        if ($teacher === null) {
            throw new RuntimeException(
                'Преподаватель не найден.'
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
                'id' => $teacher['user_id']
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
                    'id' => $teacher['user_id']
                ]);
            }
            
            $sql = 'UPDATE teachers
                    SET last_name = :last_name,
                        first_name = :first_name,
                        middle_name = :middle_name
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'last_name' => $data['last_name'],
                'first_name' => $data['first_name'],
                'middle_name' => $data['middle_name'],
                'id' => $id
            ]);
            
            $this->saveDepartments(
                $id,
                $data['department_ids']
                );
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    public function delete(int $id): void
    {
        $teacher = $this->findById($id);
        
        if ($teacher === null) {
            throw new RuntimeException(
                'Преподаватель не найден.'
                );
        }
        
        $this->db->beginTransaction();
        
        try {
            $sql = 'DELETE FROM teacher_departments
                    WHERE teacher_id = :id';
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            $sql = 'DELETE FROM teachers
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            $sql = 'DELETE FROM users
                    WHERE id = :id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'id' => $teacher['user_id']
            ]);
            
            $this->db->commit();
            
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    private function saveDepartments(
        int $teacherId,
        array $departmentIds
        ): void {
            $sql = 'DELETE FROM teacher_departments
                WHERE teacher_id = :teacher_id';
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->execute([
                'teacher_id' => $teacherId
            ]);
            
            $sql = 'INSERT INTO teacher_departments (
                    teacher_id,
                    department_id
                ) VALUES (
                    :teacher_id,
                    :department_id
                )';
            
            $stmt = $this->db->prepare($sql);
            
            foreach ($departmentIds as $departmentId) {
                $stmt->execute([
                    'teacher_id' => $teacherId,
                    'department_id' => $departmentId
                ]);
            }
    }
    
    public function getRequiredDepartmentIds(
        int $id
        ): array {
            $sql = 'SELECT DISTINCT s.department_id
                FROM curriculum c
                JOIN subjects s
                    ON s.id = c.subject_id
                WHERE c.teacher_id = :id';
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            return array_map(
                'intval',
                $stmt->fetchAll(PDO::FETCH_COLUMN)
                );
    }
}