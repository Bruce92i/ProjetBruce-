<?php
include_once '../config/database.php';
include_once '../models/payment.php';

$database = new Database();
$db = $database->getConnection();

$payment = new Payment($db);

if(isset($_POST['cpm_trans_id'])) {
    $transaction_id = $_POST['cpm_trans_id'];
    $payment_status = $_POST['cpm_payment_state'];


    if ($payment->updatePaymentStatus($transaction_id, $payment_status)) {

    } else {
   
    }
}
?>