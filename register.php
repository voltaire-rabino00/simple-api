<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Email already registered</div>";
        header("Location: index.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "<div class='alert alert-success'>Registered successfully, please login</div>";
        header("Location: login_form.php");
        exit;
    } else {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Registration failed</div>";
        header("Location: index.php");
        exit;
    }
}
