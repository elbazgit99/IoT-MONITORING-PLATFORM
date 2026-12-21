    
<?php

require_once __DIR__ . '/config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM locations");

    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h1>Locations from MySQL</h1>";

    foreach ($locations as $location) {
        echo "<p>" . htmlspecialchars($location['name']) . "</p>";
    }

} catch (PDOException $e) {
    echo "Query failed.";
}
