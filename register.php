<?php
require_once 'config.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'];
    $conn = getDatabaseConnection();
    if ($action === 'register') {
        $firstName = $data['firstName'];
        $lastName = $data['lastName'];
        $email = $data['email'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $result = $checkEmail->get_result();
        if ($result->num_rows > 0) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Email already exists'
            ));
        } else {
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $firstName, $lastName, $email, $password);
            if ($stmt->execute()) {
                echo json_encode(array(
                    'success' => true,
                    'message' => 'Registration successful'
                ));
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Registration failed'
                ));
            }
        }
    } 
    elseif ($action === 'login') {
        $email = $data['email'];
        $password = $data['password'];
        $stmt = $conn->prepare("SELECT id, first_name, last_name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                echo json_encode(array(
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => array(
                        'id' => $user['id'],
                        'name' => $user['first_name'] . ' ' . $user['last_name'],
                        'email' => $user['email']
                    )
                ));
            } else {
                echo json_encode(array(
                    'success' => false,
                    'message' => 'Invalid password'
                ));
            }
        } else {
            echo json_encode(array(
                'success' => false,
                'message' => 'User not found'
            ));
        }
    }
    $conn->close();
}
?>