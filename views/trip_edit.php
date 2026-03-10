<?php require "header.php"; ?>

<h2>Modifier trajet</h2>

<form method="POST">

<label>Départ</label>

<select name="departure" class="form-control">

<?php foreach($agencies as $agency): ?>

<option value="<?= $agency['id'] ?>"
<?= $agency['id']==$trip['departure_agency_id']?'selected':'' ?>>

<?= $agency['name'] ?>

</option>

<?php endforeach; ?>

</select>

<label>Arrivée</label>

<select name="arrival" class="form-control">

<?php foreach($agencies as $agency): ?>

<option value="<?= $agency['id'] ?>"
<?= $agency['id']==$trip['arrival_agency_id']?'selected':'' ?>>

<?= $agency['name'] ?>

</option>

<?php endforeach; ?>

</select>

<label>Date départ</label>

<input type="datetime-local"
name="departure_datetime"
value="<?= date('Y-m-d\TH:i',strtotime($trip['departure_datetime'])) ?>"
class="form-control">

<label>Date arrivée</label>

<input type="datetime-local"
name="arrival_datetime"
value="<?= date('Y-m-d\TH:i',strtotime($trip['arrival_datetime'])) ?>"
class="form-control">

<label>Places</label>

<input type="number"
name="places"
value="<?= $trip['total_places'] ?>"
class="form-control">

<button class="btn btn-primary mt-3">
Modifier
</button>

</form>

<?php require "footer.php"; ?>