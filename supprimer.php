<?php
include "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if($id) {
    $stmt = $conn->prepare("DELETE FROM etudiants WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['message'] = "Étudiant supprimé.";
}

header("Location: index.php");
exit;
?>