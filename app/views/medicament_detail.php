<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="../">
    <title><?= htmlspecialchars($medicament['nom']) ?> - Pharmacie Central</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include 'header.php'; ?>

    <main>
        <div class="section-header">
            <div>
                <h1><?= htmlspecialchars($medicament['nom']) ?></h1>
                <p>Détails du médicament</p>
            </div>

            <span class="price">
                <?= number_format((float) $medicament['prix'], 0, ',', ' ') ?> Ar
            </span>
        </div>

        <a class="back-link" href="medicaments">← Retour à la liste</a>

        <section class="detail-card">
            <h2>Informations générales</h2>
            <dl class="detail-grid">
                <div>
                    <dt>Description</dt>
                    <dd><?= htmlspecialchars($medicament['description'] ?? 'Aucune description disponible.') ?></dd>
                </div>
                <div>
                    <dt>Catégorie</dt>
                    <dd><?= htmlspecialchars($medicament['categorie_nom'] ?? 'Non renseignée') ?></dd>
                </div>
                <?php if (!empty($medicament['categorie_description'])): ?>
                    <div>
                        <dt>Description de la catégorie</dt>
                        <dd><?= htmlspecialchars($medicament['categorie_description']) ?></dd>
                    </div>
                <?php endif; ?>
                <div>
                    <dt>Stock total</dt>
                    <dd><?= (int) $medicament['stock'] ?> unités</dd>
                </div>
                <div>
                    <dt>Fournisseur</dt>
                    <dd><?= htmlspecialchars($medicament['fournisseur_nom'] ?? 'Non renseigné') ?></dd>
                </div>
                <?php if (!empty($medicament['fournisseur_email'])): ?>
                    <div>
                        <dt>Email du fournisseur</dt>
                        <dd><?= htmlspecialchars($medicament['fournisseur_email']) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (!empty($medicament['fournisseur_telephone'])): ?>
                    <div>
                        <dt>Téléphone du fournisseur</dt>
                        <dd><?= htmlspecialchars($medicament['fournisseur_telephone']) ?></dd>
                    </div>
                <?php endif; ?>
            </dl>
        </section>

        <section class="detail-card">
            <h2>Lots en stock</h2>
            <?php if ($lots === []): ?>
                <p class="item-description">Aucun lot en stock pour ce médicament.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="lot-table">
                        <thead>
                            <tr>
                                <th>Numéro de lot</th>
                                <th>Fabrication</th>
                                <th>Expiration</th>
                                <th>Quantité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lots as $lot): ?>
                                <tr>
                                    <td><?= htmlspecialchars($lot['number_lot']) ?></td>
                                    <td><?= htmlspecialchars($lot['date_fabrication']) ?></td>
                                    <td><?= htmlspecialchars($lot['date_expiration']) ?></td>
                                    <td><?= (int) $lot['quantite'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</div>

</body>
</html>
