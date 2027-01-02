<?php
    $DB_HOST = getenv("DB_HOST");
    $DB_USER = getenv("DB_USER");
    $DB_PASSWORD = getenv("DB_PASSWORD");
    $DB_NAME = getenv("DB_NAME");

    $conn = mysqli_connect(
        $DB_HOST,
        $DB_USER,
        $DB_PASSWORD,
        $DB_NAME
    );

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>