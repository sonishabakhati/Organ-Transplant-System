<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

$organs = $conn->query("SELECT id, organ_name FROM organs ORDER BY organ_name ASC");
?>

<h2>Relationship Transplant Form</h2>
<link rel="stylesheet" href="../assest/relationship_transplant.css">
<form action="process_relationship.php" method="POST" enctype="multipart/form-data">

<!-- STEP 1 -->
<div id="step1">

    <h3>Step 1: Patient Details</h3>

    <input type="text" name="patient_name" placeholder="Patient Name" required>
    <input type="number" name="age" placeholder="Age" required>

    <select name="blood_group" required>
        <option value="">Blood Group</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>

    <select name="organ" required>
        <option value="">Select Organ</option>
        <?php while($row = $organs->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['organ_name']; ?>
            </option>
        <?php } ?>
    </select>

    <input type="text" name="contact" placeholder="Contact Number" required>

    <button type="button" onclick="nextStep(2)">Next</button>
</div>

<!-- STEP 2 -->
<div id="step2" style="display:none;">

    <h3>Step 2: Relative Details</h3>

    <input type="text" name="relative_name" placeholder="Relative Name" required>
    <input type="number" name="relative_age" placeholder="Age" required>

    <select name="relative_blood" required>
        <option value="">Blood Group</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>

    <select name="relationship" required>

        <option>Father</option>
        <option>Mother</option>
        <option>Son</option>
        <option>Daughter</option>
        <option>Brother</option>
        <option>Sister</option>
    </select>

    <button type="button" onclick="prevStep(1)">Back</button>
    <button type="button" onclick="nextStep(3)">Next</button>
</div>

<!-- STEP 3 -->
<div id="step3" style="display:none;">

    <h3>Documents</h3>

    <input type="text" name="citizenship_no" placeholder="Citizenship Number" required>

    <label>Patient Citizenship</label>
    <input type="file" name="patient_citizen" required>

    <label>Relative Citizenship</label>
    <input type="file" name="relative_citizen" required>

    <label>Relation Certificate</label>
    <input type="file" name="relation_certificate" required>

    <label>Recommendation Letter</label>
    <input type="file" name="recommendation_letter" required>

    <button type="button" onclick="prevStep(2)">Back</button>
    <button type="submit">Submit</button>
</div>

</form>

<script>
function nextStep(step){
    document.getElementById("step1").style.display="none";
    document.getElementById("step2").style.display="none";
    document.getElementById("step3").style.display="none";

    document.getElementById("step"+step).style.display="block";
}

function prevStep(step){
    nextStep(step);
}
</script>