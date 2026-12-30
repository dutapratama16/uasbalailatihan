<?php

class UserRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function adaAdmin(): bool
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
    }

    public function buatAdmin(string $username, string $password): void
    {
        $statement = $this->db->prepare('INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)');
        $statement->execute([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }
}
