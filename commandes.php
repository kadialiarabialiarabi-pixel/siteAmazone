<?php
require 'header.php';
require 'connexion_bd.php';

// Vérifier que le client est connecté
if (!isset($_SESSION['client_id'])) {
    echo "<div class='container'>
            <p class='message-err'>🔐 Vous devez être connecté pour accéder à vos commandes.</p>
            <a href='connexion.php' class='btn'>Se connecter</a>
          </div>";
    require 'footer.php';
    exit;
}

$client_id = $_SESSION['client_id'];
$msg_ok    = '';

// ---- Valider la commande (depuis le panier) ----
if (isset($_GET['action']) && $_GET['action'] === 'valider') {
    if (empty($_SESSION['panier'])) {
        $msg_err = "Votre panier est vide, impossible de commander.";
    } else {
        // Créer la commande
        $stmt = $pdo->prepare("INSERT INTO commandes (id_client, date_commande) VALUES (?, ?)");
        $stmt->execute([$client_id, date('Y-m-d')]);
        $id_commande = $pdo->lastInsertId();

        // Insérer les lignes de commande
        $stmt2 = $pdo->prepare(
            "INSERT INTO ligne_commandes (id_commande, id_article, quantite, total)
             VALUES (?, ?, ?, ?)"
        );
        foreach ($_SESSION['panier'] as $item) {
            $total_ligne = $item['prix'] * $item['quantite'];
            $stmt2->execute([$id_commande, $item['id'], $item['quantite'], $total_ligne]);
        }

        // Vider le panier
        $_SESSION['panier'] = [];
        $msg_ok = "✅ Commande #$id_commande enregistrée avec succès ! Merci pour votre achat.";
    }
}
?>

<div class="container">
    <h2>📋 Mes Commandes</h2>

    <p style="margin-bottom:20px; color:#666;">
        Connecté en tant que : <strong><?= htmlspecialchars($_SESSION['client_prenom'] . ' ' . $_SESSION['client_nom']) ?></strong>
    </p>

    <?php if (!empty($msg_ok)): ?>
        <p class="message-ok"><?= htmlspecialchars($msg_ok) ?></p>
    <?php endif; ?>
    <?php if (!empty($msg_err)): ?>
        <p class="message-err"><?= htmlspecialchars($msg_err) ?></p>
    <?php endif; ?>

    <?php
    // Récupérer toutes les commandes du client
    $stmt = $pdo->prepare("SELECT * FROM commandes WHERE id_client = ? ORDER BY date_commande DESC");
    $stmt->execute([$client_id]);
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($commandes)): ?>
        <div style="text-align:center; padding:50px; background:white; border-radius:8px;">
            <p style="font-size:50px; margin-bottom:15px;">📭</p>
            <p style="color:#666; font-size:16px;">Vous n'avez pas encore de commande.</p>
            <a href="index.php" class="btn" style="margin-top:15px;">Faire mes achats</a>
        </div>

    <?php else: ?>

        <?php foreach ($commandes as $cmd): ?>
        <div style="background:white; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08); margin-bottom:20px; overflow:hidden;">

            <!-- En-tête commande -->
            <div style="background:#232f3e; color:white; padding:12px 20px; display:flex; justify-content:space-between; align-items:center;">
                <span>
                    <strong>Commande #<?= $cmd['id'] ?></strong>
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    Date : <?= date('d/m/Y', strtotime($cmd['date_commande'])) ?>
                </span>
                <button onclick="toggleDetails(<?= $cmd['id'] ?>)"
                        style="background:#ff9900; border:none; color:#232f3e; padding:5px 12px; border-radius:4px; cursor:pointer; font-weight:bold;">
                    Détails ▼
                </button>
            </div>

            <!-- Lignes de la commande -->
            <div id="details-<?= $cmd['id'] ?>" style="display:none; padding:15px;">
                <?php
                $stmt2 = $pdo->prepare(
                    "SELECT lc.*, a.nom, a.prix as prix_unit
                     FROM ligne_commandes lc
                     JOIN articles a ON lc.id_article = a.id
                     WHERE lc.id_commande = ?"
                );
                $stmt2->execute([$cmd['id']]);
                $lignes = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                $total_cmd = 0;
                ?>
                <table>
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $l): $total_cmd += $l['total']; ?>
                        <tr>
                            <td><?= htmlspecialchars($l['nom']) ?></td>
                            <td><?= number_format($l['prix_unit'], 0, ',', ' ') ?> FCFA</td>
                            <td><?= $l['quantite'] ?></td>
                            <td style="color:#ff9900; font-weight:bold;"><?= number_format($l['total'], 0, ',', ' ') ?> FCFA</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:right; font-weight:bold;">TOTAL :</td>
                            <td style="font-weight:bold; font-size:16px; color:#ff9900;"><?= number_format($total_cmd, 0, ',', ' ') ?> FCFA</td>
                        </tr>
                    </tfoot>
                </table>

                <div style="margin-top:10px;">
                    <button onclick="window.print()" class="btn" style="font-size:13px; padding:7px 14px;">🖨️ Imprimer le bon</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    <?php endif; ?>
</div>

<script>
function toggleDetails(id) {
    var el = document.getElementById('details-' + id);
    el.style.display = (el.style.display === 'none') ? 'block' : 'none';
}
</script>

<?php require 'footer.php'; ?>
