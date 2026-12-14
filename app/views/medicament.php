<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacie Central</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include 'header.php'; ?>

    <main>

        <div class="section-header">
            <div>
                <h1>Liste des médicaments</h1>
                <p>Consultez les médicaments disponibles et leurs prix.</p>
            </div>

            <span class="count">
                <?= $totalItems ?> médicaments
            </span>

            <a href="/medicaments/create" class="btn-retour">
                + Ajouter un médicament
            </a>
        </div>

        <div class="medicament-list">

            <?php foreach ($medicaments as $medicament): ?>

                <a class="medicament-link" href="medicaments/<?= (int) $medicament['id'] ?>">

                <div class="medicament-item">

                    <div class="medicament-info">
                        <div class="medicament-icon">✚</div>

                        <div>
                        <h3>
                                <?= htmlspecialchars($medicament["nom"]) ?>
                        </h3>
                        
                        <p class="item-description">
                            <?= htmlspecialchars($medicament["categorie"] ?? '') ?>
                        </p>
                    </div>
                    </div>

                    <span class="price">
                        <?= number_format((float) $medicament["prix"], 0, ',', ' ') ?> Ar
                    </span>

                <?php if (isset($_SESSION['user']['id'])): ?>

                    <div class="client-actions">

                        <a href="/medicaments/<?= (int) $medicament['id'] ?>/edit"
                        class="btn-retour">
                        Modifier
                        </a>

                        <form
                            action="/medicaments/<?= (int) $medicament['id'] ?>/delete"
                            method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce médicament ?');"
                        >
                            <button type="submit" class="btn-delete">
                                Supprimer
                            </button>
                        </form>

                    </div>

                <?php endif; ?>

                </div>

                </a>    


            <?php endforeach; ?>

        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination des médicaments">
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
