<?php
session_start();
include("../config/db.php");

/* ADMIN CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

/* VALIDATE ID */
if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = intval($_GET['id']);

/* DELETE */
$stmt = $conn->prepare("DELETE FROM donor_registration WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: admin_donor.php?msg=deleted");
    exit();
} else {
    echo "Error deleting record";
}
?>