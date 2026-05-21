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

// Palīgfunkcija datu validācijai:
function validet_laukus($pieteikums) {
    // Obligātie ievadlauki:
    $obligati_lauki = ['vards', 'uzvards', 'epasts', 'talrunis', 'apraksts', 'status'];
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

    // Tālruņa validācija (tikai cipari, 8 simboli):
    if (!preg_match('/^[0-9]{8}$/', trim($pieteikums['talrunis']))) {
        http_response_code(400); // Bad Request
        echo json_encode(["error" => "Tālruņa numuram jāsastāv tieši no 8 cipariem"]);
        exit;
    }
}

$metode = $_SERVER['REQUEST_METHOD'];

if ($metode === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $sql = $savienojums->prepare("SELECT * FROM it_pieteikumi WHERE pienakums_id =?");
        $sql->bind_param("i", $id);
        $sql->execute();
        $rezultats = $sql->get_result();

        if ($pieteikums = $rezultats->fetch_assoc()) {
            echo json_encode($pieteikums);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(["error" => "Pieteikums nav atrasts"]);
        }
        $sql->close();
    } else {
        $rezultats = $savienojums->query("SELECT * FROM it_pieteikumi ORDER BY pienakums_id  DESC");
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

    $sql = $savienojums->prepare("INSERT INTO it_pieteikumi (vards, uzvards, epasts, talrunis, apraksts, status) VALUES (?, ?, ?, ?, ?, ?)");
    $sql->bind_param("ssssss", $pieteikums['vards'], $pieteikums['uzvards'], $pieteikums['epasts'], $pieteikums['talrunis'], $pieteikums['apraksts'], $pieteikums['status']);

    if ($sql->execute()) {
        http_response_code(201); // Created
        echo json_encode(["message" => "Pieteikums pievienots", "pienakums_id " => $sql->insert_id]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Neizdevās pievienot pieteikumu datubāzē"]);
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
    
    $parbaude = $savienojums->prepare("SELECT pienakums_id  FROM it_pieteikumi WHERE pienakums_id =?");
    $parbaude->bind_param("i", $id);
    $parbaude->execute();
    if ($parbaude->get_result()->num_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(["error" => "Pieteikums ar norādīto ID nav atrasts"]);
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

    $sql = $savienojums->prepare("UPDATE it_pieteikumi SET vards=?, uzvards=?, epasts=?, talrunis=?, apraksts=?, status=? WHERE pienakums_id =?");
    $sql->bind_param("ssssssi", $pieteikums['vards'], $pieteikums['uzvards'], $pieteikums['epasts'], $pieteikums['talrunis'], $pieteikums['apraksts'], $pieteikums['status'], $id);

    if ($sql->execute()) {
        echo json_encode(["message" => "Pieteikums atjaunots"]);
    } else {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Neizdevās atjaunot pieteikumu"]);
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
    $sql = $savienojums->prepare("DELETE FROM it_pieteikumi WHERE pienakums_id =?");
    $sql->bind_param("i", $id);

    if (!$sql->execute()) {
        http_response_code(500); // Internal Server Error
        echo json_encode(["error" => "Neizdevās dzēst pieteikumu"]);
        exit;
    }

    if ($sql->affected_rows === 0) {
        http_response_code(404); // Not Found
        echo json_encode(["error" => "Pieteikums nav atrasts"]);
        exit;
    }

    echo json_encode(["message" => "Pieteikums veiksmīgi dzēsts"]);
    $sql->close();
} 
else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["error" => "Metode nav atbalstīta"]);
}

$savienojums->close();