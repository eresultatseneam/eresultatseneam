// script.js - Version complète
document.addEventListener('DOMContentLoaded', function() {
    // Gestion du formulaire de consultation des résultats
    const resultForm = document.getElementById('result-form');
    if (resultForm) {
        resultForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const matricule = document.getElementById('matricule').value;
            const filiere = document.getElementById('filiere').value;
            
            if (!matricule || !filiere) {
                alert('Veuillez remplir tous les champs');
                return;
            }
            
            // Envoi des données au serveur
            fetch('connexion.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `matricule=${matricule}&filiere=${filiere}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Récupération des résultats
                    fetch('traitement-resultats.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            displayResults(data);
                        } else {
                            document.getElementById('results-container').innerHTML = 
                                '<p class="error">' + data.message + '</p>';
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        document.getElementById('results-container').innerHTML = 
                            '<p class="error">Erreur de chargement des résultats</p>';
                    });
                } else {
                    alert(data.message || 'Erreur de connexion');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur de connexion au serveur');
            });
        });
    }
    
    // Gestion du formulaire de connexion admin
    const adminForm = document.getElementById('admin-form');
    if (adminForm) {
        adminForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                alert('Veuillez remplir tous les champs');
                return;
            }
            
            // Envoi des données au serveur
            fetch('admin-login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `username=${username}&password=${password}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirection vers le panneau d'administration
                    window.location.href = 'admin-panel.html';
                } else {
                    document.getElementById('admin-message').innerHTML = 
                        '<p style="color: red;">' + data.message + '</p>';
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById('admin-message').innerHTML = 
                    '<p style="color: red;">Erreur de connexion au serveur</p>';
            });
        });
    }
    
    // Gestion des formulaires d'administration
    const formEtudiant = document.getElementById('form-etudiant');
    if (formEtudiant) {
        formEtudiant.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'ajouter_etudiant');
            
            fetch('traitement-admin.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('message-etudiant');
                if (data.success) {
                    messageDiv.innerHTML = `<p style="color: green;">${data.message}</p>`;
                    this.reset();
                } else {
                    messageDiv.innerHTML = `<p style="color: red;">${data.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById('message-etudiant').innerHTML = 
                    '<p style="color: red;">Erreur lors de l\'ajout</p>';
            });
        });
    }
    
    const formNotes = document.getElementById('form-notes');
    if (formNotes) {
        formNotes.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'ajouter_note');
            
            // Ajouter les crédits selon la matière
            const matiere = document.getElementById('matiere').value;
            const credits = getCreditsByMatiere(matiere);
            formData.append('credits', credits);
            
            fetch('traitement-admin.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('message-notes');
                if (data.success) {
                    messageDiv.innerHTML = `<p style="color: green;">${data.message}</p>`;
                    this.reset();
                } else {
                    messageDiv.innerHTML = `<p style="color: red;">${data.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById('message-notes').innerHTML = 
                    '<p style="color: red;">Erreur lors de l\'ajout</p>';
            });
        });
    }
    
    const formDecision = document.getElementById('form-decision');
    if (formDecision) {
        formDecision.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'ajouter_decision');
            
            fetch('traitement-admin.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('message-decision');
                if (data.success) {
                    messageDiv.innerHTML = `<p style="color: green;">${data.message}</p>`;
                    this.reset();
                } else {
                    messageDiv.innerHTML = `<p style="color: red;">${data.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById('message-decision').innerHTML = 
                    '<p style="color: red;">Erreur lors de l\'ajout</p>';
            });
        });
    }
});

// Fonction pour afficher les résultats
function displayResults(data) {
    const container = document.getElementById('results-container');
    let html = '';
    
    // Informations de l'étudiant
    html += `<div class="student-info">`;
    html += `<h3>Étudiant: ${data.etudiant.nom} ${data.etudiant.prenom}</h3>`;
    html += `<p><strong>Matricule:</strong> ${data.etudiant.matricule}</p>`;
    html += `<p><strong>Filière:</strong> ${data.etudiant.filiere}</p>`;
    html += `<p><strong>Année académique:</strong> ${data.annee_academique}</p>`;
    html += `</div>`;
    
    // Décision du jury avec couleur selon le statut
    let decisionClass = data.decision.toLowerCase();
    html += `<div class="decision ${decisionClass}">`;
    html += `<h3>Décision du jury : ${data.decision}</h3>`;
    if (data.moyenne_generale > 0) {
        html += `<p>Moyenne générale: ${data.moyenne_generale.toFixed(2)}/20</p>`;
    }
    if (data.session) {
        html += `<p>Session: ${data.session}</p>`;
    }
    html += `</div>`;
    
    // Tableau des notes par semestre
    const semestres = {};
    data.matieres.forEach(matiere => {
        if (!semestres[matiere.semestre]) {
            semestres[matiere.semestre] = [];
        }
        semestres[matiere.semestre].push(matiere);
    });
    
    for (const semestre in semestres) {
        html += `<h3 style="margin-top: 2rem; color: #333;">Semestre ${semestre}</h3>`;
        html += `<table class="results-table">`;
        html += `<thead><tr><th>Matière</th><th>Crédits</th><th>Note</th><th>Moyenne</th></tr></thead>`;
        html += `<tbody>`;
        
        semestres[semestre].forEach(matiere => {
            html += `<tr>`;
            html += `<td>${matiere.matiere}</td>`;
            html += `<td>${matiere.credits}</td>`;
            html += `<td>${matiere.note}/20</td>`;
            html += `<td>${matiere.moyenne}/20</td>`;
            html += `</tr>`;
        });
        
        html += `</tbody>`;
        html += `</table>`;
    }
    
    container.innerHTML = html;
}

// Fonction pour obtenir les crédits selon la matière
function getCreditsByMatiere(matiere) {
    const creditsMap = {
        'Mathématiques Appliquées': 5,
        'Algorithmique et Programmation': 4,
        'Économie Générale': 3,
        'Base de Données': 4,
        'Réseaux Informatiques': 3
    };
    return creditsMap[matiere] || 3;
}