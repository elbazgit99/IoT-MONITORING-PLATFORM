<?php
require_once __DIR__ . '/../config/database.php';

$searchInput = trim($_POST['search'] ?? '');
$searchValue = "%".$searchInput."%";

$searchSql =  "SELECT devices.*, locations.name AS location_name,
               devices.serial_number AS serail_number
               FROM devices JOIN locations ON locations.id = devices.location_id
               WHERE devices.name LIKE ?";

$searchStmt = mysqli_prepare($conn, $searchSql);
mysqli_stmt_bind_param(
  $searchStmt,
  's',
  $searchValue
);
mysqli_stmt_execute($searchStmt);
$searchReasult = mysqli_stmt_get_result($searchStmt);
$search = mysqli_fetch_all($searchReasult, MYSQLI_ASSOC);
mysqli_stmt_close($searchStmt);
?>