<?php

include 'config.php';

$id = $_POST['id'];
$statut = $_POST['statut'];
$livreur_id = $_POST['livreur_id'];

mysqli_query($conn,"
UPDATE commandes
SET
statut='$statut',
livreur_id='$livreur_id'
WHERE id='$id'
");

header("Location: dashboard.php");
exit();

?>