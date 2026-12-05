
<?php

// Slide 57 : Déclaration d'un tableau associatif.
// Chaque serveur possède un tableau contenant son CPU, sa RAM et son statut.
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Initialisation des variables utilisées pour le résumé.
$totalOnline = 0;
$sommeScores = 0;
$meilleurScore = -1;
$meilleurServeur = "";

// Slide 60 : Utilisation de foreach pour parcourir le tableau associatif.
foreach ($serveurs as $nom => $infos) {

    // Slide 58 : Utilisation des opérateurs arithmétiques.
    // Calcul du score : 100 - (CPU + RAM) / 2.
    $score = 100 - ($infos["cpu"] + $infos["ram"]) / 2;

    // Slide 59 : Condition pour compter les serveurs en ligne.
    if ($infos["status"] == "1") {
        $totalOnline++;
    }

    // Slide 58 : Opérateur d'affectation additionnelle.
    $sommeScores += $score;

    // Slide 59 : Condition pour rechercher le meilleur score.
    if ($score > $meilleurScore) {
        $meilleurScore = $score;
        $meilleurServeur = $nom;
    }
}

// Slide 61 : Utilisation des fonctions prédéfinies count() et round().
// Calcul de la moyenne des scores.
$moyScores = $sommeScores / count($serveurs);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring des serveurs</title>
</head>
<body>

<h2>Monitoring de serveurs</h2>

<table id="table1" border="1">

    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>

    <?php

    // Slide 60 : Deuxième boucle foreach pour afficher les serveurs.
    foreach ($serveurs as $nom => $infos) {

        // Récupération des informations de chaque serveur.
        $cpu = $infos["cpu"];
        $ram = $infos["ram"];
        $status = $infos["status"];

        // Slide 58 : Calcul du score avec les opérateurs arithmétiques.
        $score = 100 - ($cpu + $ram) / 2;

        // Slide 59 : Conditions pour déterminer la couleur et l'état.
        if ($status == "0") {

            $couleur = "rgb(200,200,200)";
            $etat = "ATTENTION";

        } elseif ($cpu > 85 || $ram > 90) {

            $couleur = "rgb(255,180,180)";
            $etat = "CRITIQUE";

        } elseif ($score >= 50) {

            $couleur = "rgb(180,255,180)";
            $etat = "OK";

        } else {

            $couleur = "rgb(255,220,150)";
            $etat = "ATTENTION";
        }

        // Slide 20 : Utilisation de echo pour générer les lignes HTML.
        echo "<tr class='row' style='background-color: $couleur;'>";

        echo "<td class='serveur'>$nom</td>";
        echo "<td class='cpu'>$cpu</td>";
        echo "<td class='ram'>$ram</td>";

        // Slide 59 : Condition pour afficher Online ou Offline.
        if ($status == "1") {
            echo "<td class='status'>online</td>";
        } else {
            echo "<td class='status'>offline</td>";
        }

        // Slide 61 : Utilisation de round() pour arrondir le score.
        echo "<td class='score'>" . round($score, 2) . "</td>";

        echo "<td class='etat'>$etat</td>";

        echo "</tr>";
    }

    ?>

</table>

<h3>Résumé</h3>

<p>
    Serveurs online :
    <span id="total_online_servers"><?php echo $totalOnline; ?></span>
</p>

<p>
    Score moyen :
    <span id="moy_scores"><?php echo round($moyScores, 2); ?></span>
</p>

<p>
    Meilleur serveur :
    <span id="best_serv">
        <?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?>
    </span>
</p>

</body>
</html>
