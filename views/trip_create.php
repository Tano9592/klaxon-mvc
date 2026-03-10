<?php require "header.php"; ?>

<h2>Créer trajet</h2>

<form method="POST">

<label>Départ</label>

<select name="departure" class="form-control">

<?php foreach($agencies as $agency): ?>

<option value="<?= $agency['id'] ?>">
<?= $agency['name'] ?>
</option>

<?php endforeach; ?>

</select>

<label>Arrivée</label>

<select name="arrival" class="form-control">

<?php foreach($agencies as $agency): ?>

<option value="<?= $agency['id'] ?>">
<?= $agency['name'] ?>
</option>

<?php endforeach; ?>

</select>

<label>Date départ</label>
<input type="datetime-local" name="departure_datetime" class="form-control">

<label>Date arrivée</label>
<input type="datetime-local" name="arrival_datetime" class="form-control">

<label>Places</label>
<input type="number" name="places" class="form-control">

<button class="btn btn-primary mt-3">
Créer
</button>

</form>

<?php require "footer.php"; ?>