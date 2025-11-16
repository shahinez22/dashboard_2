<?php
// delete.php - Delete client
include 'config.php';

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    
    $sql = "DELETE FROM clients WHERE id=?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>