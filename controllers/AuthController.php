<?php

require_once 'models/User.php';

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = User::findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {

                Auth::login($user);

                if ($user['role'] === 'admin') {
                    header("Location: index.php?page=admin_dashboard");
                } else {
                    header("Location: index.php?page=dashboard");
                }
                exit;
            }

            $error = "Invalid email or password";
        }

        include 'views/layout/header.php';
        include 'views/auth/login.php';
        include 'views/layout/footer.php';
    }

    public function adminLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = User::findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                
                if ($user['role'] !== 'admin') {
                    $error = "Access denied. Only administrators can login here.";
                } else {
                    Auth::login($user);
                    header("Location: index.php?page=admin_dashboard");
                    exit;
                }
            } else {
                $error = "Invalid admin credentials";
            }
        }

        include 'views/layout/header.php';
        include 'views/auth/admin_login.php';
        include 'views/layout/footer.php';
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            User::create($name, $email, $password);

            header("Location: index.php?page=login");
            exit;
        }

        include 'views/layout/header.php';
        include 'views/auth/register.php';
        include 'views/layout/footer.php';
    }

    public function logout()
    {
        Auth::logout();
        header("Location: index.php");
        exit;
    }
}
