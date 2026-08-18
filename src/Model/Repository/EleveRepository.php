<?php 

require_once dirname(__DIR__) . "/../Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Client.php";

class ClientRepository {

    public static function getAllClient(): array {
        $sql = "SELECT * FROM clients";
        $lignes = Database::query($sql, false);

        $clients = [];

        foreach ($lignes as $ligne) {
            $clients[] = new Client($ligne['id'], $ligne['nom'], $ligne['prenom'], $ligne['email'], $ligne['numero_telephone'], $ligne['limite_credit']);
        }

        return $clients; 
    }

    public static function saveClient(string $nom, string $prenom, string $email, string $numero_telephone, float $limite_credit): int {
        $sql = "INSERT INTO clients(nom, prenom, email, numero_telephone, limite_credit)
            VALUES (:nom, :prenom, :email, :numero_telephone, :limite_credit)";

        return Database::executeUpdate($sql, [
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':numero_telephone' => $numero_telephone,
            ':limite_credit' => $limite_credit
        ]);
    }

    public static function getNombreClient(): int {
        $sql = "SELECT COUNT(*) AS nombre FROM clients";
        $ligne = Database::query($sql);

        return (int) $ligne['nombre'];
    }
}
