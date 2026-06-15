<?php
class User {
    private $conn;
    private $table_name = "Utilisateurs";

    public $id_user;
    public $nom_utilisateur;
    public $email;
    public $role;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    function login() {
        $query = "SELECT
                    id_user, nom_utilisateur, email, role, password
                FROM
                    " . $this->table_name . "
                WHERE
                    nom_utilisateur = :nom_utilisateur
                LIMIT
                    0,1";

        $stmt = $this->conn->prepare($query);

        $this->nom_utilisateur = htmlspecialchars(strip_tags($this->nom_utilisateur));
        $stmt->bindParam(':nom_utilisateur', $this->nom_utilisateur);

        $stmt->execute();
        return $stmt;
    }

  
    function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
}
?>