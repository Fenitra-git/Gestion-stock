<?php
include 'header.php';

$articles = getArticle();
$ventes = getVente();
$credits = getCreditClient();
$filtreVente = "";
$rechercheVente = "";
$ventesDuJour = array();
$ventesAffichees = $ventes;
$totalVentesJour = 0;
$nombreVentesJour = 0;

if (!empty($_GET['filtre'])) {
    $filtreVente = $_GET['filtre'];
}

if (!empty($_GET['q'])) {
    $rechercheVente = trim($_GET['q']);
}

if (!empty($ventes) && is_array($ventes)) {
    foreach ($ventes as $venteJour) {
        if (date('Y-m-d', strtotime($venteJour['date_vente'])) == date('Y-m-d')) {
            $ventesDuJour[] = $venteJour;
            $nombreVentesJour = $nombreVentesJour + 1;

            if (!empty($venteJour['montant_total']) && $venteJour['montant_total'] > 0) {
                $totalVentesJour = $totalVentesJour + $venteJour['montant_total'];
            } else {
                $totalVentesJour = $totalVentesJour + $venteJour['prix_vente'];
            }
        }
    }
}

if ($filtreVente == "jour") {
    $ventesAffichees = $ventesDuJour;
}

if ($rechercheVente != "") {
    $ventesFiltrees = array();

    foreach ($ventesAffichees as $venteFiltre) {
        $texteRecherche = strtolower($rechercheVente);
        $correspondance = false;
        $dateVente = strtolower(date('d/m/Y H:i:s', strtotime($venteFiltre['date_vente'])));
        $modePaiement = strtolower($venteFiltre['mode_paiement']);

        if (strpos($dateVente, $texteRecherche) !== false || strpos($modePaiement, $texteRecherche) !== false) {
            $correspondance = true;
        }

        if ($correspondance == false) {
            $lignesRecherche = getLigneVente($venteFiltre['id_vente']);

            if (!empty($lignesRecherche)) {
                foreach ($lignesRecherche as $ligneRecherche) {
                    if (strpos(strtolower($ligneRecherche['nom_article']), $texteRecherche) !== false) {
                        $correspondance = true;
                    }
                }
            } elseif (!empty($venteFiltre['id_article'])) {
                $articleRecherche = getArticle($venteFiltre['id_article']);

                if (!empty($articleRecherche) && strpos(strtolower($articleRecherche['nom_article']), $texteRecherche) !== false) {
                    $correspondance = true;
                }
            }
        }

        if ($correspondance == true) {
            $ventesFiltrees[] = $venteFiltre;
        }
    }

    $ventesAffichees = $ventesFiltrees;
}

$venteEdition = null;
$lignesEdition = array();
$modePaiementModification = "";
$idCreditModification = "";
$ouvrirModal = false;
$actionForm = "../model/ajoutVente.php";
$titreModal = "Nouvelle Vente";
$texteBoutonForm = "Finaliser Vente";
$idVenteEdition = "";

if (!empty($_GET['id_vente'])) {
    $venteEdition = getVenteSimple($_GET['id_vente']);

    if (!empty($venteEdition)) {
        $ouvrirModal = true;
        $actionForm = "../model/UpdateVente.php";
        $titreModal = "Modifier Vente";
        $texteBoutonForm = "Enregistrer";
        $idVenteEdition = $venteEdition['id_vente'];
        $modePaiementModification = $venteEdition['mode_paiement'];
        $idCreditModification = $venteEdition['id_credit'];
        $lignesEdition = getLigneVente($venteEdition['id_vente']);

        if (empty($lignesEdition) && !empty($venteEdition['id_article'])) {
            $articleEdition = getArticle($venteEdition['id_article']);

            if (!empty($articleEdition)) {
                $ligneEdition = array();
                $ligneEdition['id_article'] = $articleEdition['id_article'];
                $ligneEdition['nom_article'] = $articleEdition['nom_article'];
                $ligneEdition['quantite'] = $venteEdition['quantite'];
                $ligneEdition['prix_unitaire'] = $articleEdition['prix_unitaire'];
                $ligneEdition['sous_total'] = $venteEdition['prix_vente'];

                $lignesEdition[] = $ligneEdition;
            }
        }
    }
}

$urlToutesVentes = "vente.php";
$urlVentesJour = "vente.php?filtre=jour";
$classToutesVentes = "btn-dark";
$classVentesJour = "btn-secondary";

if ($filtreVente == "jour") {
    $classToutesVentes = "btn-secondary";
    $classVentesJour = "btn-dark";
}

if ($rechercheVente != "") {
    $urlToutesVentes = "vente.php?q=" . urlencode($rechercheVente);
    $urlVentesJour = "vente.php?filtre=jour&q=" . urlencode($rechercheVente);
}
?>

<div class="home-content">
    <div class="bloc-resume resume-vente">
        <div class="mini-box sale-box">
            <div class="info-carte">
                <div class="titre-carte">Ventes du jour</div>
                <div class="number">Rs <?php echo number_format($totalVentesJour, 2); ?></div>
            </div>
            <i class="bx bx-cart cart three"></i>
        </div>

        <div class="mini-box sale-box">
            <div class="info-carte">
                <div class="titre-carte">Transactions du jour</div>
                <div class="number"><?php echo $nombreVentesJour; ?></div>
            </div>
            <i class="bx bx-receipt cart four"></i>
        </div>
    </div>

    <div class="page-toolbar">
        <div class="page-search">
            <form method="get" class="sale-search">
                <input type="hidden" name="filtre" value="<?php echo $filtreVente; ?>">
                <div class="search-box">
                    <i class="bx bx-search"></i>
                    <input type="search" name="q" value="<?php echo htmlspecialchars($rechercheVente, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Rechercher une vente...">
                </div>
                <button type="submit" class="btn-dark">Rechercher</button>
            </form>
        </div>

        <div class="page-actions">
            <a href="<?php echo $urlToutesVentes; ?>" class="<?php echo $classToutesVentes; ?>">Toutes les ventes</a>
            <a href="<?php echo $urlVentesJour; ?>" class="<?php echo $classVentesJour; ?>">Ventes du jour</a>
        </div>

        <button type="button" class="btn-dark btn-icon" onclick="ouvrirFenetre('sale-modal')"><i class="bx bx-plus-circle"></i> Nouvelle Vente</button>
    </div>

    <div class="content-panel">
        <div class="sales-list">
            <?php if (!empty($ventesAffichees) && is_array($ventesAffichees)) { ?>
                <?php foreach ($ventesAffichees as $value) { ?>
                    <?php
                    $lignes = getLigneVente($value['id_vente']);
                    $nombreArticles = 0;
                    $montantAffiche = $value['montant_total'];
                    $articleAncien = null;

                    if (!empty($lignes)) {
                        $nombreArticles = count($lignes);
                    } else {
                        if (!empty($value['id_article'])) {
                            $articleAncien = getArticle($value['id_article']);
                        }

                        if (!empty($articleAncien)) {
                            $nombreArticles = 1;
                        }
                    }

                    if (empty($montantAffiche) || $montantAffiche <= 0) {
                        $montantAffiche = $value['prix_vente'];
                    }
                    ?>
                    <article class="sale-card">
                        <div class="sale-top">
                            <div>
                                <h3><?php echo date('d/m/Y H:i:s', strtotime($value['date_vente'])); ?></h3>
                                <p><?php echo $nombreArticles; ?> article(s)</p>
                            </div>
                            <div class="sale-price">
                                <span class="status-badge neutral-badge"><?php echo $value['mode_paiement']; ?></span>
                                <strong>Rs <?php echo number_format($montantAffiche, 2); ?></strong>
                            </div>
                        </div>

                        <div class="sale-body">
                            <?php if (!empty($lignes)) { ?>
                                <?php foreach ($lignes as $ligne) { ?>
                                    <div class="sale-line">
                                        <span><?php echo $ligne['nom_article']; ?> x <?php echo $ligne['quantite']; ?></span>
                                        <span>Rs <?php echo number_format($ligne['sous_total'], 2); ?></span>
                                    </div>
                                <?php } ?>
                            <?php } elseif (!empty($articleAncien)) { ?>
                                <div class="sale-line">
                                    <span><?php echo $articleAncien['nom_article']; ?> x <?php echo $value['quantite']; ?></span>
                                    <span>Rs <?php echo number_format($value['prix_vente'], 2); ?></span>
                                </div>
                            <?php } ?>
                        </div>

                        <div class="card-actions">
                            <a href="vente.php?id_vente=<?php echo $value['id_vente']; ?>" class="card-btn"><i class="bx bx-edit-alt"></i> Modifier</a>
                            <a href="recuVente.php?id_vente=<?php echo $value['id_vente']; ?>" class="icon-btn"><i class="bx bx-receipt"></i></a>
                            <a onclick="deleteVente(<?php echo $value['id_vente']; ?>)" class="icon-btn danger-icon"><i class="bx bx-trash"></i></a>
                        </div>
                    </article>
                <?php } ?>
            <?php } else { ?>
                <div class="message-vide">Aucune vente enregistree.</div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="fenetre <?php echo $ouvrirModal ? 'open' : ''; ?>" id="sale-modal">
    <div class="modal-card sale-modal">
        <div class="modal-header">
            <h2><?php echo $titreModal; ?></h2>
        </div>

        <div class="sale-form">
            <div class="sale-grid">
                <div>
                    <label for="id_article">Produit</label>
                    <select id="id_article">
                        <option value="">Selectionner produit</option>
                        <?php if (!empty($articles) && is_array($articles)) { ?>
                            <?php foreach ($articles as $article) { ?>
                                <option
                                    value="<?php echo $article['id_article']; ?>"
                                    data-nom="<?php echo htmlspecialchars($article['nom_article'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-prix="<?php echo $article['prix_unitaire']; ?>"
                                    data-stock="<?php echo $article['quantite']; ?>">
                                    <?php echo $article['nom_article']; ?> - Rs <?php echo number_format($article['prix_unitaire'], 2); ?> (<?php echo $article['quantite']; ?>)
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label for="quantite">Quantite</label>
                    <input type="number" id="quantite" min="1" value="1">
                </div>
            </div>

            <button type="button" class="sale-add btn-icon" onclick="ajouterArticle()">
                <i class="bx bx-plus-circle"></i>
                Ajouter Article
            </button>
        </div>

        <form action="<?php echo $actionForm; ?>" method="post" id="sale-form">
            <input type="hidden" name="id_vente" value="<?php echo $idVenteEdition; ?>">

            <div class="sale-resume" id="sale-resume" style="display:none;">
                <div id="sale-lines"></div>

                <div class="sale-total">
                    <span>Total</span>
                    <strong id="sale-total-value">Rs 0.00</strong>
                </div>
            </div>

            <div id="sale-hidden-fields"></div>

            <label for="mode_paiement">Mode de Paiement</label>
            <select name="mode_paiement" id="mode_paiement" onchange="toggleCreditClient()" required>
                <option value="">Choisir mode de paiement</option>
                <option value="Especes" <?php if ($modePaiementModification == "Especes") { echo "selected"; } ?>>Especes</option>
                <option value="Carte" <?php if ($modePaiementModification == "Carte") { echo "selected"; } ?>>Carte</option>
                <option value="Credit" <?php if ($modePaiementModification == "Credit") { echo "selected"; } ?>>Credit</option>
                <option value="Juice" <?php if ($modePaiementModification == "Juice") { echo "selected"; } ?>>Juice</option>
            </select>

            <div id="bloc-credit-client" style="display:none;">
                <label for="id_credit">Client Credit</label>
                <select name="id_credit" id="id_credit">
                    <option value="">Choisir un client</option>
                    <?php if (!empty($credits) && is_array($credits)) { ?>
                        <?php foreach ($credits as $credit) { ?>
                            <option value="<?php echo $credit['id_credit']; ?>" <?php if ($idCreditModification == $credit['id_credit']) { echo "selected"; } ?>>
                                <?php echo $credit['nom_client']; ?> - <?php echo $credit['telephone']; ?>
                            </option>
                        <?php } ?>
                    <?php } ?>
                </select>
            </div>

            <div class="modal-actions">
                <button type="submit" class="sale-submit">
                    <i class="bx bx-cart"></i>
                    <?php echo $texteBoutonForm; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    var produits = {};
    var lignesVente = [];
    var indexModification = -1;

    <?php if (!empty($articles) && is_array($articles)) { ?>
        <?php foreach ($articles as $article) { ?>
            produits["<?php echo $article['id_article']; ?>"] = {
                id_article: "<?php echo $article['id_article']; ?>",
                nom_article: "<?php echo addslashes($article['nom_article']); ?>",
                prix_unitaire: <?php echo (float) $article['prix_unitaire']; ?>,
                stock: <?php echo (int) $article['quantite']; ?>
            };
        <?php } ?>
    <?php } ?>

    <?php if (!empty($lignesEdition)) { ?>
        <?php foreach ($lignesEdition as $ligneEdition) { ?>
            lignesVente.push({
                id_article: "<?php echo $ligneEdition['id_article']; ?>",
                nom_article: "<?php echo addslashes($ligneEdition['nom_article']); ?>",
                quantite: <?php echo (int) $ligneEdition['quantite']; ?>,
                prix_unitaire: <?php echo (float) $ligneEdition['prix_unitaire']; ?>,
                sous_total: <?php echo (float) $ligneEdition['sous_total']; ?>
            });
        <?php } ?>
    <?php } ?>

    function deleteVente(id_vente) {
        if (confirm("Voulez-vous vraiment supprimer cette vente ?")) {
            window.location.href = "../model/deleteVente.php?id_vente=" + id_vente;
        }
    }

    function toggleCreditClient() {
        var modePaiement = document.getElementById("mode_paiement");
        var blocCredit = document.getElementById("bloc-credit-client");
        var idCredit = document.getElementById("id_credit");

        if (!modePaiement || !blocCredit || !idCredit) {
            return;
        }

        if (modePaiement.value === "Credit") {
            blocCredit.style.display = "block";
            idCredit.setAttribute("required", "required");
        } else {
            blocCredit.style.display = "none";
            idCredit.removeAttribute("required");
            idCredit.value = "";
        }
    }

    function ajouterArticle() {
        var idArticle = document.getElementById("id_article").value;
        var quantite = parseInt(document.getElementById("quantite").value, 10);
        var produit = produits[idArticle];
        var quantiteOccupee = 0;
        var i = 0;

        if (idArticle === "") {
            alert("Choisissez un produit.");
            return;
        }

        if (isNaN(quantite) || quantite <= 0) {
            alert("La quantite doit etre superieure a zero.");
            return;
        }

        if (!produit) {
            alert("Produit introuvable.");
            return;
        }

        for (i = 0; i < lignesVente.length; i++) {
            if (lignesVente[i].id_article == idArticle && i != indexModification) {
                quantiteOccupee = quantiteOccupee + lignesVente[i].quantite;
            }
        }

        if (quantite + quantiteOccupee > produit.stock) {
            alert("Stock insuffisant pour ce produit.");
            return;
        }

        var ligne = {};
        ligne.id_article = produit.id_article;
        ligne.nom_article = produit.nom_article;
        ligne.quantite = quantite;
        ligne.prix_unitaire = produit.prix_unitaire;
        ligne.sous_total = quantite * produit.prix_unitaire;

        if (indexModification >= 0) {
            lignesVente[indexModification] = ligne;
            indexModification = -1;
        } else {
            lignesVente.push(ligne);
        }

        document.getElementById("id_article").value = "";
        document.getElementById("quantite").value = 1;

        afficherLignesVente();
    }

    function modifierArticle(index) {
        if (!lignesVente[index]) {
            return;
        }

        document.getElementById("id_article").value = lignesVente[index].id_article;
        document.getElementById("quantite").value = lignesVente[index].quantite;
        indexModification = index;
    }

    function supprimerArticle(index) {
        if (!lignesVente[index]) {
            return;
        }

        lignesVente.splice(index, 1);

        if (indexModification == index) {
            indexModification = -1;
            document.getElementById("id_article").value = "";
            document.getElementById("quantite").value = 1;
        }

        afficherLignesVente();
    }

    function afficherLignesVente() {
        var summary = document.getElementById("sale-resume");
        var lines = document.getElementById("sale-lines");
        var hiddenFields = document.getElementById("sale-hidden-fields");
        var totalValue = document.getElementById("sale-total-value");
        var total = 0;
        var contenu = "";
        var champs = "";
        var i = 0;

        lines.innerHTML = "";
        hiddenFields.innerHTML = "";

        if (lignesVente.length === 0) {
            summary.style.display = "none";
            totalValue.innerHTML = "Rs 0.00";
            return;
        }

        for (i = 0; i < lignesVente.length; i++) {
            total = total + lignesVente[i].sous_total;

            contenu += `
                <div class="sale-row">
                    <div class="row-main">
                        <div>
                            <h4>${lignesVente[i].nom_article}</h4>
                            <p>${lignesVente[i].quantite} x Rs ${Number(lignesVente[i].prix_unitaire).toFixed(2)}</p>
                        </div>
                        <div class="row-right">
                            <strong>Rs ${Number(lignesVente[i].sous_total).toFixed(2)}</strong>
                            <div class="row-actions">
                                <button type="button" class="icon-btn edit-icon" onclick="modifierArticle(${i})"><i class="bx bx-edit-alt"></i></button>
                                <button type="button" class="icon-btn danger-icon" onclick="supprimerArticle(${i})"><i class="bx bx-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            champs += '<input type="hidden" name="id_article[]" value="' + lignesVente[i].id_article + '">';
            champs += '<input type="hidden" name="quantite[]" value="' + lignesVente[i].quantite + '">';
            champs += '<input type="hidden" name="prix_unitaire[]" value="' + lignesVente[i].prix_unitaire + '">';
        }

        lines.innerHTML = contenu;
        hiddenFields.innerHTML = champs;
        totalValue.innerHTML = "Rs " + Number(total).toFixed(2);
        summary.style.display = "grid";
    }

    document.getElementById("sale-form").addEventListener("submit", function(event) {
        if (lignesVente.length === 0) {
            event.preventDefault();
            alert("Ajoutez au moins un article.");
        }
    });

    afficherLignesVente();
    toggleCreditClient();
</script>



