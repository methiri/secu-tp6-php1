
<?php

// Déclaration du tableau associatif imbriqué $serveurs.
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// Initialisation des variables statistiques.
$totalOnline = 0;
$sommeScores = 0;
$meilleurScore = -1;
$meilleurServeur = "";

// Parcours du tableau associatif avec foreach.
foreach ($serveurs as $nom => $infos) {

    // Calcul du score : 100 - (CPU + RAM) / 2.
    $score = 100 - ($infos["cpu"] + $infos["ram"]) / 2;

    // Vérification du statut du serveur.
    if ($infos["status"] == "1") {
        $totalOnline++;
    }

    // Calcul de la somme des scores.
    $sommeScores += $score;

    // Recherche du serveur ayant le meilleur score.
    if ($score > $meilleurScore) {
        $meilleurScore = $score;
        $meilleurServeur = $nom;
    }
}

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

    // Parcours des serveurs pour afficher leurs informations.
    foreach ($serveurs as $nom => $infos) {

        $cpu = $infos["cpu"];
        $ram = $infos["ram"];
        $status = $infos["status"];

        // Calcul du score du serveur.
        $score = 100 - ($cpu + $ram) / 2;

        // Détermination de l'état et de la couleur.
        if ($status == "0") {

            $couleur = "rgb(200,200,200)";
            $etat = "ATTENTION";
            $statusTexte = "offline";

        } elseif ($cpu > 85 || $ram > 90) {

            $couleur = "rgb(255,180,180)";
            $etat = "CRITIQUE";
            $statusTexte = "online";

        } elseif ($score >= 50) {

            $couleur = "rgb(180,255,180)";
            $etat = "OK";
            $statusTexte = "online";

        } else {

            $couleur = "rgb(255,220,150)";
            $etat = "ATTENTION";
            $statusTexte = "online";
        }

        // Affichage de la ligne HTML avec sa couleur conditionnelle.
        echo "<tr class='row' style='background-color: $couleur;'>";

        echo "<td class='serveur'>$nom</td>";
        echo "<td class='cpu'>$cpu</td>";
        echo "<td class='ram'>$ram</td>";
        echo "<td class='status'>$statusTexte</td>";
        echo "<td class='score'>$score</td>";
        echo "<td class='etat'>$etat</td>";

        echo "</tr>";
    }

    ?>

</table>

<h3>Résumé</h3>

<p>Serveurs online :
    <span id="total_online_servers"><?php echo $totalOnline; ?></span>
</p>

<p>Score moyen :
    <span id="moy_scores"><?php echo round($moyScores, 1); ?></span>
</p>

<p>Meilleur serveur :
    <span id="best_serv">
        <?php echo $meilleurServeur . " (" . $meilleurScore . ")"; ?>
    </span>
</p>

</body>
</html>
