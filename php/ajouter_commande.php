<?php

include 'config.php';

$nom = $_POST['nom'];
$telephone = $_POST['telephone'];
$adresse_depart = $_POST['adresse_depart'];
$adresse_arrivee = $_POST['adresse_arrivee'];
$type_colis = $_POST['type_colis'];
$remarque = $_POST['remarque'];

$code = "ORID-" . rand(100000,999999);

$sql = "INSERT INTO commandes
(code_commande, nom, telephone, adresse_depart, adresse_arrivee, type_colis, remarque)
VALUES
('$code','$nom','$telephone','$adresse_depart','$adresse_arrivee','$type_colis','$remarque')";

if(mysqli_query($conn,$sql)){
    echo "
    <h2 style='font-family:Arial;text-align:center;margin-top:100px'>
    ✅ الطلب ديالك تسجل بنجاح<br><br>
    رقم الطلب:<br>
    <span style='color:red;font-size:40px'>$code</span>
    <br><br>
    <a href='../index.html'>رجوع للرئيسية</a>
    </h2>";
}else{
    echo "وقع مشكل: ".mysqli_error($conn);
}

?>