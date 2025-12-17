<?php
// panier.php
require_once 'header.php';

// Gestion des actions du panier
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'ajouter':
            $id_article = $_POST['id_article'];
            $quantite = $_POST['quantite'];
            
            // Vérifier si l'article existe déjà dans le panier
            $index = array_search($id_article, array_column($_SESSION['panier'], 'id_article'));
            
            if ($index !== false) {
                // Mettre à jour la quantité
                $_SESSION['panier'][$index]['quantite'] += $quantite;
            } else {
                // Ajouter l'article
                $_SESSION['panier'][] = [
                    'id_article' => $id_article,
                    'quantite' => $quantite
                ];
            }
            
            echo '<div class="message success">Article ajouté au panier!</div>';
            break;
            
        case 'modifier':
            $id_article = $_POST['id_article'];
            $quantite = $_POST['quantite'];
            
            foreach ($_SESSION['panier'] as &$item) {
                if ($item['id_article'] == $id_article) {
                    $item['quantite'] = $quantite;
                    break;
                }
            }
            break;
            
        case 'supprimer':
            $id_article = $_POST['id_article'];
            
            foreach ($_SESSION['panier'] as $key => $item) {
                if ($item['id_article'] == $id_article) {
                    unset($_SESSION['panier'][$key]);
                    break;
                }
            }
            // Réindexer le tableau
            $_SESSION['panier'] = array_values($_SESSION['panier']);
            break;
    }
}

// Afficher le panier
if (empty($_SESSION['panier'])):
?>
<div class="message">
    <p>Votre panier est vide.</p>
    <a href="catalogue.php" class="btn">Voir le catalogue</a>
</div>
<?php
else:
    $total_panier = 0;
?>
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Article</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['panier'] as $item): 
                // Récupérer les infos de l'article
                $sql = "SELECT * FROM articles WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$item['id_article']]);
                $article = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $total_article = $article['prix'] * $item['quantite'];
                $total_panier += $total_article;
            ?>
            <tr>
                <td>
                    <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                         alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                         style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                    <?php echo htmlspecialchars($article['nom']); ?>
                </td>
                <td><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</td>
                <td>
                    <form method="post" action="panier.php?action=modifier" style="display: inline;">
                        <input type="hidden" name="id_article" value="<?php echo $article['id']; ?>">
                        <input type="number" name="quantite" value="<?php echo $item['quantite']; ?>" 
                               min="1" class="quantity-input" onchange="this.form.submit()">
                    </form>
                </td>
                <td><?php echo number_format($total_article, 0, ',', ' '); ?> FCFA</td>
                <td>
                    <form method="post" action="panier.php?action=supprimer" style="display: inline;">
                        <input type="hidden" name="id_article" value="<?php echo $article['id']; ?>">
                        <button type="submit" class="btn-small">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="cart-summary">
    <div class="cart-total">
        Total du panier : <?php echo number_format($total_panier, 0, ',', ' '); ?> FCFA
    </div>
    
    <div style="text-align: right; margin-top: 20px;">
        <a href="catalogue.php" class="btn">Continuer mes achats</a>
        <?php if (estConnecte()): ?>
            <a href="commander.php" class="btn">Commander</a>
        <?php else: ?>
            <a href="connexion.php" class="btn">Se connecter pour commander</a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>