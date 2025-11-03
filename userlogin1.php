<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            /* background-image: url('./image/login.jpg'); 
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed; */
            font-family: Arial, sans-serif;
        }
        .login-container {
            width: 300px;
            margin: 150px auto;
            background-color: rgba(201, 201, 201, 0.459);
            padding: 30px;
            border-radius:5px;
        }
        .login-container h2 {
            text-align: center;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .input-group a{
            text-decoration: none;
            color: black;
            font-size: 15px;
        }
        .input-group button {
            width: 45%;
            padding: 10px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            align-self:  center;
        }
        .input-group button:hover {
            background-color: #0056b3;
        }
       
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2><br>
        <form action="booking1.php" method="post">
            <div class="input-group">
                <label>User ID:</label>
                <input type="text" id="userID" name="userID" placeholder="userID" required>
            </div>
            <div class="input-group">
                 <label>Password:</label> 
                <input type="password" id="password" name="Password" placeholder="password" required>
            </div>
            <div class="input-group">
                <button type="submit" name="login">Login</button>
            </div>
        </form>
    </div>
</body>
</html>

<?php

$con=mysqli_connect("localhost" , "root" , "" , "hbs");
session_start();
$con=mysqli_connect("localhost" , "root" , "" , "hbs");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedhallid = isset($_POST['selectedhallid']) ? $_POST['selectedhallid'] : '';
    $selectedhall = isset($_POST['selectedhall']) ? $_POST['selectedhall'] : '';
    $selectedDate = isset($_POST['selectedDate']) ? $_POST['selectedDate'] : '';
    $_SESSION['selectedhallid'] = $selectedhallid;
    $_SESSION['selectedhall'] = $selectedhall;
    $_SESSION['selectedDate'] = $selectedDate;
}
if($con==false)
{
    die("connection error!");
}
if(isset($_POST['login']))
{
$id=$_POST['userID'];
$pswd=$_POST['Password'];
$sql="SELECT * FROM `user` where userid='$id' and password='$pswd';";
$data=mysqli_query($con,$sql);
$row=mysqli_fetch_array($data);

if(mysqli_num_rows($data)>0)
{
    echo "<script>alert('Login succesfully')</script>";
    header("location:booking1.php");
}
else
{
    echo '<script>alert("INCORRECT USER ID OR PASSWORD !")</script>';
} 
}
?>