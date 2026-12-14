
<?php
$activeSection = 'commandes';
$commandesUrl = htmlspecialchars(rtrim(Flight::request()->base, '/') . '/commandes');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Pharmacie Central</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(rtrim(Flight::request()->base, '/')) ?>/assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include 'header.php'; ?>

    <main>

        <div class="section-header">
            <div>
                <h1>Liste des commandes</h1>
            </div>

            <span class="count">
                <?= $totalItems ?> commandes
            </span>
        </div>

        <?php if ($canWrite): ?>
            <a class="back-link" href="<?= $commandesUrl ?>/create">Nouvelle commande</a>
        <?php endif; ?>
        <?php if ($commandes === []): ?>
            <p>Aucune commande enregistrée.</p>
        <?php endif; ?>

        <div class="medicament-list">

            <?php foreach ($commandes as $commande): ?>

                <div class="medicament-item">

                    <div class="medicament-info">
                        <div class="medicament-icon">📦</div>

                        <div>
                            <h3><a href="<?= $commandesUrl ?>/<?= (int) $commande['id'] ?>">Commande #<?= (int) $commande['id'] ?></a></h3>
                            <p class="item-description">
                                <?= htmlspecialchars($commande["client_nom"] . " " . $commande["client_prenom"]) ?>
                                · <?= htmlspecialchars($commande["date_commande"]) ?>
                                · <?= htmlspecialchars($statusLabels[$commande['status']]) ?>
                            </p>
                            <p class="item-description"><?= htmlspecialchars($commande['lignes'] ?? 'Aucune ligne') ?></p>
                        </div>
                    </div>

                    <span class="price">
                        <?= number_format((float) $commande['total'], 2, ',', ' ') ?> Ar
                    </span>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination des commandes">
                <?php if ($currentPage > 1): ?>
                    <a href="?page=<?= $currentPage - 1 ?>" rel="prev">Précédent</a>
                <?php endif; ?>

                <span>Page <?= $currentPage ?> sur <?= $totalPages ?></span>

                <?php if ($currentPage < $totalPages): ?>
                    <a href="?page=<?= $currentPage + 1 ?>" rel="next">Suivant</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

    </main>

    <?php include 'footer.php'; ?>

</div>

</body>
</html>
