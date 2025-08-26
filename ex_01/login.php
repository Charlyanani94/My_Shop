<?php
session_start();
include_once 'db_pdo.php';

if (isset($_POST['Email'], $_POST['Password'])) {
    $email = filter_var(trim($_POST['Email']), FILTER_SANITIZE_EMAIL);
    $password = htmlspecialchars($_POST['Password'], ENT_QUOTES, 'UTF-8');
    
    if (empty($email) || empty($password)) {
        $_SESSION['message'] = "Please fill both fields";
        $_SESSION['message_type'] = "error";
        header("Location: log_temp.php");
        exit;
    }

    $pdo = connect_db('localhost', '', '**An', 3306, 'My_Shop');
    if (!$pdo) {
        $_SESSION['message'] = "Database connection failed";
        $_SESSION['message_type'] = "error";
        header("Location: log_temp.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['message'] = "Welcome back " . htmlspecialchars($user['name']);
        $_SESSION['message_type'] = "success";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['message'] = "Email or password incorrect";
        $_SESSION['message_type'] = "error";
        header("Location: log_temp.php");
        exit;
    }

} else {
    $_SESSION['message'] = "Invalid form submission";
    $_SESSION['message_type'] = "error";
    header("Location: log_temp.php");
    exit;
}
