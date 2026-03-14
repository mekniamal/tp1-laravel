<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 4 - Les Fonctions</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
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
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid #e0e0e0;
        }
        .function-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
        }
        .result-card {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #FF2D20;
            margin: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .badge {
            display: inline-block;
            background-color: #FF2D20;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            margin-right: 10px;
        }
        .code {
            background-color: #2d2d2d;
            color: #fff;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            margin: 15px 0;
            overflow-x: auto;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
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
        .success {
            background-color: #4CAF50;
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
        }
        .warning {
            background-color: #FF9800;
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Exercice 4 : Les Fonctions</h1>

        <!-- PARTIE 4.1 : FONCTIONS DE BASE -->
        <h2>🔹 Partie 4.1 : Fonctions de Base</h2>
        
        <div class="section">
            <h3>📌 Fonction simple : saluer()</h3>
            <div class="code">
                function saluer($nom) {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;return "Bonjour, $nom !";<br>
                }
            </div>
            
            <?php
            function saluer($nom) {
                return "Bonjour, $nom !";
            }
            ?>
            
            <div class="grid-2">
                <div class="result-card">
                    <span class="badge">Test 1</span>
                    <strong>saluer("Alice")</strong><br>
                    ➡️ <?= saluer("Alice") ?>
                </div>
                <div class="result-card">
                    <span class="badge">Test 2</span>
                    <strong>saluer("Bob")</strong><br>
                    ➡️ <?= saluer("Bob") ?>
                </div>
            </div>

            <h3>📌 Fonction avec plusieurs paramètres : addition()</h3>
            <div class="code">
                function addition($a, $b) {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;return $a + $b;<br>
                }
            </div>
            
            <?php
            function addition($a, $b) {
                return $a + $b;
            }
            ?>
            
            <div class="grid-2">
                <div class="result-card">
                    <span class="badge">5 + 3</span>
                    <strong>addition(5, 3)</strong> = <?= addition(5, 3) ?>
                </div>
                <div class="result-card">
                    <span class="badge">10 + 7</span>
                    <strong>addition(10, 7)</strong> = <?= addition(10, 7) ?>
                </div>
            </div>

            <h3>📌 Fonction avec valeur par défaut : afficherMessage()</h3>
            <div class="code">
                function afficherMessage($texte = "Message par défaut") {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;echo $texte;<br>
                }
            </div>
            
            <?php
            function afficherMessage($texte = "Message par défaut") {
                return $texte;
            }
            ?>
            
            <div class="grid-2">
                <div class="result-card">
                    <span class="badge">Avec paramètre</span>
                    <strong>afficherMessage("Texte personnalisé")</strong><br>
                    ➡️ <?= afficherMessage("Texte personnalisé") ?>
                </div>
                <div class="result-card">
                    <span class="badge">Sans paramètre</span>
                    <strong>afficherMessage()</strong><br>
                    ➡️ <?= afficherMessage() ?>
                </div>
            </div>

            <h3>📌 Fonction avec typage : multiplier()</h3>
            <div class="code">
                function multiplier(int $x, int $y): int {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;return $x * $y;<br>
                }
            </div>
            
            <?php
            function multiplier(int $x, int $y): int {
                return $x * $y;
            }
            ?>
            
            <div class="grid-2">
                <div class="result-card">
                    <span class="badge">4 x 6</span>
                    <strong>multiplier(4, 6)</strong> = <?= multiplier(4, 6) ?>
                </div>
                <div class="result-card">
                    <span class="badge">7 x 8</span>
                    <strong>multiplier(7, 8)</strong> = <?= multiplier(7, 8) ?>
                </div>
            </div>
        </div>

        <!-- PARTIE 4.2 : FONCTIONS AVANCÉES -->
        <h2>🔹 Partie 4.2 : Fonctions Avancées</h2>

        <div class="section">
            <h3>📌 Fonction retournant un tableau : obtenirStatistiques()</h3>
            <div class="code">
                function obtenirStatistiques(array $nombres): array {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;return [<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"min" => min($nombres),<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"max" => max($nombres),<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"moyenne" => array_sum($nombres) / count($nombres)<br>
                &nbsp;&nbsp;&nbsp;&nbsp;];<br>
                }
            </div>
            
            <?php
            function obtenirStatistiques(array $nombres): array {
                return [
                    "min" => min($nombres),
                    "max" => max($nombres),
                    "moyenne" => array_sum($nombres) / count($nombres),
                    "somme" => array_sum($nombres),
                    "nb_elements" => count($nombres)
                ];
            }

            $notes = [12, 15, 8, 18, 14, 16, 10];
            $stats = obtenirStatistiques($notes);
            ?>
            
            <div class="grid-2">
                <div class="result-card">
                    <strong>📊 Tableau de notes</strong><br>
                    [<?= implode(", ", $notes) ?>]
                </div>
                <div class="result-card">
                    <strong>📈 Statistiques</strong><br>
                    Minimum : <?= $stats["min"] ?><br>
                    Maximum : <?= $stats["max"] ?><br>
                    Moyenne : <?= round($stats["moyenne"], 2) ?><br>
                    Somme : <?= $stats["somme"] ?><br>
                    Nombre : <?= $stats["nb_elements"] ?>
                </div>
            </div>

            <h3>📌 Fonction récursive : factorielle()</h3>
            <div class="code">
                function factorielle(int $n): int {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;if ($n <= 1) {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;return 1;<br>
                &nbsp;&nbsp;&nbsp;&nbsp;}<br>
                &nbsp;&nbsp;&nbsp;&nbsp;return $n * factorielle($n - 1);<br>
                }
            </div>
            
            <?php
            function factorielle(int $n): int {
                if ($n <= 1) {
                    return 1;
                }
                return $n * factorielle($n - 1);
            }
            ?>
            
            <table>
                <tr>
                    <th>Nombre</th>
                    <th>Calcul</th>
                    <th>Résultat</th>
                </tr>
                <?php for($i = 0; $i <= 7; $i++): ?>
                <tr>
                    <td><strong><?= $i ?>!</strong></td>
                    <td>
                        <?php 
                        if($i <= 1) {
                            echo "1";
                        } else {
                            for($j = $i; $j >= 1; $j--) {
                                echo $j . ($j > 1 ? " × " : "");
                            }
                        }
                        ?>
                    </td>
                    <td><span class="badge"><?= factorielle($i) ?></span></td>
                </tr>
                <?php endfor; ?>
            </table>

            <h3>📌 Fonction anonyme (closure) : carré()</h3>
            <div class="code">
                $carre = function($x) {<br>
                &nbsp;&nbsp;&nbsp;&nbsp;return $x * $x;<br>
                };
            </div>
            
            <?php
            $carre = function($x) {
                return $x * $x;
            };
            ?>
            
            <div class="grid-2">
                <?php for($i = 1; $i <= 6; $i++): ?>
                <div class="result-card">
                    <strong>carré(<?= $i ?>)</strong> = <?= $carre($i) ?>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- BIBLIOTHÈQUE DE FONCTIONS UTILITAIRES -->
        <h2>🔹 Bibliothèque de Fonctions Utilitaires</h2>

        <div class="section">
            <?php
            function estPair($n) {
                return $n % 2 == 0;
            }

            function estPremier($n) {
                if ($n < 2) return false;
                for ($i = 2; $i <= sqrt($n); $i++) {
                    if ($n % $i == 0) return false;
                }
                return true;
            }

            function fahrenheitVersCelsius($f) {
                return ($f - 32) * 5/9;
            }

            function formaterDate($date) {
                $timestamp = strtotime($date);
                return date('d/m/Y', $timestamp);
            }

            function validerEmail($email) {
                return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
            }
            ?>

            <h3>🔢 1. Fonction estPair()</h3>
            <div class="grid-2">
                <?php for($i = 1; $i <= 5; $i++): 
                    $nombre = rand(1, 20);
                ?>
                <div class="result-card">
                    <?= $nombre ?> est 
                    <span class="<?= estPair($nombre) ? 'success' : 'warning' ?>">
                        <?= estPair($nombre) ? "PAIR" : "IMPAIR" ?>
                    </span>
                </div>
                <?php endfor; ?>
            </div>

            <h3>🔢 2. Fonction estPremier()</h3>
            <div class="grid-2">
                <?php 
                $nombresTest = [2, 3, 4, 5, 7, 9, 11, 13, 16, 17, 19, 20];
                foreach($nombresTest as $nombre): 
                ?>
                <div class="result-card">
                    <?= $nombre ?> est 
                    <span class="<?= estPremier($nombre) ? 'success' : 'warning' ?>">
                        <?= estPremier($nombre) ? "PREMIER" : "NON PREMIER" ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>

            <h3>🌡️ 3. Fonction fahrenheitVersCelsius()</h3>
            <table>
                <tr>
                    <th>Fahrenheit (°F)</th>
                    <th>Calcul</th>
                    <th>Celsius (°C)</th>
                </tr>
                <?php for($f = 32; $f <= 100; $f += 10): 
                    $c = fahrenheitVersCelsius($f);
                ?>
                <tr>
                    <td><?= $f ?>°F</td>
                    <td>(<?= $f ?> - 32) × 5/9</td>
                    <td><strong><?= round($c, 1) ?>°C</strong></td>
                </tr>
                <?php endfor; ?>
            </table>

            <h3>📅 4. Fonction formaterDate()</h3>
            <table>
                <tr>
                    <th>Date originale</th>
                    <th>Format français</th>
                </tr>
                <?php 
                $dates = ["2024-03-15", "2024-12-25", "2024-01-01", "2024-07-14"];
                foreach($dates as $date): 
                ?>
                <tr>
                    <td><?= $date ?></td>
                    <td><strong><?= formaterDate($date) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <h3>📧 5. Fonction validerEmail()</h3>
            <table>
                <tr>
                    <th>Email</th>
                    <th>Validation</th>
                </tr>
                <?php 
                $emails = [
                    "user@example.com",
                    "invalid-email",
                    "contact@entreprise.fr",
                    "user.name@domain.org",
                    "mauvais-email.com"
                ];
                foreach($emails as $email): 
                ?>
                <tr>
                    <td><?= $email ?></td>
                    <td>
                        <span class="<?= validerEmail($email) ? 'success' : 'warning' ?>">
                            <?= validerEmail($email) ? "✔️ VALIDE" : "❌ INVALIDE" ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        
    </div>
</body>
</html>