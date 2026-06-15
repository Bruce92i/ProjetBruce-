<?php
include_once './admin_auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';
include_once '../models/product.php';

$database = new Database();
$db = $database->getConnection();
$product = new Product($db);

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id_image)) {
  

    if ($product->deleteImage($data->id_image)) {
        http_response_code(200);
        echo json_encode(array("message" => "L'image a été supprimée."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Impossible de supprimer l'image."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "ID d'image manquant."));
}
?>