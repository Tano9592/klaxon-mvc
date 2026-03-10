<?php

class AdminController{

public function dashboard(){

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"]!="admin"){

header("Location:index.php");
exit;

}

require dirname(__DIR__,2).'/views/admin.php';

}

}