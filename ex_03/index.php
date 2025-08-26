<?php
session_start();

if (isset($_SESSION['user_name'])) {
    $name = htmlspecialchars($_SESSION['user_name']);
    echo "Hello, $name <br>";
    echo '<a href="logout.php">Logout</a>';
} else {
    echo "Hello, Guys please log in <br>";
    echo '<a href="login.php">Login</a>';
}
?>
?>
