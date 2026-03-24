<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    try {
        require_once "dbh.inc.php";

        $query = "DELETE FROM users WHERE username = :username AND pwd = :pwd";
        $stmt  = $pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':pwd',      $password);
        $stmt->execute();

        $deleted = $stmt->rowCount();
        $pdo  = null;
        $stmt = null;

        if ($deleted > 0) {
            header("Location: ../index.php?toast=delete_success");
        } else {
            header("Location: ../index.php?toast=delete_notfound");
        }
        die();

    } catch (PDOException $e) {
        header("Location: ../index.php?toast=delete_error&msg=" . urlencode($e->getMessage()));
        die();
    }
} else {
    header("Location: ../index.php");
}