<?php
// src/Controllers/AuthController.php
namespace App\Controllers;

use App\Models\User;

class AuthController
{
    private $userModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function showLoginForm()
    {
        // This method just shows the form
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function handleLogin()
    {
        $user_code = trim($_POST['user_code']);
        $user_pass = trim($_POST['user_pass']);

        $user = $this->userModel->findByCredentials($user_code, $user_pass);

        if ($user) {
            $_SESSION['user_code'] = $user['user_code'];
            $_SESSION['user_name'] = $user['user_name'];
            header("Location: /pos_restau/public/"); // Redirect to home
            exit();
        } else {
            $error = "Invalid credentials or inactive user.";
            // Pass the error back to the view
            require_once __DIR__ . '/../Views/auth/login.php';
        }
    }

    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();
        require_once __DIR__ . '/../Views/auth/logout.php';
    }
}
