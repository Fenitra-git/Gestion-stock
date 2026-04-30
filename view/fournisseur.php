<?php
include 'header.php';

$modif = false;
$fournisseur = null;

if (!empty($_GET['id_fournisseur'])) {
    $modif = true;
    $fournisseur = getFournisseur($_GET['id_fournisseur']);
}

$listeFournisseurs = getFournisseur();

$actionForm = "../model/ajoutFournisseur.php";
$titreForm = "Ajouter Fournisseur";
$texteBouton = '<i class="bx bx-plus-circle"></i> Ajouter';
$classBouton = "btn-icon";
$idFournisseur = "";
$nom = "";
$prenom = "";
$telephone = "";
$adresse = "";

if ($modif == true && !empty($fournisseur)) {
    $actionForm = "../model/UpdateFournisseur.php";
    $titreForm = "Modifier Fournisseur";
    $texteBouton = "Enregistrer";
    $classBouton = "";
    $idFournisseur = $fournisseur['id_fournisseur'];
    $nom = $fournisseur['nom'];
    $prenom = $fournisseur['prenom'];
    $telephone = $fournisseur['telephone'];
    $adresse = $fournisseur['adresse'];
}
?>

<div class="home-content">
    <div class="page-toolbar toolbar-end">
        <button type="button" class="btn-dark btn-icon" onclick="ouvrirFenetre('fournisseur-modal')"><i class="bx bx-plus-circle"></i> Ajouter Fournisseur</button>
    </div>

    <div class="content-panel">
        <div class="liste-fournisseurs single-column">
            <?php if (!empty($listeFournisseurs) && is_array($listeFournisseurs)) { ?>
                <?php foreach ($listeFournisseurs as $value) { ?>
                    <article class="carte-fournisseur fournisseur-large">
                        <h3><?php echo $value['nom']; ?></h3>
                        <div class="ligne-fournisseur"><i class="bx bx-user"></i><span><?php echo $value['prenom']; ?></span></div>
                        <div class="ligne-fournisseur"><i class="bx bx-phone"></i><span><?php echo $value['telephone']; ?></span></div>
                        <div class="ligne-fournisseur"><i class="bx bx-map"></i><span><?php echo $value['adresse']; ?></span></div>
                        <div class="card-actions">
                            <a href="?id_fournisseur=<?php echo $value['id_fournisseur']; ?>" class="card-btn"><i class="bx bx-edit-alt"></i> Modifier</a>
                            <a onclick="deletefournisseur(<?php echo $value['id_fournisseur']; ?>)" class="icon-btn danger-icon"><i class="bx bx-trash"></i></a>
                        </div>
                    </article>
                <?php } ?>
            <?php } else { ?>
                <div class="message-vide">Aucun fournisseur disponible.</div>
            <?php } ?>
        </div>
    </div>
</div>

<div class="fenetre <?php echo $modif ? 'open' : ''; ?>" id="fournisseur-modal">
    <div class="modal-card">
        <div class="modal-header">
            <h2><?php echo $titreForm; ?></h2>
            <a href="fournisseur.php" class="modal-close"><i class="bx bx-x"></i></a>
        </div>
        <form action="<?php echo $actionForm; ?>" method="post">
            <input value="<?php echo $idFournisseur; ?>" type="hidden" name="id_fournisseur">
            <label for="nom">Nom</label>
            <input value="<?php echo $nom; ?>" type="text" name="nom" id="nom" required>
            <label for="prenom">Prénom</label>
            <input value="<?php echo $prenom; ?>" type="text" name="prenom" id="prenom">
            <label for="telephone">Telephone</label>
            <input value="<?php echo $telephone; ?>" type="text" name="telephone" id="telephone">
            <label for="adresse">Adresse</label>
            <input value="<?php echo $adresse; ?>" type="text" name="adresse" id="adresse">
            <div class="modal-actions">
                <button type="submit" class="<?php echo $classBouton; ?>"><?php echo $texteBouton; ?></button>
                <a href="fournisseur.php" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    function deletefournisseur(id_fournisseur) {
        if (confirm("Voulez-vous vraiment supprimer ce fournisseur ?")) {
            window.location.href = "../model/deletefournisseur.php?id_fournisseur=" + id_fournisseur;
        }
    }
</script>
