<?php
include_once('../model/function.php');

$page = basename($_SERVER['PHP_SELF']);
$classe_page = strtolower(str_replace('.php', '', $page));
$titres = array(
  'dashboard.php' => 'Vue d\'ensemble',
  'article.php' => 'Produits',
  'fournisseur.php' => 'Fournisseurs',
  'vente.php' => 'Ventes',
  'credit.php' => 'Crédits',
  'categorie.php' => 'Catégories',
  'rapport.php' => 'Rapports',
  'parametre.php' => 'Paramètres'
);
$icones = array(
  'dashboard.php' => 'bx-grid-alt',
  'article.php' => 'bx-package',
  'fournisseur.php' => 'bx-user-circle',
  'vente.php' => 'bx-cart',
  'credit.php' => 'bx-wallet',
  'categorie.php' => 'bx-category',
  'rapport.php' => 'bx-file',
  'parametre.php' => 'bx-cog'
);
$titre_page = ucfirst(str_replace('.php', '', $page));
$icone_page = 'bx-grid-alt';

if (isset($titres[$page])) {
  $titre_page = $titres[$page];
}

if (isset($icones[$page])) {
  $icone_page = $icones[$page];
}

function lienActif($page, $nomPage)
{
  if ($page == $nomPage) {
    echo 'active';
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title><?php echo $titre_page; ?></title>
  <link rel="stylesheet" href="../public/css/style.css" />
  <?php
  if (!empty($_SESSION['theme']) && $_SESSION['theme'] == 'dark') {
  ?>
    <link rel="stylesheet" href="../public/css/dark.css">
  <?php
  }
  ?>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>

<body class="page-<?php echo $classe_page; ?>">
  <div class="menu cache-print">
    <div class="logo">
      <img src="../public/img/logo_TiMarsan.png" alt="TiMarsan" class="logo-img">
    </div>
    <ul class="liens">
      <li>
        <a href="dashboard.php" class="<?php lienActif($page, 'dashboard.php'); ?>">
          <i class="bx bx-grid-alt"></i>
          <span class="nom-lien">Tableau de bord</span>
        </a>
      </li>
      <li>
        <a href="article.php" class="<?php lienActif($page, 'article.php'); ?>">
          <i class="bx bx-package"></i>
          <span class="nom-lien">Produits</span>
        </a>
      </li>
      <li>
        <a href="fournisseur.php" class="<?php lienActif($page, 'fournisseur.php'); ?>">
          <i class="bx bx-user-circle"></i>
          <span class="nom-lien">Fournisseurs</span>
        </a>
      </li>
      <li>
        <a href="vente.php" class="<?php lienActif($page, 'vente.php'); ?>">
          <i class="bx bx-cart"></i>
          <span class="nom-lien">Ventes</span>
        </a>
      </li>
      <li>
        <a href="credit.php" class="<?php lienActif($page, 'credit.php'); ?>">
          <i class="bx bx-wallet"></i>
          <span class="nom-lien">Crédits</span>
        </a>
      </li>
      <li>
        <a href="categorie.php" class="<?php lienActif($page, 'categorie.php'); ?>">
          <i class="bx bx-category"></i>
          <span class="nom-lien">Catégories</span>
        </a>
      </li>
      <li>
        <a href="rapport.php" class="<?php lienActif($page, 'rapport.php'); ?>">
          <i class="bx bx-file"></i>
          <span class="nom-lien">Rapports</span>
        </a>
      </li>
      <li>
        <a href="parametre.php" class="<?php lienActif($page, 'parametre.php'); ?>">
          <i class="bx bx-cog"></i>
          <span class="nom-lien">Paramètres</span>
        </a>
      </li>
    </ul>
  </div>
  <section class="contenu">
    <nav class="cache-print">
      <div class="titre-zone">
        <i class="bx <?php echo $icone_page; ?> icon-page"></i>
        <span class="titre-page"><?php echo $titre_page; ?></span>
      </div>
      <?php if ($page == 'rapport.php') { ?>
        <button type="button" id="btnPrint" class="btn-dark btn-icon"><i class="bx bx-file"></i> Générer Rapport PDF</button>
      <?php } ?>
    </nav>
    <?php if (!empty($_SESSION['message']['text'])) { ?>
      <div class="message-zone">
        <div class="alert <?php echo $_SESSION['message']['type']; ?>">
          <?php echo $_SESSION['message']['text']; ?>
        </div>
      </div>
      <?php unset($_SESSION['message']); ?>
    <?php } ?>
