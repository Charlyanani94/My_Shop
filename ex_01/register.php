<?php
session_start();

include_once 'db_pdo.php';

if (
    isset($_POST['name'], $_POST['email'], $_POST['password'], $_POST['password_confirmation'])
) {
    
$name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$password = htmlspecialchars($_POST['password'], ENT_QUOTES, 'UTF-8');
$password_confirmation = htmlspecialchars($_POST['password_confirmation'], ENT_QUOTES, 'UTF-8');

    if (empty($name) || empty($email) || empty($password) || empty($password_confirmation)) {
        $_SESSION['message'] = "Please fill all fields";
        $_SESSION['message_type'] = "error";
        header("Location: reg_temp.php");
        exit;
    }

    if ($password !== $password_confirmation) {
        $_SESSION['message'] = "Passwords do not match";
        $_SESSION['message_type'] = "error";
        header("Location: reg_temp.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Invalid email format";
        $_SESSION['message_type'] = "error";
        header("Location: reg_temp.php");
        exit;
    }

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $pdo = connect_db('localhost', 'min', '*3An', 3306, 'My_Shop');
    if (!$pdo) {
        $_SESSION['message'] = "Database connection failed";
        $_SESSION['message_type'] = "error";
        header("Location: reg_temp.php");
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password_hashed);

    try {
        $stmt->execute();
        $_SESSION['message'] = "User created successfully";
        $_SESSION['message_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error creating user (maybe email already exists)";
        $_SESSION['message_type'] = "error";
    }

        header("Location: reg_temp.php");
    exit;

} else {
    $_SESSION['message'] = "Invalid form submission";
    $_SESSION['message_type'] = "error";
        header("Location: reg_temp.php");
    exit;
}
