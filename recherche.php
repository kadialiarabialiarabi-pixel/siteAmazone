<?php
require 'header.php';
require 'connexion_bd.php';

$resultats  = [];
$recherche  = false;
$prix_min   = '';
$prix_max   = '';

// Traitement de la recherche
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prix_min  = (int)($_POST['prix_min'] ?? 0);
    $prix_max  = (int)($_POST['prix_max'] ?? 9999999);
    $recherche = true;

    $stmt = $pdo->prepare(
        "SELECT nom, prix FROM articles
         WHERE prix BETWEEN ? AND ?
         ORDER BY prix ASC"
    );
    $stmt->execute([$prix_min, $prix_max]);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container">
    <h2>🔍 Recherche par prix</h2>

    <!-- Formulaire de recherche -->
    <div style="background:white; border-radius:8px; padding:25px; box-shadow:0 2px 8px rgba(0,0,0,0.08); margin-bottom:25px;">
        <form action="recherche.php" method="POST">
            <div style="display:flex; gap:20px; align-items:flex-end; flex-wrap:wrap;">
                <div class="form-group" style="margin:0; flex:1; min-width:150px;">
                    <label for="prix_min">Prix Min (FCFA) :</label>
                    <input type="number" name="prix_min" id="prix_min"
                           min="0" placeholder="0"
                           value="<?= htmlspecialchars($prix_min) ?>">
                </div>
                <div class="form-group" style="margin:0; flex:1; min-width:150px;">
                    <label for="prix_max">Prix Max (FCFA) :</label>
                    <input type="number" name="prix_max" id="prix_max"
                           min="0" placeholder="500000"
                           value="<?= htmlspecialchars($prix_max) ?>">
                </div>
                <div>
                    <button type="submit" class="btn" style="padding:10px 25px;">Rechercher</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Résultats -->
    <?php if ($recherche): ?>
        <h3 style="margin-bottom:15px; color:#555;">
            Résultats pour les articles entre
            <span style="color:#ff9900;"><?= number_format($prix_min, 0, ',', ' ') ?></span> et
            <span style="color:#ff9900;"><?= number_format($prix_max, 0, ',', ' ') ?></span> FCFA
        </h3>

        <?php if (empty($resultats)): ?>
            <p class="message-err">Aucun article trouvé dans cette fourchette de prix.</p>
        <?php else: ?>
            <p style="margin-bottom:10px; color:#666;"><?= count($resultats) ?> article(s) trouvé(s)</p>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prix</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultats as $art): ?>
                    <tr>
                        <td><?= htmlspecialchars($art['nom']) ?></td>
                        <td style="color:#ff9900; font-weight:bold;">
                            <?= number_format($art['prix'], 0, ',', ' ') ?> FCFA
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
