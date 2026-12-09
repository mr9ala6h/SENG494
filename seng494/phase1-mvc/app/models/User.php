<?php

class User extends Model
{
    protected string $table = 'users';
    protected array $fillable = ['name', 'email', 'password_hash'];

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
