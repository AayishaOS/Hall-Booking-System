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
<a href="display.html" id="back">back</a>
    <table>
    <tr>
        <th>HALL ID</th>
        <th>HALL NAME</th>
        <th>CAPACITY</th>
        <th>AC/NON_AC</th>
        <th>DELETE</th>
        <th>MODIFY</th>
    </tr>
    <?php
    $con = mysqli_connect("localhost", "root", "", "hbs");
    if ($con == false) {
        die("Connection error!");
    }
    echo "<br><br>";
    $sql = "select * from halls;";
    $data = mysqli_query($con, $sql);
    if (mysqli_num_rows($data) > 0) {  
        while ($row = mysqli_fetch_array($data)) {
            
            $hallid = $row['hallid'];
            echo "<tr><td>" . $row['hallid'] . "</td><td>" . $row['hallname'] . "</td><td>" . $row['capacity'] . "</td><td>" . $row['ac/non_ac'] . "</td>";
            echo "<td>
                    <form action='' method='post' target=''>
                        <input type='hidden' name='delete_hall' value='$hallid'>
                        <button type='submit' name='delete' value='Delete'>Delete</button>
                    </form>
                </td>
                <td><form action='modifyhall.php' method='post'>
                <input type='hidden' name='hallid' value='$hallid'>
                <input type='hidden' name='hallname' value='{$row['hallname']}'>
                <input type='hidden' name='capacity' value='{$row['capacity']}'>
                <input type='hidden' name='acornon_ac' value='{$row['ac/non_ac']}'>
                <button type='submit'>Modify</button>
                </form></button></td>
            </tr>";
        }
        if (isset($_POST['delete'])) {
            $hall_to_delete = $_POST['delete_hall'];
            $delete_bookings = mysqli_query($con, "DELETE FROM `booking` WHERE `hallid`='$hall_to_delete';");
            
            if ($delete_bookings) {
                $del = mysqli_query($con, "DELETE FROM `halls` WHERE `hallid`='$hall_to_delete';");
                
                if ($del) {
                    echo "Record with hallid $hall_to_delete deleted successfully.";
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
    ?>
    <h3><a href="addhall.php" class="nav-link">Want to add more halls?</a></h3>
</body>
</html>