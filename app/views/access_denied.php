<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Accès refusé</title>
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="container">
<?php include __DIR__ . '/header.php'; ?>
<div class="error-container">
<span class="count">403</span>
<h1>Accès refusé !</h1>
<p>Vous devez être connecté pour accéder à cette page ou vous ete pas admin</p>
<a href="/login" class="btn-retour">Se connecter</a>
</div>
<?php include __DIR__ . '/footer.php'; ?>
</div>
</body>
</html>