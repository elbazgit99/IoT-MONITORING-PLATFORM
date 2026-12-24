<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>CREATE DEVICE</title>
</head>
<body>
<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/read.php';
//form validation
//ERROR MESSAGE HOLDERS
$serial_numberErr = $nameErr = $statusErr = $locationErr = "";
//
$serial_number = $name = $status = $location = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if(empty(trim($_POST["serial_number"] ?? "" ))){
    $serial_numberErr = "Serial number is required";
  }else{
    $serial_number = trim($_POST["serial_number"]);
  }

  if (empty(trim($_POST["name"] ?? "" ))) {
    $nameErr = "Device most have a name";
  } else {
    $name = trim($_POST["name"]);
  }

  if (!in_array($_POST["status"] ?? "",["online","offline","under maintenance"],true)) {
    $statusErr = "You most select a status";
  } else {
    $status = $_POST["status"];
  }

  if (!in_array($_POST["location"] ?? "" ,["1","2","3"],true)) {
    $locationErr = "You most select a Location";
  } else {
    $location = $_POST["location"];
  }

};


// $serial_number = mysqli_real_escape_string($conn, $_POST['Serial_number']);
// $name = mysqli_real_escape_string($conn, $_POST['name']);
// $status = mysqli_real_escape_string($conn, $_POST['status']);
// $location = mysqli_real_escape_string($conn, $_POST['location']);

?>

      
<section id="ticketModal"
  class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 backdrop-blur-sm p-4">

  <!-- <form id="creatCardForm" action="" method="post" action="<?php //echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" -->
  <form id="creatCardForm" action="" method="post"
    class="flex w-full max-w-md flex-col gap-5 rounded-xl border border-zinc-700 bg-zinc-900 p-6 text-zinc-100 shadow-2xl">

    <span>
      <h2  class="text-2xl font-bold text-white inline-block">
        Create Device
      </h2>
      <small class="msg text-sm text-red-500">* Required field</small>
    </span>

    <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
      Serial number
      <small class="msg text-sm text-red-500">*<?= $serial_numberErr;?></small>
      <!-- For example, if the user enters a serial number but forgets to select a location, the serial number disappears after submission.
      You can preserve it using: value=" <php? echo htmlspecialchars($serial_number)-->
      
      <input id="titleInpt" type="text" name="serial_number" value="<?= htmlspecialchars($serial_number); ?>"

        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none transition placeholder:text-zinc-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
        placeholder="Enter serial number...">
    </label>

    <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
      Name
      <small class="msg text-sm text-red-500">*<?= $nameErr; ?> </small>
      <input id="descriptionInpt" type="text" name="name" value="<?= htmlspecialchars($name) ?>"

        class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none transition placeholder:text-zinc-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20"
        placeholder="Enter device name...">
    </label>

    <fieldset id="ticketDetails"
      class="flex flex-col gap-4 rounded-lg border border-zinc-700 p-4">

      <legend id="detailsLegend"
        class="px-2 text-sm font-semibold text-zinc">
        Device Details
      </legend>

      <div id="detailsRow" class="flex flex-col gap-4">

        <div>
          <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
            Status
            <small class="msg text-sm text-red-500">*<?= $statusErr; ?> </small>
            
            <select id="statusSelection" name="status"
              class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
              <option value="" selected disabled>Status ...</option>
              <option value="online">online</option>
              <option value="offline">offline</option>
              <option value="under maintenance">under maintenance</option>
            </select>
          </label>
        </div>

        <div>
          <label class="flex flex-col gap-2 text-sm font-medium text-zinc-300">
            <small class="msg text-sm text-red-500">*<?= $locationErr; ?> </small>
            Location
            <select  name="location"
              class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-3 text-white outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
              <option value="" selected disabled>Select location...</option>
              <option value="1">YouCode Yousoufia</option>
              <option value="2">YouCode Safi</option>
              <option value="3">YouCode Nador</option>
            </select>
          </label>
        </div>

      </div>
    </fieldset>

    <span id="modalBtnsSpn" class="flex flex-col gap-3">

      <button id="addBtn" type="submit"
        class="w-full rounded-lg bg-black px-4 py-3 font-semibold text-white transition hover:bg-zinc-800 active:scale-[0.98]">
        Add
      </button>
      <a ></a>
      <a id="HiddBtn" href="./read.php"
        class="w-full rounded-lg bg-zinc-700 px-4 py-3 font-semibold text-zinc-200 transition hover:bg-zinc-500 active:scale-[0.98]">
        Hide 
      </a>
      <!-- <script>
        const hideBtn = document.getElementById('HiddBtn').addEventListener('click',() => {
          ticketModal.style.display = "none"
        })
      </script> -->

    </span>

  </form>
</section>
<?php 
$serialNumberValue = $_POST['serial_number'];
$nameValue = $_POST['name'];
$statusValue = $_POST['status'];
$locationValue = $_POST['location'];
// SQL query template
$sql = "INSERT INTO devices (serial_number, name, status, location_id) VALUES (? ,? ,? ,? )";
// Prepare the SQL query template with the conn for db
// function createData(){
  
// }
if ($stmt = $conn->prepare($sql)) {
  // Bind parameters
   $stmt->bind_param("sssi", 
   $serialNumberValue,
   $nameValue, 
   $statusValue, 
   $locationValue);
   // Set parameters and execute
   if($stmt->execute()){
    $_SESSION['addSuccessMsg'] = "Device added successfully";
   }else {
    $_SESSION['addFailedMsg'] = "Added falied : ". $stmt->error;
   }
  $stmt->close();
}else {
  $_SESSION["prepareError"] = $conn->error;
  $conn->close();
}
//Location  is a predefined HTTP response header.
header("Location: ". $_SERVER['PHP_SELF']);
exit();
//this holds the current page path
// header("Location: " . $_SERVER['PHP_SELF']);
?>
</body>
</html>