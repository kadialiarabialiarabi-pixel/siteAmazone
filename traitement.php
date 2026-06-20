<?php
session_start();
require 'connexion_bd.php';

// Vérifier la méthode
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: connexion.php");
    exit;
}

$email   = trim($_POST['email']   ?? '');
$passwrd = trim($_POST['passwrd'] ?? '');

// Chercher le client par e-mail
$stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$stmt->execute([$email]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifier le mot de passe
// Supporte les deux cas : hash bcrypt (nouveau) ou texte brut (legacy pour jeu de test)
$ok = false;
if ($client) {
    if (password_verify($passwrd, $client['passwrd'])) {
        $ok = true;
    } elseif ($client['passwrd'] === $passwrd) {
        // Compatibilité avec les mots de passe en clair (jeu de données de test)
        $ok = true;
    }
}

if ($ok) {
    // Enregistrer le client en session
    $_SESSION['client_id']     = $client['id'];
    $_SESSION['client_nom']    = $client['nom'];
    $_SESSION['client_prenom'] = $client['prenom'];
    $_SESSION['client_email']  = $client['email'];

    // Rediriger vers la page commandes
    header("Location: commandes.php");
    exit;
} else {
    // Rediriger vers la page connexion avec message d'erreur
    header("Location: connexion.php?erreur=1&email=" . urlencode($email));
    exit;
}
?>
