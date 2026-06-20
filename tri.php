<?php
require 'header.php';
require 'connexion_bd.php';

$resultats  = [];
$tri        = false;
$type_choisi = '';

// Types disponibles
$types = ['Electronique', 'Electromenager', 'Vetement', 'Joue'];

// Traitement du tri
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['type'])) {
    $type_choisi = $_POST['type'];
    $tri = true;

    // Sécurité : vérifier que le type est dans la liste autorisée
    if (!in_array($type_choisi, $types)) {
        $type_choisi = '';
        $tri = false;
    } else {
        $stmt = $pdo->prepare(
            "SELECT nom, type, prix FROM articles
             WHERE type = ?
             ORDER BY prix ASC"
        );
        $stmt->execute([$type_choisi]);
        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<div class="container">
    <h2>📂 Tri des articles par type</h2>

    <!-- Formulaire de tri -->
    <div style="background:white; border-radius:8px; padding:25px; box-shadow:0 2px 8px rgba(0,0,0,0.08); margin-bottom:25px;">
        <fieldset style="border:1px solid #ddd; padding:20px; border-radius:6px;">
            <legend style="font-weight:bold; color:#232f3e; padding:0 10px;">Tri des articles par type</legend>

            <form action="tri.php" method="POST">
                <div style="display:flex; gap:15px; align-items:flex-end; flex-wrap:wrap;">
                    <div class="form-group" style="margin:0; flex:1; min-width:200px;">
                        <label for="type">Type de produit :</label>
                        <select name="type" id="type">
                            <?php foreach ($types as $t): ?>
                                <option value="<?= $t ?>"
                                    <?= ($t === $type_choisi) ? 'selected' : '' ?>>
                                    <?= $t ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn" style="padding:10px 25px;">Trier</button>
                    </div>
                </div>
            </form>
        </fieldset>
    </div>

    <!-- Résultats du tri -->
    <?php if ($tri): ?>
        <h3 style="margin-bottom:15px; color:#555;">
            Articles de la catégorie :
            <span style="color:#ff9900;"><?= htmlspecialchars($type_choisi) ?></span>
        </h3>

        <?php if (empty($resultats)): ?>
            <p class="message-err">Aucun article trouvé dans cette catégorie.</p>
        <?php else: ?>
            <p style="margin-bottom:10px; color:#666;"><?= count($resultats) ?> article(s) trouvé(s)</p>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Types</th>
                        <th>Prix</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultats as $art): ?>
                    <tr>
                        <td><?= htmlspecialchars($art['nom']) ?></td>
                        <td>
                            <span style="background:#232f3e; color:white; padding:3px 10px; border-radius:12px; font-size:12px;">
                                <?= htmlspecialchars($art['type']) ?>
                            </span>
                        </td>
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