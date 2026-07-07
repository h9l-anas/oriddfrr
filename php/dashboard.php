<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'config.php';
$livreurs = mysqli_query($conn, "SELECT * FROM livreurs");
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM commandes"));
$attente = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM commandes WHERE statut='En attente'"));
$livraison = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM commandes WHERE statut='En livraison'"));
$termine = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM commandes WHERE statut='Livré'"));

$result = mysqli_query($conn,"SELECT * FROM commandes ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#111;

color:white;

font-family:Arial;

}

.sidebar{

width:250px;

height:100vh;

background:#181818;

position:fixed;

padding:25px;

}

.sidebar h2{

color:#ff2b2b;

margin-bottom:40px;

}

.sidebar a{

display:block;

color:white;

text-decoration:none;

padding:12px;

margin-bottom:10px;

border-radius:8px;

}

.sidebar a:hover{

background:#ff2b2b;

}

.content{

margin-left:270px;

padding:30px;

}

.card{

background:#1d1d1d;

color:white;

border:none;

}

.table{

background:#1d1d1d;

color:white;

}

</style>

</head>

<body>

<div class="sidebar">

<h2>ORID DELIVERY</h2>

<a href="#">🏠 Dashboard</a>

<a href="#">📦 Commandes</a>

<a href="#">🚚 Livreurs</a>

<a href="#">⚙ Paramètres</a>

<a href="logout.php">🚪 Déconnexion</a>

</div>

<div class="content">

<h1>Bienvenue Admin 👋</h1>

<br>

<div class="row">

<div class="col-md-3">

<div class="card p-3">

<h5>Total</h5>

<h2><?= $total ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-3">

<h5>En attente</h5>

<h2><?= $attente ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-3">

<h5>En livraison</h5>

<h2><?= $livraison ?></h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-3">

<h5>Livrés</h5>

<h2><?= $termine ?></h2>

</div>

</div>

</div>

<br><br>

<table class="table table-dark table-hover">

<thead>

<tr>

<th>ID</th>

<th>Code</th>

<th>Nom</th>

<th>Téléphone</th>

<th>Statut</th>
<th>Livreur</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<form action="update_status.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<td><?= $row['id']; ?></td>

<td><?= $row['code_commande']; ?></td>

<td><?= $row['nom']; ?></td>

<td><?= $row['telephone']; ?></td>

<td>
<select name="statut" class="form-select">

<option value="En attente" <?= $row['statut']=="En attente" ? "selected" : "" ?>>
في الانتظار
</option>

<option value="En livraison" <?= $row['statut']=="En livraison" ? "selected" : "" ?>>
في الطريق
</option>

<option value="Livré" <?= $row['statut']=="Livré" ? "selected" : "" ?>>
تم التوصيل
</option>

</select>
</td>

<td>

<select name="livreur_id" class="form-select">

<option value="">Choisir</option>

<?php
mysqli_data_seek($livreurs, 0);

while($livreur = mysqli_fetch_assoc($livreurs)){
?>

<option value="<?= $livreur['id']; ?>"
<?= $row['livreur_id'] == $livreur['id'] ? "selected" : "" ?>>

<?= $livreur['nom']; ?>

</option>

<?php } ?>

</select>

</td>

<td>

<button type="submit" class="btn btn-primary btn-sm">
💾 Enregistrer
</button>

</td>

</form>

</tr>

<?php } ?>

</tbody>
</table>

</div>

</body>

</html>