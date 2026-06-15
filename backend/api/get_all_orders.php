<?php
include_once './admin_auth.php';
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../models/commande.php';

$database = new Database();
$db = $database->getConnection();

$commande = new Commande($db);

$stmt = $commande->readAll();
$num = $stmt->rowCount();
// 
if($num > 0) {
    $orders_arr = array();
    $orders_arr["records"] = array();


    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);
        $order_item = array(
            "id_com" => $id_com,
            "nom_client" => $nom_client,
            "telephone" => $telephone,
            "email" => $email,
            "adresse" => $adresse,
            "date_commande" => $date_commande,
            "statut_paiement" => $statut_paiement,

        );
        array_push($orders_arr["records"], $order_item);
    }

    http_response_code(200);
    echo json_encode($orders_arr);
} else {
    http_response_code(404);
    echo json_encode(
        array("message" => "No orders found.")
    );
}
?>