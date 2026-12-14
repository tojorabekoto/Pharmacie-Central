<?php
$activeSection = 'commandes';
$base = htmlspecialchars(rtrim(Flight::request()->base, '/'));
$id = (int) $commande['id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #<?= $id ?> - Pharmacie Central</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<div class="container">
    <?php include __DIR__ . '/header.php'; ?>

    <main>
        <a class="back-link" href="<?= $base ?>/commandes">← Retour aux commandes</a>
        <div class="section-header">
            <div>
                <h1>Commande #<?= $id ?></h1>
                <p><?= htmlspecialchars($commande['client_nom'] . ' ' . $commande['client_prenom']) ?>
                    · <?= htmlspecialchars($commande['date_commande']) ?></p>
            </div>
            <span class="count"><?= htmlspecialchars($statusLabel) ?></span>
        </div>

        <section class="detail-card">
            <h2>Lignes de commande</h2>
            <?php if ($lignes === []): ?>
                <p>Cette commande ne contient aucune ligne.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th>Médicament</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Sous-total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lignes as $ligne): ?>
                                <tr>
                                    <td><?= htmlspecialchars($ligne['nom']) ?></td>
                                    <td><?= (int) $ligne['quantite'] ?></td>
                                    <td><?= number_format((float) $ligne['unit_price'], 2, ',', ' ') ?> Ar</td>
                                    <td><?= number_format((float) $ligne['sous_total'], 2, ',', ' ') ?> Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <p><strong>Total</strong> <?= number_format((float) $commande['total'], 2, ',', ' ') ?> Ar</p>
        </section>

        <?php if ($canEdit): ?>
            <a class="back-link" href="<?= $base ?>/commandes/<?= $id ?>/edit">Modifier la commande</a>
        <?php endif; ?>
        <?php if ($actions !== []): ?>
            <form method="post" action="<?= $base ?>/commandes/<?= $id ?>/status">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
                <?php foreach ($actions as $status => $label): ?>
                    <button type="submit" name="status" value="<?= $status ?>"
                            class="<?= $status === 'cancelled' ? 'btn-delete' : 'btn-retour' ?>">
                        <?= htmlspecialchars($label) ?>
                    </button>
                <?php endforeach; ?>
            </form>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>
</div>
</body>
</html>
