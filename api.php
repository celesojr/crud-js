<?php
include("db.php");  
header("content-type: application/json");

$method = $_SERVER["REQUEST_METHOD"];
$input = file_get_contents("php://input");


switch ($method) {
    case "GET":
        getFruta($pdo);
        break;

        default:
        echo json_encode(["message" => "Erro"]);
        break;
    }

    function getFruta($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM frutas");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($result);
    }


    ?>