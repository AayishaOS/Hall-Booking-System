<?php
$dbcon=mysqli_connect("localhost","root","","hbs");
if(isset($_POST['submit']))
{
$a=$_POST['usermail'];
$b=$_POST['username'];
$c=$_POST['code'];
$d=$_POST['department'];
$e=$_POST['designation'];
$f=$_POST['phoneno'];
$g=$_POST['password'];
$sql = "INSERT INTO `user`(`usermail`, `username`, `code`, `department`, `designation`, `phoneno`, `password`) VALUES ('$a', '$b', '$c', '$d', '$e', '$f', '$g')";
$data = mysqli_query($dbcon, $sql);
if($data){
    echo'<script>alert("new user is added")</script>';
}
else{
    echo'<script>alert("try again")</script>';
}
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Prperty</title>
    <style>
      html{
    margin-left: 500px;
    margin-top: 100px;
}
.container {
    position: relative;
    max-width: 500px;
    width: 100%;
    background: rgba(134, 221, 255, 0.438);
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  }
  
  .container header {
    font-size:50px;
    color: black;
    font-weight: 600;
    text-align: center;
    font-family:monospace;
  }
  
  .container .form {
    margin-top: 15px;
  }
  
  .form .input-box {
    width: 95%;
    margin-top: 10px;
    color: white;
  }
  
  .input-box label {
    color: black;
    font-family:cursive;
  }
  
  .form :where(.input-box input, .select-box) {
    position: relative;
    height: 35px;
    width: 100%;
    outline: none;
    font-size: 1rem;
    color:rgb(0, 0, 0);
    margin-top: 5px;
    border-radius: 6px;
    padding: 0 15px;
    border:1px solid rgb(97, 20, 1);
    background-color:white;
  }




  .input-box input[type="checkbox"] {
    width: auto; 
    margin-right: 5px; 
}


.input-box {
    display: flex;
    flex-wrap: wrap;
}


.input-box label {
    margin-right: 10px; 
}

  

  .input-box input:focus {
    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.1);
  }
  
  .form .column {
    display: flex;
    column-gap: 15px;
  }
  
#box{
    width: 50%;
}
  .address :where(input, .select-box) {
    margin-top: 10px;
  }
  
  .select-box select {
    height: 100%;
    width: 100%;
    outline: none;
    border: none;
    color: #808080;
    font-size: 1rem;
    background: #FCEDDA;
  }
  
  .form button {
    height: 40px;
    width: 40%;
    color: white;
    font-size: 1rem;
    font-weight: 400;
    margin-top: 15px;
    margin-left:40px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: rgb(1, 87, 199);
    font-family:sans-serif;
  }
  
  .form button:hover {
    background: rgba(2, 24, 150, 0.925);
  } 
  .pic{
    color:white;
    font-family:cursive;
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
<section class="container">
    <header>Add new user</header>
    <form class="form" action="#" method="post">
  
    <div class="input-box">
              <label>User Email</label>
              <input required="" name="usermail" placeholder="Enter user mail id" type="email">
            </div>
            <div class="form">
        <div class="input-box">
            <label>User name</label>
            <input required="" name="username" placeholder="Enter the user name" type="text">
        </div>
    </div>
        <div class="form">
            <div class="input-box">
              <label>Code</label>
              <input required="" name="code" placeholder="Enter the user code " type="text">
            </div>
        </div>
        <div class="form">
            <div class="input-box">
            <label >Select Department:</label><select name="department" placeholder="Department " id="select">
            <option>-select-</option>
            <option name='d1' value='Animation and Graphic design'>Animation and Graphic design</option>
            <option name='d2' value='Arabic'>Arabic</option>
            <option name='d3' value='Business Administration'>Business Administration</option>
            <option name='d4' value='Bio Science'>Bio Science</option>
            <option name='d5' value='Chemistry'>Chemistry</option>
            <option name='d6' value='Commerce'>Commerce</option>
            <option name='d7' value='Computer Application'>Computer Applications</option>
            <option name='d8' value='Electronics'>Electronics</option>
            <option name='d9' value='English'>English</option>
            <option name='d10' value='Fashion Design and Management'>Fashion Design and Management</option>
            <option name='d11' value='Hindi'>Hindi</option>
            <option name='d12' value='Human Resource and Management'>Human Resource and Management</option>
            <option name='d13' value='Industrial Instrumentation and Automation'>Industrial Instrumentation and Automation</option>
            <option name='d14' value='Logistics Management'>Logistics Management</option>
            <option name='d15' value='Malayalam'>Malayalam</option>
            <option name='d16' value='Mathematics and Statistics'>Mathematics and Statistics</option>
            <option name='d17' value='Multisports and Fitness'>Multisports and Fitness</option>
            <option name='d18' value='Physics'>Physics</option>
            <option name='d19' value='Psychology'>Psychology</option>
            <option name='d20' value='Software Development and System Administration'>Software Development and System Administration</option>
            <option name='d21' value='Tourism'>Tourism</option>
            </select><br><br>
            </div>
        </div>
        <div class="form">
            <div class="input-box">
              <label>Designation</label>
              <input required="" name="designation" placeholder="Designation" type="text">
            </div>
        </div>
        <div class="form">
            <div class="input-box">
              <label>Phone number</label>
              <input required="" name="phoneno" placeholder="phone number" type="text">
            </div>
        </div>
        <div class="form">
            <div class="input-box">
              <label>Password</label>
              <input required="" name="password" placeholder="password" type="text">
            </div>
        </div>
        <!-- <div class="form">
        <div class="pic">
        <label>Upload Photo:</label>
                <input type="file" id="ss" name="theme" accept=".jpeg,.png,.jpg" required>
            </div> -->
        <div class="input-box">
        <button type="submit" name="submit">Submit</button></div>
    </form>
  </section></body>
</html>