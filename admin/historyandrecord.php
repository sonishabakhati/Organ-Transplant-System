<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

/* SEARCH VALUES */
$patient_search = $_GET['patient'] ?? "";
$organ_search = $_GET['organ'] ?? "";

/* BASE QUERY */
$sql = "
SELECT rt.*, o.organ_name 
FROM relationship_transplant rt
LEFT JOIN organs o ON rt.organ_id = o.id
WHERE rt.status = 'approved'
";

/* FILTER PATIENT */
if (!empty($patient_search)) {
    $patient_search = $conn->real_escape_string($patient_search);
    $sql .= " AND rt.patient_name LIKE '%$patient_search%' ";
}

/* FILTER ORGAN */
if (!empty($organ_search)) {
    $organ_search = $conn->real_escape_string($organ_search);
    $sql .= " AND o.organ_name LIKE '%$organ_search%' ";
}

$sql .= " ORDER BY rt.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>History & Records</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
}

.container{
    width:95%;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:10px;
}

/* SEARCH BOXES */
.search-box{
    display:flex;
    gap:10px;
    margin-bottom:15px;
}

.search-box input{
    width:50%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

.search-box button{
    padding:10px 15px;
    border:none;
    background:#3498db;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

th{
    background:#1e3a5f;
    color:white;
}

.btn{
    padding:6px 10px;
    border:none;
    border-radius:5px;
    color:white;
    cursor:pointer;
}

.view{background:#3498db;}

.back{
    display:inline-block;
    margin-bottom:15px;
    padding:10px 15px;
    background:#2c3e50;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
}

.card{
    background:white;
    width:60%;
    margin:5% auto;
    padding:20px;
    border-radius:10px;
    position:relative;
    max-height:85vh;
    overflow:auto;
}

.close{
    position:absolute;
    right:10px;
    top:10px;
    font-size:20px;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

<a href="admin_dashboard.php" class="back">Back TO Dashboard</a>

<h2>Approved History</h2>

<!-- 🔍 TWO SEARCH BOXES -->
<form method="GET" class="search-box">

    <input type="text" name="patient"
           placeholder="Search Patient Name..."
           value="<?= htmlspecialchars($patient_search) ?>">

    <input type="text" name="organ"
           placeholder="Search Organ..."
           value="<?= htmlspecialchars($organ_search) ?>">

    <button type="submit">Search</button>
</form>

<table>

<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Relative</th>
    <th>Organ</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['patient_name']; ?></td>
    <td><?php echo $row['relative_name']; ?></td>
    <td><?php echo $row['organ_name']; ?></td>
    <td style="color:green;">Approved</td>

    <td>
        <button class="btn view"
        onclick="showHistory(
            '<?php echo addslashes($row['patient_name']); ?>',
            '<?php echo addslashes($row['age']); ?>',
            '<?php echo addslashes($row['blood_group']); ?>',
            '<?php echo addslashes($row['contact']); ?>',
            '<?php echo addslashes($row['relative_name']); ?>',
            '<?php echo addslashes($row['relative_age']); ?>',
            '<?php echo addslashes($row['relationship']); ?>',
            '<?php echo addslashes($row['organ_name']); ?>',
            '<?php echo addslashes($row['patient_citizen']); ?>',
            '<?php echo addslashes($row['relative_citizen']); ?>',
            '<?php echo addslashes($row['relation_certificate']); ?>',
            '<?php echo addslashes($row['recommendation_letter']); ?>'
        )">
        View
        </button>
    </td>

</tr>

<?php } ?>

</table>

</div>

<!-- MODAL -->
<div id="modal" class="modal">

<div class="card">

    <span class="close" onclick="closeModal()">✖</span>

    <h2>Full History Details</h2>

    <h3>Patient Info</h3>
    <p>Name: <span id="pname"></span></p>
    <p>Age: <span id="page"></span></p>
    <p>Blood: <span id="pblood"></span></p>
    <p>Contact: <span id="pcontact"></span></p>

    <hr>

    <h3>Relative Info</h3>
    <p>Name: <span id="rname"></span></p>
    <p>Age: <span id="rage"></span></p>
    <p>Relationship: <span id="rel"></span></p>
    <p>Organ: <span id="organ"></span></p>

    <hr>

    <h3>Documents</h3>
    <p><a id="doc1" target="_blank">Patient Citizen</a></p>
    <p><a id="doc2" target="_blank">Relative Citizen</a></p>
    <p><a id="doc3" target="_blank">Relation Certificate</a></p>
    <p><a id="doc4" target="_blank">Recommendation Letter</a></p>

</div>

</div>

<script>

function showHistory(pname,page,pblood,pcontact,
rname,rage,rel,organ,
doc1,doc2,doc3,doc4){

    document.getElementById("pname").innerText = pname;
    document.getElementById("page").innerText = page;
    document.getElementById("pblood").innerText = pblood;
    document.getElementById("pcontact").innerText = pcontact;

    document.getElementById("rname").innerText = rname;
    document.getElementById("rage").innerText = rage;
    document.getElementById("rel").innerText = rel;
    document.getElementById("organ").innerText = organ;

    document.getElementById("doc1").href = "../uploads/" + doc1;
    document.getElementById("doc2").href = "../uploads/" + doc2;
    document.getElementById("doc3").href = "../uploads/" + doc3;
    document.getElementById("doc4").href = "../uploads/" + doc4;

    document.getElementById("modal").style.display = "block";
}

function closeModal(){
    document.getElementById("modal").style.display = "none";
}

</script>

</body>
</html>