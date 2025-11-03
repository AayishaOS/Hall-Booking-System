<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            background-image: url('./image/login.jpg'); 
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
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
        <h2>Admin Login</h2><br>
        <form action="" method="post">
            <div class="input-group">
                <label>Admin ID:</label>
                <input type="text" id="adminID" name="adminID" placeholder="adminID" required>
            </div>
            <div class="input-group">
                 <label>Password:</label> 
                <input type="password" id="password" name="Password" placeholder="password" required>
            </div>
            <div class="input-group">
                <button type="submit" name="login">Login</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="password.php">forgot password?</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
session_start();
$con=mysqli_connect("localhost" , "root" , "" , "hbs");
if($con==false)
{
    die("connection error!");
}
if(isset($_POST['login']))
{
$id=$_POST['adminID'];
$pswd=$_POST['Password'];
$sql="SELECT * FROM `admin` where adminid='$id' and password='$pswd';";
$data=mysqli_query($con,$sql);
$row=mysqli_fetch_array($data);
$_SESSION['adminid'] = $row['adminid'];
if(mysqli_num_rows($data)>0)
{
    echo "<script>alert('Login succesfully')</script>";
    header("location:display.html");
}
else
{
    echo '<script>alert("INCORRECT ADMIN ID OR PASSWORD !")</script>';
} 
}
?>