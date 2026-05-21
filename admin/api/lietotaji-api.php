<?php
header("Content-Type: application/json; charset=UTF-8");

require "../../database/db_config.php";

if ($savienojums->connect_error) {
    http_response_code(500); // Internal Server Error
    echo json_encode(["error" => "Neizdevās pieslēgties datubāzei"]); 
    exit;
}

session_start();
if (!isset($_SESSION['lietotajvards_GSHT'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(["error" => "Nepieciešama autorizācija"]);
    exit;
}

if ($_SESSION['loma_GSHT'] !== 'Administrators') {
    http_response_code(403); // Forbidden
    echo json_encode(["error" => "Nepietiekamas tiesības"]);
    exit;
}

// Palīgfunkcija datu validācijai:
function validet_laukus($pieteikums, $jaunsLietotajs = true) {
    $obligati_lauki = ['lietotajvards', 'vards', 'uzvards', 'epasts', 'loma'];
    
    if ($jaunsLietotajs) {
        $obligati_lauki[] = 'parole'; // Tikai POST gadījumā
    }
    foreach ($obligati_lauki as $lauks) {
        if (!isset($pieteikums[$lauks]) || trim($pieteikums[$lauks]) === '') {
            http_response_code(400); // Bad Request
            echo json_encode(["error" => "Lauks '$lauks' ir obligāts un nevar būt tukšs"]);
            exit;
        }
    }

    // E-pasta validācija:
    if (!filter_var(trim($pieteikums['epasts']), FILTER_VALIDATE_EMAIL)) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Nederīgs e-pasta formāts"]);
        exit;
    }
}

$metode = $_SERVER['REQUEST_METHOD'];

if ($metode === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $sql = $savienojums->prepare("SELECT * FROM IT_lietotaji WHERE lietotajs_id =?");
        $sql->bind_param("i", $id);
        $sql->execute();
        $rezultats = $sql->get_result();

        if ($pieteikums = $rezultats->fetch_assoc()) {
            echo json_encode($pieteikums);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(["error" => "Lietotajs nav atrasts"]);
        }
        $sql->close();
    } else {
        $rezultats = $savienojums->query("SELECT * FROM IT_lietotaji ORDER BY lietotajs_id  DESC");
        $pieteikumi = [];
        while ($pieteikums = $rezultats->fetch_assoc()) {
            $pieteikumi[] = $pieteikums;
        }
        echo json_encode($pieteikumi);
    }
}
elseif ($metode === 'POST') {
    $pieteikums = json_decode(file_get_contents("php://input"), true);

    if (!$pieteikums) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Nederīgs JSON"]);
        exit;
    }

    validet_laukus($pieteikums);

    $hash = password_hash($pieteikums['parole'], PASSWORD_DEFAULT);

    $sql = $savienojums->prepare("INSERT INTO IT_lietotaji (lietotajvards, vards, uzvards, epasts, loma, parole) VALUES (?, ?, ?, ?, ?, ?)");
    $sql->bind_param("ssssss", $pieteikums['lietotajvards'], $pieteikums['vards'], $pieteikums['uzvards'], $pieteikums['epasts'], $pieteikums['loma'], $hash);

    if ($sql->execute()) {
        http_response_code(201); // Created
        echo json_encode(["message" => "Lietotajs pievienots", "pienakums_id " => $sql->insert_id]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Neizdevās pievienot lietotaju datubāzē"]);
    }
    $sql->close();
} 
elseif ($metode === 'PUT') {
    if (!isset($_GET['id'])) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Nepieciešams ID"]);
        exit;
    }
    $id = (int) $_GET['id'];
    
    $parbaude = $savienojums->prepare("SELECT lietotajs_id  FROM IT_lietotaji WHERE lietotajs_id =?");
    $parbaude->bind_param("i", $id);
    $parbaude->execute();
    if ($parbaude->get_result()->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(["error" => "Lietotajs ar norādīto ID nav atrasts"]);
        exit;
    }
    $parbaude->close();

    $pieteikums = json_decode(file_get_contents("php://input"), true);

    if (!$pieteikums) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Nederīgs JSON"]);
        exit;
    }

    validet_laukus($pieteikums);

    $hash = password_hash($pieteikums['parole'], PASSWORD_DEFAULT);

    $sql = $savienojums->prepare("UPDATE IT_lietotaji SET lietotajvards=?, vards=?, uzvards=?, epasts=?, loma=?, parole=?, statuss=? WHERE lietotajs_id =?");
    $sql->bind_param("sssssssi",$pieteikums['lietotajvards'], $pieteikums['vards'], $pieteikums['uzvards'], $pieteikums['epasts'], $pieteikums['loma'], $hash, $pieteikums['statuss'], $id);

    if ($sql->execute()) {
        echo json_encode(["message" => "Lietotajs atjaunots"]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Neizdevās atjaunot lietotaju"]);
    }
    $sql->close();
} 
elseif ($metode === 'DELETE') {
    if (!isset($_GET['id'])) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Nepieciešams ID"]);
        exit;
    }
    $id = (int) $_GET['id'];
    $sql = $savienojums->prepare("UPDATE IT_lietotaji SET statuss = 'dzēsts' WHERE lietotajs_id =?");
    $sql->bind_param("i", $id);

    if (!$sql->execute()) {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Neizdevās dzēst lietotaju"]);
        exit;
    }

    if ($sql->affected_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(["error" => "Lietotajs nav atrasts"]);
        exit;
    }

    echo json_encode(["message" => "Lietotajs veiksmīgi dzēsts"]);
    $sql->close();
} 
else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["error" => "Metode nav atbalstīta"]);
}

$savienojums->close();