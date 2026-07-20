<?php

session_start();

include("config/database.php");

$error="";

if(isset($_POST['login'])){

    $email=$_POST['email'];

    $password=$_POST['password'];

    $sql="SELECT * FROM users WHERE email=?";

    $stmt=$conn->prepare($sql);

    $stmt->bind_param("s",$email);

    $stmt->execute();

    $result=$stmt->get_result();

    if($result->num_rows>0){

        $row=$result->fetch_assoc();

        if(password_verify($password,$row['password_hash'])){

            $_SESSION['user_id']=$row['user_id'];

            $_SESSION['name']=$row['full_name'];

            $_SESSION['role']=$row['role'];

            if($row['role']=="Admin"){

                header("Location: admin/dashboard.php");

            }else{

                header("Location: user/dashboard.php");

            }

            exit();

        }

    }

    $error="Invalid Email or Password";

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5" style="max-width:500px;">

<h2>Login</h2>

<?php

if($error!=""){

echo "<div class='alert alert-danger'>$error</div>";

}

?>

<form method="POST">

<input

class="form-control mb-3"

type="email"

name="email"

placeholder="Email"

required>

<input

class="form-control mb-3"

type="password"

name="password"

placeholder="Password"

required>

<button

class="btn btn-primary"

name="login">

Login

</button>

</form>

</div>

</body>

</html>