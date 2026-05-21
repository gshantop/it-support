<?php
ini_set('display_errors', 0);
error_reporting(0);

header("Content-Type: application/json; charset=UTF-8");
require "../../database/db_config.php";

if ($savienojums->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Neizdevās pieslēgties datubāzei"]);
    exit;
}

session_start();
if (!isset($_SESSION['lietotajvards_GSHT'])) {
    http_response_code(401);
    echo json_encode(["error" => "Nepieciešama autorizācija"]);
    exit;
}


function apstradat_attelu(): ?string {
    if (!isset($_FILES['attela_augsupielade']) || $_FILES['attela_augsupielade']['error'] === UPLOAD_ERR_NO_FILE) {
        return null; 
    }

    $fails = $_FILES['attela_augsupielade'];

    
    if ($fails['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(["error" => "Faila augšupielādes kļūda (kods: {$fails['error']})"]);
        exit;
    }

    
    $max_izmers = 2 * 1024 * 1024;
    if ($fails['size'] > $max_izmers) {
        http_response_code(400);
        echo json_encode(["error" => "Fails pārsniedz maksimālo izmēru (2 MB)"]);
        exit;
    }

    
    $atlauts_mime = ['image/jpeg', 'image/png'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_tips = $finfo->file($fails['tmp_name']);
    if (!in_array($mime_tips, $atlauts_mime)) {
        http_response_code(400);
        echo json_encode(["error" => "Atļauts tikai JPG vai PNG formāts"]);
        exit;
    }

   
    $atlauti_paplasinjumi = ['jpg', 'jpeg', 'png'];
    $paplasinjums = strtolower(pathinfo($fails['name'], PATHINFO_EXTENSION));
    if (!in_array($paplasinjums, $atlauti_paplasinjumi)) {
        http_response_code(400);
        echo json_encode(["error" => "Atļauts tikai .jpg vai .png paplašinājums"]);
        exit;
    }

    
    $augšupielades_dir = __DIR__ . '/../../uploaded_files/';
    if (!is_dir($augšupielades_dir)) {
        mkdir($augšupielades_dir, 0755, true);
    }

    
    $jauns_nosaukums = uniqid('att_', true) . '.' . $paplasinjums;
    $pilns_cels = $augšupielades_dir . $jauns_nosaukums;

    if (!move_uploaded_file($fails['tmp_name'], $pilns_cels)) {
        http_response_code(500);
        echo json_encode(["error" => "Neizdevās saglabāt failu serverī"]);
        exit;
    }

    
    return '/2023/cecotkins/it-support-7471/uploaded_files/' . $jauns_nosaukums;
}

function validet_laukus(array $dati, bool $attels_obligats = true): void {
    $obligati = ['virsraksts', 'iss_apraksts', 'pilns_apraksts', 'statuss'];
    foreach ($obligati as $lauks) {
        if (empty(trim($dati[$lauks] ?? ''))) {
            http_response_code(400);
            echo json_encode(["error" => "Lauks '$lauks' ir obligāts un nevar būt tukšs"]);
            exit;
        }
    }
    if ($attels_obligats && empty($dati['attels'])) {
        http_response_code(400);
        echo json_encode(["error" => "Titulbilde ir obligāta jauna raksta pievienošanai"]);
        exit;
    }
}

$raw_metode = $_SERVER['REQUEST_METHOD'];

$metode = $raw_metode;
if ($raw_metode === 'POST' && isset($_GET['_method']) && strtoupper($_GET['_method']) === 'PUT') {
    $metode = 'PUT';
}

$lietotajvards = $_SESSION['lietotajvards_GSHT'];
$autors_sql = $savienojums->prepare("SELECT vards, uzvards FROM IT_lietotaji WHERE lietotajvards = ?");
$autors_sql->bind_param("s", $lietotajvards);
$autors_sql->execute();
$autors_rezultats = $autors_sql->get_result()->fetch_assoc();
$autors_sql->close();

$autors = $autors_rezultats ? trim($autors_rezultats['vards'] . ' ' . $autors_rezultats['uzvards']) : $lietotajvards;
if ($metode === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $sql = $savienojums->prepare("SELECT * FROM IT_aktualitates WHERE aktualitates_id = ?");
        $sql->bind_param("i", $id);
        $sql->execute();
        $rezultats = $sql->get_result();
        if ($pieteikums = $rezultats->fetch_assoc()) {
            echo json_encode($pieteikums);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Aktualitāte nav atrasta"]);
        }
        $sql->close();
    } else {
        $rezultats = $savienojums->query(
            "SELECT * FROM IT_aktualitates
             WHERE del_statuss = 'aktīvs'
             ORDER BY aktualitates_id DESC"
        );
        $pieteikumi = [];
        while ($r = $rezultats->fetch_assoc()) {
            $pieteikumi[] = $r;
        }
        echo json_encode($pieteikumi);
    }


} elseif ($metode === 'POST') {
    $attela_cels = apstradat_attelu();

    $dati = [
        'virsraksts'     => $_POST['virsraksts']     ?? '',
        'iss_apraksts'   => $_POST['iss_apraksts']   ?? '',
        'pilns_apraksts' => $_POST['pilns_apraksts'] ?? '',
        'statuss'        => $_POST['statuss']        ?? '',
        'attels'         => $attela_cels,
    ];

    validet_laukus($dati, attels_obligats: true);

    $sql = $savienojums->prepare(
        "INSERT INTO IT_aktualitates
            (virsraksts, iss_apraksts, pilns_apraksts, attels, statuss, autors, datums)
         VALUES (?, ?, ?, ?, ?, ?, NOW())"
    );
    $sql->bind_param(
        "ssssss",
        $dati['virsraksts'],
        $dati['iss_apraksts'],
        $dati['pilns_apraksts'],
        $dati['attels'],
        $dati['statuss'],
        $autors
    );

    if ($sql->execute()) {
        http_response_code(201);
        echo json_encode(["message" => "Aktualitāte pievienota", "aktualitates_id" => $sql->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Neizdevās pievienot aktualitāti datubāzē"]);
    }
    $sql->close();

} elseif ($metode === 'PUT') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "Nepieciešams ID"]);
        exit;
    }
    $id = (int)$_GET['id'];


    $parbaude = $savienojums->prepare("SELECT aktualitates_id, attels FROM IT_aktualitates WHERE aktualitates_id = ?");
    $parbaude->bind_param("i", $id);
    $parbaude->execute();
    $esosais = $parbaude->get_result()->fetch_assoc();
    $parbaude->close();

    if (!$esosais) {
        http_response_code(404);
        echo json_encode(["error" => "Aktualitāte ar norādīto ID nav atrasta"]);
        exit;
    }


    $jauns_attels = apstradat_attelu();
    $attela_cels = $jauns_attels ?? $esosais['attels'];

    $dati = [
        'virsraksts'     => $_POST['virsraksts']     ?? '',
        'iss_apraksts'   => $_POST['iss_apraksts']   ?? '',
        'pilns_apraksts' => $_POST['pilns_apraksts'] ?? '',
        'statuss'        => $_POST['statuss']        ?? '',
        'attels'         => $attela_cels,
    ];

    validet_laukus($dati, attels_obligats: false);

    $sql = $savienojums->prepare("UPDATE IT_aktualitates SET virsraksts=?, iss_apraksts=?, pilns_apraksts=?, attels=?, statuss=? WHERE aktualitates_id = ?");
    $sql->bind_param(
        "sssssi",
        $dati['virsraksts'],
        $dati['iss_apraksts'],
        $dati['pilns_apraksts'],
        $dati['attels'],
        $dati['statuss'],
        $id
    );

    if ($sql->execute()) {
        echo json_encode(["message" => "Aktualitāte atjaunota"]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Neizdevās atjaunot aktualitāti"]);
    }
    $sql->close();

} elseif ($metode === 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(["error" => "Nepieciešams ID"]);
        exit;
    }
    $id = (int)$_GET['id'];

    $sql = $savienojums->prepare("UPDATE IT_aktualitates SET del_statuss = 'dzēsts' WHERE aktualitates_id = ?");
    $sql->bind_param("i", $id);

    if (!$sql->execute()) {
        http_response_code(500);
        echo json_encode(["error" => "Neizdevās dzēst aktualitāti"]);
        exit;
    }
    if ($sql->affected_rows === 0) {
        http_response_code(404);
        echo json_encode(["error" => "Aktualitāte nav atrasta"]);
        exit;
    }
    echo json_encode(["message" => "Aktualitāte veiksmīgi dzēsta"]);
    $sql->close();

} else {
    http_response_code(405);
    echo json_encode(["error" => "Metode nav atbalstīta"]);
}

$savienojums->close();