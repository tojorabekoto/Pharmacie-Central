
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un médicament - Pharmacie Central</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include __DIR__ . '/header.php'; ?>

    <main class="detail-card">

        <h2>Modifier le médicament</h2>

        <?php if (!empty($error)): ?>
            <p class="form-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form action="/medicaments/<?= (int) $medicament['id'] ?>/edit"
              method="POST">

            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom"
                       maxlength="50"
                       value="<?= htmlspecialchars($medicament['nom']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"
                          maxlength="255"><?= htmlspecialchars($medicament['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="prix">Prix (Ar) *</label>
                <input type="number" id="prix" name="prix"
                       min="0" step="any"
                       value="<?= htmlspecialchars((string) $medicament['prix']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="fournisseur_id">Fournisseur *</label>
                <select name="fournisseur_id" id="fournisseur_id" required>

                    <?php foreach ($fournisseurs as $fournisseur): ?>
                        <option
                            value="<?= (int) $fournisseur['id'] ?>"
                            <?= (int) $medicament['fournisseur_id'] === (int) $fournisseur['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($fournisseur['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie *</label>
                <select name="categorie_id" id="categorie_id" required>

                    <?php foreach ($categories as $categorie): ?>
                        <option
                            value="<?= (int) $categorie['id'] ?>"
                            <?= (int) $medicament['categorie_id'] === (int) $categorie['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit" class="btn-retour">
                Enregistrer les modifications
            </button>

            <a href="/medicaments/<?= (int) $medicament['id'] ?>"
               class="back-link">
                Annuler
            </a>

        </form>

    </main>

    <?php include __DIR__ . '/footer.php'; ?>

</div>

</body>
</html>
