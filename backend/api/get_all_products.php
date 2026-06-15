<?php
include_once './admin_auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../models/product.php';

$database = new Database();
$db = $database->getConnection();

$product = new Product($db);

$stmt = $product->read();
$num = $stmt->rowCount();

if($num > 0) {
    $products_arr = array();
    $products_arr["records"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $product_item = array(
            "id_march" => $id_march,
            "nom" => $nom,
            "description" => html_entity_decode($description),
            "pointure" => $pointure,
            "pu" => $pu,
            "qte" => $qte,
            "images" => array()
        );

        // Get images for the product
        $image_stmt = $product->getImages($id_march);
        while($image_row = $image_stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($image_row);
            $image_item = array(
                "id_image" => $id_image,
                "url" => $url,
                "couleur" => $couleur
            );
            array_push($product_item["images"], $image_item);
        }

        array_push($products_arr["records"], $product_item);
    }

    http_response_code(200);
    echo json_encode($products_arr);
} else {
    http_response_code(404);
    echo json_encode(
        array("message" => "No products found.")
    );
}
?>