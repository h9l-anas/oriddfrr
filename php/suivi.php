<?php

include 'config.php';

$code = $_POST['code'];

$sql = "SELECT commandes.*, livreurs.nom AS livreur_nom
FROM commandes
LEFT JOIN livreurs ON commandes.livreur_id = livreurs.id
WHERE code_commande='$code'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#111;

color:white;

font-family:Arial;

padding:50px;

}

.box{

max-width:700px;

margin:auto;

background:#1d1d1d;

padding:40px;

border-radius:20px;

}

h2{

color:#ff2b2b;

}

</style>

</head>

<body>

<div class="box">

<h2>📦 معلومات الطلب</h2>

<hr>

<p><b>رقم الطلب:</b> <?php echo $row['code_commande']; ?></p>

<p><b>الاسم:</b> <?php echo $row['nom']; ?></p>

<p><b>الهاتف:</b> <?php echo $row['telephone']; ?></p>

                                                    
<p><b>📍 تبع الطلب:</b>
<?php
if(!empty($row['livreur_nom'])){
    echo $row['livreur_nom'];
}else{
    echo "مازال ما تعينش";
}
?>
<p><b>الحالة:</b> 
<?php
if($row['statut']=="En attente"){
    echo "🟡 في الانتظار";
}
elseif($row['statut']=="En livraison"){
    echo "🔵 في الطريق";
}
elseif($row['statut']=="Livré"){
    echo "🟢 تم التوصيل";
}
?>
</p>

<?php
?>
</p>
</p>

</div>

</body>

</html>

<?php

}else{

echo "<h2 style='text-align:center;margin-top:100px;color:red;'>هاد رقم الطلب ماكاينش.</h2>";

}

?>