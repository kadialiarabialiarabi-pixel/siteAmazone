<?php
require 'header.php';
require 'connexion_bd.php';
?>
<div class="logo-container">
    <img src="images/achats.jpeg" alt="Achats">
   
</div>

<div class="container">
    <h2>🛍️ Nos Articles en vente</h2>

    <?php
    // Récupérer tous les articles
    $stmt = $pdo->query("SELECT * FROM articles ORDER BY type, nom");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($articles)) {
        echo "<p class='message-err'>Aucun article disponible pour le moment.</p>";
    } else {
    ?>

    <!-- Grille d'articles -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
        <?php foreach ($articles as $article): ?>
        <div style="background:white; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1); overflow:hidden; text-align:center; transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">

            <!-- Photo de l'article -->
            <a href="catalogue.php?id=<?= $article['id'] ?>">
                <?php
                $photo_path = "images/" . htmlspecialchars($article['photo']);
                if ($article['photo'] && file_exists($photo_path)):
                ?>
                    <img src="<?= $photo_path ?>" alt="<?= htmlspecialchars($article['nom']) ?>"
                         style="width:100%; height:160px; object-fit:cover;">
                <?php else: ?>
                    <!-- Image de substitution si la photo est manquante -->
                    <div style="width:100%; height:160px; background:#e0e0e0; display:flex; align-items:center; justify-content:center; font-size:50px;">
                        <?php
                        $icons = ['Electronique'=>'💻','Electromenager'=>'🏠','Vetement'=>'👕','Joue'=>'🎮'];
                        echo $icons[$article['type']] ?? '📦';
                        ?>
                    </div>
                <?php endif; ?>
            </a>

            <!-- Informations de l'article -->
            <div style="padding:12px;">
                <p style="font-weight:bold; font-size:14px; margin-bottom:5px;">
                    <?= htmlspecialchars($article['nom']) ?>
                </p>
                <p style="color:#666; font-size:12px; margin-bottom:8px;">
                    <?= htmlspecialchars($article['type']) ?>
                </p>
                <p style="color:#ff9900; font-weight:bold; font-size:15px; margin-bottom:10px;">
                    Prix : <?= number_format($article['prix'], 0, ',', ' ') ?> FCFA
                </p>
                <a href="catalogue.php?id=<?= $article['id'] ?>" class="btn" style="font-size:12px; padding:7px 14px;">
                    Voir détails
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php } ?>
</div>

<?php require 'footer.php'; ?>