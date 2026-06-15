<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/commande.php';

$database = new Database();
$db = $database->getConnection();

$commande = new Commande($db);

$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->nom_client) &&
    !empty($data->telephone) &&
    !empty($data->email) &&
    !empty($data->adresse) &&
    !empty($data->cart)
) {
    $commande->nom_client = $data->nom_client;
    $commande->telephone = $data->telephone;
    $commande->email = $data->email;
    $commande->adresse = $data->adresse;
    $commande->id_user = 1;

    $commande_id = $commande->create();

    if ($commande_id) {

        foreach ($data->cart as $item) {
            $commande->addOrderItem($commande_id, $item->id_march, $item->quantity, $item->pu);
        }

        // Integration CinetPay 
        $cinetpay_data = array(
            "apikey" => "11582880966859d22d8b96a2.55403328", // Clé de mon API CinetPay
            "site_id" => "105899423",
            "transaction_id" => "BRUCE" . time(),
            "amount" => $data->amount,
            "currency" => "CDF",
            "description" => "Achat de produits sur BrucePower",
            "notify_url" => "http://localhost/backend/api/notify.php",
            "return_url" => "http://localhost/index.html",
            "channels" => "ALL",
            "customer_name" => $data->nom_client,
            "customer_surname" => "",
            "customer_email" => $data->email,
            "customer_phone_number" => $data->telephone,
            "customer_address" => $data->adresse,
            "customer_city" => "Kinshasa",
            "customer_country" => "CD",
            "customer_state" => "CD",
            "customer_zip_code" => "012"
        );

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api-checkout.cinetpay.com/v2/payment',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_SSL_VERIFYPEER => false, // Disable SSL verification for local development
            CURLOPT_SSL_VERIFYHOST => false, // Disable SSL verification for local development
            CURLOPT_POSTFIELDS => json_encode($cinetpay_data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            http_response_code(503);
            echo json_encode(array("message" => "cURL Error #: " . $err));
        } else {
            $cinetpay_response = json_decode($response, true);
            if (isset($cinetpay_response["code"]) && $cinetpay_response["code"] == "201") {
                // Add payment to database
                $commande->addPayment($commande_id, "CinetPay", $data->amount);
                
                // Send back the payment URL to the frontend
                http_response_code(200);
                echo json_encode(array(
                    "success" => true,
                    "payment_url" => $cinetpay_response['data']['payment_url']
                ));

            } else {
                $errorMessage = isset($cinetpay_response["description"]) ? $cinetpay_response["description"] : "Unknown CinetPay Error";
                if (isset($cinetpay_response["message"])) {
                    $errorMessage = $cinetpay_response["message"];
                }
                http_response_code(503);
                echo json_encode(array("message" => "CinetPay Error: " . $errorMessage));
            }
        }
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "Unable to create order."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Unable to create order. Data is incomplete."));
}
?>
