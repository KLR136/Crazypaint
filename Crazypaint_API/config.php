<?php
$host = "mysql-nathancampanini2025.alwaysdata.net";
$dbname = "nathancampanini2025_crazypaint";
$username = "429556_nathan";
$password = "Crazypaint2025";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die(json_encode(["error" => "Erreur de connexion : " . $e->getMessage()]));
}
