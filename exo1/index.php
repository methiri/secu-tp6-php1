
<?php

// Slide 57 : Déclaration d'un tableau associatif.
// Chaque clé représente le nom d'un étudiant et chaque valeur sa note.
$etudiantsNote = [
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
];

// Slide 61 : Déclaration d'une fonction avec un paramètre.
// Cette fonction vérifie si la note est supérieure ou égale à 10.
function estAdmissible($note) {

    // Slide 58 : Utilisation de l'opérateur de comparaison >=.
    return $note >= 10;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants - Notes</title>
</head>
<body>

<table id="table1" border="1">

    <tr>
        <th>Etudiant</th>
        <th>Note</th>
    </tr>

    <?php

    // Slide 60 : Utilisation de la boucle foreach
    // pour parcourir le tableau associatif.
    foreach ($etudiantsNote as $etudiant => $note) {

        // Slide 61 : Appel de la fonction estAdmissible().
        // Slide 59 : Utilisation d'une condition if / else.
        if (estAdmissible($note)) {

            // Slide 58 : Affectation d'une valeur à une variable.
            $couleur = "rgb(136,248,136)";

        } else {

            $couleur = "rgb(251,173,173)";
        }

        // Slide 20 : Utilisation de echo pour générer du HTML.
        echo "<tr class='row'>";

        echo "<td class='etud'>$etudiant</td>";

        echo "<td class='note' style='background-color: $couleur;'>$note</td>";

        echo "</tr>";
    }

    ?>

</table>

</body>
</html>
