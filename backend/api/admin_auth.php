<?php
session_start();


if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403); // Forbidden
    echo json_encode(array("message" => "Access denied. You must be an administrator to perform this action."));
    exit();
}
?>