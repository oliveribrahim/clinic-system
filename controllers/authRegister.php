<?php

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
//
namespace Core;
use Core\Database;

require base_path("Core/database.php");

$error = "";
$pageTitle = "Register";
$config = require base_path('config.php');
$db = new Database($config);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $name = trim($_POST['name'] ?? '');


    if (!empty($email) && !empty($password)) {

        $results = $db->query("SELECT id FROM users WHERE email = ?", [$email])->get();


        if (count($results) > 0) {
            $error = "Email already exists";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $db->query("INSERT INTO users (email, password, name) VALUES (?, ?, ?)", [$email, $hashed, $name]);
            header("Location: /login");
            exit;
        }
    } else {
        $error = "Please fill in all fields";
    }
}


require base_path('views/auth/register.php');