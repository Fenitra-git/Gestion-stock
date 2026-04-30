<?php
include 'header.php';

$mois = !empty($_GET['mois']) ? $_GET['mois'] : date('Y-m');
$jour = "";
$typeRapport = "mois";
$periodeRapport = $mois;

if (!empty($_GET['jour'])) {
    $jour = $_GET['jour'];
    $typeRapport = "jour";
    $periodeRapport = $jour;
}

$resume = getRapportResumePeriode($periodeRapport, $typeRapport);
$modesPaiement = getVenteByModePaiementRapport($periodeRapport, $typeRapport);
$produits = getMostVenteRapport($periodeRapport, $typeRapport);

$articlesVendus = 0;
if (!empty($produits) && is_array($produits)) {
    foreach ($produits as $produit) {
        $articlesVendus += $produit['quantite_vendue'];
    }
}
?>

<div class="home-content">
    <div class="bloc-resume resume-rapport">
        <div class="rapport-print-logo">
            <img src="../public/img/logo_TiMarsan.png" alt="TiMarsan">
        </div>

        <div class="mini-box">
            <div class="info-carte">
                <div class="titre-carte">Total Ventes</div>
                <div class="number"><?php echo !empty($resume['revenu_total']) ? number_format($resume['revenu_total'], 2) : "0.00"; ?> RS</div>
            </div>
            <i class='bx bx-dollar cart'></i>
        </div>

        <div class="mini-box">
            <div class="info-carte">
                <div class="titre-carte">Nombre de Transactions</div>
                <div class="number"><?php echo !empty($resume['total_ventes']) ? $resume['total_ventes'] : 0; ?></div>
            </div>
            <i class='bx bx-trending-up cart two'></i>
        </div>

        <div class="mini-box">
            <div class="info-carte">
                <div class="titre-carte">Articles vendus</div>
                <div class="number"><?php echo $articlesVendus; ?></div>
            </div>
            <i class='bx bx-package cart three'></i>
        </div>

        <div class="rapport-print-month">
            <?php if ($typeRapport == "jour") { ?>
                Jour : <?php echo date('d/m/Y', strtotime($jour)); ?>
            <?php } else { ?>
                Mois : <?php echo date('m/Y', strtotime($mois . '-01')); ?>
            <?php } ?>
        </div>
    </div>

    <div class="bloc-resume rapport-period-filters">
        <div class="mini-box">
            <form method="get">
                <label for="mois">Selectionner mois</label>
                <input type="month" name="mois" id="mois" value="<?php echo $mois; ?>">
                <button type="submit" class="btn-icon"><i class="bx bx-search-alt"></i> Afficher</button>
            </form>
        </div>

        <div class="mini-box">
            <form method="get">
                <label for="jour">Selectionner jour</label>
                <input type="date" name="jour" id="jour" value="<?php echo $jour; ?>">
                <button type="submit" class="btn-icon"><i class="bx bx-search-alt"></i> Afficher</button>
            </form>
        </div>
    </div>

    <div class="boxes">
        <div class="mini-box">
            <div class="title">Ventes par Mode de Paiement</div>

            <table class="mtable">
                <tr>
                    <th>Mode de paiement</th>
                    <th>Montant</th>
                </tr>

                <?php
                if (!empty($modesPaiement) && is_array($modesPaiement)) {
                    foreach ($modesPaiement as $key => $value) {
                ?>
                        <tr>
                            <td><?php echo $value['mode_paiement']; ?></td>
                            <td><?php echo number_format($value['total'], 2) . " RS"; ?></td>
                        </tr>
                <?php
                    }
                }
                ?>
            </table>
        </div>
    </div>

    <br>

    <div class="boxes">
        <div class="mini-box">
            <div class="title">Produit le plus vendu</div>

            <table class="mtable">
                <tr>
                    <th>Produit</th>
                    <th>Quantite vendue</th>
                    <th>Revenu</th>
                </tr>

                <?php
                if (!empty($produits) && is_array($produits)) {
                    foreach ($produits as $key => $value) {
                ?>
                        <tr>
                            <td><?php echo $value['nom_article']; ?></td>
                            <td><?php echo $value['quantite_vendue']; ?></td>
                            <td><?php echo number_format($value['prix_vente']) . " RS"; ?></td>
                        </tr>
                <?php
                    }
                }
                ?>
            </table>
        </div>
    </div>
    <br>
</div>

<script>
    var btnPrint = document.querySelector('#btnPrint');
    if (btnPrint) {
        btnPrint.addEventListener('click', function() {
            window.print();
        });
    }
</script>

<?php
include 'footer.php';
?>



