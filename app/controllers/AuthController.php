<?php

require_once __DIR__.'/../models/User.php';

class AuthController{

public function login(){

if($_POST){

$model=new User();

$user=$model->findByEmail($_POST['email']);

if($user && $_POST['password']==$user['password']){

$_SESSION['user']=$user;

header("Location:index.php");
exit;

}

}

require dirname(__DIR__,2).'/views/login.php';

}

public function logout(){

session_destroy();

header("Location:index.php");

}

}