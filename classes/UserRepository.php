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

    public function cariUsername(string $username): ?array
    {
        $statement = $this->db->prepare('SELECT id, username, password_hash FROM users WHERE username = :username LIMIT 1');
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();
        return $user ?: null;
    }
}
