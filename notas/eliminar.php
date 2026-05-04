<?php
require_once '../config.php';
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }


$id = $_GET['id'];
$query = "DELETE FROM notas WHERE id = $id";

$result = pg_query($conn, $query);
header("Location: index.php");
?>