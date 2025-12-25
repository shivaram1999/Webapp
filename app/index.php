<?php
$host = "db";
$dbname = "testdb";
$user = "testuser";
$pass = "testpass";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    echo "<h2>Connected to MySQL successfully!</h2>";

    $stmt = $pdo->query("SELECT NOW()");
    echo "Database Time: " . $stmt->fetchColumn();

} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage();
}
?>

