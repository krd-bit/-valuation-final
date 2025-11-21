<?php
require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'name';

$colonnes = [
    'name' => 'name',
    'ville' => 'neighbourhood_group_cleansed',
    'price' => 'price',
    'proprietaire' => 'host_name'
];

if (array_key_exists($tri, $colonnes)) {
    $tri_sql = $colonnes[$tri];
} else {
    $tri = 'name';
    $tri_sql = 'name';
}

$limite = 10;
$debut = ($page - 1) * $limite;

$total = $dbh->query("SELECT COUNT(*) FROM listings")->fetchColumn();
$nbPages = ceil($total / $limite);

$sql = "SELECT * FROM listings ORDER BY $tri_sql ASC LIMIT $limite OFFSET $debut";
$resultats = $dbh->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>AirBNB</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>

<div class="conteneur">
    <h1>Locations AirBNB</h1>

    <form method="GET" class="barre-outils">
        <label>Trier par :</label>
        <select name="tri" onchange="this.form.submit()">
            <option value="name" <?= $tri == 'name' ? 'selected' : '' ?>>Nom</option>
            <option value="ville" <?= $tri == 'ville' ? 'selected' : '' ?>>Ville</option>
            <option value="price" <?= $tri == 'price' ? 'selected' : '' ?>>Prix</option>
            <option value="proprietaire" <?= $tri == 'proprietaire' ? 'selected' : '' ?>>Propriétaire</option>
        </select>
        <input type="hidden" name="page" value="1">
        
        <a href="airbnb_ajout.php" class="bouton">Ajouter une annonce</a>
    </form>

    <div class="grille">
        <?php foreach ($resultats as $logement): ?>
            <div class="carte">
                <img src="<?= htmlspecialchars($logement['picture_url']) ?>" alt="Photo">
                <div class="infos">
                    <h3><?= htmlspecialchars($logement['name']) ?></h3>
                    <p>📍 <?= htmlspecialchars($logement['neighbourhood_group_cleansed']) ?></p>
                    <p>👤 Hôte : <?= htmlspecialchars($logement['host_name']) ?></p>
                    <p class="prix"><?= htmlspecialchars($logement['price']) ?> € / nuit</p>
                    <p style="color: orange;">★ <?= htmlspecialchars($logement['review_scores_value'] ?? 'N/A') ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&tri=<?= $tri ?>">« Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $nbPages; $i++): ?>
            <a href="?page=<?= $i ?>&tri=<?= $tri ?>" class="<?= $i == $page ? 'actif' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $nbPages): ?>
            <a href="?page=<?= $page + 1 ?>&tri=<?= $tri ?>">Suivant »</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>