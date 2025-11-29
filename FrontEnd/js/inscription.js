/**
 * Script de gestion du formulaire d'inscription AEEJ
 * 
 * Ce script gère :
 * - La validation des champs du formulaire
 * - Le remplissage dynamique des années
 * - La préparation des données pour l'envoi à la base de données
 * - L'affichage des messages de succès/erreur
 */

// Attendre que le DOM soit complètement chargé
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialisation : remplir les années dans le select
    initialiserAnnees();
    
    // Gestion de la soumission du formulaire
    const formulaire = document.getElementById('formulaire-inscription');
    if (formulaire) {
        formulaire.addEventListener('submit', gererSoumission);
    }
    
    // Validation en temps réel des champs
    ajouterValidationTempsReel();
});

/**
 * Initialise la liste des années dans le select "Année d'inscription"
 * Génère les années de 2020 à l'année actuelle + 1
 */
function initialiserAnnees() {
    const selectAnnee = document.getElementById('annee_inscription');
    if (!selectAnnee) return;
    
    const anneeActuelle = new Date().getFullYear();
    const anneeDebut = 2020; // Année de début (vous pouvez la modifier)
    const anneeFin = anneeActuelle + 1; // Jusqu'à l'année prochaine
    
    // Vider le select (garder seulement l'option par défaut)
    selectAnnee.innerHTML = '<option value="">Sélectionnez l\'année</option>';
    
    // Ajouter les années de la plus récente à la plus ancienne
    for (let annee = anneeFin; annee >= anneeDebut; annee--) {
        const option = document.createElement('option');
        option.value = annee;
        option.textContent = annee;
        selectAnnee.appendChild(option);
    }
}

/**
 * Gère la soumission du formulaire
 * Valide les données et les prépare pour l'envoi à la base de données
 */
function gererSoumission(event) {
    event.preventDefault(); // Empêcher le rechargement de la page
    
    // Récupérer les éléments du formulaire
    const formulaire = event.target;
    const btnSubmit = document.getElementById('btn-submit');
    const btnText = document.getElementById('btn-text');
    const btnLoading = document.getElementById('btn-loading');
    const messageDiv = document.getElementById('message');
    
    // Valider le formulaire
    if (!validerFormulaire()) {
        afficherMessage('Veuillez corriger les erreurs dans le formulaire.', 'error');
        return;
    }
    
    // Afficher l'état de chargement
    btnSubmit.disabled = true;
    btnText.classList.add('hidden');
    btnLoading.classList.remove('hidden');
    messageDiv.classList.add('hidden');
    
    // Récupérer les données du formulaire
    const donneesFormulaire = recupererDonneesFormulaire();
    
    // Afficher les données dans la console (pour le débogage)
    console.log('Données du formulaire:', donneesFormulaire);
    
    // Simuler un délai d'envoi (à remplacer par un appel API réel)
    setTimeout(() => {
        // ICI : Vous pouvez envoyer les données à votre backend/API
        // Exemple avec fetch :
        // envoyerDonneesAPI(donneesFormulaire);
        
        // Pour l'instant, on simule un succès
        afficherMessage('Inscription réussie ! Vos données ont été enregistrées.', 'success');
        
        // Réinitialiser le formulaire après 2 secondes
        setTimeout(() => {
            formulaire.reset();
            btnSubmit.disabled = false;
            btnText.classList.remove('hidden');
            btnLoading.classList.add('hidden');
        }, 2000);
        
    }, 1500);
}

/**
 * Récupère toutes les données du formulaire dans un objet
 * Cet objet est prêt à être envoyé à une base de données
 * 
 * @returns {Object} Objet contenant toutes les données du formulaire
 */
function recupererDonneesFormulaire() {
    return {
        matricule: document.getElementById('matricule').value.trim(),
        nom: document.getElementById('nom').value.trim(),
        prenom: document.getElementById('prenom').value.trim(),
        sexe: document.getElementById('sexe').value,
        departement: document.getElementById('departement').value,
        annee_inscription: document.getElementById('annee_inscription').value,
        nationalite: document.getElementById('nationalite').value,
        date_creation: new Date().toISOString() // Date d'enregistrement automatique
    };
}

/**
 * Valide tous les champs du formulaire
 * 
 * @returns {boolean} true si le formulaire est valide, false sinon
 */
function validerFormulaire() {
    let estValide = true;
    
    // Valider le matricule (doit contenir au moins 3 caractères)
    const matricule = document.getElementById('matricule').value.trim();
    if (matricule.length < 3) {
        afficherErreurChamp('matricule', 'Le matricule doit contenir au moins 3 caractères');
        estValide = false;
    } else {
        retirerErreurChamp('matricule');
    }
    
    // Valider le nom (doit contenir au moins 2 caractères, seulement des lettres)
    const nom = document.getElementById('nom').value.trim();
    if (nom.length < 2 || !/^[a-zA-ZÀ-ÿ\s-]+$/.test(nom)) {
        afficherErreurChamp('nom', 'Le nom doit contenir au moins 2 caractères (lettres uniquement)');
        estValide = false;
    } else {
        retirerErreurChamp('nom');
    }
    
    // Valider le prénom (doit contenir au moins 2 caractères, seulement des lettres)
    const prenom = document.getElementById('prenom').value.trim();
    if (prenom.length < 2 || !/^[a-zA-ZÀ-ÿ\s-]+$/.test(prenom)) {
        afficherErreurChamp('prenom', 'Le prénom doit contenir au moins 2 caractères (lettres uniquement)');
        estValide = false;
    } else {
        retirerErreurChamp('prenom');
    }
    
    // Valider le sexe
    const sexe = document.getElementById('sexe').value;
    if (!sexe) {
        afficherErreurChamp('sexe', 'Veuillez sélectionner votre sexe');
        estValide = false;
    } else {
        retirerErreurChamp('sexe');
    }
    
    // Valider le département
    const departement = document.getElementById('departement').value;
    if (!departement) {
        afficherErreurChamp('departement', 'Veuillez sélectionner votre département');
        estValide = false;
    } else {
        retirerErreurChamp('departement');
    }
    
    // Valider l'année d'inscription
    const anneeInscription = document.getElementById('annee_inscription').value;
    if (!anneeInscription) {
        afficherErreurChamp('annee_inscription', 'Veuillez sélectionner l\'année d\'inscription');
        estValide = false;
    } else {
        retirerErreurChamp('annee_inscription');
    }
    
    // Valider la nationalité
    const nationalite = document.getElementById('nationalite').value;
    if (!nationalite) {
        afficherErreurChamp('nationalite', 'Veuillez sélectionner votre nationalité');
        estValide = false;
    } else {
        retirerErreurChamp('nationalite');
    }
    
    return estValide;
}

/**
 * Affiche un message d'erreur pour un champ spécifique
 * 
 * @param {string} champId - L'ID du champ
 * @param {string} message - Le message d'erreur à afficher
 */
function afficherErreurChamp(champId, message) {
    const champ = document.getElementById(champId);
    if (!champ) return;
    
    // Ajouter une classe d'erreur au champ
    champ.classList.add('border-red-500', 'ring-2', 'ring-red-200');
    champ.classList.remove('border-gray-300');
    
    // Supprimer l'ancien message d'erreur s'il existe
    const ancienMessage = champ.parentElement.querySelector('.message-erreur');
    if (ancienMessage) {
        ancienMessage.remove();
    }
    
    // Créer et afficher le nouveau message d'erreur
    const messageErreur = document.createElement('p');
    messageErreur.className = 'message-erreur text-red-500 text-xs mt-1';
    messageErreur.textContent = message;
    champ.parentElement.appendChild(messageErreur);
}

/**
 * Retire le message d'erreur d'un champ
 * 
 * @param {string} champId - L'ID du champ
 */
function retirerErreurChamp(champId) {
    const champ = document.getElementById(champId);
    if (!champ) return;
    
    // Retirer les classes d'erreur
    champ.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
    champ.classList.add('border-gray-300');
    
    // Supprimer le message d'erreur
    const messageErreur = champ.parentElement.querySelector('.message-erreur');
    if (messageErreur) {
        messageErreur.remove();
    }
}

/**
 * Affiche un message de succès ou d'erreur général
 * 
 * @param {string} message - Le message à afficher
 * @param {string} type - Le type de message ('success' ou 'error')
 */
function afficherMessage(message, type) {
    const messageDiv = document.getElementById('message');
    if (!messageDiv) return;
    
    // Retirer les classes précédentes
    messageDiv.classList.remove('hidden', 'bg-green-100', 'text-green-700', 'border-green-400', 
                                 'bg-red-100', 'text-red-700', 'border-red-400');
    
    // Ajouter les classes appropriées selon le type
    if (type === 'success') {
        messageDiv.classList.add('bg-green-100', 'text-green-700', 'border', 'border-green-400');
        messageDiv.innerHTML = `<p class="font-semibold">✓ ${message}</p>`;
    } else {
        messageDiv.classList.add('bg-red-100', 'text-red-700', 'border', 'border-red-400');
        messageDiv.innerHTML = `<p class="font-semibold">✗ ${message}</p>`;
    }
    
    messageDiv.classList.remove('hidden');
    
    // Faire défiler jusqu'au message
    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

/**
 * Ajoute la validation en temps réel aux champs du formulaire
 * Les erreurs sont affichées lorsque l'utilisateur quitte un champ
 */
function ajouterValidationTempsReel() {
    const champs = ['matricule', 'nom', 'prenom', 'sexe', 'departement', 'annee_inscription', 'nationalite'];
    
    champs.forEach(champId => {
        const champ = document.getElementById(champId);
        if (champ) {
            // Valider quand l'utilisateur quitte le champ (événement blur)
            champ.addEventListener('blur', function() {
                validerChampIndividuel(champId);
            });
            
            // Retirer les erreurs quand l'utilisateur commence à taper (événement input)
            champ.addEventListener('input', function() {
                if (champ.classList.contains('border-red-500')) {
                    retirerErreurChamp(champId);
                }
            });
        }
    });
}

/**
 * Valide un champ individuel
 * 
 * @param {string} champId - L'ID du champ à valider
 */
function validerChampIndividuel(champId) {
    const champ = document.getElementById(champId);
    if (!champ) return;
    
    const valeur = champ.value.trim();
    
    switch(champId) {
        case 'matricule':
            if (valeur.length < 3) {
                afficherErreurChamp(champId, 'Le matricule doit contenir au moins 3 caractères');
            } else {
                retirerErreurChamp(champId);
            }
            break;
            
        case 'nom':
        case 'prenom':
            if (valeur.length < 2 || !/^[a-zA-ZÀ-ÿ\s-]+$/.test(valeur)) {
                afficherErreurChamp(champId, 'Ce champ doit contenir au moins 2 caractères (lettres uniquement)');
            } else {
                retirerErreurChamp(champId);
            }
            break;
            
        case 'sexe':
        case 'departement':
        case 'annee_inscription':
        case 'nationalite':
            if (!valeur) {
                afficherErreurChamp(champId, 'Ce champ est obligatoire');
            } else {
                retirerErreurChamp(champId);
            }
            break;
    }
}

/**
 * Fonction pour envoyer les données à une API/Backend
 * 
 * EXEMPLE D'UTILISATION avec fetch :
 * 
 * async function envoyerDonneesAPI(donnees) {
 *     try {
 *         const response = await fetch('http://votre-api.com/api/membres', {
 *             method: 'POST',
 *             headers: {
 *                 'Content-Type': 'application/json',
 *             },
 *             body: JSON.stringify(donnees)
 *         });
 *         
 *         if (response.ok) {
 *             const resultat = await response.json();
 *             afficherMessage('Inscription réussie !', 'success');
 *             return resultat;
 *         } else {
 *             throw new Error('Erreur lors de l\'envoi des données');
 *         }
 *     } catch (error) {
 *         console.error('Erreur:', error);
 *         afficherMessage('Une erreur est survenue. Veuillez réessayer.', 'error');
 *     }
 * }
 * 
 * @param {Object} donnees - Les données du formulaire à envoyer
 */
async function envoyerDonneesAPI(donnees) {
    // TODO: Implémenter l'envoi des données à votre backend
    // Exemple de structure pour une API REST :
    
    try {
        const response = await fetch('/api/membres/inscription', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(donnees)
        });
        
        if (!response.ok) {
            throw new Error('Erreur lors de l\'envoi des données');
        }
        
        const resultat = await response.json();
        return resultat;
        
    } catch (error) {
        console.error('Erreur lors de l\'envoi des données:', error);
        throw error;
    }
}

