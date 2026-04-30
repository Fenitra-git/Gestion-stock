<?php
include 'connexion.php';

if (
    !empty($_POST['nom_client'])
    && !empty($_POST['telephone'])
    && !empty($_POST['adresse'])
) {
    $sql = "INSERT INTO credit (nom_client, telephone, adresse)
    VALUES (?, ?, ?)";

    $req = $connexion->prepare($sql);
    $req->execute(array(
        $_POST['nom_client'],
        $_POST['telephone'],
        $_POST['adresse']
    ));

    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Client crédit ajouté avec succès";
        $_SESSION['message']['type'] = "succes";
    } else {
        $_SESSION['message']['text'] = "Une erreur s'est produite lors de l'ajout du client";
        $_SESSION['message']['type'] = "danger";
    }
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignee";
    $_SESSION['message']['type'] = "danger";
}

header('Location: ../view/credit.php');
