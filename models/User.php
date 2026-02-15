<?php

class User
{
    public static function findByEmail($email)
    {
        $stmt = Database::connect()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function create($name, $email, $password)
    {
        $stmt = Database::connect()->prepare("
            INSERT INTO users (name, email, password, role)
            VALUES (?, ?, ?, 'user')
        ");
        return $stmt->execute([$name, $email, $password]);
    }

    public static function getAll()
    {
        return Database::connect()->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
    }

    public static function countAll()
    {
        return Database::connect()->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}
