<html>
    <head>
      <style>
        body{
            font-family: monospace;
            background-color: rgb(255, 255, 255);
            font-size: 20px;
            text-align: justify;
        }
        .login-container {
            margin-top: 10px;
            width: 400px;
            margin: 150px auto;
            background-color: rgba(185, 185, 185, 0.61);
            padding: 20px;
            border-radius:5px;
        }
        input{
            border-radius: 3px;
            box-shadow: 3px;
            padding: 7px 8px;
        }
        button{
            background-color: rgb(59, 139, 245);
            border: none;
            padding: 10px 20px;
            color: aliceblue;
            cursor: pointer;
        }
        button:hover{
            background-color: blue;
        } 
        .back{
   display: inline;
   color: rgb(0, 0, 0);
   text-decoration:underline;
   font-size: 20px;
   font-weight: 900;
   font-family: monospace;
}
      </style>
    </head>
<body>
<a href="managehall.php" id="back">back</a>
<?php
$con = mysqli_connect("localhost", "root", "", "hbs");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hallid = isset($_POST['hallid']) ? $_POST['hallid'] : '';
    $hallname = isset($_POST['hallname']) ? $_POST['hallname'] : '';
    $capacity = isset($_POST['capacity']) ? $_POST['capacity'] : '';
    $acornon_ac = isset($_POST['acornon_ac']) ? $_POST['acornon_ac'] : '';
    echo "<div class='login-container'>
    <form action='' method='post'>
        <label>enter hall id : </label><br><br><input type='text' name='hallid' value='$hallid' placeholder='hall id'><br><br><br>
        <label>enter hall name : </label><br><br><input type='text' name='hallname' value='$hallname' placeholder='hall name'><br><br><br>
        <label>enter capacity : </label><br><br><input type='text' name='capacity' value='$capacity' placeholder='capacity'><br><br><br>
        <label>is ac / non_ac ? </label><br><br><input type='text' name='acornon_ac' value='$acornon_ac' placeholder='ac/non_ac'><br><br><br>
        <button type='submit' name='submit'>change</button>
    </form>
</div>";

    if (isset($_POST['submit'])) {
        $hallid = mysqli_real_escape_string($con, $hallid);
        $hallname = mysqli_real_escape_string($con, $hallname);
        $capacity = mysqli_real_escape_string($con, $capacity);
        $acornon_ac = mysqli_real_escape_string($con, $acornon_ac);

        $sql = "UPDATE `halls` SET `hallname`='$hallname', `capacity`='$capacity', `ac/non_ac`='$acornon_ac' WHERE `hallid`='$hallid';";
        $data = mysqli_query($con, $sql);

        if ($data) {
            echo '<script>alert("The hall details have been updated.")</script>';
        } else {
            echo "Can't modify details! Try again...";
            echo mysqli_error($con); 
        }
    }
}
?>

?>


</body>
</html>