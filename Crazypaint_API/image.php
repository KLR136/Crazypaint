<?php
header("Content-Type: application/json");
require_once "config.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":
        // GET /image.php?id=1
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM image WHERE id = :id");
            $stmt->execute([":id" => $_GET['id']]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $pdo->query("SELECT * FROM image");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case "POST":
        // POST JSON { "alt": "...", "difficulty": 2, "link": "http://..." }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("INSERT INTO image (alt, difficulty, link) VALUES (:alt, :difficulty, :link)");
        $stmt->execute([
            ":alt" => $data["alt"],
            ":difficulty" => $data["difficulty"],
            ":link" => $data["link"]
        ]);
        echo json_encode(["success" => true, "id" => $pdo->lastInsertId()]);
        break;

    case "PUT":
        // PUT JSON { "id": 1, "alt": "...", "difficulty": 3, "link": "..." }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("UPDATE image SET alt = :alt, difficulty = :difficulty, link = :link WHERE id = :id");
        $stmt->execute([
            ":alt" => $data["alt"],
            ":difficulty" => $data["difficulty"],
            ":link" => $data["link"],
            ":id" => $data["id"]
        ]);
        echo json_encode(["success" => true]);
        break;

    case "DELETE":
        // DELETE /image.php?id=1
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("DELETE FROM image WHERE id = :id");
            $stmt->execute([":id" => $_GET["id"]]);
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["error" => "ID requis"]);
        }
        break;

    default:
        echo json_encode(["error" => "Méthode non supportée"]);
}
?>
