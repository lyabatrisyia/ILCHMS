<?php
include("../includes/admin_auth.php");
include("../config/database.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM vocabulary WHERE word_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: vocabulary.php?deleted=1");
exit();
?>