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
<a href="manageusers.php" id="back">back</a>   
<?php
$con = mysqli_connect("localhost", "root", "", "hbs");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usermail = isset($_POST['usermail']) ? $_POST['usermail'] : '';
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $code = isset($_POST['code']) ? $_POST['code'] : '';
    $department = isset($_POST['department']) ? $_POST['department'] : '';
    $designation = isset($_POST['designation']) ? $_POST['designation'] : '';
    $phoneno = isset($_POST['phoneno']) ? $_POST['phoneno'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    echo "<div class='login-container'>
    <form action='' method='post'>
        <label>enter user email : </label><br><br><input type='text' name='usermail' value='$usermail' placeholder='hall id'><br><br><br>
        <label>enter user name : </label><br><br><input type='text' name='username' value='$username' placeholder='hall name'><br><br><br>
        <label>enter code : </label><br><br><input type='text' name='code' value='$code' placeholder='capacity'><br><br><br>
        <label>enter department : </label><br><br><input type='text' name='department' value='$department' placeholder='ac/non_ac'><br><br><br>
        <label>enter designation : </label><br><br><input type='text' name='designation' value='$designation' placeholder='ac/non_ac'><br><br><br>
        <label>enter Phone no. : </label><br><br><input type='text' name='phoneno' value='$phoneno' placeholder='ac/non_ac'><br><br><br>
        <label>Enter password </label><br><br><input type='text' name='password' value='$password' placeholder='ac/non_ac'><br><br><br>
        <button type='submit' name='submit'>change</button>
    </form>
</div>";

    if (isset($_POST['submit'])) {
        $usermail = mysqli_real_escape_string($con, $usermail);
        $username = mysqli_real_escape_string($con, $username);
        $code = mysqli_real_escape_string($con, $code);
        $department = mysqli_real_escape_string($con, $department);
        $designation = mysqli_real_escape_string($con, $designation);
        $phoneno = mysqli_real_escape_string($con, $phoneno);
        $password = mysqli_real_escape_string($con, $password);

        $sql = "UPDATE `user` SET `username`='$username', `code`='$code', `department`='$department', `designation`='$designation', `phoneno`='$phoneno', `password`='$password' WHERE `usermail`='$usermail';";
        $data = mysqli_query($con, $sql);

        if ($data) {
            echo '<script>alert("The user details have been updated.")</script>';
        } else {
            echo "Can't modify details! Try again...";
            echo mysqli_error($con); 
        }
    }
}
?>


</body>
</html>