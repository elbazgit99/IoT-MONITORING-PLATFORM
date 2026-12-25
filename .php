<?php
// require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/src/devices/read.php';

$sql = "SELECT * FROM devices";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Devices</title>
</head>
<body>

    <h1>Devices</h1>

    <?php while ($device = mysqli_fetch_assoc($result)) { ?>

        <div>
            <p><?= htmlspecialchars($device['name']) ?></p>

            <p><?= htmlspecialchars($device['serial_number']) ?></p>

            <form action="delete.php" method="POST">
                <input
                    type="hidden"
                    name="serial_number"
                    value="<?= htmlspecialchars($device['serial_number']) ?>"
                >

                <button type="submit">Delete</button>
            </form>
        </div>

    <?php } ?>

</body>
</html>




<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $serial_number = $_POST['serial_number'] ?? '';

    $sql = "DELETE FROM devices WHERE serial_number = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $serial_number);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header("Location: ./read.php");
    exit();
}

?>