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

/* FUNCTION UPLOAD */
function uploadFile($file, $prefix, $uploadDir){
    $name = time()."_".$prefix."_".basename($file['name']);
    $path = $uploadDir.$name;
    move_uploaded_file($file['tmp_name'], $path);
    return $name;
}

/* FILES */
$patient_citizen = uploadFile($_FILES['patient_citizen'], "patient", $uploadDir);
$relative_citizen = uploadFile($_FILES['relative_citizen'], "relative", $uploadDir);
$relation_certificate = uploadFile($_FILES['relation_certificate'], "relation", $uploadDir);
$recommendation_letter = uploadFile($_FILES['recommendation_letter'], "recommend", $uploadDir);

/* INSERT */
$stmt = $conn->prepare("
INSERT INTO relationship_transplant (
user_id,
patient_name,
age,
blood_group,
organ_id,
contact,
relative_name,
relative_age,
relative_blood,
relationship,
patient_citizen,
relative_citizen,
relation_certificate,
recommendation_letter
)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"isississssssss",
$_SESSION['id'],
$_POST['patient_name'],
$_POST['age'],
$_POST['blood_group'],
$_POST['organ'],
$_POST['contact'],
$_POST['relative_name'],
$_POST['relative_age'],
$_POST['relative_blood'],
$_POST['relationship'],
$patient_citizen,
$relative_citizen,
$relation_certificate,
$recommendation_letter
);

if ($stmt->execute()) {

    $_SESSION['success'] = "Relationship transplant form submitted successfully!";

    header("Location: patient_dashboard.php");
    exit();

} else {
    echo "Error: " . $stmt->error;
}
?>