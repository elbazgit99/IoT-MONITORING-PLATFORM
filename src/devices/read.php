<?php
    session_start();
    // We separated these PHP files because read.php contains HTML.
    // HTTP headers must be sent before HTML output, especially when using header() for redirects.
    require_once __DIR__ . '/../config/database.php';
    // require_once prevents accidentally including the same file multiple times.
    // __DIR__ gives you the absolute path of the current PHP file's directory.
    require_once __DIR__ . '/deviceQuereis.php';
    require_once __DIR__ . '/../config/session.php';

    getSessionMsg('SUCCESS_DELETION');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Devices</title>
</head>

<body class="min-h-screen bg-[#09090B] font-sans text-white">

    <!-- Header -->
    <header class="fixed top-0 left-0 z-50 w-full bg-[#09090bde] px-4 pb-5 backdrop-blur-md">
        <div class="w-full"></div>

            <!-- Header: Title, Search, Filters and Create Button -->
            <div class="flex flex-wrap items-center justify-between gap-4 py-5">

                <h1 class="text-2xl font-semibold"> <span class="text-red-500">IoT </span>Monitoring </h1>

                <!-- Search and Filters -->
                <div class="flex flex-1 flex-wrap items-center justify-center gap-3">

                    <input
                        type="text"
                        id="deviceSearch"
                        placeholder="Search devices..."
                        class="w-full max-w-xs rounded-full border border-zinc-700 bg-transparent px-4 py-2 text-sm text-white outline-none placeholder:text-zinc-500 focus:border-white"
                    >

                    <select
                        id="locationFilter"
                        class="rounded-full border border-zinc-700 bg-[#09090B] px-4 py-2 text-sm text-white outline-none focus:border-white"
                    >
                        <option value="">All locations</option>
                        <?php foreach ($locations as $location) { ?>
                            <option value="<?= htmlspecialchars($location['location_name']) ?>">
                                <?= htmlspecialchars($location['location_name']) ?>
                            </option>
                        <?php }; ?>
                    </select>

                    <select
                        id="statusFilter"
                        class="rounded-full border border-zinc-700 bg-[#09090B] px-4 py-2 text-sm text-white outline-none focus:border-white"
                    >
                        <option value="">All statuses</option>
                        <?php foreach($statuses as $status){ ?>
                        <option value="<?= htmlspecialchars($status['device_status']) ?>">
                            <?= htmlspecialchars($status['device_status']) ?>
                        </option>
                        <?php }; ?>
                    </select>

                </div>

                <!-- Create Button -->
                <a
                    href="./create.php"
                    class="rounded-full border border-white px-5 py-2 text-sm font-medium text-white duration-300 hover:bg-white hover:text-black"
                >
                    + Add Device
                </a>

            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 px-40 py-2">

                <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                    <p class="text-xs text-zinc-500">Total Devices</p>
                    <p class="text-lg font-semibold"><?= htmlspecialchars(count($devices)) ?></p>
                </div>
                
                <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                    <p class="text-xs text-zinc-500">Online</p>
                    <p class="text-lg font-semibold text-green-500"> <?= htmlspecialchars($onlineRow['online_devices']) ?> </p>
                </div>

                <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                    <p class="text-xs text-zinc-500">Offline</p>
                    <p class="text-lg font-semibold text-red-500"> <?= htmlspecialchars($offlineRow['offline_devices']) ?></p>
                </div>

                <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                    <p class="text-xs text-zinc-500">Under Maintenance</p>
                    <p class="text-lg font-semibold text-zinc-400"><?= htmlspecialchars($maintenanceRow['under_maintenance_devices']) ?></p>
                </div>

            </div>

        </div>
    </header>


    <!-- Main Content -->
    <main class="mx-auto max-w-7xl px-5 pb-12 pt-[5rem] sm:px-6 sm:pt-56">

        <section>

            <!-- Devices List Heading -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold">Devices List</h2>
                <p class="mt-1 text-sm text-zinc-500">
                    Manage and monitor your registered devices.
                </p>
            </div>

            <!-- Devices Cards -->
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                <?php foreach ($devices as $device) { ?>

                    <article
                        class="device-card flex min-h-[25rem] flex-col overflow-hidden rounded-xl bg-transparent shadow-[0_0_0_0_#27272a] duration-500 hover:bg-zinc-800 hover:shadow-[0_0_0_8px_#27272a]"
                    >

                        <!-- Card Content -->
                        <div class="flex flex-1 flex-col gap-6 p-5">

                            <!-- Device Name -->
                            <div class="flex flex-col gap-2">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Device Name
                                </small>

                                <h3 class="text-xl font-semibold text-white">
                                    <?= htmlspecialchars($device['name']) ?>
                                </h3>
                            </div>

                            <!-- Serial Number -->
                            <div class="flex flex-col gap-2">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Serial Number
                                </small>

                                <p class="font-mono text-sm text-zinc-300">
                                    <?= htmlspecialchars($device['serial_number']); ?>
                                </p>
                            </div>

                            <!-- Status -->
                            <div class="flex flex-col gap-2">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Status
                                </small>

                                <span class="w-fit rounded-full bg-zinc-800 px-3 py-1.5 text-sm text-zinc-300">
                                    <?= htmlspecialchars($device['status']); ?>
                                </span>
                            </div>

                            <!-- Location -->
                            <div class="flex flex-col gap-2">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Location
                                </small>

                                <p class="text-sm text-zinc-300">
                                    <?= htmlspecialchars($device['location_name']); ?>
                                </p>
                            </div>

                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-4 border-t border-zinc-700 px-5 py-3">

                            <a href="edit.php"
                            class="text-sm text-zinc-200 underline duration-300 hover:text-white cursor-pointer">
                                Edit
                            </a>
                            <form action="delete.php" method="POST">
                                <input type="hidden" name="deleted_serial_number" value="<?= htmlspecialchars($device['serial_number']) ?>">
                                <button 
                                class="text-sm text-red-500 underline duration-300 hover:text-red-400 cursor-pointer">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </article>

                <?php }; ?>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-zinc-800 px-5 py-6 text-center text-sm text-zinc-500">
        Device Management System
    </footer>

</body>
</html>