<?php

require_once __DIR__.'/../models/Trip.php';
require_once __DIR__.'/../models/Agency.php';

class TripController{

public function index(){

$model=new Trip();

$trips=$model->getTrips();

require dirname(__DIR__,2).'/views/home.php';

}

public function create(){

$agencyModel=new Agency();
$agencies=$agencyModel->getAll();

if($_POST){

$model=new Trip();

$model->create([
"departure"=>$_POST["departure"],
"arrival"=>$_POST["arrival"],
"departure_datetime"=>$_POST["departure_datetime"],
"arrival_datetime"=>$_POST["arrival_datetime"],
"places"=>$_POST["places"],
"user_id"=>$_SESSION["user"]["id"]
]);

header("Location:index.php");

}

require dirname(__DIR__,2).'/views/trip_create.php';

}

public function delete(){

$model=new Trip();

$model->delete($_GET["id"]);

header("Location:index.php");

}

public function edit(){

$model=new Trip();

$agencyModel=new Agency();
$agencies=$agencyModel->getAll();

$trip=$model->find($_GET["id"]);

if($_POST){

$model->update($_GET["id"],[
"departure"=>$_POST["departure"],
"arrival"=>$_POST["arrival"],
"departure_datetime"=>$_POST["departure_datetime"],
"arrival_datetime"=>$_POST["arrival_datetime"],
"places"=>$_POST["places"]
]);

header("Location:index.php");

}

require dirname(__DIR__,2).'/views/trip_edit.php';

}

}