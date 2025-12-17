<?php
header("Content-Type: application/json");

require_once "../config/google.php";

$q = $_GET["q"] ?? "";

if (empty($q)) {
    echo json_encode(["error" => "Consulta vacía"]);
    exit;
}

$url = "https://www.googleapis.com/customsearch/v1"
     . "?key=" . GOOGLE_API_KEY
     . "&cx=" . GOOGLE_CX
     . "&q=" . urlencode($q . " certificado curso");

$response = file_get_contents($url);
echo $response;
