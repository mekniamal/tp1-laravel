<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 3 - Les Tableaux</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #FF2D20;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.2em;
        }
        h2 {
            color: #333;
            border-left: 5px solid #FF2D20;
            padding-left: 15px;
            margin: 30px 0 20px 0;
        }
        h3 {
            color: #555;
            margin: 15px 0;
        }
        .section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
        }
        .tableau {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin: 10px 0;
        }
        .fruit-item {
            display: inline-block;
            background-color: #FF2D20;
            color: white;
            padding: 8px 15px;
            margin: 5px;
            border-radius: 20px;
            font-weight: bold;
        }
        .info-card {
            background-color: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th {
            background-color: #FF2D20;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .badge {
            background-color: #FF2D20;
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            margin-left: 10px;
        }
        .separator {
            height: 2px;
            background: linear-gradient(to right, #FF2D20, transparent);
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> Exercice 3 : Les Tableaux</h1>

        <!--  TABLEAUX INDEXÉS -->
        <h2> Tableaux Indexés</h2>
        
        <div class="section">
            <?php
            // Tableau indexé 
            $fruits = ["pomme", "banane", "orange", "fraise"];
            ?>

            <h3> Liste des fruits</h3>
            <div class="tableau">
                <?php
                foreach ($fruits as $index => $fruit) {
                    echo "<span class='fruit-item'>$fruit</span>";
                }
                ?>
            </div>

            <h3> Affichage du tableau</h3>
            <div class="info-card">
                <?php
                foreach ($fruits as $index => $fruit) {
                    echo "[$index] $fruit<br>";
                }
                ?>
            </div>

            <?php
            // Ajouter des éléments
            $fruits[] = "kiwi";
            array_push($fruits, "mangue");
            ?>

            <h3> Après ajout de fruits</h3>
            <div class="tableau">
                <?php
                foreach ($fruits as $fruit) {
                    echo "<span class='fruit-item'>$fruit</span>";
                }
                ?>
            </div>

            <div class="info-card">
                <strong>📊 Statistiques :</strong><br>
                
                Nombre total de fruits : <?= count($fruits) ?><br>
                Premier fruit : <?= $fruits[0] ?><br>
                Dernier fruit : <?= $fruits[count($fruits) - 1] ?><br>
                
                <?php if (in_array("banane", $fruits)): ?>
                    <span style="color: green;">✓ La banane est dans le tableau</span>
                <?php endif; ?>
            </div>
        </div>

        <!--  TABLEAUX ASSOCIATIFS -->
        <h2> Tableaux Associatifs</h2>

        <div class="section">
            <?php
            // Tableau associatif 
            $personne = [
                "nom" => "Dupont",
                "prenom" => "Marie",
                "age" => 28,
                "ville" => "Paris",
                
            ];
            ?>

            <h3> Fiche personne</h3>
            
            <table>
                <tr>
                    <th>Clé</th>
                    <th>Valeur</th>
                    <th>Type</th>
                </tr>
                <?php foreach ($personne as $cle => $valeur): ?>
                <tr>
                    <td><strong><?= ucfirst($cle) ?></strong></td>
                    <td><?= $valeur ?></td>
                    <td><?= gettype($valeur) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <?php
            // Modification et ajout
            $personne["age"] = 29;
            $personne["telephone"] = "01 23 45 67 89";
            ?>

            <div class="separator"></div>

            <h3> Après modification</h3>
            <div class="info-card">
                <strong>Nouvel âge :</strong> <?= $personne["age"] ?> ans<br>
                <strong>Téléphone ajouté :</strong> <?= $personne["telephone"] ?><br>
                <strong>Nom complet :</strong> <?= $personne["prenom"] . " " . $personne["nom"] ?>
            </div>
        </div>

        <!--  TABLEAUX MULTIDIMENSIONNELS -->
        <h2> Tableaux Multidimensionnels</h2>

        <div class="section">
            <?php
            // Tableau d'étudiants
            $etudiants = [
                [
                    "nom" => "Martin",
                    "prenom" => "Alice",
                    "notes" => [15, 18, 14, 16],
                    "classe" => "BTS SIO"
                ],
                [
                    "nom" => "Bernard",
                    "prenom" => "Lucas",
                    "notes" => [12, 11, 15, 13],
                    "classe" => "BTS SIO"
                ],
                [
                    "nom" => "Petit",
                    "prenom" => "Emma",
                    "notes" => [19, 17, 18, 20],
                    "classe" => "BTS SIO"
                ],
                [
                    "nom" => "Dubois",
                    "prenom" => "Thomas",
                    "notes" => [8, 10, 9, 12],
                    "classe" => "BTS SIO"
                ]
            ];

            function calculerMoyenne($notes) {
                return array_sum($notes) / count($notes);
            }

            function getMention($moyenne) {
                if ($moyenne >= 16) return "Excellent";
                if ($moyenne >= 14) return "Bien";
                if ($moyenne >= 12) return "Assez Bien";
                if ($moyenne >= 10) return "Passable";
                return "Insuffisant";
            }
            ?>

            <h3> Liste des étudiants</h3>
            
            <table>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Classe</th>
                    <th>Notes</th>
                    <th>Moyenne</th>
                    <th>Mention</th>
                </tr>
                <?php foreach ($etudiants as $etudiant): 
                    $moyenne = calculerMoyenne($etudiant["notes"]);
                    $mention = getMention($moyenne);
                    $mentionColor = ($mention == "Excellent") ? "#4CAF50" : 
                                   (($mention == "Bien") ? "#2196F3" : 
                                   (($mention == "Assez Bien") ? "#FF9800" : 
                                   (($mention == "Passable") ? "#FFC107" : "#F44336")));
                ?>
                <tr>
                    <td><strong><?= $etudiant["nom"] ?></strong></td>
                    <td><?= $etudiant["prenom"] ?></td>
                    <td><?= $etudiant["classe"] ?></td>
                    <td><?= implode(", ", $etudiant["notes"]) ?></td>
                    <td><strong><?= number_format($moyenne, 2) ?></strong></td>
                    <td style="color: <?= $mentionColor ?>; font-weight: bold;"><?= $mention ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <div class="info-card">
                <h4> Statistiques de la classe</h4>
                <?php
                $toutesNotes = [];
                foreach ($etudiants as $etudiant) {
                    $toutesNotes = array_merge($toutesNotes, $etudiant["notes"]);
                }
                $moyenneClasse = array_sum($toutesNotes) / count($toutesNotes);
                $noteMin = min($toutesNotes);
                $noteMax = max($toutesNotes);
                ?>
                <strong>Moyenne de la classe :</strong> <?= number_format($moyenneClasse, 2) ?>/20<br>
                <strong>Note la plus basse :</strong> <?= $noteMin ?>/20<br>
                <strong>Note la plus haute :</strong> <?= $noteMax ?>/20<br>
                <strong>Nombre total d'étudiants :</strong> <?= count($etudiants) ?><br>
                <strong>Nombre total de notes :</strong> <?= count($toutesNotes) ?><br>
            </div>
        </div>

        <!-- FONCTIONS DE TABLEAUX -->
        <h2>🔹 Partie 3.4 : Fonctions de Tableaux</h2>

        <div class="section">
            <?php
            $nombres = [5, 2, 8, 1, 9, 3, 7, 4, 6];
            ?>

            <h3> Manipulations de tableaux</h3>
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                <div class="info-card">
                    <strong>Tableau original :</strong><br>
                    [<?= implode(", ", $nombres) ?>]
                </div>
                
                <div class="info-card">
                    <strong>Tri croissant (sort) :</strong><br>
                    <?php 
                    $tri = $nombres;
                    sort($tri);
                    echo "[" . implode(", ", $tri) . "]";
                    ?>
                </div>
                
                <div class="info-card">
                    <strong>Tri décroissant (rsort) :</strong><br>
                    <?php 
                    $triDesc = $nombres;
                    rsort($triDesc);
                    echo "[" . implode(", ", $triDesc) . "]";
                    ?>
                </div>
                
                <div class="info-card">
                    <strong>Somme (array_sum) :</strong> <?= array_sum($nombres) ?><br>
                    <strong>Moyenne :</strong> <?= array_sum($nombres) / count($nombres) ?><br>
                    <strong>Maximum (max) :</strong> <?= max($nombres) ?><br>
                    <strong>Minimum (min) :</strong> <?= min($nombres) ?><br>
                </div>
            </div>

            <div style="margin-top: 20px;" class="info-card">
                <h4>🔍 Recherche dans le tableau</h4>
                <?php
                $recherche = 7;
                $position = array_search($recherche, $nombres);
                ?>
                Le nombre <?= $recherche ?> est 
                <?php if ($position !== false): ?>
                    trouvé à l'index <?= $position ?>
                <?php else: ?>
                    <span style="color: red;">non trouvé</span>
                <?php endif; ?>
            </div>
        </div>

       
    </div>
</body>
</html>