<?php
include 'connexion.php';
include 'function.php';

if (!empty($_GET['id_vente'])) {
    $id_vente = $_GET['id_vente'];
    $lignes = getLigneVente($id_vente);

    $sql = "UPDATE vente SET etat=? WHERE id_vente=?";
    $req = $connexion->prepare($sql);
    $req->execute(array(0, $id_vente));

    if ($req->rowCount() != 0) {
        if (!empty($lignes)) {
            foreach ($lignes as $ligne) {
                $sql = "UPDATE article SET quantite = quantite + ? WHERE id_article = ?";
                $req = $connexion->prepare($sql);
                $req->execute(array($ligne['quantite'], $ligne['id_article']));
            }
        } else {
            $vente = getVenteSimple($id_vente);

            if (!empty($vente) && !empty($vente['id_article']) && !empty($vente['quantite'])) {
                $sql = "UPDATE article SET quantite = quantite + ? WHERE id_article = ?";
                $req = $connexion->prepare($sql);
                $req->execute(array($vente['quantite'], $vente['id_article']));
            }
        }

        $sql = "DELETE FROM ligne_vente WHERE id_vente=?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id_vente));

        $sql = "DELETE FROM transaction_credit WHERE id_vente=?";
        $req = $connexion->prepare($sql);
        $req->execute(array($id_vente));

        $_SESSION['message']['text'] = "Vente supprimée avec succès";
        $_SESSION['message']['type'] = "danger";
    } else {
        $_SESSION['message']['text'] = "Impossible de supprimer la vente";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Element introuvable pour la suppression";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/vente.php');
