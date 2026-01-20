<?php
// admin/manage_appointments.php
include __DIR__ . "/../config/database.php";

//if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
//    header("Location: index.php?route=login");
//    exit;
//}

// Approve / Reject
if (isset($_GET["approve"])) {
    $id = filter_var($_GET["approve"], FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("UPDATE appointments SET status='approved' WHERE id=?");
        $stmt->execute([$id]);
        header("Location: index.php?route=manage");
        exit;
    }
}

if (isset($_GET["reject"])) {
    $id = filter_var($_GET["reject"], FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conn->prepare("UPDATE appointments SET status='rejected' WHERE id=?");
        $stmt->execute([$id]);
        header("Location: index.php?route=manage");
        exit;
    }
}


//Change role

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["user_id"]) && isset($_POST["new_role"])) {
    $userId = filter_input(INPUT_POST, "user_id", FILTER_VALIDATE_INT);
    $newRole = filter_input(INPUT_POST, "new_role", FILTER_SANITIZE_SPECIAL_CHARS);
    
    // Validate role value
    if ($userId && in_array($newRole, ['user', 'admin'])) {
        $stmt2 = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt2->execute([$newRole, $userId]);
        header("Location: index.php?route=manage");
        exit;
    }
}


// Fetch all appointments with user info
$result = $conn->query("SELECT a.*, u.role, u.name, u.email FROM appointments a JOIN users u ON a.user_id=u.id ORDER BY a.date DESC, a.time DESC");
$appointments = $result->fetchAll();
//
//$userData = $conn->query("SELECT role FROM users");
//$users = $userData->fetchAll();
?>

<!-- Main container: centers content and limits max width -->
<div class="max-w-7xl mx-auto">

    <!-- Card container: white background, rounded corners, shadow, padding -->
    <div class="bg-white rounded-lg shadow-xl p-8">

        <!-- Page title -->
        <h2 class="text-3xl font-bold text-blue-700 mb-6">
            Manage Appointments
        </h2>

        <!-- Check if there are appointments to display -->
        <?php if (count($appointments) > 0): ?>

            <!-- Makes table scrollable horizontally on small screens -->
            <div class="overflow-x-auto">

                <!-- Appointments table -->
                <table class="min-w-full divide-y divide-gray-200">

                    <!-- Table header -->
                    <thead class="bg-blue-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">User Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Role</th>
                    </tr>
                    </thead>

                    <!-- Table body -->
                    <tbody class="bg-white divide-y divide-gray-200">

                    <!-- Loop through each appointment -->
                    <?php foreach($appointments as $row): ?>
                        <tr class="hover:bg-blue-50 transition">

                            <!-- Appointment ID -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($row['id']); ?>
                            </td>

                            <!-- User name -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <!-- User email -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <?php echo htmlspecialchars($row['email']); ?>
                            </td>

                            <!-- Appointment date (formatted) -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo date('F j, Y', strtotime($row['date'])); ?>
                            </td>

                            <!-- Appointment time (formatted) -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo date('g:i A', strtotime($row['time'])); ?>
                            </td>

                            <!-- Appointment status with color -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                // Map status to Tailwind color classes
                                $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                ];

                                // Choose color based on status
                                $statusColor = $statusColors[$row['status']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusColor; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                            </td>

                            <!-- Action buttons (Approve / Reject) -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">

                                    <!-- Show Approve button only if not approved -->
                                    <?php if ($row['status'] != 'approved'): ?>
                                        <a
                                                href="index.php?route=manage&approve=<?php echo $row['id']; ?>"
                                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 text-xs font-semibold"
                                        >
                                            Approve
                                        </a>
                                    <?php endif; ?>

                                    <!-- Show Reject button only if not rejected -->
                                    <?php if ($row['status'] != 'rejected'): ?>
                                        <a
                                                href="index.php?route=manage&reject=<?php echo $row['id']; ?>"
                                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200 text-xs font-semibold"
                                        >
                                            Reject
                                        </a>
                                    <?php endif; ?>

                                </div>
                            </td>

                            <!-- Role toggle (admin <-> user) -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">

                                <!-- Form to change user role -->
                                <form action="index.php?route=manage" method="POST" class="inline">

                                    <!-- Hidden user ID -->
                                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($row['user_id']); ?>">

                                    <!-- Hidden role value (toggle logic) -->
                                    <input type="hidden" name="new_role" value="<?php echo $row['role'] === 'admin' ? 'user' : 'admin'; ?>">

                                    <!-- Role button -->
                                    <button
                                            type="submit"
                                            class="px-3 py-1 rounded-lg text-xs font-semibold transition duration-200
                                            <?php echo $row['role'] === 'admin'
                                                    ? 'bg-blue-600 hover:bg-blue-700 text-white'
                                                    : 'bg-gray-200 hover:bg-gray-300 text-gray-800'; ?>"
                                    >
                                        <?php echo ucfirst(htmlspecialchars($row['role'])); ?>
                                    </button>

                                </form>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <!-- Message shown when no appointments exist -->
            <p class="text-gray-600 text-center py-8">
                No appointments found.
            </p>

        <?php endif; ?>

    </div>
</div>
