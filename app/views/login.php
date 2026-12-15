<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Pharmcie Central</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <div class="logo">
            <span class="logo-icon">✚</span>
            <h2>Pharmcie Central</h2>
        </div>

        <div class="auth-header">
            <h1>Bon retour !</h1>
            <h3><a href="/">go to accueil</a></h3>
            <p>ou Connectez-vous à votre espace de gestion.</p>
        </div>

        <?php if (!empty($notice)): ?>
            <p role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="/login" method="POST">

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Se souvenir de moi
                </label>
                <a href="/reinitialisation">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="auth-button">Se connecter</button>

        </form>

        <div class="auth-footer">
            Vous n'avez pas de compte ?
            <a href="/register">Créer un compte</a>
        </div>

    </div>

    <p class="copyright">© 2026 Pharmacie Central. Tous droits réservés.</p>
</div>

</body>
</html>
