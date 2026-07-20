<?php
include("../includes/admin_auth.php");
include("../config/database.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM language WHERE language_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

}

header("Location: languages.php?deleted=1");
exit();
?>