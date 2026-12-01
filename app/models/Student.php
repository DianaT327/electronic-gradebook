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
}