<?php
include 'header.php';

// on recupere les categories
$categories = getCategorie();

// on prepare la recherche
$recherche = array();
$recherche['nom_article'] = '';
$recherche['id_categorie'] = '';

if (!empty($_GET['nom_article'])) {
    $recherche['nom_article'] = $_GET['nom_article'];
}

if (!empty($_GET['id_categorie'])) {
    $recherche['id_categorie'] = $_GET['id_categorie'];
}

// on verifie si on modifie un article
$modif = false;
$article = null;

if (!empty($_GET['id_article'])) {
    $modif = true;
    $article = getArticle($_GET['id_article']);
}

// on recupere les articles
if ($recherche['nom_article'] != '' || $recherche['id_categorie'] != '') {
    $listeArticles = getArticle(null, $recherche);
} else {
    $listeArticles = getArticle();
}

$actionForm = "../model/ajoutArticle.php";
$titreForm = "Ajouter Produit";
$texteBouton = '<i class="bx bx-plus-circle"></i> Ajouter';
$classBouton = "btn-icon";
$idArticle = "";
$nomArticle = "";
$idCategorie = "";
$quantite = "";
$prixUnitaire = "";
$dateFabrication = "";
$dateExpiration = "";

if ($modif == true && !empty($article)) {
    $actionForm = "../model/UpdateArticle.php";
    $titreForm = "Modifier Produit";
    $texteBouton = "Enregistrer";
    $classBouton = "";
    $idArticle = $article['id_article'];
    $nomArticle = $article['nom_article'];
    $idCategorie = $article['id_categorie'];
    $quantite = $article['quantite'];
    $prixUnitaire = $article['prix_unitaire'];
    $dateFabrication = $article['date_fabrication'];
    $dateExpiration = $article['date_expiration'];
}
?>

<div class="home-content">
    <div class="page-toolbar toolbar-end">
        <button type="button" class="btn-dark btn-icon" onclick="ouvrirFenetre('product-modal')"><i class="bx bx-plus-circle"></i> Ajouter Produit</button>
    </div>

    <div class="content-panel filter-panel">
        <form action="" method="get" class="filter-bar">
                <div class="search-box">
                <i class="bx bx-search"></i>
                <input type="text" name="nom_article" placeholder="Rechercher produits..." value="<?php echo $recherche['nom_article']; ?>">
            </div>
            <select name="id_categorie">
                <option value="">Toutes les categories</option>
                <?php foreach ($categories as $value) { ?>
                    <option <?php echo $recherche['id_categorie'] == $value['id_categorie'] ? 'selected' : ''; ?> value="<?php echo $value['id_categorie']; ?>">
                        <?php echo $value['libelle_categorie']; ?>
                    </option>
                <?php } ?>
            </select>
            <button type="submit" class="btn-icon"><i class="bx bx-filter-alt"></i> Filtrer</button>
        </form>
    </div>

    <div class="bloc-articles">
        <div class="liste-articles">
            <?php if (!empty($listeArticles) && is_array($listeArticles)) { ?>
                <?php foreach ($listeArticles as $value) { ?>
                    <article class="carte-article">
                        <div class="tete-article">
                            <div>
                                <h3><?php echo $value['nom_article']; ?></h3>
                            </div>
                        </div>
                        <div class="info-article"><span>Categorie:</span><strong><?php echo $value['libelle_categorie']; ?></strong></div>
                        <div class="info-article"><span>QuantitÃ©:</span><strong><?php echo $value['quantite']; ?></strong></div>
                        <div class="info-article"><span>Prix de Vente:</span><strong>Rs <?php echo number_format($value['prix_unitaire'], 2); ?></strong></div>
                        <div class="info-article"><span>Fabrication:</span><strong><?php echo date('d/m/Y', strtotime($value['date_fabrication'])); ?></strong></div>
                        <div class="info-article"><span>Expiration:</span><strong><?php echo date('d/m/Y', strtotime($value['date_expiration'])); ?></strong></div>
                        <div class="card-actions">
                            <a href="?id_article=<?php echo $value['id_article']; ?>" class="card-btn"><i class="bx bx-edit-alt"></i> Modifier</a>
                            <a onclick="deleteArticle(<?php echo $value['id_article']; ?>)" class="icon-btn danger-icon"><i class="bx bx-trash"></i></a>
                        </div>
                    </article>
                <?php } ?>
            <?php } else { ?>
                <div class="message-vide">Aucun produit trouvÃ©.</div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="fenetre <?php echo $modif? 'open' : ''; ?>" id="product-modal">
    <div class="modal-card product-modal">
        <div class="modal-header">
            <h2><?php echo $titreForm; ?></h2>
            <a href="article.php" class="modal-close"><i class="bx bx-x"></i></a>
        </div>
        <form action="<?php echo $actionForm; ?>" method="post">
            <input value="<?php echo $idArticle; ?>" type="hidden" name="id_article">

            <label for="nom_article">Nom du Produit</label>
            <input value="<?php echo $nomArticle; ?>" type="text" name="nom_article" id="nom_article" required>

            <label for="id_categorie">Catégorie</label>
            <select name="id_categorie" id="id_categorie" required>
                <option value="">Sélectionner catégorie</option>
                <?php foreach ($categories as $value) { ?>
                    <option <?php echo $idCategorie == $value['id_categorie'] ? 'selected' : ''; ?> value="<?php echo $value['id_categorie']; ?>">
                        <?php echo $value['libelle_categorie']; ?>
                    </option>
                <?php } ?>
            </select>

            <div class="form-grid two">
                <div>
                    <label for="quantite">Quantité</label>
                    <input value="<?php echo $quantite; ?>" type="number" name="quantite" id="quantite" required>
                </div>
                <div>
                    <label for="prix_unitaire">Prix de Vente</label>
                    <input value="<?php echo $prixUnitaire; ?>" type="number" name="prix_unitaire" id="prix_unitaire" required>
                </div>
            </div>

            <div class="form-grid two">
                <div>
                    <label for="date_fabrication">Date Fabrication</label>
                    <input value="<?php echo !empty($dateFabrication) ? date('Y-m-d', strtotime($dateFabrication)) : ''; ?>" type="date" name="date_fabrication" id="date_fabrication">
                </div>
                <div>
                    <label for="date_expiration">Date Expiration</label>
                    <input value="<?php echo !empty($dateExpiration) ? date('Y-m-d', strtotime($dateExpiration)) : ''; ?>" type="date" name="date_expiration" id="date_expiration">
                </div>
            </div>

            <div class="modal-actions">
                <button type="submit" class="<?php echo $classBouton; ?>"><?php echo $texteBouton; ?></button>
                <a href="article.php" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    function deleteArticle(id_article) {
        if (confirm("Voulez-vous vraiment supprimer cet article ?")) {
            window.location.href = "../model/deleteArticle.php?id_article=" + id_article;
        }
    }
</script>
