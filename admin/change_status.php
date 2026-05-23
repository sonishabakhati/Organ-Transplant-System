<?php
include("../config/db.php");

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: relationship_patients.php");
    exit();
}

$id = intval($_GET['id']);
$status = $_GET['status'];

$allowed = ['pending', 'approved'];
if (!in_array($status, $allowed)) {
    die("Invalid status");
}

/* UPDATE STATUS */
$conn->query("UPDATE relationship_transplant SET status='$status' WHERE id=$id");

/* REDIRECT */
if ($status == "approved") {
    header("Location: historyandrecord.php");
    exit();
}

header("Location: relationship_patients.php");
exit();
?>