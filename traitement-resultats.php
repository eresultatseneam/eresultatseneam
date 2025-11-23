<?php
session_start();
header('Content-Type: application/json');

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['etudiant_matricule']) || !isset($_SESSION['etudiant_filiere'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié']);
    exit;
}

$matricule = $_SESSION['etudiant_matricule'];
$filiere = $_SESSION['etudiant_filiere'];

// Inclure la configuration de la base de données
include 'config.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupération des informations de l'étudiant
    $query_etudiant = "SELECT * FROM etudiants WHERE matricule = :matricule";
    $stmt_etudiant = $db->prepare($query_etudiant);
    $stmt_etudiant->bindParam(':matricule', $matricule);
    $stmt_etudiant->execute();
    $etudiant = $stmt_etudiant->fetch();
    
    // Récupération des notes de l'étudiant
    $query_notes = "SELECT matiere, credits, note, moyenne, semestre
                    FROM notes 
                    WHERE matricule = :matricule
                    ORDER BY semestre, matiere";
    
    $stmt_notes = $db->prepare($query_notes);
    $stmt_notes->bindParam(':matricule', $matricule);
    $stmt_notes->execute();
    $notes = $stmt_notes->fetchAll();
    
    // Récupération de la décision du jury
    $query_decision = "SELECT decision, moyenne_generale, session, annee_academique
                       FROM decisions 
                       WHERE matricule = :matricule";
    
    $stmt_decision = $db->prepare($query_decision);
    $stmt_decision->bindParam(':matricule', $matricule);
    $stmt_decision->execute();
    $decision = $stmt_decision->fetch();
    
    if ($notes) {
        $response = [
            'success' => true,
            'etudiant' => [
                'matricule' => $etudiant['matricule'],
                'nom' => $etudiant['nom'],
                'prenom' => $etudiant['prenom'],
                'filiere' => $etudiant['filiere']
            ],
            'decision' => $decision ? $decision['decision'] : 'Non délibéré',
            'moyenne_generale' => $decision ? $decision['moyenne_generale'] : 0,
            'session' => $decision ? $decision['session'] : '',
            'annee_academique' => $decision ? $decision['annee_academique'] : '',
            'matieres' => $notes
        ];
        
        echo json_encode($response);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun résultat trouvé pour cet étudiant']);
    }
} catch(PDOException $exception) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $exception->getMessage()]);
}
?>