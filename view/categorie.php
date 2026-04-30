<?php
include 'header.php';

$modif = false;
$categorie = null;

if (!empty($_GET['id_categorie'])) {
    $modif = true;
    $categorie = getCategorie($_GET['id_categorie']);
}

$listeCategories = getCategorie();

$actionForm = "../model/ajoutCategorie.php";
$libelleCategorie = "";
$idCategorie = "";

if ($modif == true && !empty($categorie)) {
    $actionForm = "../model/UpdateCategorie.php";
    $libelleCategorie = $categorie['libelle_categorie'];
    $idCategorie = $categorie['id_categorie'];
}
?>

<div class="home-content">
    <div class="bloc-resume">
        <div class="mini-box">
            <form action="<?php echo $actionForm; ?>" method="post">
                <label for="libelle_categorie">Libelle</label>
                <input value="<?php echo $libelleCategorie; ?>" type="text" name="libelle_categorie" id="libelle_categorie" placeholder="Veuillez saisir le nom">
                <input value="<?php echo $idCategorie; ?>" type="hidden" name="id_categorie" id="id_categorie">
                <button type="submit" class="btn-icon"><i class="bx bx-check-circle"></i> Valider</button>
            </form>
        </div>
        <div class="mini-box">
            <table class="mtable">
                <tr>
                    <th>Libelle</th>
                    <th>Action</th>
                </tr>
                <?php if (!empty($listeCategories) && is_array($listeCategories)) { ?>
                    <?php foreach ($listeCategories as $value) { ?>
                        <tr>
                            <td><?php echo $value['libelle_categorie']; ?></td>
                            <td>
                                <a href="?id_categorie=<?php echo $value['id_categorie']; ?>"><i class="bx bx-edit-alt"></i></a>
                                <a onclick="deleteCategorie(<?php echo $value['id_categorie']; ?>)" class="danger-action"><i class="bx bx-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    function deleteCategorie(id_categorie) {
        if (confirm("Voulez-vous vraiment supprimer cette categorie ?")) {
            window.location.href = "../model/deleteCategorie.php?id_categorie=" + id_categorie;
        }
    }
</script>
