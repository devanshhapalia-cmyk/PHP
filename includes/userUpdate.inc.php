<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];

    try {
        require_once "dbh.inc.php";

        // Build dynamic SET clause — only update fields that were filled
        $setParts = [];
        $params   = [':username' => $username];

        if (!empty($email)) {
            $setParts[]         = "email = :email";
            $params[':email']   = $email;
        }
        if (!empty($password)) {
            $setParts[]        = "pwd = :pwd";
            $params[':pwd']    = $password;
        }

        if (empty($setParts)) {
            header("Location: ../index.php?toast=update_empty");
            die();
        }

        $query = "UPDATE users SET " . implode(', ', $setParts) . " WHERE username = :username";
        $stmt  = $pdo->prepare($query);
        $stmt->execute($params);

        if ($stmt->rowCount() > 0) {
            header("Location: ../index.php?toast=update_success");
        } else {
            header("Location: ../index.php?toast=update_notfound");
        }
        die();

    } catch (PDOException $e) {
        header("Location: ../index.php?toast=update_error&msg=" . urlencode($e->getMessage()));
        die();
    }
} else {
    header("Location: ../index.php");
}