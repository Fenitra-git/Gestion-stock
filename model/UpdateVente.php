<?php
include 'connexion.php';
include 'function.php';

if (
    !empty($_POST['id_vente'])
    && !empty($_POST['id_article'])
    && !empty($_POST['quantite'])
    && !empty($_POST['prix_unitaire'])
    && !empty($_POST['mode_paiement'])
) {
    $id_vente = $_POST['id_vente'];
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
            header('Location: ../view/vente.php?id_vente=' . $id_vente);
            exit;
        }

        $id_credit = $_POST['id_credit'];
    }

    if (count($idArticles) != count($quantites) || count($idArticles) != count($prixUnitaires)) {
        $_SESSION['message']['text'] = "Les lignes de vente sont invalides";
        $_SESSION['message']['type'] = "danger";
        header('Location: ../view/vente.php?id_vente=' . $id_vente);
        exit;
    }

    $anciennesLignes = getLigneVente($id_vente);
    $venteAncienne = getVenteSimple($id_vente);
    $ancienModePaiement = "";
    $ancienIdCredit = "";
    $ancienPanier = array();
    $stockAncien = array();

    if (!empty($venteAncienne)) {
        $ancienModePaiement = $venteAncienne['mode_paiement'];
        $ancienIdCredit = $venteAncienne['id_credit'];
    }

    if (!empty($anciennesLignes)) {
        foreach ($anciennesLignes as $ligne) {
            $ancienneLigne = array();
            $ancienneLigne['id_article'] = $ligne['id_article'];
            $ancienneLigne['quantite'] = $ligne['quantite'];
            $ancienneLigne['prix_unitaire'] = $ligne['prix_unitaire'];
            $ancienneLigne['sous_total'] = $ligne['sous_total'];

            $ancienPanier[] = $ancienneLigne;
            $stockAncien[$ligne['id_article']] = $ligne['quantite'];
        }
    } elseif (!empty($venteAncienne) && !empty($venteAncienne['id_article'])) {
        $articleAncien = getArticle($venteAncienne['id_article']);

        if (!empty($articleAncien)) {
            $ancienneLigne = array();
            $ancienneLigne['id_article'] = $venteAncienne['id_article'];
            $ancienneLigne['quantite'] = $venteAncienne['quantite'];
            $ancienneLigne['prix_unitaire'] = $articleAncien['prix_unitaire'];
            $ancienneLigne['sous_total'] = $venteAncienne['prix_vente'];

            $ancienPanier[] = $ancienneLigne;
            $stockAncien[$venteAncienne['id_article']] = $venteAncienne['quantite'];
        }
    }

    $nouveauPanier = array();

    for ($i = 0; $i < count($idArticles); $i++) {
        $ligne = array();
        $ligne['id_article'] = $idArticles[$i];
        $ligne['quantite'] = (int) $quantites[$i];
        $ligne['prix_unitaire'] = (float) $prixUnitaires[$i];
        $ligne['sous_total'] = $ligne['quantite'] * $ligne['prix_unitaire'];

        $nouveauPanier[] = $ligne;
    }

    $rienModifie = true;

    if ($ancienModePaiement != $mode_paiement) {
        $rienModifie = false;
    }

    if ((string) $ancienIdCredit != (string) $id_credit) {
        $rienModifie = false;
    }

    if (count($ancienPanier) != count($nouveauPanier)) {
        $rienModifie = false;
    }

    if ($rienModifie == true) {
        for ($i = 0; $i < count($nouveauPanier); $i++) {
            if (empty($ancienPanier[$i])) {
                $rienModifie = false;
            } else {
                if ($ancienPanier[$i]['id_article'] != $nouveauPanier[$i]['id_article']) {
                    $rienModifie = false;
                }

                if ($ancienPanier[$i]['quantite'] != $nouveauPanier[$i]['quantite']) {
                    $rienModifie = false;
                }

                if ((float) $ancienPanier[$i]['prix_unitaire'] != (float) $nouveauPanier[$i]['prix_unitaire']) {
                    $rienModifie = false;
                }
            }
        }
    }

    if ($rienModifie == true) {
        $_SESSION['message']['text'] = "Rien n'a ete modifie";
        $_SESSION['message']['type'] = "warning";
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
            header('Location: ../view/vente.php?id_vente=' . $id_vente);
            exit;
        }

        $sql = "SELECT quantite FROM article WHERE id_article=? AND etat=?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id_article, 1));
        $article = $req->fetch();

        if (empty($article)) {
            $_SESSION['message']['text'] = "Article introuvable";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../view/vente.php?id_vente=' . $id_vente);
            exit;
        }

        $stockDisponible = $article['quantite'];

        if (!empty($stockAncien[$id_article])) {
            $stockDisponible = $stockDisponible + $stockAncien[$id_article];
        }

        if ($quantite > $stockDisponible) {
            $_SESSION['message']['text'] = "Stock insuffisant";
            $_SESSION['message']['type'] = "danger";
            header('Location: ../view/vente.php?id_vente=' . $id_vente);
            exit;
        }

        if ($i == 0) {
            $id_article_principal = $id_article;
        }

        $quantite_totale = $quantite_totale + $quantite;
        $montant_total = $montant_total + ($quantite * $prix_unitaire);
    }

    if (!empty($anciennesLignes)) {
        foreach ($anciennesLignes as $ligne) {
            $sql = "UPDATE article SET quantite = quantite + ? WHERE id_article = ?";
            $req = $connexion->prepare($sql);
            $req->execute(array($ligne['quantite'], $ligne['id_article']));
        }
    } elseif (!empty($venteAncienne) && !empty($venteAncienne['id_article'])) {
        $sql = "UPDATE article SET quantite = quantite + ? WHERE id_article = ?";
        $req = $connexion->prepare($sql);
        $req->execute(array($venteAncienne['quantite'], $venteAncienne['id_article']));
    }

    $sql = "UPDATE vente SET id_article=?, id_credit=?, mode_paiement=?, quantite=?, prix_vente=?, montant_total=? WHERE id_vente=?";
    $req = $connexion->prepare($sql);
    $req->execute(array(
        $id_article_principal,
        $id_credit,
        $mode_paiement,
        $quantite_totale,
        $montant_total,
        $montant_total,
        $id_vente
    ));

    $sql = "DELETE FROM ligne_vente WHERE id_vente=?";
    $req = $connexion->prepare($sql);
    $req->execute(array($id_vente));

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

    $sql = "DELETE FROM transaction_credit WHERE id_vente=?";
    $req = $connexion->prepare($sql);
    $req->execute(array($id_vente));

    if ($mode_paiement == "Credit") {
        $sql = "INSERT INTO transaction_credit(id_credit, id_vente, type_transaction, montant)
                VALUES (?, ?, ?, ?)";
        $req = $connexion->prepare($sql);
        $req->execute(array($id_credit, $id_vente, 'ajout', $montant_total));
    }

    $_SESSION['message']['text'] = "Vente modifiee avec succes";
    $_SESSION['message']['type'] = "succes";
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignee";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/vente.php');
