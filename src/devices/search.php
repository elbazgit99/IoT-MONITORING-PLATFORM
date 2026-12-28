<?php
require_once __DIR__ . '/../config/database.php';


$searchInput = trim($_POST['search'] ?? '');
$searchSql = "SELECT * FROM devices WHERE name LIKE ?";
$searchValue = "%".$searchInput."%";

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
mysqli_close($conn);
?>