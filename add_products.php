<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password !== $confirmPassword) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: ../register.html");
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $conn = getDatabaseConnection();

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['error'] = "Email already registered!";
        $stmt->close();
        $conn->close();
        header("Location: ../register.html");
        exit;
    }
    $stmt->close();

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Account created successfully! Please login.";
        header("Location: ../login.html");
    } else {
        $_SESSION['error'] = "Error creating account. Try again.";
        header("Location: ../register.html");
    }

    $stmt->close();
    $conn->close();
}
?>
