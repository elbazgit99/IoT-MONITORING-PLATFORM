<?php
//remember that you separate that php files because of the header redirect error when i want to create device and the read contains HTML
//But HTTP headers must be sent before HTML output.
    require_once __DIR__ . '/../config/database.php';

    $sql = "SELECT devices.*, locations.name AS location_name, devices.serial_number AS serail_number FROM devices JOIN locations ON locations.id = devices.location_id";
    $result = mysqli_query($conn, $sql);
    // Because we want $devices to always start as an array, even if the database query fails or returns no results.
    // $devices = [];
    // MYSQLI_ASSOC is the second argument of mysqli_fetch_all():
    // Returns associative arrays, using column names as keys. Then access values using column names.
    $devices = mysqli_fetch_all($result, MYSQLI_ASSOC);



    $statusSql  = "SELECT DISTINCT devices.status AS device_status FROM devices";
    $statusResult = mysqli_query($conn, $statusSql);
    $statuses = mysqli_fetch_all($statusResult, MYSQLI_ASSOC);


    $locationSql = "SELECT DISTINCT name AS location_name FROM locations";
    $locationResult = mysqli_query($conn, $locationSql);
    $locations = mysqli_fetch_all($locationResult, MYSQLI_ASSOC);

    $onlineSql = "SELECT COUNT(*) AS online_devices FROM devices WHERE status = 'online'";
    $onlineResult = mysqli_query($conn,$onlineSql);
    $onlineRow = mysqli_fetch_assoc($onlineResult); //because we are looking for a single result


    $offlineSql = "SELECT COUNT(*) AS offline_devices FROM devices WHERE status = 'offline'";
    $offlineStmt = mysqli_prepare($conn, $offlineSql); //Here, PHP/MySQLi creates a prepared statement and allocates resources for it.
    mysqli_stmt_execute($offlineStmt);
    $onlineResult = mysqli_stmt_get_result($offlineStmt);
    $offlineRow = mysqli_fetch_assoc($onlineResult);
    mysqli_stmt_close($offlineStmt);

    $maintenanceSql = "SELECT COUNT(*) AS under_maintenance_devices FROM devices WHERE status = 'under maintenance' ";
    $maintenanceStmt = mysqli_prepare($conn, $maintenanceSql);
    mysqli_stmt_execute($maintenanceStmt);
    $maintenanceResult = mysqli_stmt_get_result($maintenanceStmt);
    $maintenanceRow = mysqli_fetch_assoc($maintenanceResult);
    mysqli_stmt_close($maintenanceStmt);


    // The purpose of mysqli_stmt_close($stmt) is to release the resources occupied by a prepared statement when you have finished using it.
?>