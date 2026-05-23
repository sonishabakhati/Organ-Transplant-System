<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['role'] !== 'donor') {
    die("Access Denied!");
}

$conn = new mysqli("localhost", "root", "", "transorg");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['id'];


// ============================
// DONOR DATA
// ============================
$stmt = $conn->prepare("
SELECT dr.*, o.organ_name 
FROM donor_registration dr
LEFT JOIN organs o ON dr.organ_id = o.id
WHERE dr.user_id = ?
ORDER BY dr.id DESC LIMIT 1
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$donor = $result->fetch_assoc();

$stmt->close();


// ============================
// USER DATA (NAME + EMAIL)
// ============================
$user_stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();

$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

$user_stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donor Dashboard</title>
    <link rel="stylesheet" href="../assest/donorstyle.css">

    <style>
        .section {
            padding: 15px;
            background: #fff;
            border-radius: 8px;
        }

        p {
            font-size: 16px;
            line-height: 1.8;
        }

        hr {
            margin: 20px 0;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="sidebar">
        <h2>Donor Panel</h2>
        <button onclick="showSection('profile')">My Profile</button>
        <button onclick="showSection('register')">Register Donor Card</button>
        <button onclick="showSection('modify')">Modify Details</button>
        

        <a href="../autho/logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="content">
        <div class="card">

            <!-- REGISTER SECTION -->
            <div id="register" class="section">
                <?php include("donor_register_form.php"); ?>
            </div>

            <!-- MODIFY SECTION -->
            <div id="modify" class="section" style="display:none;">
                <?php include("modify_donor.php"); ?>
            </div>

            <!-- PROFILE SECTION -->
            <div id="profile" class="section" style="display:none;">

                <h2>My Profile</h2>

                <!-- USER INFO -->
                <?php if ($user): ?>
                    <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <?php endif; ?>

                <hr>

                <!-- HELP DESK -->
                <h2>Help Desk</h2>

                <p><strong>Hospital Name:</strong> TransOrg National Organ Center</p>
                <p><strong>Address:</strong> Baneshwor, Kathmandu, Nepal</p>
                <p><strong>Phone:</strong> +977-01-4445556</p>
                <p><strong>Emergency Contact:</strong> +977-9800000000</p>
                <p><strong>Email:</strong> support@transorg.org</p>
                <p><strong>Working Hours:</strong> 24/7 Emergency Service Available</p>

            </div>

        </div>
    </div>
</div>

<script>
function showSection(section) {
    document.getElementById("register").style.display = "none";
    document.getElementById("modify").style.display = "none";
    document.getElementById("profile").style.display = "none";

    if (document.getElementById(section)) {
        document.getElementById(section).style.display = "block";
    } else {
        document.getElementById("register").style.display = "block";
    }
}

/* AUTO OPEN SECTION */
window.onload = function () {
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get("section");

    if (section) {
        showSection(section);
    } else {
        // DEFAULT OPEN PROFILE FIRST
        showSection("profile");
    }
};
</script>

</body>
</html>