<?php
session_start();
$bookedTimeSlots = array(); 
if(isset($_SESSION['selectedhallid'])){
    $selectedhallid = $_SESSION['selectedhallid'];
}

if(isset($_POST['submit'])){
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $hallid = $selectedhallid;
    $date = isset($_POST['date']) ? $_POST['date'] : '';
    $dorc= isset($_POST['deporclub']) ? $_POST['deporclub'] : '';
    if($dorc==1){
        $dc=1;
    }
    else
    {
        $dc= isset($_POST['dorc']) ? $_POST['dorc'] : '';
    
    }
    $time = isset($_POST['time']) ? implode(', ', $_POST['time']) : '';
    $ename = isset($_POST['ename']) ? $_POST['ename'] : '';

    $con = mysqli_connect("localhost", "root", "", "hbs");
    if ($con === false) {
        die("Connection error!");
    }

    
    else
    {
        $sql = "INSERT INTO `booking`(`userid`, `hallid`, `bookingdate`,`clubordep`, `time`,`eventname`) VALUES('$id','$hallid','$date','$dc','$time','$ename');";
        $data = mysqli_query($con, $sql);
        if($data) {
                echo '<script>alert("Your booking is submitted for the date ' . $date . ' in the following time slots: ' . $time . ' .")</script>';
        } else {
                echo '<script>alert("Failed to submit your booking. Please try again.' . mysqli_error($con) . '")</script>';
        }
    }
}
?>

<html>
<head><title>booking form</title>
 <style type="text/css"> 
*{
  margin:0px;
  padding:0px;
}
#navbar{
   width:97%;
   position:fixed;
   padding:40px;
   display:flex;
   background-color: rgba(216, 216, 216, 0.719);
   }
#nav1{
   width: 90%;
   color: black;
   padding-left: 5px;
   font-family:monospace;
   font-weight:900;
   font-size: 20px;
   text-transform: uppercase;
} 
#nav2{
   width:50%;
   display:flex;
   justify-content:space-around;
}
.nav-link{
   color: black;
   text-decoration: none;
   font-size: 20px;
   font-weight: 900;
   font-family: monospace;
}
.nav-link:hover{
   color: rgb(121, 121, 121);
}
body {
    background-image: url("./seminar.jpeg");
    background-repeat: no-repeat;
    background-size: cover;
    font-family: Arial, sans-serif;
    text-align:center;
    align-items:center;
    background-color: #ffffff;
}
h1 {
    color: #333;
}
form { 
    font-family: monospace;
    font-size: 20px;
    width: 450px;
    margin: 150px auto;
    background-color: rgba(107, 43, 0, 0.555);
    padding:30px;
    border-radius:5px;
}
label {
    display: block;
    margin-bottom: 6px;
}
h5{
    color:rgb(53, 53, 53);
    font-weight:light;
}

input[type="text"],
input[type="date"],
input[type="time"],
input[type="phone"],
/* input[type="select"], */
input[type="email"],#hall,#select{
    width: 60%;
    padding: 5px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 3px;
}
input[type="checkbox"]{
    width: 30%;
    padding: 0px;
    margin-bottom: 6px;
    border: 1px solid #ccc;
    border-radius: 3px;
    align-items:left;
    color:grey;
}
td{
    width: 30%;
    font-size:14px;
}
button {
    background-color: #007bff;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}
button:hover {
    background-color: #0056b3;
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
   color:rgb(87, 87, 87);
   border:1px solid rgb(87, 87, 87);
}
#frame{
    width:"97%";
    padding:35px;
    display:flex; 
    text-align:center;  
}
#fill{
    width:65%;   
    align:center;
    padding-left:190px;
}
#caption{
    padding-top:10%;
    width:35%;
    text-align:left;
    color:black;
    font-style:monospace;
    font-size:55px;
}
.back{
   display: inline;
   color: rgb(0, 0, 0);
   text-decoration:underline;
   font-size: 20px;
   font-weight: 900;
   font-family: monospace;
   padding-top:30px;
   position:fixed;
}
</style></head>
<body>  

<div id="navbar">
      <div id="nav1">hall booking system</div>
      <div id="nav2">
         <a href="index.php"class="nav-link">home</a>
         <a href="adminlogin.php"class="nav-link">admin login</a>
         <a href="viewbooking.php"class="nav-link">view booking</a>
      </div>
   </div>
<br><br><br>
<div id="frame">
<!-- <div id="caption">
     User can view his/her booking details by visiting the option <b>'view your booking'</b> given below.<br>
    &nbsp;&nbsp;&nbsp;<a href="viewbooking.php"class="hero_bt">view booking</a>
</div>   -->
<div id="fill">
<form method="post">
        <h1>BOOKING FORM</h1><br><br>
        
        <?php
        
        $con=mysqli_connect("localhost","root","","hbs");
        if (isset($_SESSION['uid'])) {
            $id = $_SESSION['uid'];
            echo "<label>User id:</label><input type='email' id='text' name='id' value='$id' readonly required><br><br>";
        }
        if (isset($_SESSION['selectedhall'])) {
            if(isset($_SESSION['selectedhallid'])){
             $selectedhallid = $_SESSION['selectedhallid'];
             $selectedhall = $_SESSION['selectedhall'];
             echo "<label>Hall:</label><input type='TEXT' id='text' name='hallid' value='$selectedhall' readonly required><br><br>";
            }
        }
        if (isset($_SESSION['selectedDate'])) {
            $selectedDate = $_SESSION['selectedDate'];
            echo "<label>Date:</label><input type='date' id='date' name='date' value='$selectedDate' required><br><br>";
        }
        ?>

        <h5>Select whether the program is conducted by department or by any club or cell</h5><br>
        <div>
            <table align="center"><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" id="dep" name="deporclub" value="1" onclick="enableSelectionBox()">      department</td></tr>
            <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" id="club" name="deporclub" onclick="enableSelectionBox()">      club</td></tr></table><br>
            <label>Select club or cell:</label>
            <select name="dorc" id="select" required disabled>
                <option>-select-</option>
                <?php
                $con=mysqli_connect("localhost","root","","hbs");
                $sql1="SELECT * FROM `club`;";
                $data1=mysqli_query($con,$sql1);
                if(mysqli_num_rows($data1)>0){
                    while ($row = mysqli_fetch_array($data1)) {
                        $cid=$row['cid'];
                        $cname=$row['club_cell'];
                        echo "<option name='dc' value='$cid'>".$cname."</option>";
                    }
                }
                ?>
            </select>
        </div><br>

        <label>Select your time slot:</label><br>
        <div>
            <table>
            <?php
            $sql = "SELECT time FROM `booking` WHERE hallid = '$selectedhallid' AND bookingdate = '$selectedDate';";
            $data = mysqli_query($con, $sql);
            if(mysqli_num_rows($data) > 0) {
                while($row = mysqli_fetch_assoc($data)) {
                    $bookedTimeSlots = array_merge($bookedTimeSlots, explode(', ', $row['time']));
                }
            }
            $availableTimeSlots = array(
                "9:30am - 10:30am",
                "10:30am - 11:30am",
                "11:30am - 12:30pm",
                "12:30pm - 1:30pm",
                "1:30pm - 2:30pm",
                "2:30pm - 3:30pm",
                "3:30pm - 4:30pm"
            );

            foreach ($availableTimeSlots as $timeSlot) {
            if (in_array($timeSlot, $bookedTimeSlots)){
                
                echo "<tr><td><input type='checkbox' name='time[]' value='$timeSlot' disabled>$timeSlot<br><br></td></tr>";
            } else {
                echo "<tr><td><input type='checkbox' name='time[]' value='$timeSlot'>$timeSlot<br><br></td></tr>";
            }
        }
        ?>
            <!-- <tr><td><input type="checkbox" name="time[]" value="9:30am - 10:30am">9:30am - 10:30am <br><br></td>
            <td><input type="checkbox" name="time[]" value="10:30am - 11:30am" >10:30am - 11:30am <br><br></td></tr>
            <tr><td><input type="checkbox" name="time[]" value="11:30am - 12:30pm" >11:30am - 12:30pm <br><br></td>
            <td><input type="checkbox" name="time[]" value="12:30pm - 1:30pm" >12:30pm - 1:30pm <br><br></td></tr>
            <tr><td><input type="checkbox" name="time[]" value="1:30pm - 2:30pm" >1:30pm - 2:30pm <br><br></td>
            <td><input type="checkbox" name="time[]" value="2:30pm - 3:30pm" >2:30pm - 3:30pm <br><br></td></tr>
            <tr><td><input type="checkbox" name="time[]" value="3:30pm - 4:30pm" >3:30pm - 4:30pm <br><br></td></tr> -->
        </table>
        </div>


        <label>Event name :</label> <input type="text" id="ename" name="ename" placeholder="event name" required><br><br>

        <button type="submit" name="submit">Book Hall</button>
    </form>
</div>
</div>
<script>
    function enableSelectionBox() {
        var radioClub = document.getElementById("club");
        var selectBox = document.getElementById("select");
        selectBox.disabled = !radioClub.checked;
    }
</script>
</body>
</html>            