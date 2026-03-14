<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 6 - Classes et POO</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            color: #4F5DD9;
        }
        .section {
            background: #f5f5f5;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #4F5DD9;
        }
        .resultat {
            background: white;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <h1>Exercice 6 : Les Classes et POO</h1>

    <div class="section">
        <h2>Partie 6.1 : Classe Simple (Personne)</h2>
        
        <?php
        class Personne {
            // Propriétés
            private $nom;
            private $prenom;
            private $age;

            // Constructeur
            public function __construct($nom, $prenom, $age) {
                $this->nom = $nom;
                $this->prenom = $prenom;
                $this->age = $age;
            }

            // Getters
            public function getNom() {
                return $this->nom;
            }

            public function getPrenom() {
                return $this->prenom;
            }

            public function getAge() {
                return $this->age;
            }

            // Setters
            public function setAge($age) {
                if ($age > 0) {
                    $this->age = $age;
                }
            }

            // Méthodes
            public function sePresenter() {
                return "Je m'appelle {$this->prenom} {$this->nom} et j'ai {$this->age} ans.";
            }

            public function estMajeur() {
                return $this->age >= 18;
            }
        }

        // Utilisation
        $personne1 = new Personne("Dupont", "Marie", 25);
        echo "<div class='resultat'>";
        echo $personne1->sePresenter() . "<br>";
        echo "Majeur : " . ($personne1->estMajeur() ? "Oui" : "Non") . "<br>";
        echo "</div>";

        $personne2 = new Personne("Martin", "Lucas", 16);
        echo "<div class='resultat'>";
        echo $personne2->sePresenter() . "<br>";
        echo "Majeur : " . ($personne2->estMajeur() ? "Oui" : "Non") . "<br>";
        echo "</div>";
        ?>
    </div>

    <div class="section">
        <h2>Partie 6.2 : Héritage (Etudiant)</h2>
        
        <?php
        class Etudiant extends Personne {
            // Propriétés spécifiques à l'étudiant
            private $matricule;
            private $notes = [];

            // Constructeur
            public function __construct($nom, $prenom, $age, $matricule) {
                parent::__construct($nom, $prenom, $age);
                $this->matricule = $matricule;
            }

            // Ajouter une note (entre 0 et 20)
            public function ajouterNote($note) {
                if ($note >= 0 && $note <= 20) {
                    $this->notes[] = $note;
                }
            }

            // Calculer la moyenne des notes
            public function calculerMoyenne() {
                if (empty($this->notes)) {
                    return 0;
                }
                return array_sum($this->notes) / count($this->notes);
            }

            // Redefinition de la méthode sePresenter()
            public function sePresenter() {
                $base = parent::sePresenter();
                $moyenne = round($this->calculerMoyenne(), 2);
                return "$base Je suis étudiant (matricule: {$this->matricule}) avec une moyenne de $moyenne/20.";
            }
        }

        // Utilisation
        $etudiant = new Etudiant("Lefebvre", "Sophie", 20, "E12345");
        $etudiant->ajouterNote(15);
        $etudiant->ajouterNote(12);
        $etudiant->ajouterNote(18);
        $etudiant->ajouterNote(14);

        echo "<div class='resultat'>";
        echo $etudiant->sePresenter() . "<br>";
        echo "</div>";
        ?>
    </div>

    <div class="section">
        <h2>À faire : Système de Gestion Bancaire</h2>
        
        <?php
        class CompteBancaire {
            private $numero;
            private $titulaire;
            private $solde;

            public function __construct($numero, $titulaire, $solde = 0) {
                $this->numero = $numero;
                $this->titulaire = $titulaire;
                $this->solde = $solde;
            }

            public function deposer($montant) {
                if ($montant > 0) {
                    $this->solde += $montant;
                    return true;
                }
                return false;
            }

            public function retirer($montant) {
                if ($montant > 0 && $montant <= $this->solde) {
                    $this->solde -= $montant;
                    return true;
                }
                return false;
            }

            public function afficherSolde() {
                return "Solde du compte {$this->numero} : " . number_format($this->solde, 2) . " €";
            }

            public function getNumero() {
                return $this->numero;
            }

            public function getTitulaire() {
                return $this->titulaire;
            }

            public function getSolde() {
                return $this->solde;
            }
        }

        class CompteEpargne extends CompteBancaire {
            private $tauxInteret;

            public function __construct($numero, $titulaire, $solde = 0, $tauxInteret = 0.02) {
                parent::__construct($numero, $titulaire, $solde);
                $this->tauxInteret = $tauxInteret;
            }

            public function calculerInterets() {
                $interets = $this->getSolde() * $this->tauxInteret;
                return $interets;
            }

            public function appliquerInterets() {
                $interets = $this->calculerInterets();
                $this->deposer($interets);
                return $interets;
            }
        }

        // Création de plusieurs comptes
        echo "<h3>Création des comptes :</h3>";
        
        $compte1 = new CompteBancaire("C001", "Alice Dupont", 1000);
        $compte2 = new CompteBancaire("C002", "Bob Martin", 500);
        $epargne1 = new CompteEpargne("E001", "Claire Lefebvre", 2000, 0.03);

        // Affichage des soldes initiaux
        echo "<div class='resultat'>";
        echo "<strong>Soldes initiaux :</strong><br>";
        echo $compte1->afficherSolde() . "<br>";
        echo $compte2->afficherSolde() . "<br>";
        echo $epargne1->afficherSolde() . "<br>";
        echo "</div>";

        // Transactions sur le compte 1
        echo "<h3>Transactions sur compte C001 :</h3>";
        echo "<div class='resultat'>";
        echo "Dépôt de 500 € : " . ($compte1->deposer(500) ? "Réussi" : "Échec") . "<br>";
        echo "Retrait de 200 € : " . ($compte1->retirer(200) ? "Réussi" : "Échec") . "<br>";
        echo "Tentative de retrait de 2000 € : " . ($compte1->retirer(2000) ? "Réussi" : "Échec (solde insuffisant)") . "<br>";
        echo "<strong>Après transactions :</strong> " . $compte1->afficherSolde() . "<br>";
        echo "</div>";

        // Transactions sur le compte épargne
        echo "<h3>Compte épargne E001 (taux 3%) :</h3>";
        echo "<div class='resultat'>";
        $interets = $epargne1->calculerInterets();
        echo "Intérêts calculés : " . number_format($interets, 2) . " €<br>";
        $epargne1->appliquerInterets();
        echo "<strong>Après application des intérêts :</strong> " . $epargne1->afficherSolde() . "<br>";
        echo "</div>";

        // Résumé final
        echo "<h3>Résumé final :</h3>";
        echo "<div class='resultat'>";
        echo $compte1->afficherSolde() . "<br>";
        echo $compte2->afficherSolde() . "<br>";
        echo $epargne1->afficherSolde() . "<br>";
        echo "</div>";
        ?>
    </div>
</body>
</html>