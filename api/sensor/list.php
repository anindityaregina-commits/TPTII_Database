<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET");
include_once "../config/Database.php";
include_once "../models/sensor.php";
$database = new Database();
$db = $database->connect();
$sensor = new sensor($db);
$result = $sensor->getList();
$num = $result->rowCount();
if ($num > 0) {
$document_arr = array();
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
extract($row);
$document_item = array("id" => $id, "sensor" => $sensor, "value" => $value);
array_push($document_arr, $document_item);
}
echo json_encode($document_arr);
} else { echo "[]"; }
