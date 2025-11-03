<?php
header("Content-Type: application/json");
require_once "../model/connexion.php"; // Fichier de connexion à la base de données

// Récupérer les données JSON envoyées par AJAX
$data = json_decode(file_get_contents("php://input"), true);

// Vérifier si toutes les données sont présentes
if (isset($data["nom"], $data["prenom"], $data["sexe"], $data["tel"], $data["adresse"])) {
    $nom = htmlspecialchars($data["nom"]);
    $prenom = htmlspecialchars($data["prenom"]);
    $sexe = htmlspecialchars($data["sexe"]);
    $tel = htmlspecialchars($data["tel"]);
    $adresse = htmlspecialchars($data["adresse"]);

    // Requête d'insertion SQL
    $code=date("YmdHis"); 
    $sql = "INSERT INTO infirmier(code,nom, prenom, sexe, tel, adresse) VALUES (?,?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$code,$nom, $prenom, $sexe, $tel, $adresse])) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Erreur lors de l'insertion."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Données manquantes."]);
}

