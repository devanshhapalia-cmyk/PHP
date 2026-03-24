<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    try {
        require_once "dbh.inc.php";

        $query = "INSERT INTO users (username, pwd, email) VALUES (:username, :pwd, :email)";
        $stmt  = $pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':pwd',      $password);
        $stmt->bindParam(':email',    $email);
        $stmt->execute();

        header("Location: ../index.php?toast=signup_success");
        die();

    } catch (PDOException $e) {
        header("Location: ../index.php?toast=signup_error&msg=" . urlencode($e->getMessage()));
        die();
    }
} else {
    header("Location: ../index.php");
}