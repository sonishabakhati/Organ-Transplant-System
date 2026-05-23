<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../config/db.php");

if (!isset($_SESSION['id'])) {
    die("Unauthorized");
}

$user_id = $_SESSION['id'];
$id = $_POST['id'];

/* GET OLD DATA */
$stmt = $conn->prepare("SELECT * FROM donor_registration WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$current = $stmt->get_result()->fetch_assoc();

if (!$current) {
    die("Invalid record");
}

/* UPLOAD FOLDER */
$uploadDir = "../uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$citizenship = $current['citizenship_doc'];
$consent = $current['consent_letter'];

$allowed = ['image/jpeg','image/png','application/pdf'];

/* CITIZENSHIP UPDATE */
if (!empty($_FILES['citizenship_doc']['name'])) {
    if (in_array($_FILES['citizenship_doc']['type'], $allowed)) {
        $citizenship = $uploadDir.time()."_citizen_".$_FILES['citizenship_doc']['name'];
        move_uploaded_file($_FILES['citizenship_doc']['tmp_name'], $citizenship);
    }
}

/* CONSENT UPDATE */
if (!empty($_FILES['consent_letter']['name'])) {
    if (in_array($_FILES['consent_letter']['type'], $allowed)) {
        $consent = $uploadDir.time()."_consent_".$_FILES['consent_letter']['name'];
        move_uploaded_file($_FILES['consent_letter']['tmp_name'], $consent);
    }
}

/* UPDATE QUERY */
$stmt = $conn->prepare("
UPDATE donor_registration SET
name=?,
email=?,
age=?,
address=?,
permanent_address=?,
contact=?,
gender=?,
father_name=?,
citizenship_no=?,
citizenship_doc=?,
consent_letter=?
WHERE id=? AND user_id=?
");

$stmt->bind_param(
"ssissssssssii",
$_POST['name'],
$_POST['email'],
$_POST['age'],
$_POST['address'],
$_POST['permanent_address'],
$_POST['contact'],
$_POST['gender'],
$_POST['father_name'],
$_POST['citizenship_no'],
$citizenship,
$consent,
$id,
$user_id
);

if ($stmt->execute()) {
    header("Location: donor_dashboard.php?section=modify&updated=1");
    exit();
} else {
    echo $stmt->error;
}
?>