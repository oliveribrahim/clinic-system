<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-lg shadow-xl p-8">
        <h2 class="text-3xl font-bold text-blue-700 mb-6">Manage Appointments</h2>


        <?php if (count($appointments) > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">User
                            ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Time
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Action
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">
                            Role
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($appointments as $a): ?>
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($a['id'] ?? ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($a['user_id'] ?? ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($a['name'] ?? ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($a['date'] ?? ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?php echo htmlspecialchars($a['time'] ?? ''); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $status = $a['status'] ?? 'pending';
                                $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800'
                                ];
                                $statusColor = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo $statusColor; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                            </td>

                            <!-- Action buttons (Approve / Reject) -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">

                                    <!-- Show Approve button only if not approved -->
                                    <?php if ($a['status'] != 'approved'): ?>
                                        <a
                                                href="/manage?approve=<?php echo $a['id']; ?>"
                                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 text-xs font-semibold"
                                        >
                                            Approve
                                        </a>
                                    <?php endif; ?>

                                    <!-- Show Reject button only if not rejected -->
                                    <?php if ($a['status'] != 'rejected'): ?>
                                        <a
                                                href="/manage?reject=<?php echo $a['id']; ?>"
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
                                <form action="/manage" method="POST" class="inline">

                                    <!-- Hidden user ID -->
                                    <input type="hidden" name="user_id"
                                           value="<?php echo htmlspecialchars($a['user_id']); ?>">

                                    <!-- Hidden role value (toggle logic) -->
                                    <input type="hidden" name="new_role"
                                           value="<?php echo $a['role'] === 'admin' ? 'user' : 'admin'; ?>">

                                    <!-- Role button -->
                                    <button
                                            type="submit"
                                            class="px-3 py-1 rounded-lg text-xs font-semibold transition duration-200
                                            <?php echo $a['role'] === 'admin'
                                                    ? 'bg-blue-600 hover:bg-blue-700 text-white'
                                                    : 'bg-gray-200 hover:bg-gray-300 text-gray-800'; ?>"
                                    >
                                        <?php echo ucfirst(htmlspecialchars($a['role'])); ?>
                                    </button>

                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-gray-600 text-center py-8">No appointments found.</p>
        <?php endif; ?>
    </div>
</div>