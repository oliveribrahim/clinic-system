<?php
// user/book_appointment.php
include __DIR__ . "/../config/database.php";

//if (!isset($_SESSION["user_id"])) {
//    header("Location: index.php?route=login");
//    exit;
//}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST["date"];
    $time = $_POST["time"];
    $user_id = $_SESSION["user_id"];

    // Check if date/time already booked
    $check = $conn->prepare("SELECT * FROM appointments WHERE date=? AND time=?");
    $check->execute([$date, $time]);

    if ($check->rowCount() > 0) {
        $message = "This time slot is already booked! Please choose another time.";
        $messageType = "error";
    } else {
        $insert = $conn->prepare("INSERT INTO appointments (user_id, date, time, status) VALUES (?, ?, ?, 'pending')");
        if ($insert->execute([$user_id, $date, $time])) {
            $message = "Appointment requested successfully! Your appointment is pending approval.";
            $messageType = "success";
        } else {
            $message = "Failed to book appointment. Please try again.";
            $messageType = "error";
        }
    }
}

// Fetch user's appointments
$userAppointments = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY date DESC, time DESC");
$userAppointments->execute([$_SESSION["user_id"]]);
$appointments = $userAppointments->fetchAll();
?>



<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-xl p-8 mb-6">
        <h2 class="text-3xl font-bold text-blue-700 mb-6">Book Appointment</h2>
        
        <?php if ($message): ?>
            <div class="<?php echo $messageType === 'success' ? 'bg-green-50 border-l-4 border-green-500 text-green-700' : 'bg-red-50 border-l-4 border-red-500 text-red-700'; ?> p-4 mb-6 rounded">
                <p class="font-medium"><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=book" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Select Date</label>
                    <input 
                        type="date" 
                        id="date"
                        name="date" 
                        required
                        min="<?php echo date('Y-m-d'); ?>"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date']) : ''; ?>"
                    >
                </div>
                
                <div>
                    <label for="time" class="block text-sm font-medium text-gray-700 mb-2">Select Time</label>
                    <input 
                        type="time" 
                        id="time"
                        name="time" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                        value="<?php echo isset($_POST['time']) ? htmlspecialchars($_POST['time']) : ''; ?>"
                    >
                </div>
            </div>
            
            <button 
                type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 shadow-md hover:shadow-lg"
            >
                Book Appointment
            </button>
        </form>
    </div>

    <!-- User's Appointments List -->
    <div class="bg-white rounded-lg shadow-xl p-8">
        <h3 class="text-2xl font-bold text-blue-700 mb-6">My Appointments</h3>
        
        <?php if (count($appointments) > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach($appointments as $apt): ?>
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('F j, Y', strtotime($apt['date'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php echo date('g:i A', strtotime($apt['time'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                    ];
                                    $statusColor = $statusColors[$apt['status']] ?? 'bg-gray-100 text-gray-800';
                                    ?>
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusColor; ?>">
                                        <?php echo ucfirst($apt['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-600 text-center py-8">You don't have any appointments yet.</p>
        <?php endif; ?>
    </div>
</div>
