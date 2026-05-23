<?php
if(isset($_POST["valider"])) {

    $numero = $_POST["numero"];
    $client = $_POST["client"];
    $telephone = $_POST["telephone"];
    $description = $_POST["description"];
    $statut = $_POST["statut"];

    $colis = [
        "numero" => $numero,
        "client" => $client,
        "telephone" => $telephone,
        "description" => $description,
        "statut" => $statut
    ];

    $fichier = "colis.json";
    $tableau = json_decode($fichier, true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Colis</title>
</head>
<body>

<div class="container">
    <h1>Ajouter un Colis</h1>

    <form method="post">
        <input type="text" name="numero" placeholder="Numero de suivi" required>
        <input type="text" name="client" placeholder="Nom du client" required>
        <input type="text" name="telephone" placeholder="Telephone" required>
        <input type="text" name="description" placeholder="Description" required>

        <select name="statut" required>
            <option value="">Choisir un statut</option>
            <option value="">En attente</option>
            <option value="">En cours</option>
            <option value="">Livrée</option>
        </select>

        <button type="submit" name="ajouter">Ajouter</button>
    </form>

    <a href="index.php">Voir les colis</a>
</div>
    
</body>
</html>