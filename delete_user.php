<?php
include("../includes/admin_auth.php");
include("../config/database.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    if($id == $_SESSION['user_id']){
        header("Location: users.php?blocked=1");
        exit();
    }

    $sql = "DELETE FROM users WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: users.php?deleted=1");
exit();
?>