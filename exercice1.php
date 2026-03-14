<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 - Variables et Types</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #FF2D20;
            text-align: center;
        }
        .resultat {
            background: #f9f9f9;
            padding: 20px;
            border-left: 4px solid #FF2D20;
            margin: 20px 0;
        }
        .type {
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Exercice 1 : Variables et Types de Données</h1>

        <?php
        // Partie 1.1 : Création de Variables
        echo "<div class='resultat'>";
        echo "<h2>Partie 1.1 : Variables de base</h2>";
        
        // Variables de différents types
        $nom = "Alice";
        $age = 25;
        $taille = 1.68;
        $estEtudiant = true;
        
        // Affichage des informations
        echo "Nom : " . $nom . " <br>";
        echo "Age : " . $age . " ans<br>";
        echo "Taille : " . $taille . " m<br>";
        echo "Etudiant : " . ($estEtudiant ? "Oui" : "Non") . "<br>";
        
        // Afficher le type de chaque variable
        echo "<br><strong>Types de données :</strong><br>";
        echo "Type de \$nom : " . gettype($nom) . "<br>";
        echo "Type de \$age : " . gettype($age) . "<br>";
        echo "Type de \$taille : " . gettype($taille) . "<br>";
        echo "Type de \$estEtudiant : " . gettype($estEtudiant) . "<br>";
        
        // Ajout de 3 nouvelles variables
        $ville = "Paris";
        $codePostal = 75001;
        $hobbies = ["lecture", "sport", "musique"];
        
        echo "<br><strong>Nouvelles variables ajoutées :</strong><br>";
        echo "Ville : $ville<br>";
        echo "Code postal : $codePostal<br>";
        echo "Hobbies : " . implode(", ", $hobbies) . "<br>";
        
        // Test de var_dump()
        echo "<br><strong>Test de var_dump() :</strong><br>";
        echo "<pre>";
        var_dump($nom);
        var_dump($age);
        var_dump($taille);
        var_dump($estEtudiant);
        var_dump($ville);
        var_dump($codePostal);
        var_dump($hobbies);
        echo "</pre>";
        echo "</div>";
        
        // Partie 1.2 : Opérations Mathématiques
        echo "<div class='resultat'>";
        echo "<h2>Partie 1.2 : Opérations Mathématiques</h2>";
        
        $a = 10;
        $b = 3;
        
        echo "Opérations avec a = $a et b = $b :<br>";
        echo "$a + $b = " . ($a + $b) . "<br>";
        echo "$a - $b = " . ($a - $b) . "<br>";
        echo "$a * $b = " . ($a * $b) . "<br>";
        echo "$a / $b = " . ($a / $b) . "<br>";
        echo "$a % $b = " . ($a % $b) . " (modulo)<br>";
        echo "$a ** 2 = " . ($a ** 2) . " (puissance)<br>";
        
        // Incrémentation
        $compteur = 0;
        echo "<br>Compteur initial : $compteur<br>";
        $compteur++;
        echo "Après incrémentation (++) : $compteur<br>";
        $compteur += 5;
        echo "Après += 5 : $compteur<br>";
        echo "</div>";
        
        // Calculatrice Simple
        echo "<div class='resultat'>";
        echo "<h2>Calculatrice Simple</h2>";
        
        $x = 15;
        $y = 7;
        
        $somme = $x + $y;
        $difference = $x - $y;
        $produit = $x * $y;
        $quotient = $x / $y;
        $moyenne = ($x + $y) / 2;
        
        echo "Avec x = $x et y = $y :<br>";
        echo "Somme : " . $somme . "<br>";
        echo "Différence : " . $difference . "<br>";
        echo "Produit : " . $produit . "<br>";
        echo "Quotient : " . number_format($quotient, 2) . "<br>";
        echo "Moyenne : " . number_format($moyenne, 2) . "<br>";
        echo "</div>";
        ?>
    </div>
</body>
</html>