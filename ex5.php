<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire d'Inscription</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        button {
            background: #4F5DD9;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .resultat {
            background: #f0f0f0;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #4F5DD9;
        }
        .erreur {
            color: #EF4444;
            font-size: 0.9em;
            margin-top: 5px;
        }
        ul {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <h1>Formulaire d'Inscription</h1>

    <form method="POST" action="">
        <div class="form-group">
            <label>Nom :</label>
            <input type="text" name="nom" required>
        </div>

        <div class="form-group">
            <label>Prénom :</label>
            <input type="text" name="prenom" required>
        </div>

        <div class="form-group">
            <label>Email :</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe :</label>
            <input type="password" name="mdp" required>
        </div>

        <div class="form-group">
            <label>Confirmation mot de passe :</label>
            <input type="password" name="mdp_confirm" required>
        </div>

        <div class="form-group">
            <label>Date de naissance :</label>
            <input type="date" name="date_naissance" required>
        </div>

        <button type="submit">S'inscrire</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $erreurs = [];

        // Validation du nom
        $nom = trim($_POST["nom"]);
        if (empty($nom)) {
            $erreurs[] = "Le nom est obligatoire";
        } elseif (strlen($nom) < 2) {
            $erreurs[] = "Le nom doit contenir au moins 2 caractères";
        }

        // Validation du prénom
        $prenom = trim($_POST["prenom"]);
        if (empty($prenom)) {
            $erreurs[] = "Le prénom est obligatoire";
        } elseif (strlen($prenom) < 2) {
            $erreurs[] = "Le prénom doit contenir au moins 2 caractères";
        }

        // Validation de l'email
        $email = trim($_POST["email"]);
        if (empty($email)) {
            $erreurs[] = "L'email est obligatoire";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'email n'est pas valide";
        }

        // Validation du mot de passe
        $mdp = $_POST["mdp"];
        $mdp_confirm = $_POST["mdp_confirm"];
        
        if (empty($mdp)) {
            $erreurs[] = "Le mot de passe est obligatoire";
        } elseif (strlen($mdp) < 6) {
            $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères";
        }

        if ($mdp !== $mdp_confirm) {
            $erreurs[] = "Les mots de passe ne correspondent pas";
        }

        // Validation de la date de naissance (plus de 18 ans)
        $date_naissance = $_POST["date_naissance"];
        if (empty($date_naissance)) {
            $erreurs[] = "La date de naissance est obligatoire";
        } else {
            $date_naissance_obj = new DateTime($date_naissance);
            $aujourdhui = new DateTime();
            $age = $aujourdhui->diff($date_naissance_obj)->y;
            
            if ($age < 18) {
                $erreurs[] = "Vous devez avoir au moins 18 ans";
            }
        }

        // Affichage des résultats
        if (empty($erreurs)) {
            echo "<div class='resultat' style='border-color: #10B981;'>";
            echo "<h3>✓ Inscription réussie !</h3>";
            echo "<p><strong>Récapitulatif :</strong></p>";
            echo "<p><strong>Nom :</strong> " . htmlspecialchars($nom) . "</p>";
            echo "<p><strong>Prénom :</strong> " . htmlspecialchars($prenom) . "</p>";
            echo "<p><strong>Email :</strong> " . htmlspecialchars($email) . "</p>";
            echo "<p><strong>Date de naissance :</strong> " . htmlspecialchars($date_naissance) . "</p>";
            echo "<p><strong>Âge :</strong> $age ans</p>";
            echo "</div>";
        } else {
            echo "<div class='resultat' style='border-color: #EF4444;'>";
            echo "<h3>⚠ Erreurs détectées :</h3><ul>";
            foreach ($erreurs as $erreur) {
                echo "<li>$erreur</li>";
            }
            echo "</ul></div>";
        }
    }
    ?>
</body>
</html>