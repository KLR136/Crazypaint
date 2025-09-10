<?php
header("Content-Type: application/json");
require_once "config.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":
        // GET /scoreboard.php?id=1
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM scoreboard WHERE id = :id");
            $stmt->execute([":id" => $_GET['id']]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $pdo->query("SELECT * FROM scoreboard ORDER BY score DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case "POST":
        // POST JSON { "nickname": "John", "difficulty": 2, "score": 100 }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("INSERT INTO scoreboard (nickname, difficulty, score) VALUES (:nickname, :difficulty, :score)");
        $stmt->execute([
            ":nickname" => $data["nickname"],
            ":difficulty" => $data["difficulty"],
            ":score" => $data["score"]
        ]);
        echo json_encode(["success" => true, "id" => $pdo->lastInsertId()]);
        break;

    case "PUT":
        // PUT JSON { "id": 1, "nickname": "Jane", "difficulty": 3, "score": 200 }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("UPDATE scoreboard SET nickname = :nickname, difficulty = :difficulty, score = :score WHERE id = :id");
        $stmt->execute([
            ":nickname" => $data["nickname"],
            ":difficulty" => $data["difficulty"],
            ":score" => $data["score"],
            ":id" => $data["id"]
        ]);
        echo json_encode(["success" => true]);
        break;

    case "DELETE":
        // DELETE /scoreboard.php?id=1
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("DELETE FROM scoreboard WHERE id = :id");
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
