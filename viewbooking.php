<!DOCTYPE html>
<html lang="en">
<head>
<title>Booking Details</title>
<style>
#form {
   
   font-family: monospace;
   font-size: 20px;
   width: 350px;
   margin: 90px auto;
   background-color: rgba(238, 204, 142, 0.438);
   padding:30px;
   border-radius:5px;
}
#formbutton {
   background-color: #007bff;
   color: #fff;
   padding: 8px 15px;
   border: none;
   border-radius: 3px;
   cursor: pointer;
}

#formbutton:hover {
   background-color: #0056b3;
}
label {
   display: block;
   margin-bottom: 6px;
}

input[type="text"],
input[type="email"],
input[type="select"],#select {
   width: 70%;
   padding: 5px;
   margin-bottom: 15px;
   border: 1px solid #ccc;
   border-radius: 3px;
}
table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 20px;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
th{
    background-color: #f2f2f2;
}
#hall{
            font-size:18px;
            padding-left:10px;
    }
a{
    padding-left: 15px;
    padding-top: 15px;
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
<a href="index.php" class="back">back</a>
    <!-- <h3>Hall id and names</h3>
    <p>"Enter the corresponding Hall ID in the form by referencing the following details of the hall for which you want to search the booking." </p>
    <php
    $con=mysqli_connect("localhost","root","","hbs");
    echo "<div id='hall'>";
    $qry = "SELECT  `hallid`,`hallname` FROM `halls` ;";
    $res = mysqli_query($con, $qry);
    if (mysqli_num_rows($res) > 0) {
        while ($row1 = mysqli_fetch_array($res)) {
            echo $row1['hallid'] . " - " . $row1['hallname'] . "<br>";
        }
    }
    echo "</div>";
    > -->

    <form method="post" action="" id="form">
    <h2 align="center">Search Booking Details</h2>
        <label>User Email:</label><input type="text" name="email" placeholder="enter email" required><br><br>
        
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
        </select><br><br>
        <button type="submit" name="searchall" id="formbutton">View all your bookings</button> <br><br>
        <button type="submit" name="searchnew" id="formbutton">View upcoming bookings only</button>
    </form>
    <?php
    $con=mysqli_connect("localhost","root","","hbs");
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    if (isset($_POST['searchall'])) {
        $email = $_POST['email'];
        // $department = $_POST['department'];
        $hallid = $_POST['hallid'];

        $sql1 = "SELECT  `hallname` FROM `halls` WHERE hallid='$hallid' ;";
        $data1 = mysqli_query($con, $sql1);
        if (mysqli_num_rows($data1) > 0) {
        while ($row1 = mysqli_fetch_array($data1)) {
            $hallname = $row1['hallname'];
            }
        }

        $sql = "SELECT * FROM booking WHERE userid = '$email'  AND hallid = '$hallid'";
        $result = $con->query($sql);

        if (mysqli_num_rows($result) > 0) {
            
            echo "<h3>Search Results:</h3>";
            echo "<table>";
            echo "<tr><th>User No</th><th>User ID</th><th>Hall Name</th><th>Date</th><th>Booked for</th><th> Time</th><th>Event name</th><th>Action</th></tr>";

            while ($row = mysqli_fetch_array($result)) {
                $userno = $row['userno'];
                $cord= $row['clubordep'];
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

                echo "<tr><td>" . $row['userno'] . "</td><td>" . $row['userid'] . "</td><td>" .$hallname. "</td><td>". $row['bookingdate'] . "</td><td>" . $c . "</td><td>" . $row['time'] . "</td><td>" . $row['eventname'] . "</td>";
                echo "<td><form method='post' action=''>
                    <input type='hidden' name='userno' value=$userno>
                    <button type='submit' name='delete'>Cancel</button>
                </form>
                </td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No results found.</p>";
        }
    }

    if (isset($_POST['searchnew'])) {
        $email = $_POST['email'];
        // $department = $_POST['department'];
        $hallid = $_POST['hallid'];

        $sql1 = "SELECT  `hallname` FROM `halls` WHERE hallid='$hallid' ;";
        $data1 = mysqli_query($con, $sql1);
        if (mysqli_num_rows($data1) > 0) {
        while ($row1 = mysqli_fetch_array($data1)) {
            $hallname = $row1['hallname'];
            }
        }

        $sql = "SELECT * FROM booking WHERE userid = '$email'  AND hallid = '$hallid' AND bookingdate>=curdate()";
        $result = $con->query($sql);

        if (mysqli_num_rows($result) > 0) {
            
            echo "<h3>Search Results:</h3>";
            echo "<table>";
            echo "<tr><th>User No</th><th>User ID</th><th>Hall Name</th><th>Date</th><th>Booked for</th><th> Time</th><th>Event name</th><th>Action</th></tr>";

            while ($row = mysqli_fetch_array($result)) {
                $userno = $row['userno'];
                $cord= $row['clubordep'];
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

                echo "<tr><td>" . $row['userno'] . "</td><td>" . $row['userid'] . "</td><td>" .$hallname. "</td><td>". $row['bookingdate'] . "</td><td>" . $c . "</td><td>" . $row['time'] . "</td><td>" . $row['eventname'] . "</td>";
                echo "<td><form method='post' action=''>
                    <input type='hidden' name='userno' value=$userno>
                    <button type='submit' name='delete'>Cancel</button>
                </form>
                </td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No results found.</p>";
        }
    }

    if (isset($_POST['delete'])) {
        $usernoToDelete = $_POST['userno'];

        $deleteSql = "DELETE FROM booking WHERE userno = '$usernoToDelete'";
        $deleteResult = $con->query($deleteSql);

        if ($deleteResult) {
            echo "<p>Booking deleted successfully!</p>";
        } else {
            echo "<p>Error deleting booking: " . $con->error . "</p>";
        }
    }
    $con->close();
    ?>

</body>
</html>
