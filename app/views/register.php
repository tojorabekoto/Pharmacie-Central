
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Pharmacie Central</title>
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <div class="logo">
            <span class="logo-icon">✚</span>
            <h2>Pharmacie Central</h2>
        </div>

        <div class="auth-header">
            <h1>Créer un compte</h1>
            <h3><a href="/">go to accueil</a></h3>
            <p>ou Rejoignez votre espace de gestion de pharmacie.</p>
        </div>

        <form action="/register" method="POST">

            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Minimum 4 caractères" minlength="4" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Répétez votre mot de passe" minlength="4" required>
            </div>

            <button type="submit" class="auth-button">Créer mon compte</button>

        </form>

        <div class="auth-footer">
            Vous avez déjà un compte ?
            <a href="/login">Se connecter</a>
        </div>

    </div>

    <p class="copyright">© 2026 Pharmacie Central. Tous droits réservés.</p>
</div>

</body>
</html>
