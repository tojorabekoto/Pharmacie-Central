<?php
$activeSection = 'commandes';
$base = htmlspecialchars(rtrim(Flight::request()->base, '/'));
$listUrl = $base . '/commandes';
$detailUrl = $commande === null ? $listUrl : $listUrl . '/' . (int) $commande['id'];
$action = $commande === null ? $listUrl . '/create' : $detailUrl . '/edit';
$title = $commande === null ? 'Nouvelle commande' : 'Modifier la commande #' . (int) $commande['id'];
$lignes = $lignes ?: [[], []];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Pharmacie Central</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/header.php'; ?>

    <main class="detail-card">
        <a class="back-link" href="<?= $detailUrl ?>">← Retour</a>
        <h1><?= htmlspecialchars($title) ?></h1>
        <?php if ($error !== null): ?>
            <p class="form-error" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($clients === [] || $medicaments === []): ?>
            <p>Un client et un médicament doivent être enregistrés avant de saisir une commande.</p>
        <?php else: ?>
            <form method="post" action="<?= $action ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                <div class="form-group">
                    <label for="client_id">Client</label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Sélectionner un client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= (int) $client['id'] ?>" <?= $clientId === (int) $client['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <h2>Lignes de commande</h2>
                <div id="lignes" data-max-lines="<?= (int) $maxLines ?>">
                    <?php foreach ($lignes as $ligne): ?>
                        <fieldset class="form-group">
                            <legend>Ligne de commande</legend>
                            <label>Médicament
                                <select name="medicament_id[]">
                                    <option value="">Sélectionner un médicament</option>
                                    <?php foreach ($medicaments as $medicament): ?>
                                        <option value="<?= (int) $medicament['id'] ?>"
                                            <?= ($ligne['medicament_id'] ?? null) === (int) $medicament['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($medicament['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>Quantité
                                <input type="number" name="quantite[]" min="1" step="1"
                                       value="<?= htmlspecialchars((string) ($ligne['quantite'] ?? '')) ?>">
                            </label>
                            <button type="button" data-remove-line>Retirer la ligne</button>
                        </fieldset>
                    <?php endforeach; ?>
                </div>

                <button type="button" id="ajouter-ligne">Ajouter une ligne</button>
                <button type="submit" class="btn-retour">Enregistrer la commande</button>
            </form>

            <script>
                const lines = document.querySelector('#lignes');
                const addLine = document.querySelector('#ajouter-ligne');
                const limit = Number(lines.dataset.maxLines);
                const blankLine = lines.firstElementChild.cloneNode(true);
                blankLine.querySelector('select').value = '';
                blankLine.querySelector('input').value = '';

                function updateLineButtons() {
                    addLine.disabled = lines.childElementCount >= limit;
                    for (const button of lines.querySelectorAll('[data-remove-line]')) {
                        button.disabled = lines.childElementCount === 1;
                    }
                }

                addLine.addEventListener('click', () => {
                    const line = blankLine.cloneNode(true);
                    lines.append(line);
                    updateLineButtons();
                    line.querySelector('select').focus();
                });

                lines.addEventListener('click', (event) => {
                    if (event.target.matches('[data-remove-line]') && lines.childElementCount > 1) {
                        event.target.closest('fieldset').remove();
                        updateLineButtons();
                        addLine.focus();
                    }
                });
                updateLineButtons();
            </script>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</div>
</body>
</html>
