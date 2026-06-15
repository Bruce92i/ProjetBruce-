<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$orderId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($orderId <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "ID de commande manquant ou invalide."]);
    exit;
}

// Récupérer les infos de la commande + statut paiement
$query = "SELECT c.id_com, c.nom_client, c.telephone, c.email, c.adresse, c.date_commande,
                 IFNULL(p.libelle, 'Non payé') AS statut_paiement
          FROM Commandes c
          LEFT JOIN Paiements p ON c.id_com = p.id_com
          WHERE c.id_com = :id_com
          LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(':id_com', $orderId, PDO::PARAM_INT);
$stmt->execute();

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    http_response_code(404);
    echo json_encode(["message" => "Commande non trouvée."]);
    exit;
}

// Récupérer les produits de la commande
$queryItems = "SELECT dc.quantite, dc.prix_unitaire, m.nom
               FROM Details_commandes dc
               JOIN Marchandises m ON dc.id_march = m.id_march
               WHERE dc.id_com = :id_com";
$stmtItems = $db->prepare($queryItems);
$stmtItems->bindParam(':id_com', $orderId, PDO::PARAM_INT);
$stmtItems->execute();

$items = [];
while ($row = $stmtItems->fetch(PDO::FETCH_ASSOC)) {
    $items[] = [
        "nom" => $row['nom'],
        "quantite" => $row['quantite'],
        "prix_unitaire" => $row['prix_unitaire']
    ];
}

// Réponse finale
echo json_encode([
    "id_com" => $order['id_com'],
    "nom_client" => $order['nom_client'],
    "telephone" => $order['telephone'],
    "email" => $order['email'],
    "adresse" => $order['adresse'],
    "date_commande" => $order['date_commande'],
    "statut_paiement" => $order['statut_paiement'],
    "items" => $items
]);
?>