<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

if (!isset($_SESSION['id'])) {
    die("Unauthorized access");
}

$user_id = $_SESSION['id'];

$stmt = $conn->prepare("
SELECT dr.*, o.organ_name 
FROM donor_registration dr
LEFT JOIN organs o ON dr.organ_id = o.id
WHERE dr.user_id = ?
ORDER BY dr.id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Your Donor Records</h2>

<style>
.card {
    border:1px solid #ddd;
    padding:15px;
    margin-bottom:10px;
    border-radius:10px;
    background:#f8f8f8;
}

.btn {
    padding:6px 10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    margin-right:5px;
}

.view {background:#3498db;color:#fff;}
.edit {background:#f39c12;color:#fff;}
.delete {background:#e74c3c;color:#fff;}

.modal {
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    overflow:auto;
}

.modal-content {
    background:#fff;
    width:60%;
    margin:5% auto;
    padding:20px;
    border-radius:10px;
}
</style>

<?php while($row = $result->fetch_assoc()): ?>
<div class="card">

    <h3><?= htmlspecialchars($row['name']) ?></h3>
    <p><b>Organ:</b> <?= htmlspecialchars($row['organ_name']) ?></p>

    <button class="btn view" onclick='viewData(<?= json_encode($row) ?>)'>View</button>

    <button class="btn edit" onclick='editData(<?= json_encode($row) ?>)'>Edit</button>


</div>
<?php endwhile; ?>

<!-- VIEW MODAL -->
<div id="viewModal" class="modal">
<div class="modal-content">
    <h2>Donor Details</h2>
    <div id="viewBody"></div>
    <button onclick="closeModal('viewModal')">Close</button>
</div>
</div>

<!-- EDIT MODAL -->
<!-- EDIT MODAL -->
<div id="editModal" class="modal">
<div class="modal-content modern-modal">

<h2>Edit Donor</h2>

<form action="update_donor.php" method="POST" enctype="multipart/form-data" class="edit-form">

<input type="hidden" name="id" id="e_id">

<div class="grid">

    <input type="text" name="name" id="e_name" placeholder="Full Name" required>
    <input type="email" name="email" id="e_email" placeholder="Email">

    <input type="number" name="age" id="e_age" placeholder="Age">
    <input type="text" name="contact" id="e_contact" placeholder="Contact">

    <input type="text" name="address" id="e_address" placeholder="Current Address">
    <input type="text" name="permanent_address" id="e_paddress" placeholder="Permanent Address">

    <input type="text" name="father_name" id="e_father" placeholder="Father Name">
    <input type="text" name="citizenship_no" id="e_citizen" placeholder="Citizenship No">

    <select name="gender" id="e_gender">
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
    </select>

</div>

<div class="file-box">
    <label>Replace Citizenship Document</label>
    <input type="file" name="citizenship_doc">

    <label>Replace Consent Letter</label>
    <input type="file" name="consent_letter">
</div>

<div class="btn-row">
    <button type="submit" class="save-btn">Update</button>
    <button type="button" onclick="closeModal('editModal')" class="close-btn">Cancel</button>
</div>

</form>

</div>
</div>
<script>
    

/* VIEW FULL DETAILS */
function viewData(d){

document.getElementById("viewBody").innerHTML = `
<p><b>Name:</b> ${d.name}</p>
<p><b>Email:</b> ${d.email}</p>
<p><b>Age:</b> ${d.age}</p>
<p><b>Contact:</b> ${d.contact}</p>
<p><b>Address:</b> ${d.address}</p>
<p><b>Permanent Address:</b> ${d.permanent_address}</p>
<p><b>Gender:</b> ${d.gender}</p>
<p><b>Father:</b> ${d.father_name}</p>
<p><b>Blood Group:</b> ${d.blood_group}</p>
<p><b>Organ:</b> ${d.organ_name}</p>

<p><b>Citizenship No:</b> ${d.citizenship_no}</p>

<p><b>Citizenship File:</b><br>
<a href="${d.citizenship_doc}" target="_blank">View File</a></p>

<p><b>Consent Letter:</b><br>
<a href="${d.consent_letter}" target="_blank">View File</a></p>
`;

document.getElementById("viewModal").style.display="block";
}

/* EDIT FULL DATA */
function editData(d){

document.getElementById("e_id").value = d.id;
document.getElementById("e_name").value = d.name;
document.getElementById("e_email").value = d.email;
document.getElementById("e_age").value = d.age;
document.getElementById("e_address").value = d.address;
document.getElementById("e_paddress").value = d.permanent_address;
document.getElementById("e_contact").value = d.contact;
document.getElementById("e_father").value = d.father_name;
document.getElementById("e_citizen").value = d.citizenship_no;
document.getElementById("e_gender").value = d.gender;

document.getElementById("editModal").style.display="block";
}

/* CLOSE MODAL */
function closeModal(id){
document.getElementById(id).style.display="none";
}


</script>