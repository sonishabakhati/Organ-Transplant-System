<?php
if (!isset($_GET['img'])) {
    die("No image found");
}

$img = basename($_GET['img']);
$path = "../uploads/" . $img;
?>

<!DOCTYPE html>
<html>
<head>
<title>View File</title>
<style>
body{
    margin:0;
    background:black;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

img{
    max-width:95%;
    max-height:95vh;
    border-radius:10px;
}
</style>
</head>

<body>

<?php if(file_exists($path)): ?>
    <img src="<?= $path ?>">
<?php else: ?>
    <h2 style="color:white;">File not found</h2>
<?php endif; ?>

</body>
</html>