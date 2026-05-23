<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    die("Access denied");
}

$id = intval($_GET['id']);

$sql = "
SELECT b.*, o.organ_name 
FROM brain_death_requests b
LEFT JOIN organs o ON b.organ_id = o.id
WHERE b.id = $id
";

$result = $conn->query($sql);

if(!$result || $result->num_rows == 0){
    die("Record not found");
}

$row = $result->fetch_assoc();

/* IMAGE HELPER FUNCTION */
function imgPath($file){
    if(!$file) return "../uploads/default.png";
    return "../uploads/" . $file;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Brain Death Request View</title>

<style>
<style>
body{
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background: linear-gradient(135deg, #e8f5ff, #f0fff4);
}

/* Back button */
.back-btn{
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 16px;
    background: #2c7be5;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.back-btn:hover{
    background: #1a68d1;
}

/* Card */
.card{
    max-width: 850px;
    margin: auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    border-top: 6px solid #2c7be5;
}

/* Title */
.card h2{
    text-align: center;
    color: #1f3b57;
    margin-bottom: 25px;
}

/* Sections */
.section{
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 10px;
    background: #f8fbff;
    border-left: 5px solid #28a745;
}

.section:nth-child(odd){
    border-left-color: #2c7be5;
}

.section h3{
    margin-top: 0;
    color: #2c3e50;
    margin-bottom: 10px;
}

/* Text */
p{
    margin: 6px 0;
    color: #444;
}

/* Strong labels */
b{
    color: #1f3b57;
}

/* Images */
.preview-img{
    width: 100%;
    max-width: 280px;
    border-radius: 10px;
    margin: 10px 0 20px;
    cursor: pointer;
    border: 2px solid #dbe9ff;
    transition: 0.3s;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.preview-img:hover{
    transform: scale(1.03);
    border-color: #28a745;
}

/* Lightbox */
#lightbox{
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 30, 60, 0.85);
    justify-content: center;
    align-items: center;
    z-index: 999;
}

#lightbox img{
    max-width: 90%;
    max-height: 90%;
    border-radius: 12px;
    border: 3px solid #fff;
}

.close{
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 40px;
    color: #fff;
    cursor: pointer;
}
</style>
</style>

</head>
<body>

<a href="brain_death_requests.php" class="back-btn">Back</a>

<div class="card">

    <h2><?php echo htmlspecialchars($row['patient_name']); ?></h2>

    <div class="section">
        <h3>Personal Details</h3>
        <p><b>Age:</b> <?php echo $row['age']; ?></p>
        <p><b>Gender:</b> <?php echo $row['gender']; ?></p>
        <p><b>Blood Group:</b> <?php echo $row['blood_group']; ?></p>
        <p><b>Organ:</b> <?php echo $row['organ_name'] ?? 'N/A'; ?></p>
        <p><b>Contact:</b> <?php echo $row['contact']; ?></p>
    </div>

    <div class="section">
        <h3>Family Details</h3>
        <p><b>Father:</b> <?php echo $row['father_name']; ?></p>
        <p><b>Mother:</b> <?php echo $row['mother_name']; ?></p>
        <p><b>Parents Contact:</b> <?php echo $row['parents_contact']; ?></p>
        <p><b>Citizenship No:</b> <?php echo $row['citizenship_no']; ?></p>
    </div>

    <div class="section">
        <h3>Documents</h3>

        <p><b>Citizen Photo</b></p>
        <img src="<?php echo imgPath($row['citizen_photo']); ?>" class="preview-img">

        <p><b>Medical History</b></p>
        <img src="<?php echo imgPath($row['medical_history']); ?>" class="preview-img">

        <p><b>Urgency Letter</b></p>
        <img src="<?php echo imgPath($row['urgency_letter']); ?>" class="preview-img">
    </div>

</div>

<!-- LIGHTBOX -->
<div id="lightbox">
    <span class="close">&times;</span>
    <img id="lightbox-img">
</div>

<script>
const images = document.querySelectorAll(".preview-img");
const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightbox-img");
const closeBtn = document.querySelector(".close");

images.forEach(img => {
    img.addEventListener("click", function(){
        lightbox.style.display = "flex";
        lightboxImg.src = this.src;
    });
});

closeBtn.onclick = function(){
    lightbox.style.display = "none";
};

lightbox.onclick = function(e){
    if(e.target === lightbox){
        lightbox.style.display = "none";
    }
};
</script>

</body>
</html>