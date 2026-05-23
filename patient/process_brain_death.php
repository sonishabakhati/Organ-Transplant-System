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

/* UPLOAD DIRECTORY */
$uploadDir = "../uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* UPLOAD FUNCTION */
function uploadFile($file, $prefix, $uploadDir){
    $filename = time() . "_" . $prefix . "_" . basename($file['name']);
    $path = $uploadDir . $filename;

    move_uploaded_file($file['tmp_name'], $path);

    return $filename;
}

/* FILE UPLOADS */
$citizen_photo = uploadFile($_FILES['citizen_photo'], "citizen", $uploadDir);
$medical_history = uploadFile($_FILES['medical_history'], "medical", $uploadDir);
$urgency_letter = uploadFile($_FILES['urgency_letter'], "urgency", $uploadDir);

/* MAP FORM DATA PROPERLY */
$patient_name = $_POST['name'];   // IMPORTANT FIX (form uses "name")

/* INSERT QUERY (MATCHES YOUR TABLE EXACTLY) */
$stmt = $conn->prepare("
INSERT INTO brain_death_requests (
user_id,
patient_name,
age,
gender,
blood_group,
organ_id,
contact,
father_name,
mother_name,
parents_contact,
citizenship_no,
citizen_photo,
medical_history,
urgency_letter
)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"isssssssssssss",
$_SESSION['id'],
$patient_name,
$_POST['age'],
$_POST['gender'],
$_POST['blood_group'],
$_POST['organ'],
$_POST['contact'],
$_POST['father_name'],
$_POST['mother_name'],
$_POST['parent_contact'], 
$_POST['citizen_number'],   
$citizen_photo,
$medical_history,
$urgency_letter
);

/* EXECUTE */
if ($stmt->execute()) {

    $_SESSION['success'] = "Brain Death Request Submitted Successfully!";
    header("Location: patient_dashboard.php");
    exit();

} else {
    echo "Error: " . $stmt->error;
}
?>