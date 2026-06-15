<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/user.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

$user->nom_utilisateur = $data->username;
$user->password = $data->password;

$stmt = $user->login();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    extract($row);

    if (password_verify($data->password, $password)) {
        $_SESSION['user_id'] = $id_user;
        $_SESSION['user_role'] = $role;
        echo json_encode(array("success" => true, "message" => "Login successful."));
    } else {
        echo json_encode(array("success" => false, "message" => "Invalid password."));
    }
} else {
    echo json_encode(array("success" => false, "message" => "Invalid username."));
}
?>