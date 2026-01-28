<?php
// controllers/authLogin.php - Simple Procedural Code
//require __DIR__ . "/../config/database.php";
namespace Core;
use Core\Database;

require base_path("Core/database.php");

$pageTitle = "login";
$error = "";

$config = require __DIR__ . '/../config.php';
$db = new Database($config);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {

        $user = $db->query("SELECT * FROM users WHERE email = ?", [$email])->first();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'] ?? 'user';
            $_SESSION['name'] = $user['name'] ?? $user['email'];

            $role = $_SESSION['role'];
            header("Location: " . ($role === 'admin' ? "/manage" : "/book"));
            exit;
        }
        else {
            $error = "Please fill in all fields";
        }
    }
}

//require __DIR__ . '/../views/auth/login.php';
require base_path('views/auth/login.php');