<?php
// controllers/userController.php - Simple Procedural Code

// Check authentication

namespace Core;
use Core\Database;

if (!isset($_SESSION['user_id'])) {
    header("Location: /login");
    exit;
};


require base_path('Core/database.php');
$message = "";
$messageType = "";

$config = require __DIR__ . '/../config.php';
$db = new Database($config);

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST["date"] ?? '';
    $time = $_POST["time"] ?? '';
    $user_id = $_SESSION["user_id"];

    if (!empty($date) && !empty($time)) {
        // Check if date/time already booked
        $existing = $db->query("SELECT * FROM appointments WHERE date = ? AND time = ?", [$date, $time])->get();

        if (count($existing) > 0) {
            $message = "This time slot is already booked! Please choose another time.";
            $messageType = "error";
        } else {
            // Insert new appointment
            $db->query("INSERT INTO appointments (user_id, date, time, status) VALUES (?, ?, ?, 'pending')", [$user_id, $date, $time]);
            $message = "Appointment requested successfully! Your appointment is pending approval.";
            $messageType = "success";
        }
    } else {
        $message = "Please fill in all fields";
        $messageType = "error";
    }
}

// Fetch user's appointments
$appointments = $db->query("SELECT * FROM appointments WHERE user_id = ? ORDER BY date DESC, time DESC", [$_SESSION["user_id"]])->get();

//require __DIR__ . '/../views/appointments/create.php';

require base_path('views/appointments/create.php');