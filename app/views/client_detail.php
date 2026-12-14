<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="../">
    <title><?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?> - Pharmacie Central</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <?php include 'header.php'; ?>

    <main>
        <div class="section-header">
            <div>
                <h1><?= htmlspecialchars($client['nom'] . ' ' . $client['prenom']) ?></h1>
                <p>Détails du client</p>
            </div>

            <span class="client-id">#<?= (int) $client['id'] ?></span>
        </div>

        <a class="back-link" href="clients?page=<?= $listPage ?>">← Retour à la liste</a>

        <section class="detail-card">
            <h2>Coordonnées</h2>
            <dl class="detail-grid">
                <div>
                    <dt>Téléphone</dt>
                    <dd><?= htmlspecialchars($client['telephone'] ?? 'Non renseigné') ?></dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd><?= htmlspecialchars($client['email'] ?? 'Non renseigné') ?></dd>
                </div>
            </dl>
        </section>

        <section class="detail-card">
            <h2>Historique des commandes</h2>
            <?php if ($commandes === []): ?>
                <p class="item-description">Ce client n'a pas encore passé de commande.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th>Commande</th>
                                <th>Date</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commandes as $commande): ?>
                                <tr>
                                    <td>#<?= (int) $commande['id'] ?></td>
                                    <td><?= htmlspecialchars($commande['date_commande']) ?></td>
                                    <td><?= number_format((float) $commande['total'], 2, ',', ' ') ?> Ar</td>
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
