<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied");
}

/* =========================
   INPUTS
========================= */
$organ = $_GET['organ'] ?? '';
$blood = $_GET['blood_group'] ?? '';
$age = $_GET['age'] ?? '';

$age_safe = intval($age);

/* =========================
   BLOOD COMPATIBILITY RULE
========================= */
function isBloodCompatible($donor, $recipient) {

    $map = [
        "O-"  => ["O-", "O+", "A-", "A+", "B-", "B+", "AB-", "AB+"],
        "O+"  => ["O+", "A+", "B+", "AB+"],
        "A-"  => ["A-", "A+", "AB-", "AB+"],
        "A+"  => ["A+", "AB+"],
        "B-"  => ["B-", "B+", "AB-", "AB+"],
        "B+"  => ["B+", "AB+"],
        "AB-" => ["AB-", "AB+"],
        "AB+" => ["AB+"]
    ];

    return isset($map[$donor]) && in_array($recipient, $map[$donor]);
}

/* =========================
   FETCH DATA
========================= */
$sql = "
SELECT 
    b.id,
    b.patient_name,
    b.blood_group,
    b.age,
    o.organ_name
FROM brain_death_requests b
LEFT JOIN organs o ON b.organ_id = o.id
LEFT JOIN brain_transplant_records t ON b.id = t.request_id
WHERE t.id IS NULL
";

$result = $conn->query($sql);

$rows = [];

/* =========================
   SCORING ENGINE 
========================= */
while ($row = $result->fetch_assoc()) {

    $score = 0;

    /* ORGAN MATCH */
    /* ORGAN FILTER (STRICT) */
if (!empty($organ)) {
    if (stripos($row['organ_name'], $organ) === false) {
        continue; // ❌ remove from results completely
    } else {
        $score += 50;
    }
}

    /* BLOOD COMPATIBILITY */
    if (!empty($blood)) {
        if (isBloodCompatible($blood, $row['blood_group'])) {
            $score += 40;
        } else {
            continue; // skip incompatible
        }
    }

    /* =========================
        SCORING 
    ========================= */
    if (!empty($age_safe)) {

        $diff = abs($row['age'] - $age_safe);

        //  formula
        $ageScore = 20 * exp(-($diff * $diff) / 50);

        $score += $ageScore;
    }

    $row['score'] = $score;
    $rows[] = $row;
}

/* SORT BY SCORE */
usort($rows, fn($a, $b) => $b['score'] <=> $a['score']);

/* =========================
   APPLY DONOR
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_id'])) {

    $request_id = intval($_POST['apply_id']);

    $donor_name = $conn->real_escape_string($_POST['donor_name']);
    $donor_age = intval($_POST['donor_age']);
    $organ_id = intval($_POST['organ_id']);
    $blood_group = $conn->real_escape_string($_POST['donor_blood_group']);
    $family_contact = $conn->real_escape_string($_POST['family_contact']);

    $photo = uniqid() . "_" . basename($_FILES['death_certificate']['name']);
$tmp = $_FILES['death_certificate']['tmp_name'];

/* SAVE OUTSIDE admin folder */
$uploadDir = __DIR__ . "/../uploads/";

/* database path (what you store in DB) */
$photo_path = "uploads/" . $photo;

/* actual file move */
move_uploaded_file($tmp, $uploadDir . $photo);

    $check = $conn->query("SELECT id FROM brain_transplant_records WHERE request_id=$request_id");

    if ($check->num_rows > 0) {

        $conn->query("
            UPDATE brain_transplant_records SET
                donor_name='$donor_name',
                donor_age=$donor_age,
                organ_id=$organ_id,
                blood_group='$blood_group',
                family_contact='$family_contact',
                death_certificate='$photo_path',
                status='pending',
                updated_at=NOW()
            WHERE request_id=$request_id
        ");

    } else {

        $conn->query("
            INSERT INTO brain_transplant_records
            (request_id, donor_name, donor_age, organ_id, blood_group, family_contact, death_certificate, status, created_at)
            VALUES
            ($request_id, '$donor_name', $donor_age, $organ_id, '$blood_group', '$family_contact', '$photo_path', 'pending', NOW())
        ");
    }

    header("Location: brain_death_requests.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Brain Death Requests</title>

<link rel="stylesheet" href="../assest/brain_death_requests.css">

<style>
.search-form {
    display: flex;
    gap: 10px;
    margin: 15px 0;
}

.search-form input,
.search-form select {
    padding: 10px;
    width: 180px;
}
</style>

</head>
<body>

<div class="container">

<h2 class="title">Brain Death Requests - Real Compatibility Engine</h2>

<a href="../admin/admin_dashboard.php" class="btn btn-back">← Back to Dashboard</a>

<form method="GET" class="search-form">

    <select name="organ">
        <option value="">Select Organ</option>
        <?php
        $orgList = $conn->query("SELECT * FROM organs");
        while ($o = $orgList->fetch_assoc()) {
        ?>
            <option value="<?= $o['organ_name'] ?>"
                <?= ($organ == $o['organ_name']) ? 'selected' : '' ?>>
                <?= $o['organ_name'] ?>
            </option>
        <?php } ?>
    </select>

    <select name="blood_group">
        <option value="">Blood Group</option>
        <?php
        $groups = ["A+","A-","B+","B-","O+","O-","AB+","AB-"];
        foreach ($groups as $g) {
        ?>
            <option value="<?= $g ?>"
                <?= ($blood == $g) ? 'selected' : '' ?>>
                <?= $g ?>
            </option>
        <?php } ?>
    </select>

    <input type="number" name="age" value="<?= htmlspecialchars($age) ?>">

    <button type="submit">Search</button>
</form>

<table class="data-table">

<tr>
    <th>Organ</th>
    <th>Blood Group</th>
    <th>Age</th>
    <th>Details</th>
    <th>Score</th>
    <th>Action</th>
</tr>

<?php foreach ($rows as $row) { ?>

<tr>
    <td><?= htmlspecialchars($row['organ_name']) ?></td>
    <td><?= $row['blood_group'] ?></td>
    <td><?= $row['age'] ?></td>
    <td>
    <a href="view_brain_request.php?id=<?= $row['id'] ?>" class="btn btn-blue">View</a></td>
    <td><b><?= $row['score'] ?></b></td>


    <td>
        
        <button class="btn btn-green" onclick="toggleForm(<?= $row['id'] ?>)">
            Apply
        </button>

        <div id="form-<?= $row['id'] ?>" style="display:none; margin-top:10px;">

          <style>
    .form-card {
        max-width: 360px;
        margin: 20px auto;
        padding: 20px;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        font-family: Arial, sans-serif;
    }

    .form-card h3 {
        text-align: center;
        margin-bottom: 15px;
        font-size: 18px;
        color: #333;
    }

    .form-card input,
    .form-card select {
        width: 100%;
        padding: 10px;
        margin-bottom: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    .form-card input:focus,
    .form-card select:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 4px rgba(74,144,226,0.3);
    }

    .file-box {
        margin-bottom: 12px;
    }

    .file-label {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
        color: #555;
    }

    .form-card button {
        width: 100%;
        padding: 10px;
        background: #4a90e2;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
    }

    .form-card button:hover {
        background: #357ab8;
    }
</style>

<div class="form-card">

    <h3>Donor Application</h3>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="apply_id" value="<?= $row['id'] ?>">

        <input type="text" name="donor_name" placeholder="Donor Name" required>

        <input type="number" name="donor_age" placeholder="Donor Age" required>

        <!-- ✅ Family Contact added here -->
        <input type="text" name="family_contact" placeholder="Family Contact Number" required>

        <select name="organ_id" required>
            <option value="">Select Organ</option>
            <?php
            $orgList2 = $conn->query("SELECT * FROM organs");
            while ($o = $orgList2->fetch_assoc()) {
            ?>
                <option value="<?= $o['id'] ?>">
                    <?= $o['organ_name'] ?>
                </option>
            <?php } ?>
        </select>

        <select name="donor_blood_group">
            <option value="">Select Blood Group</option>
            <?php
            $groups = ["A+","A-","B+","B-","O+","O-","AB+","AB-"];
            foreach ($groups as $g) {
            ?>
                <option value="<?= $g ?>"><?= $g ?></option>
            <?php } ?>
        </select>

        <div class="file-box">
            <label class="file-label">Death Certificate</label>
            <input type="file" name="death_certificate" required>
        </div>

        <button type="submit">Submit Application</button>

    </form>
</div>

        </div>
    </td>
</tr>

<?php } ?>

</table>

</div>

<script>
function toggleForm(id){
    let f = document.getElementById("form-" + id);
    if(f) f.style.display = (f.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>