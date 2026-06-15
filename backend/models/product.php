<?php
class Product {
    private $conn;
    private $table_name = "Marchandises";
    private $images_table_name = "Images";

    public $id_march;
    public $nom;
    public $description;
    public $pointure;
    public $pu;
    public $qte;
    public $id_user;

    public function __construct($db) {
        $this->conn = $db;
    }

    function create() {
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    nom=:nom, description=:description, pointure=:pointure, pu=:pu, qte=:qte, id_user=:id_user";

        $stmt = $this->conn->prepare($query);

        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->pointure = htmlspecialchars(strip_tags($this->pointure));
        $this->pu = htmlspecialchars(strip_tags($this->pu));
        $this->qte = htmlspecialchars(strip_tags($this->qte));
        $this->id_user = htmlspecialchars(strip_tags($this->id_user));

        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":pointure", $this->pointure);
        $stmt->bindParam(":pu", $this->pu);
        $stmt->bindParam(":qte", $this->qte);
        $stmt->bindParam(":id_user", $this->id_user);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function read() {
        $query = "SELECT
                    m.id_march, m.nom, m.description, m.pointure, m.pu, m.qte
                FROM
                    " . $this->table_name . " m
                WHERE
                    m.etat = 'active'
                ORDER BY
                    m.nom ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    function getImages($id_march) {
        $query = "SELECT
                    i.id_image, i.url, i.couleur
                FROM
                    " . $this->images_table_name . " i
                WHERE
                    i.id_march = ?
                ORDER BY
                    i.id_image ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id_march);
        $stmt->execute();
        return $stmt;
    }

    function update() {
        $query = "UPDATE
                    " . $this->table_name . "
                SET
                    nom = :nom,
                    description = :description,
                    pointure = :pointure,
                    pu = :pu,
                    qte = :qte
                WHERE
                    id_march = :id_march";

        $stmt = $this->conn->prepare($query);

        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->pointure = htmlspecialchars(strip_tags($this->pointure));
        $this->pu = htmlspecialchars(strip_tags($this->pu));
        $this->qte = htmlspecialchars(strip_tags($this->qte));
        $this->id_march = htmlspecialchars(strip_tags($this->id_march));

        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':pointure', $this->pointure);
        $stmt->bindParam(':pu', $this->pu);
        $stmt->bindParam(':qte', $this->qte);
        $stmt->bindParam(':id_march', $this->id_march);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    function delete() {
        $query = "UPDATE " . $this->table_name . " SET etat = 'desactive' WHERE id_march = ?";
        $stmt = $this->conn->prepare($query);
        $this->id_march = htmlspecialchars(strip_tags($this->id_march));
        $stmt->bindParam(1, $this->id_march);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function addImage($id_march, $url, $couleur) {
        $query = "INSERT INTO " . $this->images_table_name . " (id_march, url, couleur) VALUES (:id_march, :url, :couleur)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id_march", $id_march);
        $stmt->bindParam(":url", $url);
        $stmt->bindParam(":couleur", $couleur);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function deleteImage($id_image) {
        $query = "DELETE FROM " . $this->images_table_name . " WHERE id_image = :id_image";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id_image", $id_image);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>