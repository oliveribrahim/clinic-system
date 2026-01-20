<?php
// routs.php
session_start();

$route = isset($_GET['route']) ? $_GET['route'] : 'home';

// Start output buffering to capture content
ob_start();

switch($route) {
    case 'home':
        $pageTitle = "Home";
        ?>
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <h1 class="text-4xl font-bold text-blue-700 mb-4">Welcome to Appointment System</h1>
                <p class="text-gray-600 mb-8">Book and manage your appointments with ease</p>
                <div class="flex gap-4 justify-center">
                    <a href="index.php?route=login" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                        Login
                    </a>
                    <a href="index.php?route=register" class="bg-blue-100 hover:bg-blue-200 text-blue-700 font-semibold py-3 px-6 rounded-lg transition duration-200">
                        Register
                    </a>
                </div>
            </div>
        </div>
        <?php
        break;

    case 'login':
        $pageTitle = "Login";
        include "auth/login.php";
        break;

    case 'register':
        $pageTitle = "Register";
        include "auth/register.php";
        break;

    case 'book':
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?route=login");
            exit;
        }
        $pageTitle = "Book Appointment";
        include "user/book_appointment.php";
        break;

    case 'manage':
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
            header("Location: index.php?route=login");
            exit;
        }
        $pageTitle = "Manage Appointments";
        include "admin/manage_appointments.php";
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?route=login");
        exit;
        break;

    default:
        $pageTitle = "404";
        ?>
        <div class="max-w-2xl mx-auto text-center">
            <h1 class="text-4xl font-bold text-red-600 mb-4">404 Page Not Found</h1>
            <p class="text-gray-600 mb-6">The page you are looking for does not exist.</p>
            <a href="index.php?route=home" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                Go Home
            </a>
        </div>
        <?php
        break;
}

// Get the buffered content
$content = ob_get_clean();

// Include the layout
include "includes/layout.php";
