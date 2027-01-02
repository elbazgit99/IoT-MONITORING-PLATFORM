<?php
    session_start();
    // We separated these PHP files because read.php contains HTML.
    // HTTP headers must be sent before HTML output, especially when using header() for redirects.
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../config/session.php';
    // require_once prevents accidentally including the same file multiple times.
    // __DIR__ gives you the absolute path of the current PHP file's directory.
    require_once __DIR__ . '/deviceQuereis.php';
    require_once __DIR__ . '/search.php';

    getSessionMsg('SUCCESS_DELETION');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/src/assets/icon.svg">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Devices</title>
</head>

<body class="min-h-screen bg-[#09090B] font-sans text-white">

    <!-- Header -->
    <header class="fixed top-0 left-0 z-50 w-full bg-[#09090bde] px-4 pb-3 backdrop-blur-md">
        <div class="w-full"></div>

        <!-- Header: Title, Search, Filters and Create Button -->
        <div class="flex flex-wrap items-center justify-between gap-3 py-3">

            <h1 class="text-xl font-semibold"><span class="text-red-500">IoT </span>Monitoring</h1>

            <!-- Search and Filters -->
            <div class="flex flex-1 flex-wrap items-center justify-center gap-2">
            <form action="" method="POST" class="relative w-full max-w-xs">
                <input
                    type="text"
                    id="deviceSearch"
                    name="search"
                    placeholder="Search devices..."
                    class="w-full rounded-full border border-zinc-700 bg-transparent py-2 pl-4 pr-12 text-sm text-white outline-none placeholder:text-zinc-500 focus:border-white"
                >

                <input
                    type="submit"
                    value="⌕"
                    class="absolute right-0 top-0 h-full w-10 cursor-pointer rounded-r-full border-l border-zinc-700 text-lg text-zinc-400 hover:bg-zinc-800 hover:text-white"
                >
            </form>

                <select
                    id="locationFilter"
                    class="rounded-full border border-zinc-700 bg-[#09090B] px-4 py-1.5 text-sm text-white outline-none focus:border-white"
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
                    class="rounded-full border border-zinc-700 bg-[#09090B] px-4 py-1.5 text-sm text-white outline-none focus:border-white"
                >
                    <option value="">All statuses</option>
                    <?php foreach($statuses as $status){ ?>
                        <option value="<?= htmlspecialchars($status['device_status']) ?>">
                            <?= htmlspecialchars($status['device_status']) ?>
                        </option>
                    <?php }; ?>
                </select>

            </div>
            <a href="statistics.php"
            class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-zinc-800 bg-[#09090B] text-zinc-400 hover:text-white transition-colors"
            title="Locations Statistics">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="20" height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                    <circle cx="12" cy="10" r="2.5"/>
                </svg>

            </a>

            <!-- Create Button -->
            <a
                href="./create.php"
                class="rounded-full border border-white px-4 py-1.5 text-sm font-medium text-white duration-300 hover:bg-white hover:text-black"
            >
                + Add Device
            </a>

        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-2 gap-2 px-40 py-1 sm:grid-cols-4">

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                <p class="text-xs text-zinc-500">Total Devices</p>
                <p class="text-base font-semibold"><?= htmlspecialchars(count($devices)) ?></p>
            </div>

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                <p class="text-xs text-zinc-500">Online</p>
                <p class="text-base font-semibold text-green-500"> <?= htmlspecialchars($onlineRow['online_devices']) ?> </p>
            </div>

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                <p class="text-xs text-zinc-500">Offline</p>
                <p class="text-base font-semibold text-red-500"> <?= htmlspecialchars($offlineRow['offline_devices']) ?></p>
            </div>

            <div class="h-fit rounded-xl bg-zinc-900 px-3 py-1">
                <p class="text-xs text-zinc-500">Under Maintenance</p>
                <p class="text-base font-semibold text-zinc-400"><?= htmlspecialchars($maintenanceRow['under_maintenance_devices']) ?></p>
            </div>

        </div>
    </header>


    <!-- Main Content -->
    <main class="mx-auto max-w-7xl px-5 pb-8 pt-[5rem] sm:px-6 sm:pt-35">

        <section>

            <!-- Devices List Heading -->
            <div class="mb-5">
                <h2 class="text-xl font-bold">Devices List</h2>
                <p class="mt-1 text-xs text-zinc-500">
                    Manage and monitor your registered devices.
                </p>
            </div>

            <!-- Devices Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                <?php foreach ($search as $device) { ?>

                    <article
                        class="device-card border-x-1 border-zinc-900 flex min-h-[18rem] flex-col overflow-hidden rounded-xl bg-transparent shadow-[0_0_0_0_#27272a] duration-500 hover:bg-zinc-800 hover:shadow-[0_0_0_8px_#27272a]"
                    >

                        <!-- Card Content -->
                        <div class="flex flex-1 flex-col gap-3 p-3">

                            <!-- Device Name -->
                            <div class="flex flex-col gap-1">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Device Name
                                </small>

                                <h3 class="text-base font-semibold text-white">
                                    <?= htmlspecialchars($device['name']) ?>
                                </h3>
                            </div>

                            <!-- Serial Number -->
                            <div class="flex flex-col gap-1">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Serial Number
                                </small>

                                <p class="font-mono text-xs text-zinc-300">
                                    <?= htmlspecialchars($device['serial_number']); ?>
                                </p>
                            </div>

                            <!-- Status -->
                            <div class="flex flex-col gap-1">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Status
                                </small>

                                <span class="w-fit rounded-full bg-zinc-800 px-2.5 py-0.5 text-xs text-zinc-300">
                                    <?= htmlspecialchars($device['status']); ?>
                                </span>
                            </div>

                            <!-- Location -->
                            <div class="flex flex-col gap-1">
                                <small class="text-xs uppercase tracking-wider text-zinc-500">
                                    Location
                                </small>

                                <p class="text-xs text-zinc-300">
                                    <?= htmlspecialchars($device['location_name']); ?>
                                </p>
                            </div>

                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-3 border-t border-zinc-800 px-3 py-2">
                            <!--other ways to  Send the selected device's serial number to edit.php -->
                            <!-- <a href="edit.php?serial_number=< //htmlspecialchars($device['serial_number']) >">
                                Edit
                            </a> -->
                            <form action="update.php" method="GET">
                                <input type="hidden" name="serial_to_update" value="<?= htmlspecialchars($device['serial_number']) ?>">
                                <button
                                    class="cursor-pointer text-sm text-zinc-200 underline duration-300 hover:text-white">
                                    Edit
                                </button>
                            </form>

                            <form action="delete.php" method="POST">
                                <input type="hidden" name="serial_to_delete" value="<?= htmlspecialchars($device['serial_number']) ?>">
                                <button
                                    class="cursor-pointer text-sm text-red-500 underline duration-300 hover:text-red-400">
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
    <footer class="border-t border-zinc-800 px-5 py-4 text-center text-xs text-zinc-500">
        Device Management System
    </footer>

</body>
</html>