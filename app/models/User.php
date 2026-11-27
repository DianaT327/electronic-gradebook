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
}