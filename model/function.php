<?php
include 'connexion.php';
// Update
// Fonction qui réciupère les articles
// Soit elle renvoie tous les articles, soit elle renvoie 1 seul article en fonction de son id
function getArticle($id_article = null, $searchDATA =  array())
{
    if (!empty($id_article)) {
        $sql = "SELECT a.id_article, nom_article, libelle_categorie, quantite, prix_unitaire, date_fabrication, date_expiration, a.id_categorie
        FROM article AS a, categorie_produit AS c
        WHERE a.id_categorie=c.id_categorie AND id_article=? AND etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array($id_article, 1));

        return $req->fetch(); // Elle va récupérer la 1ère valeur qu'elle trouve
    } elseif (!empty($searchDATA)) {
        $search = "";
        extract($searchDATA);
        if (!empty($nom_article)) $search .= " AND a.nom_article LIKE '%$nom_article%' ";
        if (!empty($id_categorie)) $search .= " AND a.id_categorie = $id_categorie ";
        if (!empty($quantite)) $search .= " AND a.quantite = $quantite ";
        if (!empty($prix_unitaire)) $search .= " AND a.prix_unitaire = $prix_unitaire ";
        if (!empty($date_fabrication)) $search .= " AND DATE (a.date_fabrication) = '$date_fabrication' ";
        if (!empty($date_expiration)) $search .= " AND DATE (a.date_expiration) = '$date_expiration' ";

        $sql = "SELECT a.id_article, nom_article, libelle_categorie, quantite, prix_unitaire, date_fabrication, date_expiration, a.id_categorie
        FROM article AS a, categorie_produit AS c WHERE a.id_categorie=c.id_categorie AND a.etat=? $search";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array(1));

        return $req->fetchAll();
    } else { // Si id est null, on récupère tout
        $sql = "SELECT a.id_article, nom_article, libelle_categorie, quantite, prix_unitaire, date_fabrication, date_expiration, a.id_categorie
        FROM article AS a, categorie_produit AS c WHERE a.id_categorie=c.id_categorie AND a.etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array(1));

        return $req->fetchAll();
    }
}

function getClient($id_client = null)
{
    if (!empty($id_client)) {
        $sql = "SELECT * FROM client WHERE id_client=? AND etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array($id_client, 1));

        return $req->fetch(); // Elle va récupérer la 1ère valeur qu'elle trouve
    }
    // Si id est null, on récupère tout
    else {
        $sql = "SELECT * FROM client WHERE etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array(1));

        return $req->fetchAll();
    }
}

function getCreditClient($id_credit = null)
{
    if (!empty($id_credit)) {
        $sql = "SELECT * FROM credit WHERE id_credit=? AND etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id_credit, 1));

        return $req->fetch();
    } else {
        $sql = "SELECT * FROM credit WHERE etat=? ORDER BY nom_client ASC";

        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array(1));

        return $req->fetchAll();
    }
}

function getTransactionsCredit($id_credit)
{
    $sql = "SELECT * FROM transaction_credit WHERE id_credit=? ORDER BY date_transaction DESC, id_transaction DESC";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array($id_credit));

    return $req->fetchAll();
}

function getAllCreditsWithSoldes()
{
    $credits = getCreditClient();

    if (!empty($credits) && is_array($credits)) {
        foreach ($credits as $key => $value) {
            $transactions = getTransactionsCredit($value['id_credit']);
            $solde = 0;

            if (!empty($transactions) && is_array($transactions)) {
                foreach ($transactions as $transaction) {
                    if ($transaction['type_transaction'] == 'ajout') {
                        $solde += $transaction['montant'];
                    } elseif ($transaction['type_transaction'] == 'paiement') {
                        $solde -= $transaction['montant'];
                    }
                }
            }

            $credits[$key]['solde'] = $solde;
            $credits[$key]['transactions'] = $transactions;
        }
    }

    return $credits;
}

function getTransactionByVente($id_vente)
{
    $sql = "SELECT * FROM transaction_credit WHERE id_vente=? ORDER BY id_transaction DESC LIMIT 1";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array($id_vente));

    return $req->fetch();
}

// Fonction qui va récupérer la vente
function getVente($id_vente = null)
{
    if (!empty($id_vente)) {
        $sql = "SELECT * FROM vente WHERE id_vente=? AND etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id_vente, 1));

        return $req->fetch();
    } else {
        $sql = "SELECT * FROM vente WHERE etat=? ORDER BY date_vente DESC";

        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array(1));

        return $req->fetchAll();
    }
}

function getVenteSimple($id_vente)
{
    $sql = "SELECT * FROM vente WHERE id_vente=? AND etat=?";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array($id_vente, 1));

    return $req->fetch();
}

function getLigneVente($id_vente = null)
{
    if (!empty($id_vente)) {
        $sql = "SELECT lv.id_ligne_vente, lv.id_vente, lv.id_produit AS id_article, lv.quantite, lv.prix_vente AS prix_unitaire, lv.sous_total, a.nom_article
                FROM ligne_vente lv, article a
                WHERE lv.id_produit = a.id_article
                AND lv.id_vente = ?";

        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute(array($id_vente));

        return $req->fetchAll();
    } else {
        $sql = "SELECT lv.id_ligne_vente, lv.id_vente, lv.id_produit AS id_article, lv.quantite, lv.prix_vente AS prix_unitaire, lv.sous_total, a.nom_article
                FROM ligne_vente lv, article a
                WHERE lv.id_produit = a.id_article";

        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute();

        return $req->fetchAll();
    }
}

function getFournisseur($id_fournisseur = null)
{
    if (!empty($id_fournisseur)) {
        $sql = "SELECT * FROM fournisseur WHERE id_fournisseur=? AND etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array($id_fournisseur, 1));

        return $req->fetch(); // Elle va récupérer la 1ère valeur qu'elle trouve
    }
    // Si id est null, on récupère tout
    else {
        $sql = "SELECT * FROM fournisseur WHERE etat=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array(1));

        return $req->fetchAll();
    }
}

// Récupèe toutes les ventes pour le dashboard
function getAllVente()
{
    $sql = "SELECT COUNT(*) AS nbre FROM vente WHERE etat=?";

    $req = $GLOBALS['connexion']->prepare($sql);

    $req->execute(array(1));

    return $req->fetch();
}

function getAllArticle()
{
    $sql = "SELECT COUNT(*) AS nbre FROM article WHERE etat=?";

    $req = $GLOBALS['connexion']->prepare($sql);

    $req->execute(array(1));

    return $req->fetch();
}

// Calculer le chiffre d'affaire, c-a-d le total du montant de la vente 
function getCA()
{
    $sql = "SELECT SUM(prix_vente) AS montant FROM vente WHERE etat=?";

    $req = $GLOBALS['connexion']->prepare($sql);

    $req->execute(array(1));

    return $req->fetch();
}

// Récupère les 10 dernières vente dans le dashboard
function getLastVente()
{

    $sql = "SELECT v.id_vente, v.id_article, v.mode_paiement, nom_article, v.quantite, prix_vente, date_vente, a.id_article AS id_article
        FROM vente AS v, article AS a WHERE v.id_article=a.id_article AND v.etat=?
        ORDER BY date_vente DESC LIMIT 10";

    $req = $GLOBALS['connexion']->prepare($sql);

    $req->execute(array(1));

    return $req->fetchAll();
}

function getCategorie($id_categorie = null)
{
    if (!empty($id_categorie)) {
        $sql = "SELECT * FROM categorie_produit WHERE id_categorie=?";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute(array($id_categorie));

        return $req->fetch(); // Elle va récupérer la 1ère valeur qu'elle trouve
    }
    // Si id est null, on récupère tout
    else {
        $sql = "SELECT * FROM categorie_produit";

        $req = $GLOBALS['connexion']->prepare($sql);

        $req->execute();

        return $req->fetchAll();
    }
}

function getRapportResumePeriode($periode, $type)
{
    if ($type == "jour") {
        $conditionDate = "DATE(v.date_vente) = ?";
    } else {
        $conditionDate = "DATE_FORMAT(v.date_vente, '%Y-%m') = ?";
    }

    $sql = "SELECT 
                COUNT(v.id_vente) AS total_ventes,
                SUM(v.prix_vente) AS revenu_total
            FROM vente AS v
            WHERE v.etat = ?
            AND $conditionDate";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array(1, $periode));

    return $req->fetch();
}

function getVenteByModePaiementRapport($periode, $type)
{
    if ($type == "jour") {
        $conditionDate = "DATE(v.date_vente) = ?";
    } else {
        $conditionDate = "DATE_FORMAT(v.date_vente, '%Y-%m') = ?";
    }

    $sql = "SELECT v.mode_paiement, SUM(v.prix_vente) AS total
            FROM vente AS v
            WHERE v.etat = ?
            AND $conditionDate
            GROUP BY v.mode_paiement
            ORDER BY SUM(v.prix_vente) DESC";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array(1, $periode));

    return $req->fetchAll();
}

function getMostVenteRapport($periode, $type)
{
    if ($type == "jour") {
        $conditionDate = "DATE(v.date_vente) = ?";
    } else {
        $conditionDate = "DATE_FORMAT(v.date_vente, '%Y-%m') = ?";
    }

    $sql = "SELECT a.nom_article, SUM(v.quantite) AS quantite_vendue, SUM(v.prix_vente) AS prix_vente
            FROM vente AS v, article AS a
            WHERE v.id_article = a.id_article
            AND v.etat = ?
            AND $conditionDate
            GROUP BY a.id_article, a.nom_article
            ORDER BY SUM(v.prix_vente) DESC";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array(1, $periode));

    return $req->fetchAll();
}

function getAlerteStock()
{
    $sql = "SELECT id_article, nom_article, quantite, stock_min
            FROM article
            WHERE etat = ? AND quantite < stock_min
            ORDER BY quantite ASC";

    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute(array(1));

    return $req->fetchAll();
}

function getCreditTotalDu()
{
    $credits = getAllCreditsWithSoldes();
    $totalDu = 0;

    if (!empty($credits) && is_array($credits)) {
        foreach ($credits as $credit) {
            if (!empty($credit['solde']) && $credit['solde'] > 0) {
                $totalDu += $credit['solde'];
            }
        }
    }

    return $totalDu;
}
