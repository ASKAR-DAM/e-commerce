<?php
// catalogue.php
require_once 'header.php';

$id = $_GET['id'] ?? 0;

try {
    if ($id) {
        // Afficher un article spécifique
        $sql = "SELECT * FROM articles WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($article):
?>
<div class="product-detail">
    <div>
        <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
             alt="<?php echo htmlspecialchars($article['nom']); ?>" 
             class="product-image-large">
    </div>
    <div>
        <h1><?php echo htmlspecialchars($article['nom']); ?></h1>
        <p class="product-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</p>
        
        <div class="product-description">
            <?php echo nl2br(htmlspecialchars($article['description'])); ?>
        </div>
        
        <p><strong>Type:</strong> <?php echo htmlspecialchars($article['type']); ?></p>
        <p><em>Livraison rapide (EX...) paiement sur place : N'Djamena-Tchad.</em></p>
        
        <form method="post" action="panier.php?action=ajouter">
            <input type="hidden" name="id_article" value="<?php echo $article['id']; ?>">
            <div class="form-group">
                <label for="quantite">Quantité:</label>
                <select name="quantite" id="quantite">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn">Ajouter au panier</button>
        </form>
    </div>
</div>
<?php
        else:
            echo '<div class="message error">Article non trouvé</div>';
        endif;
    } else {
        // Afficher tous les articles
        echo '<h2 class="section-title">Tous les articles</h2>';
        
        $sql = "SELECT * FROM articles ORDER BY nom";
        $stmt = $pdo->query($sql);
?>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Photo</th>
                <th>Nom</th>
                <th>Type</th>
                <th>Prix</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($article = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                        alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                        style="width: 50px; height: 50px; object-fit: cover;"></td>
                <td><?php echo htmlspecialchars($article['nom']); ?></td>
                <td><?php echo htmlspecialchars($article['type']); ?></td>
                <td><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</td>
                <td><a href="catalogue.php?id=<?php echo $article['id']; ?>" class="btn-small">Voir</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php
    }
} catch (PDOException $e) {
    echo '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
}
?>

<?php require_once 'footer.php'; ?>