<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");
?>

<h2>Register for Donor Card</h2>

<form action="process.php" method="POST" enctype="multipart/form-data">

<!-- STEP 1 -->
<div id="step1">

    <h3>Step 1: Personal Details</h3>

    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>

    <input type="number" name="age" placeholder="Age" min="18" max="100" required>

    <input type="text" name="address" placeholder="Current Address" required>
    <input type="text" name="permanent_address" placeholder="Permanent Address" required>
    <input type="text" name="contact" placeholder="Contact Number" required>

    <select name="gender" required>
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
    </select>

    <input type="text" name="father_name" placeholder="Father Name" required>

    <button type="button" onclick="validateStep1()">Next</button>
</div>

<!-- STEP 2 -->
<div id="step2" style="display:none;">

    <h3>Medical Details</h3>

    <select name="blood_group" required>
        <option value="">Blood Group</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>

    <select name="organ" required>
        <option value="">Select Organ</option>

        <?php
        $organs = $conn->query("SELECT id, organ_name FROM organs ORDER BY organ_name ASC");
        while($row = $organs->fetch_assoc()){
            echo "<option value='{$row['id']}'>{$row['organ_name']}</option>";
        }
        ?>
    </select>

    <button type="button" onclick="prevStep(1)">Back</button>
    <button type="button" onclick="nextStep(3)">Next</button>
</div>

<!-- STEP 3 -->
<div id="step3" style="display:none;">

    <h3>Documents</h3>

    <input type="text" name="citizenship_no" placeholder="Citizenship No" required>

    <label>Citizenship Document</label>
    <input type="file" name="citizenship_doc" required>

    <label>Consent Letter</label>
    <input type="file" name="consent_letter" required>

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
    document.getElementById("step1").style.display="none";
    document.getElementById("step2").style.display="none";
    document.getElementById("step3").style.display="none";

    document.getElementById("step"+step).style.display="block";
}

/* STEP 1 VALIDATION */
function validateStep1(){
    let age = document.querySelector("[name='age']").value;

    if(age < 18){
        alert("You must be 18+ to register");
        return;
    }

    nextStep(2);
}
</script>