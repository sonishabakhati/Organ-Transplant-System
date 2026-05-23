<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

if (!isset($_SESSION['id'])) {
    die("Unauthorized access");
}

/* BASE URL (IMPORTANT FIX) */
$base_url = "http://localhost/TRANSORG/";

$user_id = $_SESSION['id'];

/* =========================
   BRAIN DEATH
========================= */
$brain = $conn->prepare("
SELECT b.*, o.organ_name
FROM brain_death_requests b
LEFT JOIN organs o ON b.organ_id = o.id
WHERE b.user_id = ?
ORDER BY b.id DESC
");
$brain->bind_param("i", $user_id);
$brain->execute();
$brain_result = $brain->get_result();

/* =========================
   RELATIONSHIP
========================= */
$rel = $conn->prepare("
SELECT r.*, o.organ_name
FROM relationship_transplant r
LEFT JOIN organs o ON r.organ_id = o.id
WHERE r.user_id = ?
ORDER BY r.id DESC
");
$rel->bind_param("i", $user_id);
$rel->execute();
$rel_result = $rel->get_result();
?>

<h2>📄 My Transplant Records</h2>

<style>
.card{
    border:1px solid #ddd;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    background:#f8f8f8;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn{
    padding:6px 12px;
    border:none;
    background:#3498db;
    color:#fff;
    border-radius:5px;
    cursor:pointer;
}

.section-title{
    margin-top:20px;
    border-left:5px solid #3498db;
    padding-left:10px;
}

img{
    width:180px;
    margin:5px;
    border-radius:8px;
    border:1px solid #ddd;
}
</style>

<!-- ================= BRAIN DEATH ================= -->
<h3 class="section-title">🧠 Brain Death Requests</h3>

<?php while($b = $brain_result->fetch_assoc()): ?>
<div class="card">
    <div>
        <b><?= htmlspecialchars($b['patient_name']) ?></b><br>
        <small>Brain Death Form</small>
    </div>

    <button class="btn" onclick='viewBrain(<?= json_encode($b) ?>)'>
        View Details
    </button>
</div>
<?php endwhile; ?>

<!-- ================= RELATIONSHIP ================= -->
<h3 class="section-title">🫀 Relationship Requests</h3>

<?php while($r = $rel_result->fetch_assoc()): ?>
<div class="card">
    <div>
        <b><?= htmlspecialchars($r['patient_name']) ?></b><br>
        <small>Relationship Form</small>
    </div>

    <button class="btn" onclick='viewRel(<?= json_encode($r) ?>)'>
        View Details
    </button>
</div>
<?php endwhile; ?>

<!-- ================= MODAL ================= -->
<div id="modal" style="display:none; position:fixed; top:0;left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); overflow:auto;">
    <div style="background:#fff; width:70%; margin:3% auto; padding:20px; border-radius:10px;">
        <h2>Full Details</h2>
        <div id="modalBody"></div>
        <br>
        <button class="btn" onclick="closeModal()">Close</button>
    </div>
</div>

<script>
const BASE_URL = "<?= $base_url ?>";

/* ================= BRAIN DEATH ================= */
function viewBrain(d){

document.getElementById("modalBody").innerHTML = `
<h3>🧠 Brain Death Request</h3>

<p><b>Name:</b> ${d.patient_name}</p>
<p><b>Age:</b> ${d.age}</p>
<p><b>Gender:</b> ${d.gender}</p>
<p><b>Blood Group:</b> ${d.blood_group}</p>
<p><b>Organ:</b> ${d.organ_name}</p>
<p><b>Contact:</b> ${d.contact}</p>
<p><b>Father:</b> ${d.father_name}</p>
<p><b>Mother:</b> ${d.mother_name}</p>
<p><b>Parent Contact:</b> ${d.parents_contact}</p>
<p><b>Citizenship No:</b> ${d.citizenship_no}</p>

<hr>

<h4>📄 Citizen Photo</h4>
<p><a href="view_image.php?img=${d.citizen_photo}" target="_blank">View File</a></p>

<h4>🏥 Medical History</h4>
<p><a href="view_image.php?img=${d.medical_history}" target="_blank">View File</a></p>

<h4>⚠️ Urgency Letter</h4>
<p><a href="view_image.php?img=${d.urgency_letter}" target="_blank">View File</a></p>
`;

document.getElementById("modal").style.display="block";
}


/* ================= RELATIONSHIP ================= */
function viewRel(d){

document.getElementById("modalBody").innerHTML = `
<h3>🫀 Relationship Request</h3>

<p><b>Patient Name:</b> ${d.patient_name}</p>
<p><b>Age:</b> ${d.age}</p>
<p><b>Blood Group:</b> ${d.blood_group}</p>
<p><b>Organ:</b> ${d.organ_name}</p>
<p><b>Contact:</b> ${d.contact}</p>

<hr>

<p><b>Relative Name:</b> ${d.relative_name}</p>
<p><b>Relative Age:</b> ${d.relative_age}</p>
<p><b>Relative Blood:</b> ${d.relative_blood}</p>
<p><b>Relation:</b> ${d.relationship}</p>

<hr>

<h4>📄 Patient Citizenship</h4>
<p><a href="view_image.php?img=${d.patient_citizen}" target="_blank">View File</a></p>

<h4>👨‍👩‍👧 Relative Citizenship</h4>
<p><a href="view_image.php?img=${d.relative_citizen}" target="_blank">View File</a></p>

<h4>📜 Relation Certificate</h4>
<p><a href="view_image.php?img=${d.relation_certificate}" target="_blank">View File</a></p>

<h4>📩 Recommendation Letter</h4>
<p><a href="view_image.php?img=${d.recommendation_letter}" target="_blank">View File</a></p>
`;

document.getElementById("modal").style.display="block";
}

/* CLOSE MODAL */
function closeModal(){
    document.getElementById("modal").style.display="none";
}
</script>