<?php
session_start();
include("../config/db.php");

// Protect Admin page
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- External CSS -->
    <link rel="stylesheet" href="../assest/dashboard.css">
</head>
<body>

<div class="dashboard-container">

    <!-- Header -->
    <div class="dashboard-header">
        <h2>Admin Dashboard</h2>
        <p>Welcome, Admin!</p>
    </div>

    <!-- First Row -->
    <div class="dashboard-grid">
        <a href="add_organ.php" class="dashboard-box blue-box">
            <i class="fas fa-plus-circle"></i>
            <span>New Organ</span>
        </a>

        <a href="brain_death_requests.php" class="dashboard-box teal-box">
            <i class="fas fa-user-friends"></i>
            <span>Brain Death Transfer</span>
        </a>

        <a href="Relationship_patients.php" class="dashboard-box green-box">
            <i class="fas fa-check-circle"></i>
            <span>Relationship Transfer</span>
        </a>
    </div>

    <!-- Second Row -->
    <div class="dashboard-grid">
        <a href="donorcard.php" class="dashboard-box purple-box">
            <i class="fas fa-hospital"></i>
            <span>Donor Card</span>
        </a>

        <a href="history.php" class="dashboard-box pink-box">
            <i class="fas fa-chart-line"></i>
            <span>Brain Death History</span>
        </a>

        <a href="historyandrecord.php" class="dashboard-box orange-box">
            <i class="fas fa-chart-line"></i>
            <span>Relationship History</span>
        </a>

        <!-- NEW DONOR INFORMATION CARD -->
        <a href="donorinfo.php" class="dashboard-box teal-box">
            <i class="fas fa-id-card"></i>
            <span>Donor Information</span>
        </a>
    </div>

    <!-- Logout -->
    <div class="logout-row">
        <a href="../autho/logout.php" class="logout-link">Logout</a>
    </div>

</div>

</body>
</html>