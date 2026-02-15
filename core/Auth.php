<?php

class Auth
{
    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function login($user)
    {
        $_SESSION['user'] = $user;
    }

    public static function logout()
    {
        unset($_SESSION['user']);
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: index.php?page=login");
            exit;
        }
    }

    public static function requireAdmin()
    {
        self::requireLogin();
        if (self::user()['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }
    }
}
