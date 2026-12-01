<html>
<head>
<title>Student Biodata</title>

<style>
body {
    background-color: lavender;
    font-family: Arial;
    text-align: center;
}

form {
    background-color: white;
    width: 300px;
    margin: auto;
    padding: 20px;
    border-radius: 15px;
}

h2 {
    color: purple;
}

input {
    padding: 8px;
    margin: 5px;
    border: 1px solid plum;
    border-radius: 5px;
}

button {
    background-color: purple;
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 8px;
}
</style>
</head>

<body>

<h2>STUDENT BIODATA</h2>

<form action="proses.php" method="post">

Name:<br>
<input type="text" name="nama"><br>

Age:<br>
<input type="text" name="umur"><br>

Course:<br>
<input type="text" name="kursus"><br><br>

<button type="submit">Submit</button>

</form>

</body>
</html>