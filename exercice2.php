<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Structures de Contrôle</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #FF2D20;
            text-align: center;
            margin-bottom: 30px;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #FF2D20;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        h3 {
            color: #555;
            margin: 20px 0 10px 0;
        }
        .section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .line {
            padding: 5px 0;
            border-bottom: 1px dotted #ddd;
        }
        .highlight {
            background-color: #FF2D20;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .note {
            display: inline-block;
            width: 60px;
            font-weight: bold;
        }
        .mention {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 15px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .excellent { background-color: #4CAF50; color: white; }
        .bien { background-color: #2196F3; color: white; }
        .assez-bien { background-color: #FF9800; color: white; }
        .passable { background-color: #FFC107; color: black; }
        .insuffisant { background-color: #F44336; color: white; }
        .grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
            margin-top: 10px;
        }
        .grid-item {
            text-align: center;
            padding: 5px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Exercice 2 : Structures de Contrôle</h1>

        <!-- PARTIE 2.1 : CONDITIONS -->
        <h2>🔹 Partie 2.1 : Les Conditions</h2>
        
        <div class="section">
            <h3>📌 Test des âges</h3>
            <div class="line">👉 <strong>Age = 20</strong> : <span class="highlight">Vous êtes adulte.</span></div>
            <div class="line">👉 <strong>Age = 15</strong> : <span class="highlight">Vous êtes mineur.</span></div>
            <div class="line">👉 <strong>Age = 70</strong> : <span class="highlight">Vous êtes senior.</span></div>
        </div>

        <div class="section">
            <h3>📌 Opérateur ternaire</h3>
            <?php
            $age = 20;
            $statut = ($age >= 18) ? "majeur" : "mineur";
            echo "<div class='line'>👉 <strong>Age 20</strong> : <span class='highlight'>$statut</span></div>";
            
            $age = 15;
            $statut = ($age >= 18) ? "majeur" : "mineur";
            echo "<div class='line'>👉 <strong>Age 15</strong> : <span class='highlight'>$statut</span></div>";
            ?>
        </div>

        <div class="section">
            <h3>📌 Switch (jours de la semaine)</h3>
            <?php
            $jours = ["lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi", "dimanche"];
            
            foreach ($jours as $jour) {
                echo "<div class='line'>👉 <strong>" . ucfirst($jour) . "</strong> : ";
                
                switch ($jour) {
                    case "lundi":
                    case "mardi":
                    case "mercredi":
                    case "jeudi":
                    case "vendredi":
                        echo "<span class='highlight'>Jour de travail</span>";
                        break;
                    case "samedi":
                    case "dimanche":
                        echo "<span class='highlight'>Week-end !</span>";
                        break;
                }
                
                echo "</div>";
            }
            ?>
        </div>

        <!-- PARTIE 2.2 : BOUCLES -->
        <h2>🔹 Partie 2.2 : Les Boucles</h2>

        <div class="section">
            <h3>📌 Table de multiplication de 5</h3>
            <?php
            for ($i = 1; $i <= 10; $i++) {
                $resultat = 5 * $i;
                echo "<div class='line'>5 x $i = <strong>$resultat</strong></div>";
            }
            ?>
        </div>

        <div class="section">
            <h3>📌 Compte à rebours</h3>
            <div style="font-size: 24px; text-align: center; padding: 20px;">
                <?php
                $n = 5;
                while ($n > 0) {
                    echo "<span style='background-color: #FF2D20; color: white; padding: 10px 15px; margin: 0 5px; border-radius: 50%;'>$n</span> ";
                    $n--;
                }
                echo "<span style='background-color: #4CAF50; color: white; padding: 10px 15px; border-radius: 50%;'>🚀</span>";
                ?>
            </div>
        </div>

        <div class="section">
            <h3>📌 Menu</h3>
            <?php
            $option = 1;
            do {
                echo "<div class='line'>🔸 Option $option</div>";
                $option++;
            } while ($option <= 5);
            ?>
        </div>

        <!-- DÉFI 2 : CALCULATEUR DE NOTES -->
        <h2>🎯 Défi 2 : Calculateur de Notes</h2>

        <?php
        function getMention($note) {
            if ($note >= 16) return "Excellent";
            if ($note >= 14) return "Bien";
            if ($note >= 12) return "Assez Bien";
            if ($note >= 10) return "Passable";
            return "Insuffisant";
        }

        function getMentionClass($mention) {
            switch ($mention) {
                case "Excellent": return "excellent";
                case "Bien": return "bien";
                case "Assez Bien": return "assez-bien";
                case "Passable": return "passable";
                default: return "insuffisant";
            }
        }
        ?>

        <div class="section">
            <h3>📌 Test de quelques notes</h3>
            <?php
            $notes = [18, 15, 13, 11, 8, 5];
            foreach ($notes as $note) {
                $mention = getMention($note);
                $class = getMentionClass($mention);
                echo "<div class='line'>";
                echo "<span class='note'>$note/20</span> : ";
                echo "<span class='mention $class'>$mention</span>";
                echo "</div>";
            }
            ?>
        </div>

        <div class="section">
            <h3>📌 Toutes les notes de 0 à 20</h3>
            <div class="grid">
                <?php
                for ($note = 0; $note <= 20; $note++) {
                    $mention = getMention($note);
                    $class = getMentionClass($mention);
                    echo "<div class='grid-item $class'><strong>$note</strong></div>";
                }
                ?>
            </div>
            <div style="margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                <span class='mention excellent'>Excellent (16-20)</span>
                <span class='mention bien'>Bien (14-15)</span>
                <span class='mention assez-bien'>Assez Bien (12-13)</span>
                <span class='mention passable'>Passable (10-11)</span>
                <span class='mention insuffisant'>Insuffisant (0-9)</span>
            </div>
        </div>

        
    </div>
</body>
</html>