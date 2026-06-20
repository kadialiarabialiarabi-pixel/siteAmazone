<?php
require 'header.php';
require 'connexion_bd.php';

// Initialiser le panier en session
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// ---- Traitement des actions ----
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Ajouter un article
if ($action === 'ajouter' && isset($_POST['id_article'])) {
    $id  = (int)$_POST['id_article'];
    $qty = (int)($_POST['quantite'] ?? 1);

    // Récupérer le prix de l'article
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $art = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($art) {
        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]['quantite'] += $qty;
        } else {
            $_SESSION['panier'][$id] = [
                'id'       => $art['id'],
                'nom'      => $art['nom'],
                'prix'     => $art['prix'],
                'quantite' => $qty,
            ];
        }
        $msg_ok = "✅ « {$art['nom']} » ajouté au panier !";
    }
}

// Modifier la quantité
if ($action === 'modifier' && isset($_POST['id_article'])) {
    $id  = (int)$_POST['id_article'];
    $qty = (int)$_POST['quantite'];
    if ($qty <= 0) {
        unset($_SESSION['panier'][$id]);
    } else {
        $_SESSION['panier'][$id]['quantite'] = $qty;
    }
}

// Supprimer un article
if ($action === 'supprimer' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    unset($_SESSION['panier'][$id]);
    $msg_ok = "Article supprimé du panier.";
}

// Vider le panier
if ($action === 'vider') {
    $_SESSION['panier'] = [];
    $msg_ok = "Panier vidé.";
}

// Calcul du total général
$total_general = 0;
foreach ($_SESSION['panier'] as $item) {
    $total_general += $item['prix'] * $item['quantite'];
}
?>

<div class="container">
    <h2>🛒 Mon Panier</h2>

    <?php if (isset($msg_ok)): ?>
        <p class="message-ok"><?= htmlspecialchars($msg_ok) ?></p>
    <?php endif; ?>

    <?php if (empty($_SESSION['panier'])): ?>
        <div style="text-align:center; padding:60px; background:white; border-radius:8px;">
            <p style="font-size:60px; margin-bottom:20px;">🛒</p>
            <p style="font-size:18px; color:#666; margin-bottom:20px;">Votre panier est vide.</p>
            <a href="index.php" class="btn">Continuer mes achats</a>
        </div>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['panier'] as $id => $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['nom']) ?></strong></td>
                    <td><?= number_format($item['prix'], 0, ',', ' ') ?> FCFA</td>
                    <td>
                        <!-- Formulaire de modification de quantité -->
                        <form action="panier.php" method="POST" style="display:inline-flex; gap:5px; align-items:center;">
                            <input type="hidden" name="action"     value="modifier">
                            <input type="hidden" name="id_article" value="<?= $id ?>">
                            <input type="number"  name="quantite"  value="<?= $item['quantite'] ?>"
                                   min="0" max="99"
                                   style="width:60px; padding:5px; border:1px solid #ccc; border-radius:4px;">
                            <button type="submit" class="btn" style="padding:5px 10px; font-size:12px;">OK</button>
                        </form>
                    </td>
                    <td style="font-weight:bold; color:#ff9900;">
                        <?= number_format($item['prix'] * $item['quantite'], 0, ',', ' ') ?> FCFA
                    </td>
                    <td>
                        <a href="panier.php?action=supprimer&id=<?= $id ?>"
                           class="btn btn-danger"
                           style="font-size:12px; padding:6px 12px;"
                           onclick="return confirm('Supprimer cet article ?')">
                            🗑 Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background:#f9f9f9;">
                    <td colspan="3" style="text-align:right; font-weight:bold; font-size:16px;">TOTAL :</td>
                    <td colspan="2" style="font-weight:bold; font-size:18px; color:#ff9900;">
                        <?= number_format($total_general, 0, ',', ' ') ?> FCFA
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Boutons d'action -->
        <div style="margin-top:20px; display:flex; gap:15px; flex-wrap:wrap;">
            <a href="index.php" class="btn btn-secondary">← Continuer mes achats</a>
            <a href="panier.php?action=vider" class="btn btn-danger"
               onclick="return confirm('Vider tout le panier ?')">🗑 Vider le panier</a>

            <?php if (isset($_SESSION['client_id'])): ?>
                <a href="commandes.php?action=valider" class="btn">✅ Commander maintenant</a>
            <?php else: ?>
                <a href="connexion.php" class="btn">🔐 Se connecter pour commander</a>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
