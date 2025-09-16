<?php
include "config.php";
session_destroy();
header("Location: login_form.php");
exit;
?>
