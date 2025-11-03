<html>
<head>
    <title>booking details</title>
    <style>
        table{
          /* border-collapse: collapse; */
          width: 110%; 
          background-color: rgb(255, 228, 228);
          /* padding-left: 10%; */
          padding-right: 10%;
          color:black;
          text-align: left ; 
          border:1px;
        }
        th{
          background-color: brown;
          color: rgb(255, 255, 255);
        }
        tr:nth-child(even){
            background-color: rgb(255, 248, 248);
        }
        #hall{
            font-size:20px;
            padding-left:10px;
        }
        #back{
            display: inline;
            color: rgb(0, 0, 0);
            text-decoration:underline;
            font-size: 18px;
            font-weight: 900;
            font-family: monospace;
            padding:10px;
        }
    </style>
</head>
<body>
<a href="display.html" id="back">back</a>
<br><br>
<form method="post" action="" id="form">
        <label>TIME PERIOD:</label>&nbsp;&nbsp;&nbsp;&nbsp;
        <label>from </label><input type="date" name="date1" placeholder="starting date" required>&nbsp;&nbsp;&nbsp;&nbsp;
        <label>to </label><input type="date" name="date2" placeholder="ending date" required>&nbsp;&nbsp;&nbsp;&nbsp;
        <!-- <label>Hall id :</label><input type="text" name="hall" placeholder="enter hallid" required><br><br> -->
        <label >Select hall:</label><select name="hallid" id="select" required>
            <option>-select-</option>
            <?php
            $con=mysqli_connect("localhost","root","","hbs");
            $sql1="SELECT * FROM `halls`;";
            $data1=mysqli_query($con,$sql1);
            if(mysqli_num_rows($data1)>0){
                while ($row = mysqli_fetch_array($data1)) {
                 $hallid=$row['hallid'];
                 $hallname=$row['hallname'];
                 echo "<option name='sjhall' value='$hallid'>".$hallname."</option>";
                }
            }
            ?>
        </select>&nbsp;&nbsp;&nbsp;&nbsp;
        <button type="submit" name="view" id="">View</button> <br><br>   
    </form>
    <form method="post" action="" id="form">
    <button type="submit" name="searchnew" id="formbutton">View upcoming bookings only</button>
    </form>

    <table>
    <tr>
        <th>USER NO.</th>
        <th>USER EMAIL</th>
        <th>USER NAME</th>
        <th>DEPARTMENT</th>
        <th>PHONE NO</th> 
        <th>HALL ID</th>
        <th>DATE</th>
        <th>BOOKED BY <br>DEPARTMENT OR CLUB</th>
        <TH>TIME</TH>
        <th>EVENT NAME</th>
    </tr>
    <?php
    $con = mysqli_connect("localhost", "root", "", "hbs");
    if ($con == false) {
        die("Connection error!");
    }
    
    $c="";
    echo "<div id='hall'>";
    echo "<br><br>";
    $sql1 = "SELECT  `hallid`,`hallname` FROM `halls` ;";
    $data1 = mysqli_query($con, $sql1);
    if (mysqli_num_rows($data1) > 0) {
        while ($row1 = mysqli_fetch_array($data1)) {
            echo $row1['hallid'] . " - " . $row1['hallname'] . "<br>";
        }
    }
    echo "</div>";
    if(isset($_POST['view'])){
        $d1=$_POST['date1'];
        $d2=$_POST['date2'];
        $h=$_POST['hallid'];
        echo "<br><br>";
        $sql = "SELECT * FROM booking WHERE bookingdate BETWEEN '$d1' AND '$d2' AND hallid = '$h';";
        $data = mysqli_query($con, $sql);
        if (mysqli_num_rows($data) > 0) {  
            while ($row = mysqli_fetch_array($data)) {
                $userno = $row['userno'];
                $userid = $row['userid'];
                $cord = $row['clubordep'];
                if($cord==1){
                    $c="department";
                }
                else
                {
                $cd=$cord;
                $sql3 = "SELECT club_cell FROM club WHERE cid='$cd';";
                $data3 = mysqli_query($con, $sql3);
                if (mysqli_num_rows($data3) > 0) {  
                    while ($row3 = mysqli_fetch_array($data3)) {
                        $c=$row3['club_cell'];
                    }
                }
                }

                $sql2 = "SELECT username,department,phoneno FROM user WHERE usermail='$userid';";
                $data2 = mysqli_query($con, $sql2);
                if (mysqli_num_rows($data2) > 0) {  
                    while ($row2 = mysqli_fetch_array($data2)) {
                        $uname=$row2['username'];
                        $dep=$row2['department'];
                        $phn=$row2['phoneno'];
                    }

                echo "<tr><td>" . $row['userno'] . "</td><td>" . $row['userid']  . "</td><td>" . $uname . "</td><td>" . $dep . "</td><td>" . $phn. "</td><td>" . $row['hallid']  . "</td><td>" . $row['bookingdate'] . "</td><td>" . $c . "</td><td>" . $row['time'] . "</td><td>" . $row['eventname'] . "</td>";
                echo "<td>
                        <form action='' method='post' target=''>
                            <input type='hidden' name='delete_user' value='$userno'>
                            <button type='submit' name='delete' value='Delete'>Delete</button>
                        </form>
                    </td>
                </tr>";
            }
        }
            if (isset($_POST['delete'])) {
                $user_to_delete = $_POST['delete_user'];
                $del = mysqli_query($con, "DELETE FROM `booking` where userno='$user_to_delete';");
                if ($del) {
                    echo "<h2>Record with user number $user_to_delete deleted successfully.</h2>";
                } else {
                    echo "Error deleting record: " . mysqli_error($con);
                }
            }
            echo "</table>";
        } 
        else {
            echo "0 results";
        }
    }

    elseif (isset($_POST['searchnew'])) {
            $sql = "SELECT * FROM booking WHERE bookingdate>=curdate()";
            $result = $con->query($sql);
    
            if (mysqli_num_rows($result) > 0) {
    
                while ($row = mysqli_fetch_array($result)) {
                    $userno = $row['userno'];
                    $userid = $row['userid'];
                    $cord = $row['clubordep'];
                if($cord==1){
                    $c="department";
                }
                else
                {
                $cd=$cord;
                $sql3 = "SELECT club_cell FROM club WHERE cid='$cd';";
                $data3 = mysqli_query($con, $sql3);
                if (mysqli_num_rows($data3) > 0) {  
                    while ($row3 = mysqli_fetch_array($data3)) {
                        $c=$row3['club_cell'];
                    }
                }
                }
                    

                    $sql2 = "SELECT username,department,phoneno FROM user WHERE usermail='$userid';";
                    $data2 = mysqli_query($con, $sql2);
                    if (mysqli_num_rows($data2) > 0) {  
                        while ($row2 = mysqli_fetch_array($data2)) {
                            $uname=$row2['username'];
                            $dep=$row2['department'];
                            $phn=$row2['phoneno'];
                        }

                echo "<tr><td>" . $row['userno'] . "</td><td>" . $row['userid']  . "</td><td>" . $uname . "</td><td>" . $dep . "</td><td>" . $phn. "</td><td>" . $row['hallid']  . "</td><td>" . $row['bookingdate'] . "</td><td>" . $c . "</td><td>" . $row['time'] . "</td><td>" . $row['eventname'] . "</td>";
                echo "<td><form method='post' action=''>
                        <input type='hidden' name='userno' value=$userno>
                        <button type='submit' name='delete'>Cancel</button>
                    </form>
                    </td>";
                    echo "</tr>";
                }
            }
                echo "</table>";
            } else {
                echo "<p>No results found.</p>";
            }
        }

    else{
    echo "<br><br>";
    $sql = "select * from booking;";
    $data = mysqli_query($con, $sql);
    if (mysqli_num_rows($data) > 0) {  
        while ($row = mysqli_fetch_array($data)) {
            $userno = $row['userno'];
                $userid = $row['userid'];
                $cord = $row['clubordep'];
                if($cord==1){
                    $c="department";
                }
                else
                {
                $cd=$cord;
                $sql3 = "SELECT club_cell FROM club WHERE cid='$cd';";
                $data3 = mysqli_query($con, $sql3);
                if (mysqli_num_rows($data3) > 0) {  
                    while ($row3 = mysqli_fetch_array($data3)) {
                        $c=$row3['club_cell'];
                    }
                }
                }

                $sql2 = "SELECT username,department,phoneno FROM user WHERE usermail='$userid';";
                $data2 = mysqli_query($con, $sql2);
                if (mysqli_num_rows($data2) > 0) {  
                    while ($row2 = mysqli_fetch_array($data2)) {
                        $uname=$row2['username'];
                        $dep=$row2['department'];
                        $phn=$row2['phoneno'];
                    }

                    echo "<tr><td>" . $row['userno'] . "</td><td>" . $row['userid']  . "</td><td>" . $uname . "</td><td>" . $dep . "</td><td>" . $phn. "</td><td>" . $row['hallid']  . "</td><td>" . $row['bookingdate'] . "</td><td>" . $c . "</td><td>" . $row['time'] . "</td><td>" . $row['eventname'] . "</td>";
                echo "<td>
                    <form action='' method='post' target=''>
                        <input type='hidden' name='delete_user' value='$userno'>
                        <button type='submit' name='delete' value='Delete'>Delete</button>
                    </form>
                </td>
            </tr>";
        }
    }
        if (isset($_POST['delete'])) {
            $user_to_delete = $_POST['delete_user'];
            $del = mysqli_query($con, "DELETE FROM `booking` where userno='$user_to_delete';");
            if ($del) {
                
                echo "<h2>Record with user number $user_to_delete deleted successfully.</h2>";
            } else {
                echo "Error deleting record: " . mysqli_error($con);
            }
        }
        echo "</table>";
    } else {
        echo "0 results";
    }
}


    ?>
</body>
</html>