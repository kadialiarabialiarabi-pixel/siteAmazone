<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MonShop - E-Commerce</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        /* ---- EN-TÊTE ---- */
        header {
            background: #232f3e;
            color: white;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        header h1 { font-size: 28px; color: #ff9900; letter-spacing: 1px; }
        header p  { font-size: 12px; color: #ccc; }

        /* ---- BARRE DE NAVIGATION ---- */
        nav {
            background: #37475a;
            padding: 0 30px;
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 0;
        }
        nav ul li a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.2s;
        }
        nav ul li a:hover,
        nav ul li a.active { background: #ff9900; color: #232f3e; }

        /* ---- PANIER BADGE ---- */
        .panier-badge {
            background: #ff9900;
            color: #232f3e;
            border-radius: 50%;
            padding: 2px 7px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 5px;
        }

        /* ---- CONTENU PRINCIPAL ---- */
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        h2 {
            color: #232f3e;
            margin-bottom: 20px;
            border-bottom: 3px solid #ff9900;
            padding-bottom: 8px;
        }

        /* ---- MESSAGES ---- */
        .message-ok  { background:#d4edda; color:#155724; padding:12px; border-radius:5px; margin-bottom:15px; }
        .message-err { background:#f8d7da; color:#721c24; padding:12px; border-radius:5px; margin-bottom:15px; }

        /* ---- BOUTONS ---- */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ff9900;
            color: #232f3e;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
        }
        .btn:hover { background: #e68a00; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-secondary { background: #6c757d; color: white; }

        /* ---- FORMULAIRES ---- */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-group input:focus,
        .form-group select:focus { outline: none; border-color: #ff9900; }

        /* ---- TABLEAUX ---- */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; }
        th { background: #232f3e; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover td { background: #fff8f0; }

        /* ---- PIED DE PAGE ---- */
        footer {
            background: #232f3e;
            color: #ccc;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo-container">
    <img src="images/logo_amazon.jpg" alt="Amazon Logo" style="max-width: 300px; height: auto; margin-bottom: 10px; height:20px weight:10px">
    <p>Faites vos achats chez nous!</p>
</div>
    <div style="color:#ccc; font-size:13px;">
        <?php if (isset($_SESSION['client_nom'])): ?>
            Bonjour, <strong style="color:#ff9900;"><?= htmlspecialchars($_SESSION['client_nom']) ?></strong>
            &nbsp;|&nbsp;<a href="deconnexion.php" style="color:#ff9900;">Se déconnecter</a>
        <?php else: ?>
            <a href="connexion.php" style="color:#ff9900;">Se connecter</a>
        <?php endif; ?>
    </div>
</header>

<nav>
    <ul>
        <li><a href="index.php">🏠 Accueil</a></li>
        <li><a href="catalogue.php">📦 Catalogue</a></li>
        <li>
            <a href="panier.php">🛒 Panier
                <?php
                $nb = 0;
                if (isset($_SESSION['panier'])) {
                    foreach ($_SESSION['panier'] as $item) $nb += $item['quantite'];
                }
                if ($nb > 0) echo "<span class='panier-badge'>$nb</span>";
                ?>
            </a>
        </li>
        <li><a href="commandes.php">📋 Commandes</a></li>
        <li><a href="recherche.php">🔍 Recherche</a></li>
        <li><a href="tri.php">📂 Tri</a></li>
        <li><a href="connexion.php">👤 Connexion</a></li>
    </ul>
</nav>
