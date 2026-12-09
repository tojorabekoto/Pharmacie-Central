<?php
$code = $_GET['code'] ?? '500';

$erreurs = [
    '403' => [
        'titre' => 'Accès interdit',
        'message' => "Vous n'avez pas l'autorisation d'accéder à cette page."
    ],
    '404' => [
        'titre' => 'Page introuvable',
        'message' => "La page que vous recherchez n'existe pas."
    ],
    '500' => [
        'titre' => 'Erreur serveur',
        'message' => "Une erreur interne est survenue sur le serveur."
    ]
];

$erreur = $erreurs[$code] ?? $erreurs['500'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur <?= htmlspecialchars($code) ?></title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="error-container">
    <h1><?= htmlspecialchars($code) ?></h1>

    <h2><?= htmlspecialchars($erreur['titre']) ?></h2>

    <p><?= htmlspecialchars($erreur['message']) ?></p>

    <a href="index.php" class="btn-retour">
        Retour à l'accueil
    </a>
</div>

</body>
</html>
