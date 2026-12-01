<?php
session_start();
?>

<html>
<head>
<title>Student Information</title>

<style>
body {
    background-color: lavender;
    font-family: Arial;
    text-align: center;
}

.box {
    background-color: white;
    width: 350px;
    margin: 50px auto;
    padding: 20px;
    border-radius: 15px;
}

h2 {
    color: purple;
}

p {
    color: #663399;
    font-size: 18px;
}
</style>
</head>

<body>

<div class="box">

<h2>BIODATA DETAILS</h2>

<p>Name: <?php echo $_SESSION["nama"]; ?></p>

<p>Age: <?php echo $_SESSION["umur"]; ?></p>

<p>Course: <?php echo $_SESSION["kursus"]; ?></p>

</div>

</body>
</html>