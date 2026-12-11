<?php $activeSection = 'clients'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title>404</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <?php include __DIR__ . '/header.php'; ?>

    <main class="error-container">
        <span class="count">Erreur 404</span>
        <h1><?= htmlspecialchars($titre ?? 'Page introuvable') ?></h1>
        <p><?= htmlspecialchars($message ?? 'introuvable') ?></p>
        <a href="<?= htmlspecialchars($returnUrl ?? '/') ?>" class="btn-retour">
    Retour
</a>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</div>

</body>
</html>
