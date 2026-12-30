<?php
//rememeber seassion always needs to start before any output or any HTML
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/deviceQuereis.php';
require_once __DIR__ . '/../validator/formValidation.php';

$serial_to_update = $_GET['serial_to_update'] ?? '';
$toUpdateSql = "SELECT * FROM devices WHERE serial_number = ?";
$toUpdateStmt = mysqli_prepare($conn, $toUpdateSql);
mysqli_stmt_bind_param(
    $toUpdateStmt,
    "s",
    $serial_to_update
);
mysqli_stmt_execute($toUpdateStmt);
$toUpdateResult = mysqli_stmt_get_result($toUpdateStmt);
$toUpdateDevice = mysqli_fetch_assoc($toUpdateResult);
mysqli_stmt_close($toUpdateStmt);


//ERROR MESSAGE HOLDERS
$serial_numberErr = $nameErr = $statusErr = $locationErr = "";
// Value holders
$serial_numberValue = $nameValue = $statusValue = $locationValue = "";
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    if (empty(trim($_POST["serial_to_update"] ?? ""))) {
        $serial_numberErr = "Serial number is required";
    } else {
        $serial_numberValue = trim($_POST['serial_to_update']);
    }

    if (empty(trim($_POST['name'] ?? ""))) {
        $nameErr = "Device must have a name";
    } else {
        $nameValue = trim($_POST['name']);
    }

    if (!in_array($_POST['status'] ?? "", ["online", "offline", "under maintenance"], true)) {
        $statusErr = "you most select a status";
    } else {
        $statusValue = $_POST['status'];
    }

    if (!in_array($_POST['location'] ?? "", ["1", "2", "3"], true)) {
        $locationErr = "You most select a Location";
    } else {
        $locationValue = $_POST['location'];
    }
    //if the error inputs are empty
    if (errorValidator(
        $serial_numberErr,
        $nameErr,
        $statusErr,
        $locationErr
    )) {
        $updateSql = "UPDATE devices
         SET name = ?,
         status = ?,
         location_id = ?
         WHERE serial_number = ?";
        if ($updateStmt = mysqli_prepare($conn, $updateSql)) {
            mysqli_stmt_bind_param(
                $updateStmt,
                "ssis",
                $nameValue,
                $statusValue,
                $locationValue,
                $serial_numberValue
            );
            if (mysqli_stmt_execute($updateStmt)) {
                setSessionMsg('SUCCESS_UPDATE', 'Device updated successfuly', $updateStmt);
                mysqli_stmt_close($updateStmt);
                header("Location:read.php");
                exit();
            } else {
                setSessionMsg('FAILED_UPDATE', 'failed to update device', $updateStmt);
            }
        };
        mysqli_stmt_close($updateStmt);
    };
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>CREATE DEVICE</title>
</head>

<body class="min-h-screen bg-[#09090B] font-sans text-white">

    <!-- Create Device Section -->
    <main class="flex min-h-screen items-center justify-center px-5 py-5">

        <section id="ticketModal"
            class="w-full max-w-md">

            <form id="creatCardForm" method="POST" action="update.php"
                class="flex flex-col gap-3 rounded-xl border border-zinc-800 bg-zinc-900 p-4 shadow-[0_0_0_0_#27272a] duration-500 hover:shadow-[0_0_0_8px_#27272a]">
                <input type="hidden" name="serial_to_update"
                    value="<?= htmlspecialchars($toUpdateDevice['serial_number']); ?>">
                <!-- Form Header -->
                <div class="flex flex-col gap-0.5">
                    <h2 class="text-xl font-bold text-white"> Create Device </h2>

                    <small class="text-xs text-red-400">* Required field</small>
                </div>

                <!-- Serial Number -->
                <label class="flex flex-col gap-1 text-sm font-medium text-zinc-300">
                    Serial number

                    <small class="text-xs text-red-400">*<?= $serial_numberErr; ?></small>

                    <input id="titleInpt" type="text" name="serial_number"
                        value="<?= htmlspecialchars($toUpdateDevice['serial_number']); ?>"
                        class="w-full rounded-full border border-zinc-700 bg-zinc-800 px-4 py-2 text-white outline-none duration-300 placeholder:text-zinc-500 focus:border-zinc-500"
                        placeholder="Enter serial number...">
                </label>

                <!-- Device Name -->
                <label class="flex flex-col gap-1 text-sm font-medium text-zinc-300">
                    Name

                    <small class="text-xs text-red-400">*<?= $nameErr; ?></small>

                    <input id="descriptionInpt" type="text" name="name"
                        value="<?= htmlspecialchars($toUpdateDevice["name"]); ?>"
                        class="w-full rounded-full border border-zinc-700 bg-zinc-800 px-4 py-2 text-white outline-none duration-300 placeholder:text-zinc-500 focus:border-zinc-500"
                        placeholder="Enter device name...">
                </label>

                <!-- Device Details -->
                <fieldset id="ticketDetails"
                    class="flex flex-col gap-3 rounded-lg border border-zinc-700 p-3">

                    <legend id="detailsLegend" class="px-2 text-xs font-semibold text-zinc-300"> Device Details </legend>

                    <div id="detailsRow" class="flex flex-col gap-3">

                        <!-- Status -->
                        <div>
                            <label class="flex flex-col gap-1 text-sm font-medium text-zinc-300">
                                Status

                                <small class="text-xs text-red-400">*<?= $statusErr; ?></small>
                                <select id="statusSelection" name="status"
                                    class="w-full rounded-full border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm text-white outline-none duration-300 focus:border-zinc-500
                                [&:has(option:checked:disabled)]:text-gray-500">
                                    <option value="" selected disabled>Select status ...</option>
                                    <?php foreach ($statuses as $status) { ?>
                                        <option value="<?= htmlspecialchars($toUpdateDevice['status']) ?>" <?= htmlspecialchars($toUpdateDevice['status'] === $status ? 'selected' : '') ?>>
                                            <?= htmlspecialchars($toUpdateDevice['status']) ?>
                                        </option>
                                    <? }; ?>
                                </select>
                            </label>
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="flex flex-col gap-1 text-sm font-medium text-zinc-300">

                                Location

                                <small class="text-xs text-red-400">*<?= $locationErr; ?> </small>
                                <select name="location"
                                    class="w-full rounded-full border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm text-white outline-none duration-300 focus:border-zinc-500 
                                 [&:has(option:checked:disabled)]:text-gray-500">
                                    <option value="" class="text-zinc-400" selected disabled>Select location...</option>
                                    <option value="1">YouCode Yousoufia</option>
                                    <option value="2">YouCode Safi</option>
                                    <option value="3">YouCode Nador</option>

                                </select>
                            </label>
                        </div>

                    </div>
                </fieldset>

                <!-- Buttons -->
                <span id="modalBtnsSpn" class="flex flex-col gap-2">
                    <button
                        class="w-full rounded-full bg-white/80 px-4 py-2.5 text-sm font-semibold text-black duration-300 hover:bg-zinc-300 active:scale-[0.98]">
                        Update
                    </button>

                    <a id="HiddBtn" href="./read.php"
                        class="w-full rounded-full bg-zinc-800 px-4 py-2.5 text-center text-sm font-semibold text-zinc-200 duration-300 hover:bg-zinc-700 active:scale-[0.98]">
                        Hide
                    </a>

                </span>

            </form>

        </section>

    </main>
</body>

</html>