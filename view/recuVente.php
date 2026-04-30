<?php
include 'header.php';

$vente = null;
$lignes = array();

if (!empty($_GET['id_vente'])) {
    $vente = getVente($_GET['id_vente']);
    $lignes = getLigneVente($_GET['id_vente']);
}
?>

<div class="home-content">

    <button class="cache-print btn-icon" id="btnPrint" style="position: relative; left: 45%;"><i class="bx bx-printer"></i> Imprimer</button>

    <div class="page">
        <?php if (!empty($vente)) { ?>
            <div class="cote-a-cote">
                <h2>Timarsan</h2>
                <div>
                    <p>Reçu N° : <?php echo $vente['id_vente']; ?></p>
                    <p>Date : <?php echo date('d/m/Y H:i:s', strtotime($vente['date_vente'])); ?></p>
                </div>
            </div>
            <div class="cote-a-cote" style="width: 30%;">
                <span>Mode de paiement</span>
                <span><?php echo $vente['mode_paiement']; ?></span>
            </div>

            <br>

            <table class="mtable">
                <tr>
                    <th>Designation</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Prix total</th>
                </tr>

                <?php
                if (!empty($lignes)) {
                    foreach ($lignes as $ligne) {
                ?>
                        <tr>
                            <td><?php echo $ligne['nom_article']; ?></td>
                            <td><?php echo $ligne['quantite']; ?></td>
                            <td><?php echo number_format($ligne['prix_unitaire'], 2); ?></td>
                            <td><?php echo number_format($ligne['sous_total'], 2); ?></td>
                        </tr>
                <?php
                    }
                }
                ?>
            </table>

            <br>
            <p><strong>Total :</strong> Rs <?php echo number_format($vente['montant_total'], 2); ?></p>
        <?php } else { ?>
            <p>Vente introuvable.</p>
        <?php } ?>
    </div>

</div>

<?php
include 'footer.php';
?>

<script>
    var btnPrint = document.querySelector('#btnPrint');
    btnPrint.addEventListener('click', () => {
        window.print();
    });
</script>



