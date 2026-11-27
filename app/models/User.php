<?php

class User
{
    private PDO $db;
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    
    public function findByLogin(string $login): ?array
    {
        $sql = 'SELECT * FROM users WHERE login = :login';
        
        $stmt = $this->db->prepare($sql);
        
        $stmt->execute([
            'login' => $login
        ]);
        
        $user = $stmt->fetch();
        
        return $user ?: null;
    }
    
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, login, role, is_active
                FROM users
                WHERE id = :id';
        
        $stmt = $this->db->prepare($sql);
        
        $stmt->execute([
            'id' => $id
        ]);
        
        $user = $stmt->fetch();
        
        return $user ?: null;
    }
}