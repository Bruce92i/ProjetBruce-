<?php
class Commande {
    private $conn;
    private $orders_table = "Commandes";
    private $order_details_table = "Details_commandes";
    private $payments_table = "Paiements";

    public $id_com;
    public $nom_client;
    public $telephone;
    public $email;
    public $adresse;
    public $date_commande;
    public $id_user;
    public $statut_paiement;

    public function __construct($db) {
        $this->conn = $db;
    }

    function create() {
        $query = "INSERT INTO " . $this->orders_table . "
                SET
                    nom_client=:nom_client, telephone=:telephone, email=:email, adresse=:adresse, date_commande=:date_commande, id_user=:id_user";

        $stmt = $this->conn->prepare($query);

        $this->nom_client = htmlspecialchars(strip_tags($this->nom_client));
        $this->telephone = htmlspecialchars(strip_tags($this->telephone));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->adresse = htmlspecialchars(strip_tags($this->adresse));
        $this->date_commande = date('Y-m-d H:i:s');
        $this->id_user = htmlspecialchars(strip_tags($this->id_user));

        $stmt->bindParam(":nom_client", $this->nom_client);
        $stmt->bindParam(":telephone", $this->telephone);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":adresse", $this->adresse);
        $stmt->bindParam(":date_commande", $this->date_commande);
        $stmt->bindParam(":id_user", $this->id_user);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    function addOrderItem($order_id, $product_id, $quantity, $price) {
        $query = "INSERT INTO " . $this->order_details_table . "
                SET
                    id_com=:id_com, id_march=:id_march, quantite=:quantite, prix_unitaire=:prix_unitaire";

        $stmt = $this->conn->prepare($query);

        $order_id = htmlspecialchars(strip_tags($order_id));
        $product_id = htmlspecialchars(strip_tags($product_id));
        $quantity = htmlspecialchars(strip_tags($quantity));
        $price = htmlspecialchars(strip_tags($price));

        $stmt->bindParam(":id_com", $order_id);
        $stmt->bindParam(":id_march", $product_id);
        $stmt->bindParam(":quantite", $quantity);
        $stmt->bindParam(":prix_unitaire", $price);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function addPayment($order_id, $payment_method, $amount) {
        $query = "INSERT INTO " . $this->payments_table . "
                SET
                    id_com=:id_com, libelle=:libelle, date_paiement=:date_paiement, montant=:montant";

        $stmt = $this->conn->prepare($query);

        $order_id = htmlspecialchars(strip_tags($order_id));
        $payment_method = htmlspecialchars(strip_tags($payment_method));
        $payment_date = date('Y-m-d');
        $amount = htmlspecialchars(strip_tags($amount));

        $stmt->bindParam(":id_com", $order_id);
        $stmt->bindParam(":libelle", $payment_method);
        $stmt->bindParam(":date_paiement", $payment_date);
        $stmt->bindParam(":montant", $amount);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function readAll() {
        $query = "SELECT
                    c.id_com, c.nom_client, c.telephone, c.email, c.adresse, c.date_commande,

                    IF(p.libelle IS NOT NULL,'Payé', 'Non payé') AS statut_paiement
                FROM
                    " . $this->orders_table . " c
                LEFT JOIN
                    " . $this->payments_table . " p ON c.id_com = p.id_com
                ORDER BY
                    c.date_commande DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>