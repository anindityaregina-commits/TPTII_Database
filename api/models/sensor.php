<?php
class sensor {
private $conn, $table = "sensor";
public $value, $sensor, $id;
public function __construct($db) { $this->conn = $db; }
public function delete($id_d)
{
$query = "DELETE FROM sensor WHERE id=:id ";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":id", $id_d);
$stmt->execute();
return $stmt;
}
public function update($id)
{
$query = "UPDATE sensor SET sensor=:sensor, value=:value WHERE id=:id ";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":sensor", $this->code);
$stmt->bindParam(":value", $this->info);
$stmt->bindParam(":id", $id);
$stmt->execute();
return $stmt;
}
public function get($id)
{
$query = "SELECT id, sensor, value FROM sensor WHERE id=:id ";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();
return $stmt;
}
public function getList()
{
$query = "SELECT id, sensor, value FROM sensor";
$stmt = $this->conn->prepare($query);
$stmt->execute();
return $stmt;
}
public function post()
{
$query = "INSERT INTO sensor (sensor, value)  VALUES (:sensor, :value)";
$stmt = $this->conn->prepare($query);
$stmt->bindParam(":sensor", $this->id);
$stmt->bindParam(":value", $this->code);
$stmt->execute();
return $stmt;
}
}
