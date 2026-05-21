<?php
session_start();
if(!isset($_SESSION["lietotajvards_GSHT"])){
        header("location: login.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="lv" class="admin-dashboard">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT atbalsts Administrešana</title>
    <link rel = "stylesheet" href="../style.css?v=0.3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel = "shortcut icon" href="../image/logo.png" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <a href="./" class="logo">
            <i class="fa fa-server"></i> IT atbalsts
        </a>

        <div id="menu" class="fas fa-bars"></div>

        <nav>
            <a href="./" class="btn">Sākums</a>
            <a href="./pieteikumi.php" class="btn">Pieteikumi</a>
            <a href="./pro.php" class="btn">PRO ipašnieki</a>
            <a href="./lietotaji.php" class="btn">Lietotāji</a>
            <a href="./admin-aktualitates.php" class="btn">Aktualitātes</a>
            <a href="logout.php" class="btn"><i class="fas fa-power-off"></i></a>
        </nav>
    </header>

     <script>
            let menu = document.querySelector('#menu')
            let navbar = document.querySelector('nav')

            menu.onclick = () =>{
                navbar.classList.toggle('nav-toggle')
                menu.classList.toggle('fa-bars')
                menu.classList.toggle('fa-times')
            }

            window.onscroll = () =>{
                navbar.classList.remove('nav-toggle')
                menu.classList.add('fa-bars')
                menu.classList.toggle('fa-times')
            }
        </script>
