<?php
    session_start();
    require "../database/db_config.php";

    if(isset($_POST["ielogoties"])){
        $lietotajvards = $_POST["lietotajs"];
        $parole = $_POST["parole"];

        $sql = $savienojums->prepare("SELECT lietotajvards, parole, loma FROM IT_lietotaji 
        WHERE lietotajvards = ? AND statuss = 'aktīvs' LIMIT 1");
        $sql->bind_param("s", $lietotajvards);
        $sql->execute();

        $rezultats = $sql->get_result();
        if($rezultats->num_rows === 1){
            $lietotajs = $rezultats->fetch_assoc();
            if(password_verify($parole, $lietotajs["parole"])){
                $_SESSION["lietotajvards_GSHT"] = $lietotajs["lietotajvards"];
                $_SESSION["loma_GSHT"] = $lietotajs["loma"];
                header("Location: ./");
                exit;
            } else {
                $_SESSION["pazinojums"] = "Nepareizs lietotājvards vai parole!";
                header("Location: login.php");
                exit; // ← arī šeit vajag exit
            }
        }
        
    }

?>