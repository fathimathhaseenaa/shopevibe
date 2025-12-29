<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $conn = getDatabaseConnection();

    $stmt = $conn->prepare("SELECT id, first_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $firstName, $hashedPassword);

    if ($stmt->num_rows === 1) {
        $stmt->fetch();
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $firstName;
            header("Location: ../index.html");
            exit;
        } else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: ../login.html");
            exit;
        }
    } else {
        $_SESSION['error'] = "Email not registered!";
        header("Location: ../login.html");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
