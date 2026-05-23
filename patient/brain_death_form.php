<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

$organs = $conn->query("SELECT id, organ_name FROM organs ORDER BY organ_name ASC");
?>

<h2>Brain Death Transplant Form</h2>


<style>
.step{
    width: 60%;
    margin: auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background: #fff;
}

input, select, textarea{
    width: 100%;
    padding: 8px;
    margin: 6px 0;
}

button{
    padding: 8px 15px;
    margin-top: 10px;
    cursor: pointer;
}

h3{
    text-align: center;
}
</style>

<form action="process_brain_death.php" method="POST" enctype="multipart/form-data">

<!-- ================= STEP 1 (4) ================= -->
<div id="step4" class="step">

    <h3>Step 1: Personal Details</h3>

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="text" name="contact" placeholder="Contact Number" required>

    <select name="blood_group" required>
        <option value="">Blood Group</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>

    <select name="gender" required>
        <option value="">Gender</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select>

    <select name="organ" required>
        <option value="">Select Organ</option>
        <?php while($row = $organs->fetch_assoc()){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['organ_name']; ?>
            </option>
        <?php } ?>
    </select>

    <button type="button" onclick="showStep(5)">Next</button>
</div>

<!-- ================= STEP 2 (5) ================= -->
<div id="step5" class="step" style="display:none;">

    <h3>Step 2: Relation Details</h3>

    <input type="text" name="father_name" placeholder="Father Name" required>
    <input type="text" name="mother_name" placeholder="Mother Name" required>

    <input type="text" name="parent_contact" placeholder="Parent Contact Number" required>
    <input type="text" name="citizen_number" placeholder="Citizen Number" required>

    <button type="button" onclick="showStep(4)">Back</button>
    <button type="button" onclick="showStep(6)">Next</button>
</div>

<!-- ================= STEP 3 (6) ================= -->
<div id="step6" class="step" style="display:none;">

    <h3>Documents Upload</h3>

    <label>Citizen Photo</label>
    <input type="file" name="citizen_photo" required>

    <label>Medical History (Photo Upload)</label>
    <input type="file" name="medical_history" accept="image/*" required>

    <label>Urgency Letter</label>
    <input type="file" name="urgency_letter" required>

    <button type="button" onclick="showStep(5)">Back</button>
    <button type="submit">Submit</button>
</div>

</form>

<!-- ================= JS ================= -->
<script>
function showStep(step){

    let steps = document.querySelectorAll(".step");

    steps.forEach(el => {
        el.style.display = "none";
    });

    let target = document.getElementById("step" + step);

    if(target){
        target.style.display = "block";
    }
}
</script>