<html>
<head>
    <title>booking details</title>
    <style>
        table{
          border-collapse: collapse;
          width: 100%; 
          background-color: rgb(255, 228, 228);
          padding-left: 10%;
          padding-right: 10%;
          color:black;
          text-align: left ; 
        }
        th{
          background-color: brown;
          color: rgb(255, 255, 255);
        }
        tr:nth-child(even){
            background-color: rgb(255, 248, 248);
        }
        a{
            text-decoration: none;
            color: black;
        }
        #back{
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
<a href="display.html" id="back">back</a><br><br>

<form method="post" action="" id="form">
        <label>View user by department:</label>&nbsp;&nbsp;&nbsp;&nbsp;
        <select name="department" id="select">
            <option>-select-</option>
            <option name='d1' value='Animation and Graphic design'>Animation and Graphic design</option>
            <option name='d2' value='Arabic'>Arabic</option>
            <option name='d3' value='Business Administration'>Business Administration</option>
            <option name='d4' value='Bio Science'>Bio Science</option>
            <option name='d5' value='Chemistry'>Chemistry</option>
            <option name='d6' value='Commerce'>Commerce</option>
            <option name='d7' value='Computer Application'>Computer Application</option>
            <option name='d8' value='Electronics'>Electronics</option>
            <option name='d9' value='English'>English</option>
            <option name='d10' value='Fashion Design and Management'>Fashion Design and Management</option>
            <option name='d11' value='Hindi'>Hindi</option>
            <option name='d11' value='Human Resource and Management'>Human Resource and Management</option>
            <option name='d12' value='Industrial Instrumentation and Automation'>Industrial Instrumentation and Automation</option>
            <option name='d13' value='Logistics Management'>Logistics Management</option>
            <option name='d11' value='Malayalam'>Malayalam</option>
            <option name='d14' value='Mathematics and Statistics'>Mathematics and Statistics</option>
            <option name='d15' value='Multisports and Fitness'>Multisports and Fitness</option>
            <option name='d16' value='Physical Education'>Physical Education</option>
            <option name='d16' value='Physics'>Physics</option>
            <option name='d17' value='Psychology'>Psychology</option>
            <option name='d18' value='Software Development and System Administration'>Software Development and System Administration</option>
            <option name='d19' value='Tourism'>Tourism</option>
        </select>&nbsp;&nbsp;&nbsp;&nbsp;
        <button type="submit" name="view" id="">View</button> <br><br>   
    </form>

<h3><a href="adduser.php" class="nav-link">Want to add more users?</a></h3>
    <table>
    <tr>
        <th>User Count</th>
        <th>User Email</th>
        <th>User Name</th>
        <th>Code</th>
        <th>Department</th>
        <th>Designation</th>
        <th>Phone NO.</th>
        <th>Password</th>
    </tr>
    <?php
    $con = mysqli_connect("localhost", "root", "", "hbs");
    if ($con == false) {
        die("Connection error!");
    }
    echo "<br><br>";
    if (isset($_POST['view'])){
        $dep=$_POST['department'];
        $sql = "SELECT * from user where department='$dep';";
        $data = mysqli_query($con, $sql);
        if (mysqli_num_rows($data) > 0) {  
        while ($row = mysqli_fetch_array($data)) {
            
            $mailid = $row['usermail'];
            echo "<tr><td>" . $row['usercount'] . "</td><td>" . $row['usermail'] . "</td><td>" . $row['username'] . "</td><td>" . $row['code'] . "</td><td>" . $row['department'] ."</td><td>" . $row['designation'] ."</td><td>" . $row['phoneno'] ."</td><td>" . $row['password'] ."</td>";
            echo "<td>
                    <form action='' method='post' target=''>
                        <input type='hidden' name='delete_user' value='$mailid'>
                        <button type='submit' name='delete' value='Delete'>Delete</button>
                    </form>
                </td>
                <td><form action='modifyuser.php' method='post'>
                <input type='hidden' name='usermail' value='$mailid'>
                <input type='hidden' name='username' value='{$row['username']}'>
                <input type='hidden' name='code' value='{$row['code']}'>
                <input type='hidden' name='department' value='{$row['department']}'>
                <input type='hidden' name='designation' value='{$row['designation']}'>
                <input type='hidden' name='phoneno' value='{$row['phoneno']}'>
                <input type='hidden' name='password' value='{$row['password']}'>
                <button type='submit'>Modify</button>
                </form></button></td>
            </tr>";
        }
        if (isset($_POST['delete'])) {
            $user_to_delete = $_POST['delete_user'];
            $delete_user = mysqli_query($con, "DELETE FROM `user` WHERE `usermail`='$user_to_delete';");
            
            if ($delete_user) {
                $del = mysqli_query($con, "DELETE FROM `booking` WHERE `userid`='$user_to_delete';");
                
                if ($del) {
                    echo "Record with userid $user_to_delete deleted successfully.";
                } else {
                    echo "Error deleting record: " . mysqli_error($con);
                }
            } else {
                echo "Error deleting associated bookings: " . mysqli_error($con);
            }
        }
        echo "</table>";
    } else {
        echo "0 results";
    }
    }
    else{
    $sql = "select * from user;";
    $data = mysqli_query($con, $sql);
    if (mysqli_num_rows($data) > 0) {  
        while ($row = mysqli_fetch_array($data)) {
            
            $mailid = $row['usermail'];
            echo "<tr><td>" . $row['usercount'] . "</td><td>" . $row['usermail'] . "</td><td>" . $row['username'] . "</td><td>" . $row['code'] . "</td><td>" . $row['department'] ."</td><td>" . $row['designation'] ."</td><td>" . $row['phoneno'] ."</td><td>" . $row['password'] ."</td>";
            echo "<td>
                    <form action='' method='post' target=''>
                        <input type='hidden' name='delete_user' value='$mailid'>
                        <button type='submit' name='delete' value='Delete'>Delete</button>
                    </form>
                </td>
                <td><form action='modifyuser.php' method='post'>
                <input type='hidden' name='usermail' value='$mailid'>
                <input type='hidden' name='username' value='{$row['username']}'>
                <input type='hidden' name='code' value='{$row['code']}'>
                <input type='hidden' name='department' value='{$row['department']}'>
                <input type='hidden' name='designation' value='{$row['designation']}'>
                <input type='hidden' name='phoneno' value='{$row['phoneno']}'>
                <input type='hidden' name='password' value='{$row['password']}'>
                <button type='submit'>Modify</button>
                </form></button></td>
            </tr>";
        }
        if (isset($_POST['delete'])) {
            $user_to_delete = $_POST['delete_user'];
            $delete_user = mysqli_query($con, "DELETE FROM `user` WHERE `usermail`='$user_to_delete';");
            
            if ($delete_user) {
                $del = mysqli_query($con, "DELETE FROM `booking` WHERE `userid`='$user_to_delete';");
                
                if ($del) {
                    echo "Record with userid $user_to_delete deleted successfully.";
                } else {
                    echo "Error deleting record: " . mysqli_error($con);
                }
            } else {
                echo "Error deleting associated bookings: " . mysqli_error($con);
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