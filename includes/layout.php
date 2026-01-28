<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Appointment System</title>
    <link href="/output.css" rel="stylesheet">
</head>
<body class="bg-blue-50 min-h-screen flex flex-col">
<!-- Navigation -->
<nav class="bg-blue-700 text-white shadow-lg">
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <a href="/" class="text-xl font-bold">🏥 Appointment System</a>
            <div class="flex gap-4 flex-wrap">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-blue-200">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?></span>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <a href="/manage" class="hover:text-blue-200 transition">Manage</a>
                    <?php else: ?> 
                        <a href="/book" class="hover:text-blue-200 transition">Book Appointment</a>
                    <?php endif; ?>
                    <a href="/logout" class="hover:text-blue-200 transition">Logout</a>
                <?php else: ?>
                    <a href="/login" class="hover:text-blue-200 transition">Login</a>
                    <a href="/register" class="hover:text-blue-200 transition">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container mx-auto px-4 py-8 flex-grow">
    <?php echo $content; ?>
</main>

<!-- Footer -->
<footer class="bg-blue-800 text-white py-6 mt-auto">
    <div class="container mx-auto px-4 text-center">
        <p class="text-blue-200">&copy; <?php echo date('Y'); ?> Appointment System. All rights reserved.</p>
    </div>
</footer>
</body>
</html>