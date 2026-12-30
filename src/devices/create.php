<?php
//rememeber seassion always needs to start before any output or any HTML
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/deviceQuereis.php';
require_once __DIR__ . '/../validator/formValidation.php';
// REMEMBER i just moved read.php here because it sends HTML so it is causing header error
// The error means $devices is being used in read.php before it has been defined or retrieved from the database.
// Form validation
// ERROR MESSAGE HOLDERS init
$serial_numberErr = $nameErr = $statusErr = $locationErr = "";

// Value holders init
// To store the submitted values when they pass validation.
$serial_numberValue = $nameValue = $statusValue = $locationValue = "";
//This prevents PHP from trying to validate or insert data when the user is simply opening the page.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty(trim($_POST["serial_number"] ?? ""))) {
        $serial_numberErr = "Serial number is required";
    } else {
        $serial_numberValue = trim($_POST["serial_number"]);
    }

    if (empty(trim($_POST["name"] ?? ""))) {
        $nameErr = "Device most have a name";
    } else {
        $nameValue = trim($_POST["name"]);
    }

    if (!in_array($_POST["status"] ?? "", ["online", "offline", "under maintenance"], true)) {
        $statusErr = "You most select a status";
    } else {
        $statusValue = $_POST["status"];
    }

    if (!in_array($_POST["location"] ?? "", ["1", "2", "3"], true)) {
        $locationErr = "You most select a Location";
    } else {
        $locationValue = $_POST["location"];
    }
    if (errorValidator(
        $serial_numberErr,
        $nameErr,
        $statusErr,
        $locationErr
    )) {

        // SQL query template
        $createSql = "INSERT INTO devices (serial_number, name, status, location_id) VALUES (? ,? ,? ,? )";
        // Prepare the SQL query template with the conn for db

        if ($createStmt = mysqli_prepare($conn, $createSql)) {
            // Bind parameters
            mysqli_stmt_bind_param(
                $createStmt,
                "sssi",
                $serial_numberValue,
                $nameValue,
                $statusValue,
                $locationValue
            );
            // Set parameters and execute
            if (mysqli_stmt_execute($createStmt)) {
                $_SESSION['SUCCESS_CREATION'] = "Device added successfully";
                mysqli_stmt_close($createStmt);
                header("Location:read.php");
                exit();
            } else {
                $_SESSION['FAILED_CREATION'] = "Added falied : " . mysqli_stmt_error($createStmt);
            }
        } else {
            $_SESSION["prepareError"] = mysqli_error($conn);
            mysqli_close($conn);
        }
        // Location is a predefined HTTP response header.
        //header() must execute before any output.

        // this holds the current page path
        // header("Location: " . $_SERVER['PHP_SELF']);
    }
};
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

            <form id="creatCardForm" method="POST" action="create.php"
                class="flex flex-col gap-3 rounded-xl border border-zinc-800 bg-zinc-900 p-4 shadow-[0_0_0_0_#27272a] duration-500 hover:shadow-[0_0_0_8px_#27272a]">
                <input type="hidden" id="">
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
                        value="<?= htmlspecialchars($serial_numberValue); ?>"
                        class="w-full rounded-full border border-zinc-700 bg-zinc-800 px-4 py-2 text-white outline-none duration-300 placeholder:text-zinc-500 focus:border-zinc-500"
                        placeholder="Enter serial number...">
                </label>

                <!-- Device Name -->
                <label class="flex flex-col gap-1 text-sm font-medium text-zinc-300">
                    Name

                    <small class="text-xs text-red-400">*<?= $nameErr; ?></small>

                    <input id="descriptionInpt" type="text" name="name"
                        value="<?= htmlspecialchars($nameValue) ?>"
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
                                    <option value="online">online</option>
                                    <option value="offline">offline</option>
                                    <option value="under maintenance">under maintenance</option>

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
                    <button type="submit"
                        class="w-full rounded-full bg-white/80 px-4 py-2.5 text-sm font-semibold text-black duration-300 hover:bg-zinc-300 active:scale-[0.98]">
                        Add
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