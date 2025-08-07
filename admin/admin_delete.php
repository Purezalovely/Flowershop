<?php
require 'db_connect.php';
$id = $_GET['id'];
$conn->query("DELETE FROM flowers WHERE id = $id");
header("Location: admin_dashboard.php");
?>
