<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "patient") {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'] ?? "Patient";
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Dashboard</title>

<link rel="stylesheet" href="../assest/patient_dashboard.css">

<style>
.section{display:none;}
.active{display:block;}

.container{width:70%;margin:auto;}
</style>

<script>
function show(id){
    document.querySelectorAll('.section').forEach(s=>{
        s.style.display='none';
    });
    document.getElementById(id).style.display='block';
}

window.onload=function(){
    show('home');
}
</script>

</head>

<body>

<div class="main">

<!-- SIDEBAR -->
<div class="left">
    <h2>Patient Panel</h2>

    <a href="#" onclick="show('home')">Dashboard</a>
    <a href="#" onclick="show('relation')">Relationship Transplant</a>
    <a href="#" onclick="show('brain')">Brain Death Transplant</a>
    <a href="#" onclick="show('details')">View Details</a>

    <a href="../autho/logout.php" class="logout">Logout</a>
</div>

<!-- CONTENT -->
<div class="right">
<div class="container">

<!-- HOME -->
<div id="home" class="section active">
    <h1>Welcome, <?php echo $name; ?> 👋</h1>

    <h2>Help Desk</h2>

    <p><strong>Hospital Name:</strong> TransOrg National Organ Center</p>
    <p><strong>Address:</strong> Baneshwor, Kathmandu, Nepal</p>
    <p><strong>Phone:</strong> +977-01-4445556</p>
    <p><strong>Emergency Contact:</strong> +977-9800000000</p>
    <p><strong>Email:</strong> support@transorg.org</p>
    <p><strong>Working Hours:</strong> 24/7 Emergency Service Available</p>
</div>

<!-- RELATION FORM -->
<div id="relation" class="section">
    <?php include("relationship_transplant.php"); ?>
</div>

<!-- BRAIN DEATH -->
<div id="brain" class="section">
    <?php include("brain_death_form.php"); ?>
</div>

<!-- VIEW DETAILS -->
<div id="details" class="section">
    <?php include("details.php"); ?>
</div>

</div>
</div>

</div>

</body>
</html>