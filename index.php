<?php
require 'config.php';
require 'src/plantes.php';
$plantes = get_plants($pdo);
require 'includes/header.php';

?>
<h2>Liste des plantes</h2>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
            <th>Seuil d'alerte</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($plantes as $plante): ?>
            <tr class ="<? $plante['sotck']<= $plante['seuil_alerte'] ? 'critique' : '' ?>">
                <td><?= htmlspecialchars($plante['nom']) ?></td>
                <td><?= htmlspecialchars($plante['nom_categorie']) ?></td>
                <td><?= htmlspecialchars($plante['prix']) ?></td>
                <td><?= htmlspecialchars($plante['stock']) ?></td>
                <td><?= htmlspecialchars($plante['seuil_alerte']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require 'includes/footer.php'; ?>
