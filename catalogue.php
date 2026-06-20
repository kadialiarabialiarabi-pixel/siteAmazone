<?php
require 'header.php';
require 'connexion_bd.php';

// Vérifier que l'ID est passé en paramètre
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container'><p class='message-err'>Article introuvable.</p></div>";
    require 'footer.php';
    exit;
}

$id = (int)$_GET['id'];

// Récupérer l'article
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    echo "<div class='container'><p class='message-err'>Article introuvable.</p></div>";
    require 'footer.php';
    exit;
}
?>

<div class="container">
    <p style="margin-bottom:15px;"><a href="index.php" style="color:#ff9900;">← Retour à l'accueil</a></p>

    <h2>📦 <?= htmlspecialchars($article['nom']) ?></h2>

    <div style="background:white; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); padding:30px; display:flex; gap:30px; flex-wrap:wrap;">

        <!-- Photo -->
        <div style="flex:0 0 280px;">
            <?php
            $photo_path = "images/" . htmlspecialchars($article['photo']);
            if ($article['photo'] && file_exists($photo_path)):
            ?>
                <img src="<?= $photo_path ?>" alt="<?= htmlspecialchars($article['nom']) ?>"
                     style="width:100%; border-radius:6px; border:1px solid #ddd;">
            <?php else: ?>
                <div style="width:100%; height:250px; background:#e0e0e0; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:80px;">
                    <?php
                    $icons = ['Electronique'=>'💻','Electromenager'=>'🏠','Vetement'=>'👕','Joue'=>'🎮'];
                    echo $icons[$article['type']] ?? '📦';
                    ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Détails -->
        <div style="flex:1; min-width:250px;">
            <table style="margin-bottom:20px; box-shadow:none;">
                <tr>
                    <th style="background:#f5f5f5; color:#333; width:130px;">Nom</th>
                    <td><?= htmlspecialchars($article['nom']) ?></td>
                </tr>
                <tr>
                    <th style="background:#f5f5f5; color:#333;">Catégorie</th>
                    <td><?= htmlspecialchars($article['type']) ?></td>
                </tr>
                <tr>
                    <th style="background:#f5f5f5; color:#333;">Prix</th>
                    <td style="color:#ff9900; font-weight:bold; font-size:18px;">
                        <?= number_format($article['prix'], 0, ',', ' ') ?> FCFA
                    </td>
                </tr>
                <tr>
                    <th style="background:#f5f5f5; color:#333;">Description</th>
                    <td><?= htmlspecialchars($article['description']) ?></td>
                </tr>
                <tr>
                    <th style="background:#f5f5f5; color:#333;">Livraison</th>
                    <td>Livraison rapide (EX...) paiement sur place ; N'Djamena-Tchad.</td>
                </tr>
            </table>

            <!-- Formulaire d'ajout au panier -->
            <div style="background:#fff8f0; border:2px solid #ff9900; border-radius:8px; padding:20px;">
                <h3 style="color:#232f3e; margin-bottom:15px;">🛒 Ajouter au panier</h3>
                <form action="panier.php" method="POST">
                    <input type="hidden" name="action"     value="ajouter">
                    <input type="hidden" name="id_article" value="<?= $article['id'] ?>">

                    <div class="form-group">
                        <label for="quantite">Quantité :</label>
                        <select name="quantite" id="quantite" style="width:auto; padding:8px; border:1px solid #ccc; border-radius:4px;">
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn">Ajouter au panier</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Autres articles du même type -->
    <?php
    $stmt2 = $pdo->prepare("SELECT * FROM articles WHERE type = ? AND id != ? LIMIT 4");
    $stmt2->execute([$article['type'], $article['id']]);
    $similaires = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($similaires)):
    ?>
    <h2 style="margin-top:40px;">Articles similaires</h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:15px;">
        <?php foreach ($similaires as $sim): ?>
        <div style="background:white; border-radius:8px; padding:15px; text-align:center; box-shadow:0 1px 4px rgba(0,0,0,0.1);">
            <p style="font-weight:bold; margin-bottom:5px;"><?= htmlspecialchars($sim['nom']) ?></p>
            <p style="color:#ff9900; font-weight:bold;"><?= number_format($sim['prix'], 0, ',', ' ') ?> FCFA</p>
            <a href="catalogue.php?id=<?= $sim['id'] ?>" class="btn" style="font-size:12px; padding:6px 12px; margin-top:8px;">Voir</a>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
