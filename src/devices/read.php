
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Devices</title>
</head>

<body class="min-h-screen bg-[#09090B] font-sans text-white">

    <?php
        require_once __DIR__ . '/../config/database.php';

        $sql = "SELECT devices.*, locations.name AS location_name FROM devices JOIN locations ON locations.id = devices.location_id";
        $result = mysqli_query($conn, $sql);
        // Because we want $devices to always start as an array, even if the database query fails or returns no results.
        // $devices = [];
        // MYSQLI_ASSOC is the second argument of mysqli_fetch_all():
        // Returns associative arrays, using column names as keys. Then access values using column names.
        $devices = mysqli_fetch_all($result, MYSQLI_ASSOC);
    ?>

    <!-- Header -->
    <header class="fixed z-50 w-full bg-[#09090bde] pb-4 backdrop-blur-md">

        <!-- Top Navigation -->
        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-6">

            <h1 class="shrink-0 text-xl font-bold">
                <span class="text-red-500">IoT</span> Monitoring Platform
            </h1>

            <a href="create.php"
                class="shrink-0 rounded-lg bg-white px-4 py-2 text-sm font-medium text-black">
                + Create Device
            </a>

        </div>

        <!-- KPIs -->
        <section class="grid grid-cols-2 gap-4 px-5 sm:grid-cols-4">

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-2">
                <p class="text-xs text-zinc-500">Total Devices</p>
                <p class="text-lg font-semibold">0</p>
            </div>

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-2">
                <p class="text-xs text-zinc-500">Online</p>
                <p class="text-lg font-semibold">0</p>
            </div>

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-2">
                <p class="text-xs text-zinc-500">Offline</p>
                <p class="text-lg font-semibold">0</p>
            </div>

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-2">
                <p class="text-xs text-zinc-500">Maintenance</p>
                <p class="text-lg font-semibold">0</p>
            </div>

        </section>

    </header>

    <main class="mx-auto max-w-7xl px-5 pb-10 pt-40">

        <section>

            <div class="mb-6">
                <h2 class="text-xl font-semibold">Devices List</h2>
            </div>

            <!-- Devices Cards -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                <?php
                foreach ($devices as $device) {
                ?>

                    <article class="h-[25rem] flex flex-col overflow-hidden rounded-xl bg-transparent shadow-[0_0_0_0_#27272a] duration-500 hover:bg-zinc-800 hover:shadow-[0_0_0_8px_#27272a]">

                        <!-- Card Content -->
                        <div class="flex flex-1 flex-col gap-3 p-3">

                            <div class="flex flex-col gap-2">

                                <small class="text-xs text-zinc-500">Device Name</small>

                                <h3 class="text-lg font-semibold text-white">
                                    <?= htmlspecialchars($device['name']) ?>
                                </h3>

                            </div>

                            <div class="flex flex-col gap-2">

                                <small class="text-sm italic text-zinc-400">
                                    Serial Number
                                </small>

                                <p class="font-mono text-sm text-zinc-300">
                                    <?= htmlspecialchars($device['serial_number']) ?>
                                </p>

                            </div>

                            <div class="flex flex-col gap-2">

                                <small class="text-sm italic text-zinc-400">
                                    Status
                                </small>

                                <span class="w-fit rounded-md bg-zinc-800 px-2 py-1 text-xs text-zinc-300">
                                    <?= htmlspecialchars($device['status']) ?>
                                </span>

                            </div>

                            <!-- Location -->
                            <div class="flex flex-col gap-2">

                                <small class="text-sm italic text-zinc-400">
                                    Location
                                </small>

                                <p class="text-sm text-zinc-300">
                                    <?= htmlspecialchars($device['location_name']) ?>
                                </p>

                            </div>

                        </div>

                        <!-- Actions -->
                        <div class="flex h-fit items-center justify-start gap-2 border-t border-zinc-700 px-3">

                            <a href=""
                                class="py-2 text-sm text-zinc-200 underline hover:bg-zinc-700">
                                Edit
                            </a>

                            <a href=""
                                class="py-2 text-sm text-zinc-200 underline hover:bg-zinc-700">
                                Delete
                            </a>

                        </div>

                    </article>

                <?php } ;?>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-zinc-800 px-8 py-5 text-center text-sm text-zinc-500">
        Device Management System
    </footer>

</body>
</html>
