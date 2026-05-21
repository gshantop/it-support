<?php
session_start();

if(isset($_POST["nosutit"])){

    require "database/db_config.php";

    $vards = $_POST["vards"];
    $uzvards = $_POST["uzvards"];
    $epasts = $_POST["epasts"];
    $talrunis = $_POST["talrunis"];
    $apraksts = $_POST["apraksts"];

    if(!empty ($vards) && !empty($epasts) && !empty($talrunis) && !empty($apraksts)){
        $sql = $savienojums->prepare("INSERT INTO it_pieteikumi (vards, uzvards, epasts, talrunis, apraksts) VALUES (?,?,?,?,?)");
        $sql->bind_param("sssis", $vards, $uzvards, $epasts, $talrunis, $apraksts);
        
        if($sql->execute()){
            $_SESSION["pazinojums"] = "ticket-success";
        }else{
            $_SESSION["pazinojums"] = "ticket-error";
        }

        $sql->close();
        $savienojums->close();

    }else{
        $_SESSION["pazinojums"] = "ticket-empty";
    }

}

$redirect = isset($_POST['redirect_back']) ? $_POST['redirect_back'] : './';
header("location: " . $redirect);

    
?>  