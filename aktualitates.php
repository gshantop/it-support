<?php
session_start();
require "database/db_config.php";

$raksti = [];

$result = mysqli_query($savienojums, " SELECT aktualitates_id  AS id, virsraksts, iss_apraksts, pilns_apraksts AS saturs, attels, autors, datums AS publicets, atjaunots AS mainits FROM IT_aktualitates WHERE statuss = 'publicets' AND del_statuss = 'aktīvs' ORDER BY datums DESC");

if ($result) {
    $raksti = array_map(function($row) {
        $row['id'] = (int)$row['id'];
        return $row;
    }, mysqli_fetch_all($result, MYSQLI_ASSOC));
} else {
    error_log("Aktualitāšu kļūda: " . mysqli_error($savienojums));
}
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktualitātes – IT atbalsts</title>
    <link rel="stylesheet" href="style.css?v=0.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="shortcut icon" href="image/logo.png" type="image/x-icon">
    <script>
        const paymentData = {
            email: "<?php echo htmlspecialchars($_SESSION['customer_email'] ?? '', ENT_QUOTES); ?>",
            transaction: "<?php echo htmlspecialchars($_SESSION['transaction_id'] ?? '', ENT_QUOTES); ?>"
        };
    </script>
    <script src="script.js?v=0.1" defer></script>
</head>
<body>

<header>
    <a href="./" class="logo">
        <i class="fa fa-server"></i> IT atbalsts
    </a>
    <nav>
        <a data-target="#modal-ticket" class="btn" data-i18n="pieteikums">Izveidot pietiekumu</a>
        <a data-target="#modal-pro" class="btn active" data-i18n="iegadaties">Iegādāties PRO</a>
    </nav>
</header>

<section class="blog-page">
    <div class="blog-page-title">
        <h1 data-i18n="title4">IT nozares <span>aktualitātes</span></h1>
    </div>

    <div class="blog-search">
        <input type="text" id="searchInput" placeholder="Meklēt rakstus..." autocomplete="off">
        <button onclick="applySearch()"><i class="fa fa-search"></i> Meklēt</button>
    </div>

    <div class="blog-grid" id="blogGrid"></div>

    <div class="pagination" id="pagination"></div>
</section>

<div class="modal" id="modal-article">
    <div class="modal-box" style="position:relative;">
        <div class="close-modal article-close-btn" data-target="#modal-article">
            <i class="fa-solid fa-square-xmark"></i>
        </div>
        <img src="" alt="" class="article-hero" id="articleHero">
        <div class="article-body">
            <h2 id="articleTitle"></h2>
            <div class="article-meta" id="articleMeta"></div>
            <div class="article-content" id="articleContent"></div>
        </div>
    </div>
</div>

<footer>
    <div class="footer-container">
        <div class="footer-col">
            <h4 data-i18n="footer-lang">Valodas</h4>
            <a href="javascript:void(0)" onclick="setLanguage('lv')" data-i18n="lang1">Latviski</a><br>
            <a href="javascript:void(0)" onclick="setLanguage('en')" data-i18n="lang2">Angliski</a><br>
            <a href="javascript:void(0)" onclick="setLanguage('ru')" data-i18n="lang3">Krieviski</a>
        </div>
        <div class="footer-col">
            <h4 data-i18n="footer-cont">Kontakti</h4>
            <p>+371 29 999 999</p>
            <p>it@atbalsts.lv</p>
            <p>Ventspils iela 51, Liepāja</p>
        </div>
        <div class="footer-col">
            <h4 data-i18n="footer-social">Seko mums</h4>
            <p>Facebook</p>
            <p>Instagram</p>
        </div>
    </div>
    <div class="footer-bottom" data-i18n="footer-copy">
        Visas autortiesības aizsargātas — IT darbs © 2026
    </div>
</footer>

<!-- Modalie logi -->

    <div class="modal" id="modal-ticket">
        <div class="modal-box">
            <div class="close-modal" data-target="#modal-ticket">
                <i class="fa-solid fa-square-xmark"></i>
            </div>
            <h2 data-i18n="modal-title">Izveidot jaunu pieteikumu</h2>
            <form action="pieteikumi.php" method="POST">
                <label data-i18n="label-name">Vārds</label>
                <input type="text" name="vards" required>
                <label data-i18n="label-surname">Uzvārds</label>
                <input type="text" name="uzvards" required>
                <label data-i18n="label-email">E-pasta adrese</label>
                <input type="email" name="epasts" required>
                <label data-i18n="label-phone">Tālruņa numurs</label>
                <input type="tel" name="talrunis" pattern="[0-9]{8}" required>
                <label data-i18n="label-description">Problēma / veicamā uzdevuma apraksts</label>
                <textarea name="apraksts" rows="4" required></textarea>
                <input type="hidden" name="redirect_back" value="aktualitates.php">
                <button type="submit" name="nosutit" class="btn active" data-i18n="submit-ticket"> Nosūtīt pieteikumu </button>
            </form>
        </div>
    </div>

    <div class="modal" id="modal-pro">
        <div class="modal-box">
            <div class="close-modal" data-target="#modal-pro">
                <i class="fa-solid fa-square-xmark"></i>
            </div>
            <h2 data-i18n="pro-title">Iegadajies <span>PRO</span> plānu!</h2>
            <div class="buy-pro">
                <p data-i18n="pro-benefits-title">Ieguvumi iegādājoties PRO versiju:</p>
                <ul>
                    <li data-i18n="pro-benefit1"><i class="fa-solid fa-check"></i> Komunikācija ar klientu dažu minūšu laikā</li>
                    <li data-i18n="pro-benefit2"><i class="fa-solid fa-check"></i> 50% atlaide visiem klātienes pakalpojumiem</li>
                    <li data-i18n="pro-benefit3"><i class="fa-solid fa-check"></i> Pieteikumu statusa un vēstures aplūkošana</li>
                </ul>
            </div>
            <div class="buy-pro" data-i18n="pro-price" data-i18n="pro-buy">
                Cena: 49.99 EUR/mēnesī
            </div>
            <a href="payment/checkout.php" class="btn active" data-i18n="iegadatiess">Iegādāties</a>
        </div>
    </div>

    <?php
        if(isset($_SESSION["pazinojums"])):
    ?>

    <div class="modal modal-active" id="modal-message">
        <div class="modal-box">
            <div class="close-modal" data-target="#modal-message">
                <i class="fa-solid fa-square-xmark"></i>
            </div>
            <div class="notif" data-i18n="<?= $_SESSION["pazinojums"]; ?>">
                
            </div>
        </div>
    </div>

    <?php
            unset($_SESSION["pazinojums"]);
        endif;
    ?>

<script>
    const allArticles = <?php echo json_encode(array_values($raksti), JSON_UNESCAPED_UNICODE); ?>;
</script>

</body>
</html>