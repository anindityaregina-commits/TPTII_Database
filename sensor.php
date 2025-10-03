<html>
    <head></head>
    <body>
        <table style="border:1px solid red">
            <tr>
                <td>ID</td>
                <td>SENSOR</td>
                <td>VALUE</td>
            </tr>
<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: text/html");
header("Access-Control-Allow-Methods: GET");
include_once "api/config/Database.php";
include_once "api/models/sensor.php";
$database = new Database();
$db = $database->connect();
$sensor = new sensor($db);
$result = $sensor->getList();
$num = $result->rowCount();
if ($num > 0) {

while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
extract($row);
$document_item = array("id" => $id, "sensor" => $sensor, "value" => $value);
echo "<tr>";
echo "<td>".$id."</td>";
echo "<td>".$sensor."</td>";
echo "<td>".$value."</td>";
echo "</tr>";
}
}
?>
</table>
</body>
</html>