<?php
session_start();
header('Content-Type: application/json');

// Vérifier si l'administrateur est connecté
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit;
}

include 'config.php';

$action = $_POST['action'] ?? '';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    switch($action) {
        case 'ajouter_etudiant':
            $matricule = $_POST['matricule'] ?? '';
            $nom = $_POST['nom'] ?? '';
            $prenom = $_POST['prenom'] ?? '';
            $filiere = $_POST['filiere'] ?? '';
            $annee_academique = $_POST['annee_academique'] ?? '';
            
            $query = "INSERT INTO etudiants (matricule, nom, prenom, filiere, annee_academique) 
                      VALUES (:matricule, :nom, :prenom, :filiere, :annee_academique)";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':matricule', $matricule);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':filiere', $filiere);
            $stmt->bindParam(':annee_academique', $annee_academique);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Étudiant ajouté avec succès']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout']);
            }
            break;
            
        case 'ajouter_note':
            $matricule = $_POST['matricule'] ?? '';
            $matiere = $_POST['matiere'] ?? '';
            $credits = $_POST['credits'] ?? '';
            $note = $_POST['note'] ?? '';
            $moyenne = $_POST['moyenne'] ?? '';
            $semestre = $_POST['semestre'] ?? '';
            $annee_academique = $_POST['annee_academique'] ?? '';
            
            $query = "INSERT INTO notes (matricule, matiere, credits, note, moyenne, semestre, annee_academique) 
                      VALUES (:matricule, :matiere, :credits, :note, :moyenne, :semestre, :annee_academique)
                      ON DUPLICATE KEY UPDATE note = :note_update, moyenne = :moyenne_update";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':matricule', $matricule);
            $stmt->bindParam(':matiere', $matiere);
            $stmt->bindParam(':credits', $credits);
            $stmt->bindParam(':note', $note);
            $stmt->bindParam(':moyenne', $moyenne);
            $stmt->bindParam(':semestre', $semestre);
            $stmt->bindParam(':annee_academique', $annee_academique);
            $stmt->bindParam(':note_update', $note);
            $stmt->bindParam(':moyenne_update', $moyenne);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Note ajoutée avec succès']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de la note']);
            }
            break;
            
        case 'ajouter_decision':
            $matricule = $_POST['matricule'] ?? '';
            $filiere = $_POST['filiere'] ?? '';
            $decision = $_POST['decision'] ?? '';
            $moyenne_generale = $_POST['moyenne_generale'] ?? '';
            $annee_academique = $_POST['annee_academique'] ?? '';
            $session = $_POST['session'] ?? '';
            
            $query = "INSERT INTO decisions (matricule, filiere, decision, moyenne_generale, annee_academique, session) 
                      VALUES (:matricule, :filiere, :decision, :moyenne_generale, :annee_academique, :session)
                      ON DUPLICATE KEY UPDATE decision = :decision_update, moyenne_generale = :moyenne_generale_update";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':matricule', $matricule);
            $stmt->bindParam(':filiere', $filiere);
            $stmt->bindParam(':decision', $decision);
            $stmt->bindParam(':moyenne_generale', $moyenne_generale);
            $stmt->bindParam(':annee_academique', $annee_academique);
            $stmt->bindParam(':session', $session);
            $stmt->bindParam(':decision_update', $decision);
            $stmt->bindParam(':moyenne_generale_update', $moyenne_generale);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Décision ajoutée avec succès']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de la décision']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
    }
} catch(PDOException $exception) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $exception->getMessage()]);
}
?>