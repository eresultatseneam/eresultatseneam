<?php
session_start();
header('Content-Type: application/json');

// Inclure la configuration de la base de données
include 'config.php';

// Récupération des données POST
$matricule = $_POST['matricule'] ?? '';
$filiere = $_POST['filiere'] ?? '';

// Validation des données
if (empty($matricule) || empty($filiere)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont obligatoires']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Vérification de l'existence de l'étudiant
    $query = "SELECT * FROM etudiants WHERE matricule = :matricule AND filiere = :filiere";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':matricule', $matricule);
    $stmt->bindParam(':filiere', $filiere);
    $stmt->execute();
    
    $etudiant = $stmt->fetch();
    
    if ($etudiant) {
        // Stocker les informations dans la session
        $_SESSION['etudiant_matricule'] = $etudiant['matricule'];
        $_SESSION['etudiant_filiere'] = $filiere;
        $_SESSION['etudiant_nom'] = $etudiant['nom'];
        $_SESSION['etudiant_prenom'] = $etudiant['prenom'];
        
        echo json_encode([
            'success' => true, 
            'message' => 'Connexion réussie',
            'etudiant' => [
                'nom' => $etudiant['nom'],
                'prenom' => $etudiant['prenom']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun étudiant trouvé avec ces informations']);
    }
} catch(PDOException $exception) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $exception->getMessage()]);
}
?>