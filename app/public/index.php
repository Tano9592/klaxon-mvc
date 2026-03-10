<?php

session_start();

require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../controllers/AuthController.php';
require_once __DIR__.'/../controllers/TripController.php';
require_once __DIR__.'/../controllers/AdminController.php';

$page=$_GET['page'] ?? 'home';

switch($page){

case "login":
(new AuthController())->login();
break;

case "logout":
(new AuthController())->logout();
break;

case "create_trip":
(new TripController())->create();
break;

case "edit_trip":
(new TripController())->edit();
break;

case "delete_trip":
(new TripController())->delete();
break;

case "admin":
(new AdminController())->dashboard();
break;

default:
(new TripController())->index();

}