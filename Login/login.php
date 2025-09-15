<?php
session_start();
$_name="admin";
$_password="12345";


if(isset($_POST["btn_login"])){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $message=[];
    if($_name == $name && $_password == ($password)){
       $message= ["login"=>"Welcome $name"];
       $_SESSION["name"]=$name;
       header("location:form.php");
  
    }else{
       $message= ["login"=>"incorrect username or password"];
    //    header("location:login.php");
    }
    echo   $message["login"];
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style> 
        body{
            display: flex;
            place-content: center;
            height: 100vh;
        }
    </style>
</head>
<body>
       <div>
         <h1>Login Form</h1>
            <form action="login.php" method="POST">
            <label for="n">Username</label> <br>
            <input type="text" name="name" id="name"> <br> <br>
            <label for="n">Password</label> <br>
            <input type="password" name="password" id="password"><br><br>
            <input type="submit" name="btn_login" value="login">
            </form>
       </div>

</body>
</html>