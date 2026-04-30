<?php
include 'connexion.php';

// test si les info dans le formulaire ont bine été saisie
if (
    !empty($_POST['nom'])
    && !empty($_POST['prenom'])
    && !empty($_POST['telephone'])
    && !empty($_POST['adresse'])
) {
    $sql = "UPDATE fournisseur SET nom=?, prenom=?, telephone=?, adresse=? WHERE id_fournisseur=?";

    // Preparer le fichier de connexion
    $req = $connexion->prepare($sql);

    // On va executer et faire un tableau de notre PDO où on va passer nos info
    $req->execute(array(
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['telephone'],
        $_POST['adresse'],
        $_POST['id_fournisseur']
    ));

    // On vérifie si les lignes ont bien été modifier
    if ($req->rowCount() != 0) {
        $_SESSION['message']['text'] = "Fournisseur modifié avec succès"; // On stock le message dans Session
        $_SESSION['message']['type'] = "succes";
    } else {
        $_SESSION['message']['text'] = "Rien a été modifié";
        $_SESSION['message']['type'] = "warning";
    }
} else {
    $_SESSION['message']['text'] = "Une information obligatoire non renseignée";
    $_SESSION['message']['type'] = "danger";
}

// Redirection du message de la session
header('Location: ../view/fournisseur.php');
