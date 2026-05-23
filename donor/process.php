<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

if (!isset($_SESSION['id'])) {
    die("Unauthorized access");
}

/* VALIDATION */
if ($_POST['age'] < 18) {
    die("You must be 18+");
}

if (empty($_POST['organ'])) {
    die("Select an organ");
}

/* UPLOAD FOLDER */
$uploadDir = "../uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$allowed = ['image/jpeg','image/png','application/pdf'];

/* FILE VALIDATION */
if (!in_array($_FILES['citizenship_doc']['type'], $allowed)) {
    die("Invalid citizenship file");
}

if (!in_array($_FILES['consent_letter']['type'], $allowed)) {
    die("Invalid consent file");
}

/* FILE UPLOAD */
$citizenship = $uploadDir.time()."_citizen_".$_FILES['citizenship_doc']['name'];
$consent = $uploadDir.time()."_consent_".$_FILES['consent_letter']['name'];

move_uploaded_file($_FILES['citizenship_doc']['tmp_name'], $citizenship);
move_uploaded_file($_FILES['consent_letter']['tmp_name'], $consent);

/* INSERT QUERY */
$stmt = $conn->prepare("
INSERT INTO donor_registration (
user_id,
name,
email,
age,
address,
permanent_address,
contact,
gender,
citizenship_no,
father_name,
blood_group,
organ_id,
citizenship_doc,
consent_letter
)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"ississsssssiss",
$_SESSION['id'],
$_POST['name'],
$_POST['email'],
$_POST['age'],
$_POST['address'],
$_POST['permanent_address'],
$_POST['contact'],
$_POST['gender'],
$_POST['citizenship_no'],
$_POST['father_name'],
$_POST['blood_group'],  // ✅ STRING
$_POST['organ'],        // INT
$citizenship,
$consent
);

/* EXECUTE */
if ($stmt->execute()) {
    header("Location: donor_dashboard.php?section=modify&success=1");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>