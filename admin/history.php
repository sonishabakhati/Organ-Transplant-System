<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied");
}

/* =========================
   FETCH DATA
========================= */
$sql = "
SELECT 
    t.id,
    t.request_id,
    t.donor_name,
    t.donor_age,
    t.organ_id,
    t.blood_group AS donor_blood,
    t.family_contact,
    t.death_certificate,
    t.status,
    t.created_at,
    t.updated_at,
    t.match_status,

    b.patient_name,
    b.age AS patient_age,
    b.gender,
    b.contact,
    b.father_name,
    b.mother_name,
    b.parents_contact,
    b.citizenship_no,
    b.citizen_photo,
    b.medical_history,
    b.urgency_letter,
    b.blood_group AS patient_blood,

    o.organ_name

FROM brain_transplant_records t
LEFT JOIN brain_death_requests b ON t.request_id = b.id
LEFT JOIN organs o ON t.organ_id = o.id
ORDER BY t.created_at DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>History</title>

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
    margin-bottom: 20px;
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
    max-height: 80vh;
    overflow-y: auto;
}

.close {
    float: right;
    cursor: pointer;
    color: red;
    font-size: 18px;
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

<h2>Transplant History</h2>

<div style="text-align:left; margin-bottom:15px;">
    <a href="../admin/admin_dashboard.php" class="btn" style="background:#2ecc71; text-decoration:none;">
        Back to Dashboard
    </a>
</div>

<!-- ✅ SEARCH BOXES ADDED -->
<div style="margin-bottom:15px;">
    <input type="text" id="donorSearch" class="search-box" placeholder="Search Donor Name">
    <input type="text" id="patientSearch" class="search-box" placeholder="Search Patient Name">
</div>

<table id="dataTable">

<tr>
    <th>Donor Name</th>
    <th>Patient Name</th>
    <th>Organ</th>
    <th>Date</th>
    <th>Donor Details</th>
    <th>Patient Details</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>
    <td class="donor"><?= htmlspecialchars($row['donor_name']) ?></td>
    <td class="patient"><?= htmlspecialchars($row['patient_name']) ?></td>
    <td><?= htmlspecialchars($row['organ_name']) ?></td>
    <td><?= $row['created_at'] ?></td>

    <td>
        <button class="btn" onclick="openModal('donor<?= $row['id'] ?>')">View</button>
    </td>

    <td>
        <button class="btn" onclick="openModal('patient<?= $row['id'] ?>')">View</button>
    </td>
</tr>

<!-- Donor Modal -->
<div id="donor<?= $row['id'] ?>" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('donor<?= $row['id'] ?>')">X</span>
        <h3>Donor Details</h3>
        <p><b>Name:</b> <?= htmlspecialchars($row['donor_name']) ?></p>
        <p><b>Age:</b> <?= $row['donor_age'] ?></p>
        <p><b>Blood Group:</b> <?= $row['donor_blood'] ?></p>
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

<!-- Patient Modal -->
<!-- ================= PATIENT MODAL ================= -->
<div id="patient<?= $row['id'] ?>" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('patient<?= $row['id'] ?>')">X</span>

        <h3>Patient Details</h3>

        <p><b>Name:</b> <?= htmlspecialchars($row['patient_name']) ?></p>
        <p><b>Age:</b> <?= $row['patient_age'] ?></p>
        <p><b>Gender:</b> <?= $row['gender'] ?></p>
        <p><b>Blood Group:</b> <?= $row['patient_blood'] ?></p>

        <p><b>Contact:</b> <?= $row['contact'] ?></p>
        <p><b>Father Name:</b> <?= $row['father_name'] ?></p>
        <p><b>Mother Name:</b> <?= $row['mother_name'] ?></p>
        <p><b>Parents Contact:</b> <?= $row['parents_contact'] ?></p>

        <p><b>Citizenship No:</b> <?= $row['citizenship_no'] ?></p>

        <!-- ✅ Citizen Photo (IMAGE DISPLAY) -->
        <!-- ✅ Citizen Photo as LINK -->
<?php if (!empty($row['citizen_photo'])) { ?>
    <p>
        <a href="/TRANSORG/uploads/<?= $row['citizen_photo'] ?>" target="_blank">
            View Citizen Photo
        </a>
    </p>
<?php } ?>

        <!-- ✅ Medical History -->
        <?php if (!empty($row['medical_history'])) { ?>
            <p>
                <a href="/TRANSORG/uploads/<?= $row['medical_history'] ?>" target="_blank">
                    View Medical History
                </a>
            </p>
        <?php } ?>

        <!-- ✅ Urgency Letter -->
        <?php if (!empty($row['urgency_letter'])) { ?>
            <p>
                <a href="/TRANSORG/uploads/<?= $row['urgency_letter'] ?>" target="_blank">
                    View Urgency Letter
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

/* ✅ SEARCH FUNCTION */
document.getElementById("donorSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#dataTable tr:not(:first-child)");

    rows.forEach(row => {
        let donor = row.querySelector(".donor")?.innerText.toLowerCase();
        if (donor && donor.includes(value)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});

document.getElementById("patientSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#dataTable tr:not(:first-child)");

    rows.forEach(row => {
        let patient = row.querySelector(".patient")?.innerText.toLowerCase();
        if (patient && patient.includes(value)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

</body>
</html>