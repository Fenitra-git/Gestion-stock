<?php
include 'connexion.php';
include 'function.php';

if (
    !empty($_POST['id_article'])
    && !empty($_POST['quantite'])
    && !empty($_POST['prix_unitaire'])
    && !empty($_POST['mode_paiement'])
) {
    $idArticles = $_POST['id_article'];
    $quantites = $_POST['quantite'];
    $prixUnitaires = $_POST['prix_unitaire'];
    $mode_paiement = $_POST['mode_paiement'];
    $id_credit = null;
    $montant_total = 0;
    $id_article_principal = 0;
    $quantite_totale = 0;

    if ($mode_paiement == "Credit") {
        if (empty($_POST['id_credit'])) {
            $_SESSION['message']['text'] = "Choisissez un client pour la vente a credit";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../view/vente.php');
            exit;
        }

        $id_credit = $_POST['id_credit'];
    }

    if (count($idArticles) != count($quantites) || count($idArticles) != count($prixUnitaires)) {
        $_SESSION['message']['text'] = "Les lignes de vente sont invalides";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../view/vente.php');
        exit;
    }

    for ($i = 0; $i < count($idArticles); $i++) {
        $id_article = $idArticles[$i];
        $quantite = (int) $quantites[$i];
        $prix_unitaire = (float) $prixUnitaires[$i];

        if ($quantite <= 0) {
            $_SESSION['message']['text'] = "La quantite doit etre superieure a zero";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../view/vente.php');
            exit;
        }

        $sql = "SELECT quantite FROM article WHERE id_article=? AND etat=?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id_article, 1));
        $article = $req->fetch();

        if (empty($article)) {
            $_SESSION['message']['text'] = "Article introuvable";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../view/vente.php');
            exit;
        }

        if ($quantite > $article['quantite']) {
            $_SESSION['message']['text'] = "Stock insuffisant";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../view/vente.php');
            exit;
        }

        if ($i == 0) {
            $id_article_principal = $id_article;
        }

        $quantite_totale = $quantite_totale + $quantite;
        $montant_total = $montant_total + ($quantite * $prix_unitaire);
    }

    $sql = "INSERT INTO vente(id_article, mode_paiement, quantite, prix_vente, montant_total, id_credit)
            VALUES (?, ?, ?, ?, ?, ?)";
    $req = $connexion->prepare($sql);
    $req->execute(array(
        $id_article_principal,
        $mode_paiement,
        $quantite_totale,
        $montant_total,
        $montant_total,
        $id_credit
    ));

    if ($req->rowCount() != 0) {
        $id_vente = $connexion->lastInsertId();

        for ($i = 0; $i < count($idArticles); $i++) {
            $id_article = $idArticles[$i];
            $quantite = (int) $quantites[$i];
            $prix_unitaire = (float) $prixUnitaires[$i];
            $sous_total = $quantite * $prix_unitaire;

            $sql = "INSERT INTO ligne_vente(id_vente, id_produit, quantite, prix_achat, prix_vente, sous_total)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $req = $connexion->prepare($sql);
            $req->execute(array(
                $id_vente,
                $id_article,
                $quantite,
                0,
                $prix_unitaire,
                $sous_total
            ));

            $sql = "UPDATE article SET quantite=quantite-? WHERE id_article=?";
            $req = $connexion->prepare($sql);
            $req->execute(array($quantite, $id_article));
        }

        if ($mode_paiement == "Credit") {
            $sql = "INSERT INTO transaction_credit(id_credit, id_vente, type_transaction, montant)
                    VALUES (?, ?, ?, ?)";
            $req = $connexion->prepare($sql);
            $req->execute(array($id_credit, $id_vente, 'ajout', $montant_total));
        }

        $_SESSION['message']['text'] = "Vente ajoutee avec succes";
        $_SESSION['message']['type'] = "succes";
    } else {
        $_SESSION['message']['text'] = "Une erreur s'est produite lors de la vente";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignee";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/vente.php');
