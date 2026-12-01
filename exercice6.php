<?php
function calculateArea(float $longueur, float $largeur) : float 
{
    return $longueur * $largeur;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Surface des pièces</h1>
    <p>Chambre : <?= calculateArea(3, 3) ?> m²</p>
    <p>Salon : <?= calculateArea(5, 4) ?> m²</p>
</body>
</html>