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
<a href="index.php" id="back">back</a>
    <div class="login-container">
    <form action="" method="post">
        <label>enter current user id : </label><br><br><input type=text name=userid placeholder="current_id" required><br><br><br>
        <label>enter new password : </label><br><br><input type=password name=password placeholder="new_password" required><br><br><br>
        <button type=submit name="submit">change</button>
    </form>
    </div>
</body>
</html>
<?php
$con=mysqli_connect("localhost","root","","hbs");
if(isset($_POST['submit'])){
$id=$_POST['userid'];
$pswd=$_POST['password'];
$sql="UPDATE `user` SET `password`='$pswd' WHERE `usermail`='$id';";
$data=mysqli_query($con,$sql);
$row=mysqli_num_rows($data);
if($row=='1')
{
    echo '<script>alert("New password is updated.")</script>';
}
else
{
    echo '<script>alert("Can`t update password ! Try again..")</script>';
}
}
?>
