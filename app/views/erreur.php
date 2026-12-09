<?php $activeSection = 'clients'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= htmlspecialchars($basePath) ?>">
    <title>Client introuvable - PharmaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/header.php'; ?>

    <main class="error-container">
        <span class="count">Erreur 404</span>
        <h1>Client introuvable</h1>
        <p>Aucune fiche client ne correspond à cet identifiant.</p>
        <a href="clients?page=<?= $listPage ?>" class="btn-retour">Retour à la liste des clients</a>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</div>

</body>
</html>
