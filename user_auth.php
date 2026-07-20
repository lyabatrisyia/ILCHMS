<?php

include("auth.php");

if($_SESSION['role'] != "User"){

    header("Location: ../login.php");

    exit();

}

?>