<?php
header("Content-Type: application/json");
include "db.php";

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        if (isset($_GET["id"])) {
            $query = $dbobj->prepare("SELECT * FROM produkte WHERE id = ?");
            $query->execute([$_GET["id"]]);
            echo json_encode($query->fetchAll(PDO::FETCH_ASSOC));
        } else {
            $query = $dbobj->query("SELECT * FROM produkte");
            echo json_encode($query->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case "POST":
        $datei     = file_get_contents("php://input");
        $jsondatei = json_decode($datei, true);
        $query = $dbobj->prepare("INSERT INTO produkte (name, preis, beschreibung) VALUES (?, ?, ?)");
        $query->execute([$jsondatei['name'], $jsondatei['preis'], $jsondatei['beschreibung']]);
        echo json_encode(["nachricht" => "Produkt wurde erstellt!"]);
        break;

    case "PUT":
        $datei     = file_get_contents("php://input");
        $jsondatei = json_decode($datei, true);
        $query = $dbobj->prepare("UPDATE produkte SET name=?, preis=?, beschreibung=? WHERE id=?");
        $query->execute([$jsondatei['name'], $jsondatei['preis'], $jsondatei['beschreibung'], $jsondatei['id']]);
        echo json_encode(["nachricht" => "Produkt wurde aktualisiert!"]);
        break;

    case "DELETE":
        $datei     = file_get_contents("php://input");
        $jsondatei = json_decode($datei, true);
        $query = $dbobj->prepare("DELETE FROM produkte WHERE id=?");
        $query->execute([$jsondatei['id']]);
        echo json_encode(["nachricht" => "Produkt wurde gelöscht!"]);
        break;
}