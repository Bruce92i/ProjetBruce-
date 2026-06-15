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

if (!empty($data->id_march)) {
    $product->id_march = $data->id_march;

    try {
        if ($product->delete()) {
            http_response_code(200);
            echo json_encode(array("message" => "Product was deleted."));
        } else {
            http_response_code(503);
            $errorInfo = "";
           
            echo json_encode(array(
                "message" => "Unable to delete product.",
                "error" => $errorInfo
            ));
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(array(
            "message" => "Exception: Unable to delete product. Akuna Matata.",
            "error" => $e->getMessage()
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to delete product. Data is incomplete."));
}
?>