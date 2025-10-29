<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de la moyenne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Calcul de la moyenne</h2>

<form method="POST" action="">
    Nom : <input type="text" name="nom" required><br><br>
    Note 1 : <input type="number" name="n1" required><br><br>
    Note 2 : <input type="number" name="n2" required><br><br>
    Note 3 : <input type="number" name="n3" required><br><br>
    Note 4 : <input type="number" name="n4" required><br><br>
    Note 5 : <input type="number" name="n5" required><br><br>
    <input type="submit" value="Calculer">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $n1 = $_POST["n1"];
    $n2 = $_POST["n2"];
    $n3 = $_POST["n3"];
    $n4 = $_POST["n4"];
    $n5 = $_POST["n5"];

    if (($n1>=0 && $n1<=20) && ($n2>=0 && $n2<=20) && ($n3>=0 && $n3<=20) && ($n4>=0 && $n4<=20) && ($n5>=0 && $n5<=20)) {
        $moy = ($n1 + $n2 + $n3 + $n4 + $n5) / 5;
        echo "<p class='result'> $nom, votre moyenne est : " . round($moy,2) . "</p>";
    } else {
        echo "<p class='error'>Les notes doivent etre entre 0 et 20 !</p>";
    }
}
?>
</body>
</html>