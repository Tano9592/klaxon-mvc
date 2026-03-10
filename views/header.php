<!DOCTYPE html>
<html>
<head>

<title>Touche pas au klaxon</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="d-flex justify-content-between border p-3">

<h3>Touche pas au klaxon</h3>

<?php if(!isset($_SESSION['user'])): ?>

<a href="?page=login" class="btn btn-dark">Connexion</a>

<?php else: ?>

<div>

<a href="?page=create_trip" class="btn btn-primary">Créer trajet</a>

<?php if($_SESSION["user"]["role"]=="admin"): ?>

<a href="?page=admin" class="btn btn-warning">Admin</a>

<?php endif; ?>

<span class="mx-3">
<?= $_SESSION['user']['firstname'] ?>
<?= $_SESSION['user']['lastname'] ?>
</span>

<a href="?page=logout" class="btn btn-danger">Déconnexion</a>

</div>

<?php endif; ?>

</div>