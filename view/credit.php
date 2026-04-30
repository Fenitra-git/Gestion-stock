<?php
include 'header.php';

$isEdit = !empty($_GET['id_credit']);
$creditClient = $isEdit ? getCreditClient($_GET['id_credit']) : null;
$credits = getAllCreditsWithSoldes();
$totalDu = getCreditTotalDu();

$actionForm = "../model/ajoutCredit.php";
$titreForm = "Ajouter Client";
$idCredit = '';
$nomClient = '';
$telephoneClient = '';
$adresseClient = '';
$texteBouton = '<i class="bx bx-user-plus"></i> Ajouter Client';
$classBouton = 'btn-icon';

if ($isEdit && !empty($creditClient)) {
    $actionForm = "../model/UpdateCredit.php";
    $titreForm = "Modifier Client";
    $idCredit = $creditClient['id_credit'];
    $nomClient = $creditClient['nom_client'];
    $telephoneClient = $creditClient['telephone'];
    $adresseClient = $creditClient['adresse'];
    $texteBouton = "Enregistrer";
    $classBouton = '';
}
?>

<div class="home-content">
    <div class="credit-header">
        <div>
            <h2 class="credit-title">Credits Clients</h2>
            <p class="credit-total">Total Du: <span>Rs <?php echo number_format($totalDu, 2); ?></span></p>
        </div>
        <button type="button" class="btn-dark btn-icon" onclick="ouvrirFenetre('credit-modal')"><i class="bx bx-user-plus"></i> Ajouter Client</button>
    </div>

    <div class="credit-list">
        <?php if (!empty($credits) && is_array($credits)) { ?>
            <?php foreach ($credits as $value) { ?>
                <?php
                $idCreditClient = $value['id_credit'];
                $solde = $value['solde'];
                $aDuCredit = false;
                $classBadge = 'badge-ok';
                $idFenetrePaiement = 'payment-modal-' . $idCreditClient;

                if ($solde > 0) {
                    $aDuCredit = true;
                    $classBadge = 'badge-danger';
                }
                ?>
                <article class="credit-card">
                    <div class="credit-top">
                        <div>
                            <h3><?php echo $value['nom_client']; ?></h3>
                            <p><?php echo $value['telephone']; ?></p>
                        </div>
                        <span class="credit-badge <?php echo $classBadge; ?>">
                            Rs <?php echo number_format($solde, 2); ?>
                        </span>
                    </div>

                    <div class="card-actions credit-actions">
                        <a href="?id_credit=<?php echo $idCreditClient; ?>" class="card-btn credit-edit-btn"><i class="bx bx-edit-alt"></i> Modifier</a>
                        <a onclick="deleteCreditClient(<?php echo $idCreditClient; ?>)" class="icon-btn danger-icon"><i class="bx bx-trash"></i></a>
                    </div>

                    <?php if ($aDuCredit) { ?>
                        <button type="button" class="card-btn payment-btn" onclick="ouvrirFenetre('<?php echo $idFenetrePaiement; ?>')">
                            <i class="bx bx-dollar"></i> Faire Paiement
                        </button>
                    <?php } ?>

                    <div class="credit-transactions">
                        <div class="transactions-title">Transactions</div>

                        <?php if (!empty($value['transactions']) && is_array($value['transactions'])) { ?>
                            <?php foreach ($value['transactions'] as $transaction) { ?>
                                <?php
                                $estPaiement = false;
                                $iconeTransaction = 'bx-trending-up add-icon';
                                $classMontant = 'add-text';
                                $signeMontant = '+';

                                if ($transaction['type_transaction'] == 'paiement') {
                                    $estPaiement = true;
                                    $iconeTransaction = 'bx-trending-down payment-icon';
                                    $classMontant = 'payment-text';
                                    $signeMontant = '-';
                                }
                                ?>
                                <div class="transaction-row">
                                    <div class="transaction-date">
                                        <i class="bx <?php echo $iconeTransaction; ?>"></i>
                                        <span><?php echo date('d/m/Y', strtotime($transaction['date_transaction'])); ?></span>
                                    </div>
                                    <span class="<?php echo $classMontant; ?>">
                                        <?php echo $signeMontant; ?> Rs <?php echo number_format($transaction['montant'], 2); ?>
                                    </span>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="credit-empty">Aucune transaction</div>
                        <?php } ?>
                    </div>
                </article>

                <div class="fenetre" id="<?php echo $idFenetrePaiement; ?>">
                    <div class="modal-card">
                        <div class="modal-header">
                            <h2>Faire Paiement</h2>
                            <a href="credit.php" class="modal-close"><i class="bx bx-x"></i></a>
                        </div>
                        <form action="../model/paiementCredit.php" method="post">
                            <input type="hidden" name="id_credit" value="<?php echo $idCreditClient; ?>">
                            <label for="montant_<?php echo $idCreditClient; ?>">Montant</label>
                            <input type="number" step="0.01" name="montant" id="montant_<?php echo $idCreditClient; ?>">
                            <div class="modal-actions">
                                <button type="submit">Valider Paiement</button>
                                <a href="credit.php" class="btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="empty-panel">Aucun client avec credit</div>
        <?php } ?>
    </div>
</div>

<div class="fenetre <?php echo $isEdit ? 'open' : ''; ?>" id="credit-modal">
    <div class="modal-card">
        <div class="modal-header">
            <h2><?php echo $titreForm; ?></h2>
            <a href="credit.php" class="modal-close"><i class="bx bx-x"></i></a>
        </div>
        <form action="<?php echo $actionForm; ?>" method="post">
            <input value="<?php echo $idCredit; ?>" type="hidden" name="id_credit">
            <label for="nom_client">Nom</label>
            <input value="<?php echo $nomClient; ?>" type="text" name="nom_client" id="nom_client">
            <label for="telephone">Telephone</label>
            <input value="<?php echo $telephoneClient; ?>" type="text" name="telephone" id="telephone">
            <label for="adresse">Adresse</label>
            <input value="<?php echo $adresseClient; ?>" type="text" name="adresse" id="adresse">
            <div class="modal-actions">
                <button type="submit" class="<?php echo $classBouton; ?>"><?php echo $texteBouton; ?></button>
                <a href="credit.php" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    function deleteCreditClient(id_credit) {
        if (confirm("Voulez-vous vraiment supprimer ce client credit ?")) {
            window.location.href = "../model/deleteCredit.php?id_credit=" + id_credit;
        }
    }
</script>



