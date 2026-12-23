<?php
require_once __DIR__ . '/../config/database.php';

$sql = "SELECT * FROM devices";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Devices</title>
</head>
<body>
    <h1>Devices List</h1>
    <ul class="grid gap-10" >  
        <?php
        $devices = mysqli_fetch_all($result, MYSQLI_ASSOC);
        //see the deference between MYSQL_ASSOC  AND ?????
        //count represents .length in js
        for ($i = 0; $i < count($devices); $i++) {
            echo "<li>";
            //htmlspecialchars for secure
            echo htmlspecialchars($devices[$i]['serial_number']) . "<br>";
            echo htmlspecialchars($devices[$i]['name']) ."<br>";
            echo htmlspecialchars($devices[$i]['status']) . "<br>";
            echo htmlspecialchars($devices[$i]['location_id']);
            echo "</li>";
        } 
        ?>
    </ul>
</body>
</html>
