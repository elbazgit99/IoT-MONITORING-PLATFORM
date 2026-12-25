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

    $locationsSql  = "SELECT DISTINCT locations.name AS location_name, devices.status AS device_status FROM locations JOIN devices ON locations.id = devices.location_id";
    $locationResult = mysqli_query($conn, $locationsSql);
    $locations = mysqli_fetch_all($locationResult, MYSQLI_ASSOC);
?>