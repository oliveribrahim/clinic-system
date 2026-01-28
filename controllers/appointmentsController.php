<?php

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

// controllers/appointmentsController.php - Simple Procedural Code
namespace Core;

require base_path('Core/database.php');

$pageTitle = "ManageAppointments";

if (!isset($_SESSION['user_id'])) {
    header("Location: /login");
    exit;
}
$config = require __DIR__ . '/../config.php';
$db = new Database($config);

$appointments = $db->query("SELECT a.*, u.name, u.role FROM appointments a JOIN users u ON a.user_id = u.id ORDER BY a.date DESC")->get();
// Approve / Reject
if (isset($_GET["approve"])) {
    $id = filter_var($_GET["approve"], FILTER_VALIDATE_INT);
    if ($id) {

        $db->query("UPDATE appointments SET status = 'approved' WHERE id = ?", [$id]);
        header("Location: /manage");
        exit;
    }
}

if (isset($_GET["reject"])) {
    $id = filter_var($_GET["reject"], FILTER_VALIDATE_INT);
    if ($id) {

        $db->query("UPDATE appointments SET status = 'rejected' WHERE id = ?", [$id]);
        header("Location: /manage");
        exit;
    }
}

//Change role

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"]) && isset($_POST["new_role"])) {
    $userId = filter_input(INPUT_POST, "user_id", FILTER_VALIDATE_INT);
    $newRole = filter_input(INPUT_POST, "new_role", FILTER_SANITIZE_SPECIAL_CHARS);

    // Validate role value
    if ($userId && in_array($newRole, ['user', 'admin'])) {
        $db->query("UPDATE users SET role = ? WHERE id = ?", [$newRole, $userId]);
        header("Location: /manage");
        exit;
    }
}


require base_path('views/appointments/index.php');