<?php
include '../model/connexion.php';

if (!empty($_POST['theme'])) {
    if ($_POST['theme'] == 'dark') {
        $_SESSION['theme'] = 'dark';
    }

    if ($_POST['theme'] == 'light') {
        $_SESSION['theme'] = 'light';
    }
}

include 'header.php';
?>

<div class="home-content">
    <div class="settings-page">

        <div class="settings-card">
            <div class="settings-card-header">
                <i class='bx bx-globe'></i>
                <span>Langue</span>
            </div>

            <form action="" method="post" class="settings-form">
                <label for="langue">Langue</label>
                <select name="langue" id="langue">
                    <option value="francais" selected>Français</option>
                    <option value="anglais">English</option>
                    <option value="kreol">Kreol Morisien</option>
                </select>
            </form>
        </div>

        <div class="settings-card">
            <div class="settings-card-header">
                <i class='bx bx-moon'></i>
                <span>Mode d'affichage</span>
            </div>

            <form action="" method="post" class="settings-form">
                <label for="theme">Choisir votre mode</label>
                <select name="theme" id="theme" onchange="this.form.submit()">
                    <option value="light" <?php if (empty($_SESSION['theme']) || $_SESSION['theme'] == 'light') {
                                                echo 'selected';
                                            } ?>>
                        Clair
                    </option>
                    <option value="dark" <?php if (!empty($_SESSION['theme']) && $_SESSION['theme'] == 'dark') {
                                                echo 'selected';
                                            } ?>>
                        Sombre
                    </option>
                </select>
            </form>
        </div>

        <div class="settings-card">
            <div class="settings-card-header no-icon">
                <span>À propos</span>
            </div>

            <p class="settings-about-text">
                TiMarsan.mu est un système simple de gestion de stock conçu pour les petits commerces de l'île Maurice.
                Suivez vos produits, gérez vos fournisseurs, enregistrez vos ventes et gérez les crédits clients -
                tout en un seul endroit.
            </p>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>


