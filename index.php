<?php
session_start();
require "database/db_config.php";
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT atbalsts</title>
    <link rel = "stylesheet" href="style.css?v=0.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel = "shortcut icon" href="image/logo.png" type="image/x-icon">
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

    <section id="home" class="info">
        <div class="content">
            <h1 data-i18n="title1">Uzticams IT atbalsts</h1>
            <p data-i18n="text1">Sniedzam kvalitatīvu IT atbalstu privātpersonām un uzņēmumiem dažādās problēmsituācijās ar datoru, tā perifērijas ierīcēm, programmatūru un internetu gan attālināti, gan dodoties pie klienta klātienē. Iesniedz savu pieteikumu un mēs ar Jums sazināsimies!</p>
            <a data-target="#modal-ticket" class="btn active" data-i18n="btn1">
                <i class="fa fa-check-circle" ></i> Izveidot pieteikumu
            </a>
        </div>

        <div class="image">
            <img src="images/main.png">
        </div>
    </section>

    <section class="services">
        <h1 data-i18n="title2">Mūsu piedāvātie <span>pakalpojumi</span></h1>
        <div class="box-container">

            <div class="box">
                <i class="fa-solid fa-house-laptop"></i>
                <h2 data-i18n="stitle1">Klientu atbalsts</h2>
            </div>

            <div class="box">
                <i class="fa-solid fa-computer"></i>
                <h2 data-i18n="stitle2">Datoru remonts</h2>
            </div>

            <div class="box">
                <i class="fa-solid fa-code"></i>
                <h2 data-i18n="stitle3">Programmu izstrāde</h2>
            </div>

            <div class="box">
                <i class="fa-solid fa-wrench"></i>
                <h2 data-i18n="stitle4">Sistēmu uzturēšana</h2>
            </div>
        </div>
    </section>

    <section class="info">
        <div class="image">
            <img src="images/pro.png">
        </div>

        <div class="content">
            <h1 data-i18n="title3">Iegādājies <span>PRO</span> plānu!</h1>
            <p data-i18n="text2">Izvēloties maksas plānu PRO, mūsu speciālisti ar Jums sazināsies daudz ātrāk nekā tas ir bezmaksas versijā. Turklāt visiem klātienes pakalpojumiem tiks piešķirta 50% atlaide. Izmanto iespēju tikai par 49.99 EUR mēnesī!</p>
            <a data-target="#modal-pro" class="btn active" data-i18n="btn2">
                <i class="fa fa-check-circle" ></i> Iegādāties jau tagad!
            </a>
        </div>
    </section>

    <section class="blog">
            <h1 data-i18n="title4">IT nozares <span>aktualitātes</span></h1>
            <div class="blog-container">
                <?php
                    $query = "SELECT aktualitates_id, virsraksts, iss_apraksts, attels, statuss, del_statuss  FROM IT_aktualitates WHERE statuss='publicets' AND del_statuss = 'aktīvs' ORDER BY datums DESC LIMIT 3";
                    $result = mysqli_query($savienojums, $query);

                    while($row = mysqli_fetch_assoc($result)) {
                ?>

        
                <div class="blog-card">
                    <img src="<?php echo $row['attels']; ?>" alt="">
                    <div class="blog-overlay">
                        <h2 data-i18n="stitle5"><?php echo $row['virsraksts']; ?></h2>
                        <p data-i18n="text3"><?php echo $row['iss_apraksts']; ?></p>
                        <a href="aktualitates.php" class="btn" data-i18n="btn3">Lasīt vairāk</a>
                    </div>
                    
                </div>
            
                <?php
                    }
                ?>
                
        </div>

        <div class="blog-btn">
            <a data-i18n="allNews" href="aktualitates.php" class="btn active">
                <i class="fa-solid fa-newspaper"></i>
                Visas aktualitātes
            </a>
        </div>
    </section>

    <section class="info">
        <div class="content">
            <h1 data-i18n="title5">Kāpēc izvēlēties mūs?</h1>
            <p data-i18n="text5">Mēs nodrošinam ātru, drošu un profesionālu IT atbalstu gan privātpersonām gan,
                uzņēmumiem, piedāvājot individuālu pieeju katram klientam un risinot problēmas iespējami
                īsākajā laikā.</p>

            <div class="c-1">
                <li data-i18n="saraksts1"><i class="fa-solid fa-check"></i> 10+ gadu pieredze IT atbalsta jomā</li>
                <li data-i18n="saraksts2"><i class="fa-solid fa-check"></i> Ātra un profesionāla reakcija uz jūsu pieteikumiem</li>
                <li data-i18n="saraksts3"><i class="fa-solid fa-check"></i> Sertificēti un pieredzējuši speciālist</li>
                <li data-i18n="saraksts4"><i class="fa-solid fa-check"></i> Garantija visiem veiktajiem darbiem</li>
            </div>

        </div>

        <div class="image">
            <img src="images/why-us.png">
        </div>

    </section>

    <section class="komanda">
        <h1 data-i18n="title6">Mūsu <span>komanda</span></h1>
        <div class="box-container">

            <div class="box">
                <img src="images/team/team-1.jpg" alt="">
                <h2 data-i18n="name1">Jānis Bērziņš</h2>
                <p data-i18n="position1">Direktors</p>
                <a href="#" class="btn"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-linkedin"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-instagram"></i></a>
            </div>

            <div class="box">
                <img src="images/team/team-2.jpg" alt="">
                <h2 data-i18n="name2">Uldis Kļaviņš</h2>
                <p data-i18n="position2">Vadošais IT speciālists</p>
                <a href="#" class="btn"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-linkedin"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-instagram"></i></a>
            </div>

            <div class="box">
                <img src="images/team/team-3.jpg" alt="">
                <h2 data-i18n="name3">Andris Ozoliņš</h2>
                <p data-i18n="position3">IT speciālists</p>
                <a href="#" class="btn"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-linkedin"></i></a>
            </div>

            <div class="box">
                <img src="images/team/team-4.jpg" alt="">
                <h2 data-i18n="name4">Ilze Eglīte</h2>
                <p data-i18n="position4">IT speciāliste</p>
                <a href="#" class="btn"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-linkedin"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-instagram"></i></a>
            </div>

            <div class="box">
                <img src="images/team/team-5.jpg" alt="">
                <h2 data-i18n="name5">Mārtiņš Zariņš</h2>
                <p data-i18n="position5">Programmētājs</p>
                <a href="#" class="btn"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="btn"><i class="fa-brands fa-linkedin"></i></a>
            </div>
        </div>
    </section>
    
    <section class="kontakti">
        <h1 data-i18n="contact-title">Sazinies ar mums:</h1>

        <div class="contact-box">
            <div class="map">
                <iframe 
                    src="https://www.google.com/maps?q=Liepaja&output=embed">
                </iframe>
            </div>

        <div class="form">
            <form action="mail.php" method="POST">
                <input type="text" name="vards" placeholder="Jūsu vārds" data-i18n-placeholder="contact-name" required>
                <input type="email" name="epasts" placeholder="Jūsu e-pasts" data-i18n-placeholder="contact-email" required>
                <textarea placeholder="Jūsu ziņa" name="zinojums" data-i18n-placeholder="contact-message"></textarea>
                <button data-i18n="btn6" name="nosutit">Nosūtīt ziņu</button>
            </form>
        </div>

    </div>
        
    </section>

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
                <input type="hidden" name="redirect_back" value="index.php">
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

</body>
</html>