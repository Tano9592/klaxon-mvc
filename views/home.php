<?php require "header.php"; ?>

<h2 class="mt-4">Trajets proposés</h2>

<table class="table">

<thead class="table-dark">

<tr>
<th>Départ</th>
<th>Date</th>
<th>Heure</th>
<th>Destination</th>
<th>Date</th>
<th>Heure</th>
<th>Places</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php foreach($trips as $trip): ?>

<tr>

<td><?= $trip['departure'] ?></td>
<td><?= date('d/m/Y',strtotime($trip['departure_datetime'])) ?></td>
<td><?= date('H:i',strtotime($trip['departure_datetime'])) ?></td>

<td><?= $trip['arrival'] ?></td>
<td><?= date('d/m/Y',strtotime($trip['arrival_datetime'])) ?></td>
<td><?= date('H:i',strtotime($trip['arrival_datetime'])) ?></td>

<td><?= $trip['available_places'] ?></td>

<td>

<a href="?page=edit_trip&id=<?= $trip['id'] ?>" class="btn btn-warning btn-sm">
Modifier
</a>

<a href="?page=delete_trip&id=<?= $trip['id'] ?>" class="btn btn-danger btn-sm">
Supprimer
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php require "footer.php"; ?>