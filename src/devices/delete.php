<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

// It works like this:
// - If $_POST['serial_number'] exists and isn't null, use its value.
// - Otherwise, use an empty string ('').

// ??	Provides a fallback if the value is missing or null.
// isset()	Checks whether a variable exists and isn't null.
// empty()	Checks whether a value is empty or false-like.

// Remember: POST checks the request method; isset($_POST['deleteBtn']) checks whether a particular submitted field exists.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $serial_to_delete = $_POST['deleted_serial_number'] ?? '';
  echo "<pre>";
  var_dump($_POST['deleted_serial_number']);
  var_dump($serial_to_delete);
  echo "</pre>";
  $deleteSql = "DELETE FROM devices WHERE serial_number = ?";
  $stmt = mysqli_prepare($conn, $deleteSql);
  mysqli_stmt_bind_param($stmt, "s", $serial_to_delete);

  if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
      setSessionMsg('SUCCESS_DELETION','Device deleted Successfuly');
      header("Location:read.php");
      exit();
    }else {
      echo "no matching devices found";
    }

  }else {
    echo "delete failed" . mysqli_stmt_error($stmt);
  }
  mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>;