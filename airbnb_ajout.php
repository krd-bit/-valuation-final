<?php
require_once 'config.php';

if (isset($_POST['valider'])) {
    $name = $_POST['nom'];
    $ville = $_POST['ville'];
    $price = $_POST['prix'];
    $host = $_POST['proprietaire'];
    $img = $_POST['image'];
    $id = rand(100000, 999999); 

    $sql = "INSERT INTO listings (id, name, neighbourhood_group_cleansed, price, host_name, picture_url, review_scores_value) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$id, $name, $ville, $price, $host, $img, 5.0]);

    header("Location: airbnb_liste.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <div class="conteneur">
        <h2>Nouvelle Annonce</h2>
        <form method="post" class="form-ajout">
            <input type="text" name="nom" placeholder="Titre" required>
            <input type="text" name="ville" placeholder="Ville" required>
            <input type="text" name="proprietaire" placeholder="Propriétaire" required>
            <input type="number" name="prix" placeholder="Prix" required>
            <input type="url" name="image" placeholder="URL Image" required>
            
            <button name="valider">Enregistrer</button>
        </form>
        <br>
        <a href="airbnb_liste.php">Retour</a>
    </div>
</body>
</html>