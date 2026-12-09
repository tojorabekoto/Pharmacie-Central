
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - PharmaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include 'header.php'; ?>

    <main>

        <div class="section-header">
            <div>
                <h1>Liste des commandes</h1>
                <p>Consultez toutes les commandes enregistrées.</p>
            </div>

            <span class="count">
                <?= $totalItems ?> commandes
            </span>
        </div>

        <div class="medicament-list">

            <?php foreach ($commandes as $commande): ?>

                <div class="medicament-item">

                    <div class="medicament-info">
                        <div class="medicament-icon">📦</div>

                        <div>
                            <h3>Commande #<?= $commande["id"] ?></h3>
                            <p class="item-description">
                                <?= htmlspecialchars($commande["client_nom"] . " " . $commande["client_prenom"]) ?>
                                · <?= htmlspecialchars($commande["date_commande"]) ?>
                            </p>
                        </div>
                    </div>

                    <span class="price">
                        <?= number_format($commande["total"], 0, ',', ' ') ?> Ar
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
