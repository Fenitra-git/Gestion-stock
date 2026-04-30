<?php
include 'connexion.php';

if (
    !empty($_POST['nom_client'])
    && !empty($_POST['telephone'])
    && !empty($_POST['adresse'])
    && !empty($_POST['id_credit'])
) {
    $sql = "UPDATE credit SET nom_client=?, telephone=?, adresse=? WHERE id_credit=?";

    $req = $connexion->prepare($sql);
    $req->execute(array(
        $_POST['nom_client'],
        $_POST['telephone'],
        $_POST['adresse'],
        $_POST['id_credit']
    ));

    $_SESSION['message']['text'] = "Client crédit modifié avec succès";
    $_SESSION['message']['type'] = "succes";
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignee";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/credit.php');
