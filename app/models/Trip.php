<?php

require_once __DIR__.'/../config/database.php';

class Trip{

private $conn;

public function __construct(){

$db=new Database();
$this->conn=$db->connect();

}

public function getTrips(){

$sql="SELECT 
t.*,
a1.name AS departure,
a2.name AS arrival

FROM trips t

JOIN agencies a1 ON a1.id=t.departure_agency_id
JOIN agencies a2 ON a2.id=t.arrival_agency_id

WHERE available_places>0
AND departure_datetime>NOW()

ORDER BY departure_datetime ASC";

$stmt=$this->conn->query($sql);

return $stmt->fetchAll(PDO::FETCH_ASSOC);

}

public function create($data){

$sql="INSERT INTO trips
(departure_agency_id,arrival_agency_id,departure_datetime,arrival_datetime,total_places,available_places,user_id)

VALUES(?,?,?,?,?,?,?)";

$stmt=$this->conn->prepare($sql);

return $stmt->execute([
$data['departure'],
$data['arrival'],
$data['departure_datetime'],
$data['arrival_datetime'],
$data['places'],
$data['places'],
$data['user_id']
]);

}

public function delete($id){

$sql="DELETE FROM trips WHERE id=?";

$stmt=$this->conn->prepare($sql);

return $stmt->execute([$id]);

}

public function find($id){

$sql="SELECT * FROM trips WHERE id=?";

$stmt=$this->conn->prepare($sql);
$stmt->execute([$id]);

return $stmt->fetch(PDO::FETCH_ASSOC);

}

public function update($id,$data){

$sql="UPDATE trips
SET departure_agency_id=?,
arrival_agency_id=?,
departure_datetime=?,
arrival_datetime=?,
total_places=?,
available_places=?
WHERE id=?";

$stmt=$this->conn->prepare($sql);

return $stmt->execute([
$data['departure'],
$data['arrival'],
$data['departure_datetime'],
$data['arrival_datetime'],
$data['places'],
$data['places'],
$id
]);

}

}