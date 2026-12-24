<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>CREATE DEVICE</title>
</head>

<body class="min-h-screen bg-[#09090B] font-sans text-white">

<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/read.php';

// Form validation
// ERROR MESSAGE HOLDERS
$serial_numberErr = $nameErr = $statusErr = $locationErr = "";

// Value holders
// To store the submitted values when they pass validation.
$serial_numberValue = $nameValue = $statusValue = $locationValue = "";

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

};

// $serial_number = mysqli_real_escape_string($conn, $_POST['Serial_number']);
// $name = mysqli_real_escape_string($conn, $_POST['name']);
// $status = mysqli_real_escape_string($conn, $_POST['status']);
// $location = mysqli_real_escape_string($conn, $_POST['location']);

?>

<!-- Create Device Section -->
<main class="flex min-h-screen items-center justify-center px-5 py-10">

    <section id="ticketModal"
        class="w-full max-w-md">

        <form id="creatCardForm" action="" method="post"
            class="flex flex-col gap-5 rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-[0_0_0_0_#27272a] duration-500 hover:shadow-[0_0_0_8px_#27272a]">

            <!-- Form Header -->
            <div class="flex flex-col gap-1">
                <h2 class="text-2xl font-bold text-white">
                    Create Device
                </h2>

                <small class="text-sm text-red-400">
                    * Required field
                </small>
            </div>

            <!-- Serial Number -->
            <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
                Serial number

                <small class="text-sm text-red-400">
                    *<?= $serial_numberErr; ?>
                </small>

                <input id="titleInpt" type="text" name="serial_number"
                    value="<?= htmlspecialchars($serial_numberValue); ?>"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none duration-300 placeholder:text-zinc-500 focus:border-zinc-500"
                    placeholder="Enter serial number...">
            </label>

            <!-- Device Name -->
            <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
                Name

                <small class="text-sm text-red-400">
                    *<?= $nameErr; ?>
                </small>

                <input id="descriptionInpt" type="text" name="name"
                    value="<?= htmlspecialchars($nameValue) ?>"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none duration-300 placeholder:text-zinc-500 focus:border-zinc-500"
                    placeholder="Enter device name...">
            </label>

            <!-- Device Details -->
            <fieldset id="ticketDetails"
                class="flex flex-col gap-4 rounded-lg border border-zinc-700 p-4">

                <legend id="detailsLegend"
                    class="px-2 text-sm font-semibold text-zinc-300">
                    Device Details
                </legend>

                <div id="detailsRow" class="flex flex-col gap-4">

                    <!-- Status -->
                    <div>
                        <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
                            Status

                            <small class="text-sm text-red-400">
                                *<?= $statusErr; ?>
                            </small>

                            <select id="statusSelection" name="status"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none duration-300 focus:border-zinc-500">

                                <option value="" selected disabled>Status ...</option>
                                <option value="online">online</option>
                                <option value="offline">offline</option>
                                <option value="under maintenance">under maintenance</option>

                            </select>
                        </label>
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">

                            Location

                            <small class="text-sm text-red-400">
                                *<?= $locationErr; ?>
                            </small>

                            <select name="location"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none duration-300 focus:border-zinc-500">

                                <option value="" selected disabled>Select location...</option>
                                <option value="1">YouCode Yousoufia</option>
                                <option value="2">YouCode Safi</option>
                                <option value="3">YouCode Nador</option>

                            </select>
                        </label>
                    </div>

                </div>
            </fieldset>

            <!-- Buttons -->
            <span id="modalBtnsSpn" class="flex flex-col gap-3">

                <button id="addBtn" type="submit"
                    class="w-full rounded-lg bg-white px-4 py-3 font-semibold text-black duration-300 hover:bg-zinc-300 active:scale-[0.98]">
                    Add
                </button>

                <a id="HiddBtn" href="./read.php"
                    class="w-full rounded-lg bg-zinc-800 px-4 py-3 text-center font-semibold text-zinc-200 duration-300 hover:bg-zinc-700 active:scale-[0.98]">
                    Hide
                </a>

            </span>

        </form>

    </section>

</main>

<?php

// $serialNumberValue = $_POST['serial_number'];
// $nameValue = $_POST['name'];
// $statusValue = $_POST['status'];
// $locationValue = $_POST['location'];

// SQL query template
$sql = "INSERT INTO devices (serial_number, name, status, location_id) VALUES (? ,? ,? ,? )";

// Prepare the SQL query template with the conn for db
// function createData(){

// }

if ($stmt = $conn->prepare($sql)) {

    // Bind parameters
    $stmt->bind_param(
        "sssi",
        $serial_numberValue,
        $nameValue,
        $statusValue,
        $locationValue
    );

    // Set parameters and execute
    if ($stmt->execute()) {
        $_SESSION['addSuccessMsg'] = "Device added successfully";
    } else {
        $_SESSION['addFailedMsg'] = "Added falied : " . $stmt->error;
    }

    $stmt->close();

} else {

    $_SESSION["prepareError"] = $conn->error;
    $conn->close();

}

// Location is a predefined HTTP response header.
header("Location: /read.php");
exit();

// this holds the current page path
// header("Location: " . $_SERVER['PHP_SELF']);

?>

</body>
</html>
