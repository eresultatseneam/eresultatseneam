<?php
// test-db.php
include 'config.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<h1>Test de connexion à la base de données</h1>";
    
    // Test de lecture des étudiants
    $query = "SELECT COUNT(*) as total FROM etudiants";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch();
    
    echo "<p style='color: green;'>✅ Connexion à la base de données réussie!</p>";
    echo "<p>Nombre d'étudiants dans la base : " . $result['total'] . "</p>";
    
    // Test des filières
    $query = "SELECT * FROM filieres";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $filieres = $stmt->fetchAll();
    
    echo "<h3>Filières :</h3>";
    echo "<ul>";
    foreach($filieres as $filiere) {
        echo "<li>" . $filiere['code'] . " : " . $filiere['nom_complet'] . "</li>";
    }
    echo "</ul>";
    
    // Test des étudiants
    $query = "SELECT * FROM etudiants LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $etudiants = $stmt->fetchAll();
    
    echo "<h3>Étudiants (5 premiers) :</h3>";
    echo "<ul>";
    foreach($etudiants as $etudiant) {
        echo "<li>" . $etudiant['matricule'] . " - " . $etudiant['nom'] . " " . $etudiant['prenom'] . " (" . $etudiant['filiere'] . ")</li>";
    }
    echo "</ul>";
    
} catch(PDOException $exception) {
    echo "<p style='color: red;'>❌ Erreur: " . $exception->getMessage() . "</p>";
}
?>