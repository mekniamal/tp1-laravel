<?php
class Contact {
    private $nom;
    private $prenom;
    private $email;
    private $telephone;

    public function __construct($nom, $prenom, $email, $telephone) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
    }

    // Getters
    public function getNom() {
        return $this->nom;
    }

    public function getPrenom() {
        return $this->prenom;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getTelephone() {
        return $this->telephone;
    }

    // Setters
    public function setNom($nom) {
        $this->nom = $nom;
    }

    public function setPrenom($prenom) {
        $this->prenom = $prenom;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setTelephone($telephone) {
        $this->telephone = $telephone;
    }

    public function afficher() {
        return [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'telephone' => $this->telephone
        ];
    }
}

class GestionnaireContacts {
    private $contacts = [];

    public function ajouterContact(Contact $contact) {
        // Vérifier les doublons d'email
        foreach ($this->contacts as $c) {
            if ($c->getEmail() === $contact->getEmail()) {
                return false; // Email existe déjà
            }
        }
        $this->contacts[] = $contact;
        return true;
    }

    public function obtenirContacts() {
        return $this->contacts;
    }

    public function rechercherContact($recherche) {
        $resultats = [];
        $recherche = strtolower($recherche);
        
        foreach ($this->contacts as $contact) {
            $nomComplet = strtolower($contact->getNom() . " " . $contact->getPrenom());
            if (strpos($nomComplet, $recherche) !== false) {
                $resultats[] = $contact;
            }
        }
        return $resultats;
    }

    public function supprimerContact($index) {
        if (isset($this->contacts[$index])) {
            unset($this->contacts[$index]);
            $this->contacts = array_values($this->contacts); // Réindexer
            return true;
        }
        return false;
    }

    public function modifierContact($index, Contact $contact) {
        if (isset($this->contacts[$index])) {
            $this->contacts[$index] = $contact;
            return true;
        }
        return false;
    }

    public function getContact($index) {
        return isset($this->contacts[$index]) ? $this->contacts[$index] : null;
    }
}

// Initialisation de la session
session_start();
if (!isset($_SESSION['gestionnaire'])) {
    $_SESSION['gestionnaire'] = new GestionnaireContacts();
    
    // Ajouter quelques contacts par défaut
    $gestionnaire = $_SESSION['gestionnaire'];
    $gestionnaire->ajouterContact(new Contact("Dupont", "Jean", "jean.dupont@email.com", "0612345678"));
    $gestionnaire->ajouterContact(new Contact("Martin", "Sophie", "sophie.martin@email.com", "0623456789"));
    $gestionnaire->ajouterContact(new Contact("Bernard", "Pierre", "pierre.bernard@email.com", "0634567890"));
}
$gestionnaire = $_SESSION['gestionnaire'];

// Variables pour la modification
$contactModif = null;
$indexModif = -1;

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    // RECHERCHE
    if ($action == 'rechercher') {
        $recherche = $_POST['recherche'] ?? '';
        $contacts = $gestionnaire->rechercherContact($recherche);
        $message = "Résultats pour : " . htmlspecialchars($recherche);
    }
    
    // AJOUT
    elseif ($action == 'ajouter') {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        
        $erreurs = [];
        
        // Validations
        if (strlen($nom) < 2) {
            $erreurs[] = "Le nom doit contenir au moins 2 caractères";
        }
        if (strlen($prenom) < 2) {
            $erreurs[] = "Le prénom doit contenir au moins 2 caractères";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'email n'est pas valide";
        }
        if (!preg_match('/^[0-9]{10}$/', $telephone)) {
            $erreurs[] = "Le téléphone doit contenir 10 chiffres";
        }
        
        if (empty($erreurs)) {
            $contact = new Contact($nom, $prenom, $email, $telephone);
            if ($gestionnaire->ajouterContact($contact)) {
                $message = "Contact ajouté avec succès !";
            } else {
                $erreurs[] = "Cet email existe déjà";
            }
        }
    }
    
    // SUPPRESSION
    elseif ($action == 'supprimer') {
        $index = $_POST['index'] ?? -1;
        if ($gestionnaire->supprimerContact($index)) {
            $message = "Contact supprimé avec succès !";
        }
    }
    
    // RÉCUPÉRATION POUR MODIFICATION
    elseif ($action == 'getModification') {
        $indexModif = $_POST['index'] ?? -1;
        $contactModif = $gestionnaire->getContact($indexModif);
    }
    
    // MODIFICATION
    elseif ($action == 'modifier') {
        $index = $_POST['index'] ?? -1;
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        
        $erreurs = [];
        
        if (strlen($nom) < 2) {
            $erreurs[] = "Le nom doit contenir au moins 2 caractères";
        }
        if (strlen($prenom) < 2) {
            $erreurs[] = "Le prénom doit contenir au moins 2 caractères";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'email n'est pas valide";
        }
        if (!preg_match('/^[0-9]{10}$/', $telephone)) {
            $erreurs[] = "Le téléphone doit contenir 10 chiffres";
        }
        
        if (empty($erreurs)) {
            $contact = new Contact($nom, $prenom, $email, $telephone);
            if ($gestionnaire->modifierContact($index, $contact)) {
                $message = "Contact modifié avec succès !";
            }
        }
    }
    
    // Sauvegarder dans la session
    $_SESSION['gestionnaire'] = $gestionnaire;
}

// Déterminer quelle liste afficher
if (isset($contacts)) {
    $listeContacts = $contacts; // Résultats de recherche
} else {
    $listeContacts = $gestionnaire->obtenirContacts(); // Tous les contacts
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Contacts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>📇 Gestion de Contacts</h1>
        
        <!-- Messages -->
        <?php if (!empty($message)): ?>
            <div class="message success"><?= $message ?></div>
        <?php endif; ?>
        
        <?php if (!empty($erreurs)): ?>
            <div class="message error">
                <ul>
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= $erreur ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Barre de recherche -->
        <div class="search-section">
            <form method="POST" class="search-form">
                <input type="hidden" name="action" value="rechercher">
                <input type="text" name="recherche" placeholder="Rechercher un contact..." class="search-input">
                <button type="submit" class="btn-search">🔍 Rechercher</button>
                <a href="index.php" class="btn-reset">↺ Tous</a>
            </form>
        </div>

        <!-- Formulaire d'ajout/modification -->
        <div class="form-section">
            <h2><?= $contactModif ? "Modifier le contact" : "Ajouter un contact" ?></h2>
            <form method="POST" class="contact-form">
                <input type="hidden" name="action" value="<?= $contactModif ? 'modifier' : 'ajouter' ?>">
                <?php if ($contactModif): ?>
                    <input type="hidden" name="index" value="<?= $indexModif ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Nom :</label>
                    <input type="text" name="nom" value="<?= $contactModif ? htmlspecialchars($contactModif->getNom()) : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Prénom :</label>
                    <input type="text" name="prenom" value="<?= $contactModif ? htmlspecialchars($contactModif->getPrenom()) : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email :</label>
                    <input type="email" name="email" value="<?= $contactModif ? htmlspecialchars($contactModif->getEmail()) : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Téléphone (10 chiffres) :</label>
                    <input type="tel" name="telephone" pattern="[0-9]{10}" value="<?= $contactModif ? htmlspecialchars($contactModif->getTelephone()) : '' ?>" required>
                </div>
                
                <button type="submit" class="btn-submit">
                    <?= $contactModif ? '✏️ Modifier' : '➕ Ajouter' ?>
                </button>
                
                <?php if ($contactModif): ?>
                    <a href="index.php" class="btn-cancel">Annuler</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Liste des contacts -->
        <div class="list-section">
            <h2>Liste des contacts (<?= count($listeContacts) ?>)</h2>
            
            <?php if (empty($listeContacts)): ?>
                <p class="empty">Aucun contact trouvé.</p>
            <?php else: ?>
                <table class="contacts-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listeContacts as $index => $contact): ?>
                            <tr>
                                <td><?= htmlspecialchars($contact->getNom()) ?></td>
                                <td><?= htmlspecialchars($contact->getPrenom()) ?></td>
                                <td><?= htmlspecialchars($contact->getEmail()) ?></td>
                                <td><?= htmlspecialchars($contact->getTelephone()) ?></td>
                                <td class="actions">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="getModification">
                                        <input type="hidden" name="index" value="<?= $index ?>">
                                        <button type="submit" class="btn-edit">✏️</button>
                                    </form>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer ce contact ?')">
                                        <input type="hidden" name="action" value="supprimer">
                                        <input type="hidden" name="index" value="<?= $index ?>">
                                        <button type="submit" class="btn-delete">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>