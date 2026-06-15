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

$id_march = isset($_POST['id_march']) ? $_POST['id_march'] : die();
$couleur = isset($_POST['couleur']) ? $_POST['couleur'] : '';

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $target_dir = "../../img/";
    $original_file_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $original_file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Vérifier si le fichier est une image réelle
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check === false) {
        http_response_code(400);
        echo json_encode(array("message" => "Le fichier n'est pas une image."));
        exit();
    }

    // Vérifier les extensions de fichier autorisées
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif") {
        http_response_code(400);
        echo json_encode(array("message" => "Seuls les fichiers JPG, JPEG, PNG et GIF sont autorisés."));
        exit();
    }

    // Déplacer le fichier téléchargé
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Ajouter l'image à la base de données
        $db_path = "img/" . $original_file_name;
        if ($product->addImage($id_march, $db_path, $couleur)) {
            http_response_code(201);
            echo json_encode(array("message" => "L'image a été téléchargée et ajoutée."));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Impossible d'ajouter l'image à la base de données."));
        }
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Une erreur s'est produite lors du téléchargement de votre fichier."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Aucun fichier n'a été téléchargé ou une erreur s'est produite."));
}
?>