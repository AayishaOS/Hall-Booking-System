<?php
$dbcon=mysqli_connect("localhost","root","","hbs");
if(isset($_POST['submit']))
{
$a=$_POST['hallid'];
$b=$_POST['hallname'];
$c=$_POST['capacity'];
$d=$_POST['acornonac'];
$sql = "INSERT INTO `halls`(`hallid`, `hallname`, `capacity`, `ac/non_ac`) VALUES ('$a', '$b', '$c', '$d')";
$data = mysqli_query($dbcon, $sql);
if($data){
    echo'<script>alert("new hall is added")</script>';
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
<a href="managehall.php" id="back">back</a>
<section class="container">
    <header>Add new hall</header>
    <form class="form" action="#" method="post">
  
    <div class="input-box">
              <label>Hall Id</label>
              <input required="" name="hallid" placeholder="Enter hall id" type="text">
            </div>
            <div class="form">
        <div class="input-box">
            <label>Hall name</label>
            <input required="" name="hallname" placeholder="Enter the hall name" type="text">
        </div>
    </div>
        <div class="form">
            <div class="input-box">
              <label>Capacity</label>
              <input required="" name="capacity" placeholder="Enter the number of seats" type="text">
            </div>
        </div>
        <div class="form">
            <div class="input-box">
              <label>AC / NON AC</label>
              <input required="" name="acornonac" placeholder="is AC or NON AC" type="text">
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