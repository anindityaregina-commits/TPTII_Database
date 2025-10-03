<?php
// Allow cross-origin if needed (for development)
// header("Access-Control-Allow-Origin: *");
// header("Access-Control-Allow-Methods: POST");
// header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/sensor.php';

$response = [
    "success" => false,
    "message" => "",
    "data" => null
];

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $response["message"] = "Method not allowed, use POST";
    echo json_encode($response);
    exit;
}

// Read input data (assuming JSON)
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    $response["message"] = "Invalid JSON input";
    echo json_encode($response);
    exit;
}

// Validate required fields (adjust field names to your schema)
$required = ['sensor_name', 'value', 'timestamp'];
foreach ($required as $field) {
    if (!isset($input[$field])) {
        http_response_code(400);
        $response["message"] = "Missing field: $field";
        echo json_encode($response);
        exit;
    }
}

// Create model instance
$database = new Database();
$db = $database->connect();
$sensorModel = new sensor($db);  // check the class name in models/sensors.php
$sensorModel->sensor = $input['sensor_name'];
$sensorModel->value = $input['value'];


try {
    $oldID=$sensorModel->getIdBySensor($input['sensor_name']);
    if ($oldID==null){
        $sensorModel->post();
    }
    else {
    $sensorModel->update($oldID);
    }
    $response["success"] = true;
    $response["message"] = "Inserted successfully";
    $response["data"] = ["id" => $insertId];
    http_response_code(201);
} catch (Exception $e) {
    http_response_code(500);
    $response["message"] = "Exception: " . $e->getMessage();
}

echo json_encode($response);
