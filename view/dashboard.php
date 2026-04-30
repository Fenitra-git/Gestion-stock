<?php
include 'header.php';

// on recupere les informations du tableau de bord
$alertes = getAlerteStock();
$ventes = getLastVente();
$listeVentes = getVente();
$topProduits = getMostVenteRapport(date('Y-m-d'), 'jour');
$totalProduits = getAllArticle();

// on prepare les valeurs a afficher
$nbreProduits = 0;
$nbreAlertes = 0;
$totalVentesJour = 0;
$nbreVentesJour = 0;


// nombre total de produits
if (!empty($totalProduits['nbre'])) {
  $nbreProduits = $totalProduits['nbre'];
}

// nombre d'alertes de stock
if (!empty($alertes) && is_array($alertes)) {
  $nbreAlertes = count($alertes);
}

// calcul des ventes du jour
$dateDuJour = date('Y-m-d');

if (!empty($listeVentes) && is_array($listeVentes)) {
  foreach ($listeVentes as $venteJour) {
    $dateVente = date('Y-m-d', strtotime($venteJour['date_vente']));

    if ($dateVente == $dateDuJour) {
      $nbreVentesJour = $nbreVentesJour + 1;

      if (!empty($venteJour['montant_total']) && $venteJour['montant_total'] > 0) {
        $totalVentesJour = $totalVentesJour + $venteJour['montant_total'];
      } else {
        $totalVentesJour = $totalVentesJour + $venteJour['prix_vente'];
      }
    }
  }
}
?>

<div class="home-content">
  <div class="bloc-resume">
    <div class="mini-box">
      <div class="info-carte">
        <div class="titre-carte">Total Produits</div>
        <div class="number"><?php echo $nbreProduits; ?></div>
      </div>
      <i class="bx bx-package cart"></i>
    </div>

    <div class="mini-box">
      <div class="info-carte">
        <div class="titre-carte">Articles en rupture</div>
        <div class="number"><?php echo $nbreAlertes; ?></div>
      </div>
      <i class="bx bx-error cart two"></i>
    </div>

    <div class="mini-box">
      <div class="info-carte">
        <div class="titre-carte">Ventes du jour</div>
        <div class="number">Rs <?php echo number_format($totalVentesJour, 2); ?></div>
      </div>
      <i class="bx bx-trending-up cart three"></i>
    </div>

    <div class="mini-box">
      <div class="info-carte">
        <div class="titre-carte">Transactions du jour</div>
        <div class="number"><?php echo $nbreVentesJour; ?></div>
      </div>
      <i class="bx bx-wallet cart four"></i>
    </div>
  </div>

  <div class="boxes">
    <div class="mini-box">
      <div class="title">Alertes de stock</div>
      <?php if (!empty($alertes) && is_array($alertes)) { ?>
        <?php foreach ($alertes as $value) { ?>
          <div class="alerte-stock">
            <strong><?php echo $value['nom_article']; ?></strong>
            <?php echo $value['stock_min'] - $value['quantite']; ?> pièce(s) sous le stock minimum
          </div>
        <?php } ?>
      <?php } else { ?>
        <div class="stock-ok">Tous les niveaux de stock sont bons</div>
      <?php } ?>
    </div>
  </div>

  <div class="boxes">
    <div class="mini-box">
      <div class="title">Vente récentes</div>
      <div class="entete-ventes">
        <span>Date</span>
        <span>Produits</span>
        <span>Prix</span>
        <span>Mode Paiement</span>
      </div>
      <div class="ventes-recentes">
        <?php if (!empty($ventes) && is_array($ventes)) { ?>
          <?php foreach ($ventes as $value) { ?>
            <article class="ligne-vente-recente">
              <span><?php echo date('d M Y', strtotime($value['date_vente'])); ?></span>
              <span><?php echo $value['nom_article']; ?></span>
              <span><?php echo number_format($value['prix_vente'], 0); ?> RS</span>
              <span><?php echo $value['mode_paiement']; ?></span>
            </article>
          <?php } ?>
        <?php } else { ?>
          <div class="message-vide">Aucune vente récente.</div>
        <?php } ?>
      </div>
      <div class="button">
        <a href="vente.php" class="btn-icon"><i class="bx bx-show"></i> Voir Tout</a>
      </div>
    </div>

    <div class="top-sales mini-box">
      <div class="title">Produit le plus vendu du jour</div>
      <ul class="produits-vendus">
        <?php if (!empty($topProduits) && is_array($topProduits)) { ?>
          <?php foreach ($topProduits as $value) { ?>
            <li>
              <span class="nom-produit"><?php echo $value['nom_article']; ?></span>
              <span class="prix-produit"><?php echo number_format($value['prix_vente'], 0); ?> RS</span>
            </li>
          <?php } ?>
        <?php } else { ?>
          <li>
            <span class="nom-produit">Aucune donnée</span>
            <span class="prix-produit">0 RS</span>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>

<?php
include 'footer.php';
?>

