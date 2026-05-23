<?php
session_start();
include("../config/db.php");

// Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

/* ---------------- ADD ORGAN ---------------- */
if (isset($_POST['add_organ'])) {
    $organ_name = $_POST['organ_name'];

    $sql = "INSERT INTO organs (organ_name) VALUES ('$organ_name')";
    mysqli_query($conn, $sql);

    $msg = "Organ added successfully!";
}

/* ---------------- DELETE ORGAN ---------------- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM organs WHERE id=$id");
    header("Location: add_organ.php");
}

/* ---------------- FETCH ORGANS ---------------- */
$organs = mysqli_query($conn, "SELECT * FROM organs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Organ</title>

    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#f4f6f9;
        }

        .main{
            display:flex;
        }


        .right{
            width:80%;
            padding:30px;
        }

        .container{
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:15px;
            color:#2c3e50;
        }

        input[type="text"]{
            width:70%;
            padding:10px;
            border:1px solid #ccc;
            border-radius:5px;
            margin-right:10px;
        }

        button{
            padding:10px 20px;
            background:#27ae60;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#219150;
        }

        table{
            width:100%;
            margin-top:15px;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#2c3e50;
            color:white;
            padding:10px;
        }

        td{
            padding:10px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f1f1f1;
        }

        a{
            text-decoration:none;
        }

        .link{
            display:inline-block;
            margin-top:15px;
            color:#2980b9;
        }

        .link:hover{
            text-decoration:underline;
        }

        p{
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="main">
    <div class="left"></div>

    <div class="right">
        <div class="container">

            <h2>Add New Organ</h2>

            <?php if(isset($msg)){ echo "<p style='color:green;'>$msg</p>"; } ?>

            <!-- ADD ORGAN FORM -->
            <form method="POST">

                <input type="text" name="organ_name" placeholder="Enter Organ Name" required>

                <button type="submit" name="add_organ">Add Organ</button>

            </form>

            <!-- ORGAN TABLE -->
            <h3 style="margin-top:20px;">Existing Organs</h3>

            <table>
                
                <tr>
                    <th>ID</th>
                    <th>Organ Name</th>
                    <th>Action</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($organs)){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['organ_name']; ?></td>
                        <td>
                            <a href="add_organ.php?delete=<?php echo $row['id']; ?>" 
                               style="color:red;"
                               onclick="return confirm('Are you sure?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>

            </table>

            <a href="admin_dashboard.php" class="link">Back to Dashboard</a>

        </div>
    </div>
</div>

</body>
</html>