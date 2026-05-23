<?php
session_start();
include("../config/db.php");

/* ADMIN CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

/* FETCH DATA */
$sql = "
SELECT rt.*, o.organ_name 
FROM relationship_transplant rt
LEFT JOIN organs o ON rt.organ_id = o.id
WHERE rt.status = 'pending'
ORDER BY rt.id DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Relationship Transplant Admin</title>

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

/* BUTTONS */
.btn{
    padding:7px 12px;
    border:none;
    border-radius:5px;
    color:white;
    cursor:pointer;
    text-decoration:none;
    font-size:13px;
}

.view{background:#3498db;}
.delete{background:#e74c3c;}

/* BACK */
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
    width:55%;
    margin:4% auto;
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

h2,h3{
    color:#1e3a5f;
}

/* STATUS COLORS */
select{
    padding:6px;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="container">

<a href="admin_dashboard.php" class="back"> Back to Dashboard</a>

<h2>Relationship Transplant Requests</h2>

<table>

<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Relation</th>
    <th>Organ</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['patient_name']; ?></td>

    <td>
        <?php echo $row['relative_name']; ?><br>
        <small>(<?php echo $row['relationship']; ?>)</small>
    </td>

    <td><?php echo $row['organ_name']; ?></td>

    <!-- STATUS DROPDOWN -->
    <td>
        <select onchange="updateStatus(this.value, <?php echo $row['id']; ?>)">
            <option value="pending" <?php if($row['status']=="pending") echo "selected"; ?>>
                Pending
            </option>

            <option value="approved" <?php if($row['status']=="approved") echo "selected"; ?>>
                Approved
            </option>

        </select>
    </td>

    <td>

        <!-- VIEW -->
        <button class="btn view"
        onclick="showDetails(
            '<?php echo $row['patient_name']; ?>',
            '<?php echo $row['age']; ?>',
            '<?php echo $row['blood_group']; ?>',
            '<?php echo $row['contact']; ?>',
            '<?php echo $row['relative_name']; ?>',
            '<?php echo $row['relative_age']; ?>',
            '<?php echo $row['relationship']; ?>',
            '<?php echo $row['organ_name']; ?>',
            '<?php echo $row['patient_citizen']; ?>',
            '<?php echo $row['relative_citizen']; ?>',
            '<?php echo $row['relation_certificate']; ?>',
            '<?php echo $row['recommendation_letter']; ?>'
        )">
            View
        </button>

        <!-- DELETE -->
        <a class="btn delete"
           href="delete_relationship.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this record?')">
            Delete
        </a>

    </td>
</tr>

<?php } ?>

</table>

</div>

<!-- MODAL -->
<div id="modal" class="modal">

    <div class="card">

        <span class="close" onclick="closeModal()">✖</span>

        <h2>Full Details</h2>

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

function updateStatus(status, id){
    window.location.href = "change_status.php?id="+id+"&status="+status;
}

function showDetails(pname,page,pblood,pcontact,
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