<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

$sql = mysqli_query($conn,"SELECT * FROM admins WHERE username='$username' AND password='$password'");

if(!$sql){
    die(mysqli_error($conn));
}

    if(mysqli_num_rows($sql)>0){

        $_SESSION['admin']=$username;

        header("Location: dashboard.php");
        exit();

    }else{

        $error="اسم المستخدم أو كلمة السر خاطئة";

    }

}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>تسجيل الدخول</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#111;
color:white;

display:flex;
justify-content:center;
align-items:center;

height:100vh;

}

.login-box{

width:420px;

background:#1c1c1c;

padding:40px;

border-radius:20px;

}

h2{

text-align:center;

color:#ff2b2b;

margin-bottom:30px;

}

</style>

</head>

<body>

<div class="login-box">

<h2>ORID DELIVERY</h2>

<?php
if(isset($error)){
echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="اسم المستخدم"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="كلمة السر"
required>

<button
class="btn btn-danger w-100"
name="login">

دخول

</button>

</form>

</div>

</body>

</html>