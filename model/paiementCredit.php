<?php
include 'connexion.php';

if (!empty($_POST['id_credit']) && !empty($_POST['montant'])) {
    if ($_POST['montant'] > 0) {
        $sql = "INSERT INTO transaction_credit (id_credit, type_transaction, montant)
            VALUES (?, ?, ?)";

        $req = $connexion->prepare($sql);
        $req->execute(array(
            $_POST['id_credit'],
            'paiement',
            $_POST['montant']
        ));

        $_SESSION['message']['text'] = "Paiement enregistré avec succès";
        $_SESSION['message']['type'] = "succes";
    } else {
        $_SESSION['message']['text'] = "Le montant doit etre superieur a zéro";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignée";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/credit.php');
