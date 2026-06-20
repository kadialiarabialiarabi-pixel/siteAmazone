<?php
session_start();
// Détruire les données de session du client
unset($_SESSION['client_id']);
unset($_SESSION['client_nom']);
unset($_SESSION['client_prenom']);
unset($_SESSION['client_email']);

// Rediriger vers la page de connexion
header("Location: connexion.php?deconnecte=1");
exit;
?>
