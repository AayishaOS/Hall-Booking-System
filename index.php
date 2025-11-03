<html>
<head><title>user details</title></head>
<style type="text/css">
*{
  margin:0px;
  padding:0px;
}

#navbar{
   width:100%;
   position:fixed;
   padding:35px;
   display:flex;
   background-color: rgb(255, 255, 255);
   }
#nav1{
   width: 90%;
   color: rgb(0, 0, 0);
   padding-left: 30px;
   font-family:monospace;
   font-weight:900;
   font-size: 20px;
   text-transform: uppercase;
} 
#nav2{
   width:50%;
   display:flex;
   justify-content:space-around;
   padding-top: 20px;
}
.nav-link{
   color: rgb(0, 0, 0);
   text-decoration: none;
   font-size: 20px;
   font-weight: 900;
   font-family: monospace;
   
}
.nav-link:hover{
   color: rgb(121, 121, 121);
}
.hero_bt{
   display: inline-block;
   text-decoration: none;
   padding:10px;
   font-size:18px;
   border:1px solid rgb(0, 0, 0);
   color:rgb(0, 0, 0);
}
.hero_bt:hover{
   color:rgb(146, 143, 143);
   border:1px solid rgb(139, 139, 139);
}
#hero_content{
   font-size:24px;
   font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
   /* font-weight:0;  */
   float:none;
   width: 70%;
   padding-left: 3%;
   padding-top:50%;
   background-color: rgb(255, 255, 255);
   padding: 5%;
   border-radius: 0%;
   height: 25%;
   }
.intro {
  display: flex;
  flex-direction:column;
  justify-content: center;
  align-items:center;
  width: 100%;
  height: 650px;
  background: linear-gradient(to bottom, rgba(0, 0, 0, 0.966) 0%, rgba(27, 27, 27, 0.432) 100%), url("./image/mes.jpg");
  background-size:cover;
  background-position: center;
  background-repeat: no-repeat;
}
#footer{
   width:100%;
   text-align:end;
   padding:5px;
   display:flex;
   background-color: rgb(199, 199, 199);
   }
p{
   align-items: center;
}
#image{
   width: 100%;
   padding: 3%;
  
}

.image-text-container {
    display: inline-block;
    margin:0px;
    text-align: center;
}
.hero-image {
    width: 330px; 
    height:300px;
    transition: transform 0.3s;
}

/* .hero-image:hover {
    transform: scale(1.2); 
} */
#link{
   align-items:right;
   padding-left:85%;
   padding-bottom:30px;
   font-size:21px;
   font-family:cursive;
}
table{
     text-transform: uppercase;
     text-align: left;
     font-size: large;
     font-style: italic;
     font-weight: bold;
     border:solid 0px white;
}
h2{
   padding-bottom:0px;
   padding-top:17%;
   color:white;
   font-family:'Bradley Hand',cursive;
   font-size:50px;
}
h4{
   color:white;
   font-family:cursive;
}
h3{
   font-family:cursive;
   font-size:30px;
}
</style>

<body>
 <div id="navbar">
      <div id="nav1">
         <img  src="image/meslogo.jpg" alt="meslogo" width="25%">

      </div>
      <div id="nav2">
         
         <a href="adminlogin.php"class="nav-link">admin</a>
         <a href="viewbooking.php"class="nav-link">view booking</a>
      </div>
   </div>
<div class="intro">
  <h2>VenuePro</h2>
  <h4>Experience the ease of event planning with our Hall Booking System</h6>
<!-- <div id="hero_content">
   <p>Welcome to our Hall Booking System - a user-friendly platform tailored to meet the unique needs of our esteemed faculty members. Simplifying the process of reserving silver jubilee halls, conference room, and the college auditorium, our system offers a seamless and efficient solution for organizing events on campus. With the availability checks, faculty members can effortlessly secure their preferred venues, ensuring a hassle-free experience without scheduling conflicts. Experience the ease of event planning with our Hall Booking System - an essential tool for making your academic gatherings a success.</p><br>
</div> -->
</div>
<br><br><br>
<?php
session_start();
$con=mysqli_connect("localhost","root","","hbs");
echo "<div id='image'>";
echo "<h3>&nbsp;&nbsp;&nbsp;Current status of halls</h3><br><br>";

$sql = "select * from halls where hallid='h1';";
    $data = mysqli_query($con, $sql);
    if (mysqli_num_rows($data) > 0) {
      while ($row = mysqli_fetch_array($data)) {
   echo "<div class='image-text-container'>";
   echo "<img src='image/images.jpeg' alt='Image 1' class='hero-image'><br><br>";
   echo "<table><tr><td>" . $row['hallid'] . "</td></tr><tr><td>" . $row['hallname'] . "</td></tr><tr><td>" . $row['capacity'] . "</td></tr><tr><td>" . $row['ac/non_ac'] . "</td></tr></table>";
   echo "<br><br><br>";
   // echo "<h3>Select the year and month to<br>view the current status of " .$row['hallname']. "<br>and for further booking procedures</h3><br>";
   include 'calendar1.php';
   echo "</div>";
      }
    }

echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

$sql1 = "select * from halls where hallid='h2';";
    $data1 = mysqli_query($con, $sql1);
    if (mysqli_num_rows($data1) > 0) {
      while ($row = mysqli_fetch_array($data1)) {
   echo "<div class='image-text-container'>";
   echo "<img src='image/Conference-Hall.jpeg' alt='Image 1' class='hero-image'><br><br>";
   echo "<table><tr><td>" . $row['hallid'] . "</td></tr><tr><td>" . $row['hallname'] . "</td></tr><tr><td>" . $row['capacity'] . "</td></tr><tr><td>" . $row['ac/non_ac'] . "</td></tr></table>";
   echo "<br><br><br>";
   // echo "<h3>Select the year and month to<br>view the current status of " .$row['hallname']. "<br>and for further booking procedures</h3><br>";
   include 'calendar2.php';
   echo "</div>";
    }
   }

echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

$sql1 = "select * from halls where hallid='h3';";
    $data1 = mysqli_query($con, $sql1);
    if (mysqli_num_rows($data1) > 0) {
      while ($row = mysqli_fetch_array($data1)) {
   echo "<div class='image-text-container'>";
   echo "<img src='image/Auditorium2.jpeg' alt='Image 1' class='hero-image'><br><br>";
   echo "<table><tr><td>" . $row['hallid'] . "</td></tr><tr><td>" . $row['hallname'] . "</td></tr><tr><td>" . $row['capacity'] . "</td></tr><tr><td>" . $row['ac/non_ac'] . "</td></tr></table>";
   echo "<br><br><br>";
   // echo "<h3>Select the year and month to view the<br>current status of " .$row['hallname']. " <br> and for further booking procedures</h3><br>";
   include 'calendar3.php';
   echo "</div>";
}
}

echo "</div>";
echo "<a href='bookremaininghall.php' id='link'>find more halls ></a>";
?>
</body>
</html>