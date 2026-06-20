<?php
require 'header.php';
require 'connexion_bd.php';

// Vérifier que le formulaire a bien été soumis
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: inscription.php");
    exit;
}

// Récupérer et nettoyer les données
$nom     = trim($_POST['nom']     ?? '');
$prenom  = trim($_POST['prenom']  ?? '');
$adresse = trim($_POST['adresse'] ?? '');
$ville   = trim($_POST['ville']   ?? '');
$email   = trim($_POST['email']   ?? '');
$passwrd = trim($_POST['passwrd'] ?? '');

// Validation basique
$erreurs = [];
if (empty($nom))     $erreurs[] = "Le nom est obligatoire.";
if (empty($prenom))  $erreurs[] = "Le prénom est obligatoire.";
if (empty($email))   $erreurs[] = "L'e-mail est obligatoire.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'e-mail n'est pas valide.";
if (strlen($passwrd) < 6) $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères.";
?>

<div class="container">
    <h2>📝 Inscription</h2>

    <?php if (!empty($erreurs)): ?>
        <div class="message-err">
            <strong>Erreurs :</strong>
            <ul style="margin-top:8px; padding-left:20px;">
                <?php foreach ($erreurs as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <a href="inscription.php" class="btn">← Retour au formulaire</a>

    <?php else: ?>

        <?php
        // Vérifier si l'e-mail existe déjà
        $stmt = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo "<p class='message-err'>❌ Cet e-mail est déjà utilisé. <a href='connexion.php' style='color:#721c24;'>Se connecter ?</a></p>";
        } else {
            // Hacher le mot de passe
            $hash = password_hash($passwrd, PASSWORD_DEFAULT);

            // Insérer le client dans la base de données
            $stmt = $pdo->prepare(
                "INSERT INTO clients (nom, prenom, adresse, ville, email, passwrd)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $ok = $stmt->execute([$nom, $prenom, $adresse, $ville, $email, $hash]);

            if ($ok) {
                echo "<div class='message-ok'>
                    ✅ <strong>Inscription réussie !</strong><br>
                    Bienvenue <strong>" . htmlspecialchars($prenom . ' ' . $nom) . "</strong> !<br>
                    Vous pouvez maintenant vous connecter.
                </div>";
                echo "<a href='connexion.php' class='btn'>Se connecter maintenant</a>";
            } else {
                echo "<p class='message-err'>❌ Une erreur est survenue. Veuillez réessayer.</p>
                      <a href='inscription.php' class='btn'>← Retour</a>";
            }
        }
        ?>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
