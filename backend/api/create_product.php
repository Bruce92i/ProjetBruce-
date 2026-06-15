<?php
include_once './admin_auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->nom) &&
    !empty($data->description) &&
    !empty($data->pointure) &&
    !empty($data->pu) &&
    !empty($data->qte)
) {
    $product->nom = $data->nom;
    $product->description = $data->description;
    $product->pointure = $data->pointure;
    $product->pu = $data->pu;
    $product->qte = $data->qte;
    $product->id_user = $_SESSION['user_id']; // Assign the logged-in user

    if ($product->create()) {
        http_response_code(201);
        echo json_encode(array("message" => "Product was created.","success" => true, "id_march" => $db->lastInsertId()));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create product."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create product. Data is incomplete."));
}
?>