<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied");
}

/* =========================
   FETCH ONLY DONOR DATA
========================= */
$sql = "
SELECT 
    id,
    donor_name,
    donor_age,
    blood_group,
    family_contact,
    death_certificate,
    created_at
FROM brain_transplant_records
ORDER BY created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Donor History</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
}

.container {
    width: 90%;
    margin: auto;
    margin-top: 30px;
}

h2 {
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

th {
    background: #2c3e50;
    color: white;
}

.btn {
    padding: 6px 10px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
}

.modal-content {
    background: white;
    padding: 20px;
    margin: 8% auto;
    width: 400px;
    border-radius: 8px;
}

.close {
    float: right;
    cursor: pointer;
    color: red;
}

.search-box {
    padding: 8px;
    width: 250px;
    margin: 10px 5px;
}
</style>

</head>

<body>

<div class="container">

<h2>Donor History</h2>

<a href="../admin/admin_dashboard.php" class="btn" style="background:green; text-decoration:none;">
    Back to Dashboard
</a>

<br><br>

<!-- SEARCH -->
<input type="text" id="donorSearch" class="search-box" placeholder="Search Donor Name">

<table id="dataTable">

<tr>
    <th>Donor Name</th>
    <th>Age</th>
    <th>Blood Group</th>
    <th>Family Contact</th>
    <th>Date</th>
    <th>Details</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td class="donor"><?= htmlspecialchars($row['donor_name']) ?></td>
    <td><?= $row['donor_age'] ?></td>
    <td><?= $row['blood_group'] ?></td>
    <td><?= $row['family_contact'] ?></td>
    <td><?= $row['created_at'] ?></td>

    <td>
        <button class="btn" onclick="openModal('donor<?= $row['id'] ?>')">View</button>
    </td>
</tr>

<!-- DONOR MODAL -->
<div id="donor<?= $row['id'] ?>" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('donor<?= $row['id'] ?>')">X</span>

        <h3>Donor Details</h3>

        <p><b>Name:</b> <?= htmlspecialchars($row['donor_name']) ?></p>
        <p><b>Age:</b> <?= $row['donor_age'] ?></p>
        <p><b>Blood Group:</b> <?= $row['blood_group'] ?></p>
        <p><b>Family Contact:</b> <?= $row['family_contact'] ?></p>

        <?php if (!empty($row['death_certificate'])) { ?>
            <p>
                <a href="/TRANSORG/<?= htmlspecialchars($row['death_certificate']) ?>" target="_blank">
                    View Death Certificate
                </a>
            </p>
        <?php } ?>

    </div>
</div>

<?php } ?>

</table>

</div>

<script>
function openModal(id){
    document.getElementById(id).style.display = "block";
}

function closeModal(id){
    document.getElementById(id).style.display = "none";
}

window.onclick = function(e){
    document.querySelectorAll(".modal").forEach(m => {
        if(e.target == m){
            m.style.display = "none";
        }
    });
}

/* SEARCH DONOR ONLY */
document.getElementById("donorSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#dataTable tr:not(:first-child)");

    rows.forEach(row => {
        let donor = row.querySelector(".donor")?.innerText.toLowerCase();
        row.style.display = donor && donor.includes(value) ? "" : "none";
    });
});
</script>

</body>
</html>