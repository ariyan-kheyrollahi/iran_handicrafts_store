<?php
include "includes/db.php";
// Delete all session data (user and cart) and go to the home page
session_destroy();
header("Location: index.php");
exit;
?>
