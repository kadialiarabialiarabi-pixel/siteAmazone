<?php
require 'header.php';
?>

<div class="container">
    <h2>🔐 Se connecter</h2>

    <?php if (isset($_GET['erreur'])): ?>
        <p class="message-err">❌ E-mail ou mot de passe incorrect. Veuillez réessayer.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deconnecte'])): ?>
        <p class="message-ok">✅ Vous avez été déconnecté avec succès.</p>
    <?php endif; ?>

    <div style="max-width:400px; background:white; border-radius:8px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        <fieldset style="border:1px solid #ddd; padding:20px; border-radius:6px;">
            <legend style="font-weight:bold; color:#232f3e; padding:0 10px;">Vos coordonnées</legend>

            <form action="traitement.php" method="POST">

                <div class="form-group">
                    <label for="email">Mail :</label>
                    <input type="email" name="email" id="email"
                           placeholder="exemple@email.com" required
                           value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="passwrd">Passwrd :</label>
                    <input type="password" name="passwrd" id="passwrd"
                           placeholder="Votre mot de passe" required>
                </div>

                <button type="submit" class="btn" style="width:100%; margin-bottom:10px;">Se connecter</button>
            </form>

            <a href="inscription.php" class="btn btn-secondary" style="width:100%; text-align:center; display:block;">S'inscrire</a>
        </fieldset>
    </div>
</div>

<?php require 'footer.php'; ?>
