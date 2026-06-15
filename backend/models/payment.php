<?php
class Payment {
    private $conn;
    private $table_name = "Paiements";

    public $id_pay;
    public $libelle;
    public $date_paiement;
    public $montant;
    public $id_com;

    public function __construct($db) {
        $this->conn = $db;
    }

    function updatePaymentStatus($transaction_id, $status) {
        $query = "UPDATE " . $this->table_name . " p
                JOIN Commandes c ON p.id_com = c.id_com
                SET p.libelle = :status
                WHERE c.transaction_id = :transaction_id";

        $stmt = $this->conn->prepare($query);

        $status = htmlspecialchars(strip_tags($status));
        $transaction_id = htmlspecialchars(strip_tags($transaction_id));

        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':transaction_id', $transaction_id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>