
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un client - Pharmacie Central</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include __DIR__ . '/header.php'; ?>

    <main class="detail-card">

        <h2>Modifier le client</h2>

        <?php if (!empty($error)): ?>
            <p class="form-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form action="/clients/<?= (int) $client['id'] ?>/edit"
              method="POST">

            <div class="form-group">
                <label for="nom">Nom *</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    maxlength="50"
                    value="<?= htmlspecialchars($client['nom']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    maxlength="50"
                    value="<?= htmlspecialchars($client['prenom']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="100"
                    value="<?= htmlspecialchars($client['email'] ?? '') ?>"
                >
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input
                    type="tel"
                    id="telephone"
                    name="telephone"
                    maxlength="20"
                    value="<?= htmlspecialchars($client['telephone'] ?? '') ?>"
                >
            </div>

            <button type="submit" class="btn-retour">
                Enregistrer les modifications
            </button>

            <a href="/clients/<?= (int) $client['id'] ?>"
               class="back-link">
                Annuler
            </a>

        </form>

    </main>

    <?php include __DIR__ . '/footer.php'; ?>

</div>

</body>
</html>
