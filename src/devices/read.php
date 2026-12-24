
<?php
require_once __DIR__ . '/../config/database.php';

$sql = "SELECT * FROM devices";
$result = mysqli_query($conn, $sql);

// Because we want $devices to always start as an array, even if the database query fails or returns no results.
// $devices = [];

if ($result) {
    // MYSQLI_ASSOC is the second argument of mysqli_fetch_all():
    // Returns associative arrays, using column names as keys. Then access values using column names.
    $devices = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            font-family: "Arial", "Helvetica Neue", sans-serif;
        }
    </style>
    <title>Devices</title>
</head>

<body class="min-h-screen bg-black text-white">

    <!-- Fixed Header -->
    <header class="fixed top-0 z-50 w-full border-b border-zinc-800 bg-zinc-950 px-8 py-4">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-8">

            <!-- Platform Name -->
            <h1 class="shrink-0 text-xl font-bold">IoT Monitoring Platform</h1>

            <!-- Statistics -->
            <div class="flex flex-1 items-center justify-evenly">

                <div class="rounded-lg border border-zinc-700 px-4 py-2">
                    <p class="text-xs text-zinc-500">Total Devices</p>
                    <p class="text-lg font-semibold">0</p>
                </div>

                <div class="rounded-lg border border-zinc-700 px-4 py-2">
                    <p class="text-xs text-zinc-500">Online</p>
                    <p class="text-lg font-semibold">0</p>
                </div>

                <div class="rounded-lg border border-zinc-700 px-4 py-2">
                    <p class="text-xs text-zinc-500">Offline</p>
                    <p class="text-lg font-semibold">0</p>
                </div>

                <div class="rounded-lg border border-zinc-700 px-4 py-2">
                    <p class="text-xs text-zinc-500">Maintenance</p>
                    <p class="text-lg font-semibold">0</p>
                </div>

            </div>

            <!-- Create Device -->
            <a href="create.php"
                class="shrink-0 rounded-lg border border-zinc-600 bg-white px-4 py-2 text-sm font-medium text-black">
                + Create Device
            </a>

        </div>
    </header>

    <!-- Main Content -->
    <main class="mx-auto max-w-7xl px-8 pb-10 pt-32">

        <section>

            <div class="mb-6">
                <h2 class="text-xl font-semibold">Devices List</h2>
            </div>

            <div class="overflow-x-auto rounded-xl border border-zinc-800">
                <table class="w-full text-left">

                    <thead class="bg-zinc-900 text-sm text-zinc-400">
                        <tr>
                            <th class="px-6 py-4">Serial Number</th>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Location</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-zinc-800">

                        <?php
                        if (empty($devices)) {
                            echo '<tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-zinc-500">
                                        No devices found.
                                    </td>
                                  </tr>';
                        } else {
                            foreach ($devices as $device) {
                        ?>

                                <tr>
                                    <td class="px-6 py-4 font-mono text-sm text-zinc-300">
                                        <?= htmlspecialchars($device['serial_number']) ?>
                                    </td>

                                    <td class="px-6 py-4 font-medium">
                                        <?= htmlspecialchars($device['name']) ?>
                                    </td>

                                    <td class="px-6 py-4 text-zinc-300">
                                        <?= htmlspecialchars($device['status']) ?>
                                    </td>

                                    <td class="px-6 py-4 text-zinc-400">
                                        Location #<?= htmlspecialchars($device['location_id']) ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-3">

                                            <a href=""
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-700 bg-zinc-900 text-lg font-bold">
                                                °°°
                                            </a>

                                            <a href=""
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-700 bg-zinc-900 text-lg font-bold">
                                                ⛌
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                        <?php
                            }
                        }
                        ?>

                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-zinc-800 px-8 py-5 text-center text-sm text-zinc-500">
        Device Management System
    </footer>

</body>
</html>
