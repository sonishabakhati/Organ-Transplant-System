<?php
session_start();
include("../config/db.php");

/* ADMIN CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

/* GET DONORS */
$result = $conn->query("
SELECT dr.*, o.organ_name 
FROM donor_registration dr
LEFT JOIN organs o ON dr.organ_id = o.id
ORDER BY dr.id DESC
");
?>

<h2>All Donor Cards (Admin Panel)</h2>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f2f6fa;
    padding:20px;
}

/* CARD */
.card {
    background:#fff;
    border:1px solid #e6e6e6;
    padding:18px;
    margin-bottom:15px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-3px);
}

/* BUTTONS */
.btn {
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
}

.view {
    background:#3498db;
    color:#fff;
}

.view:hover {
    background:#217dbb;
}

.delete {
    background:#e74c3c;
    color:#fff;
    margin-left:8px;
}

.delete:hover {
    background:#c0392b;
}

/* MODAL */
.modal {
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    z-index:999;
}

.modal-content {
    background:#fff;
    width:50%;
    max-width:700px;
    max-height:80vh;
    overflow-y:auto;
    margin:5vh auto;
    padding:25px;
    border-radius:12px;
}

.back{
    display:inline-block;
    margin-top:20px;
    background:#2ecc71;
    color:#fff;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
}
</style>

<?php while($row = $result->fetch_assoc()): ?>

<div class="card">

    <div>
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p><b>Organ:</b> <?= htmlspecialchars($row['organ_name']) ?></p>
        <p><b>Blood Group:</b> <?= $row['blood_group'] ?></p>
    </div>

    <div>
        <button class="btn view" onclick='viewData(<?= json_encode($row) ?>)'>
            View Details
        </button>

        <a class="btn delete"
           href="delete_donor.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this donor?')">
            Delete
        </a>
    </div>

</div>

<?php endwhile; ?>

<!-- MODAL -->
<div id="viewModal" class="modal">
    <div class="modal-content">

        <h2>Donor Full Details</h2>
        <div id="viewBody"></div>

        <br>
        <button class="btn view" onclick="document.getElementById('viewModal').style.display='none'">
            Close
        </button>

    </div>
</div>

<!-- BACK -->
<a href="admin_dashboard.php" class="back">← Back to Dashboard</a>

<script>

function viewData(d){

document.getElementById("viewBody").innerHTML = `
<p><b>Name:</b> ${d.name}</p>
<p><b>Email:</b> ${d.email}</p>
<p><b>Age:</b> ${d.age}</p>
<p><b>Contact:</b> ${d.contact}</p>
<p><b>Address:</b> ${d.address}</p>
<p><b>Permanent Address:</b> ${d.permanent_address}</p>
<p><b>Gender:</b> ${d.gender}</p>
<p><b>Father Name:</b> ${d.father_name}</p>
<p><b>Blood Group:</b> ${d.blood_group}</p>
<p><b>Organ:</b> ${d.organ_name}</p>

<p><b>Citizenship No:</b> ${d.citizenship_no}</p>

<p><b>Citizenship Document:</b><br>
<a href="view_image.php?img=${d.citizenship_doc}" target="_blank">View File</a></p>

<p><b>Consent Letter:</b><br>
<a href="view_image.php?img=${d.consent_letter}" target="_blank">View File</a></p>
`;

document.getElementById("viewModal").style.display="block";
}

</script>