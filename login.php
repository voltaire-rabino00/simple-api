<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST["email"]);
    $password = $_POST["password"];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["email"] = $user["email"];
            header("Location: dashboard.php");
            exit;
        } else {
            $_SESSION['msg'] = "<div class='alert alert-danger'>Invalid password</div>";
            header("Location: login_form.php");
        }
    } else {
        $_SESSION['msg'] = "<div class='alert alert-danger'>User not found</div>";
        header("Location: login_form.php");
    }
}
?>
