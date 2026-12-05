
<?php

// Déclaration du tableau associatif etudiantsNote
// Chaque clé représente un étudiant et chaque valeur sa moyenne.
$etudiantsNote = [
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
];

// Fonction qui vérifie si un étudiant est admissible.
// Retourne true si la note est supérieure ou égale à 10.
function estAdmissible($note) {
    return $note >= 10;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Étudiants - Notes</title>
</head>
<body>

    <table id="table1" border="1">

        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>

        <?php
        // Parcours du tableau associatif avec foreach.
        foreach ($etudiantsNote as $etudiant => $note) {

            // Vérification de l'admissibilité.
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
        ?>

            <tr class="row">
                <td class="etud"><?php echo $etudiant; ?></td>

                <td class="note" style="background-color: <?php echo $couleur; ?>">
                    <?php echo $note; ?>
                </td>
            </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
