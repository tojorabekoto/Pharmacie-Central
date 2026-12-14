
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Pharmacie Central</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include 'header.php'; ?>

    <main>

        <div class="section-header">
            <div>
                <h1>Liste des clients</h1>
                <p>Consultez les informations de vos clients.</p>
            </div>

            <span class="count">
                <?= $totalItems ?> clients
            </span>
            <a href="/clients/create" class="btn-retour">
                Ajouter un client
            </a>
        </div>

        <div class="medicament-list">

            <?php foreach ($clients as $client): ?>

               <a class="medicament-link" href="clients/<?= (int) $client['id'] ?>?page=<?= $currentPage ?>">

                <div class="medicament-item">

                    <div class="medicament-info">
                        <div class="medicament-icon">👤</div>

                        <div>
                            <h3>
                                    <?= htmlspecialchars($client["nom"] . " " . $client["prenom"]) ?>
                            </h3>

                            <p class="item-description">
                                <?= htmlspecialchars($client["telephone"] ?? '') ?>
                                <?php if (!empty($client["email"])): ?>
                                    · <?= htmlspecialchars($client["email"]) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        
                    </div>

                    <span class="client-id">
                        #<?= $client["id"] ?>
                    </span>

                    <?php if (isset($_SESSION['user']['id'])): ?>

                        <div class="client-actions">

                            <a href="/clients/<?= (int) $client['id'] ?>/edit"
                            class="btn-retour">
                                Modifier
                            </a>

                            <form
                                action="/clients/<?= (int) $client['id'] ?>/delete"
                                method="POST"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ? Cette action supprimera également ses commandes.');"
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
            <nav class="pagination" aria-label="Pagination des clients">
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
