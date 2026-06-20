<?php
require 'header.php';
?>
<div class="logo-container">
    <img src="images/logo_amazon.jpg" alt="Amazon Logo" style="max-width: 300px; height: auto; margin-bottom: 10px; height:20px weight:20px">
    <p>Faites vos achats chez nous!</p>
</div>

<div class="container">
    <h2>📝 Créer un compte</h2>

    <div style="max-width:500px; background:white; border-radius:8px; padding:30px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
        <fieldset style="border:1px solid #ddd; padding:20px; border-radius:6px;">
            <legend style="font-weight:bold; color:#232f3e; padding:0 10px;">Vos coordonnées</legend>

            <form action="insertion.php" method="POST">

                <div class="form-group">
                    <label for="nom">Nom :</label>
                    <input type="text" name="nom" id="nom" placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom :</label>
                    <input type="text" name="prenom" id="prenom" placeholder="Votre prénom" required>
                </div>

                <div class="form-group">
                    <label for="adresse">Adresse :</label>
                    <input type="text" name="adresse" id="adresse" placeholder="Votre adresse">
                </div>

                <div class="form-group">
                    <label for="ville">Ville :</label>
                    <input type="text" name="ville" id="ville" placeholder="Votre ville">
                </div>

                <div class="form-group">
                    <label for="email">Mail :</label>
                    <input type="email" name="email" id="email" placeholder="exemple@email.com" required>
                </div>

                <div class="form-group">
                    <label for="passwrd">Passwrd :</label>
                    <input type="password" name="passwrd" id="passwrd" placeholder="Mot de passe" required minlength="6">
                </div>

                <button type="submit" class="btn" style="width:100%;">S'enregistrer</button>
            </form>
        </fieldset>

        <p style="text-align:center; margin-top:15px; color:#666;">
            Déjà un compte ? <a href="connexion.php" style="color:#ff9900; font-weight:bold;">Se connecter</a>
        </p>
    </div>
</div>

<?php require 'footer.php'; ?>
