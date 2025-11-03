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
<br><br>
<h3><a href="addclub.php" class="nav-link">Want to add more clubs?</a></h3><br>
    <table>
    <tr>
        <th>CLUB ID</th>
        <th>CLUB NAME</th>
    </tr>
    <?php
    $con = mysqli_connect("localhost", "root", "", "hbs");
    if ($con == false) {
        die("Connection error!");
    }
    echo "<br><br>";
    $sql = "select * from club;";
    $data = mysqli_query($con, $sql);
    if (mysqli_num_rows($data) > 0) {  
        while ($row = mysqli_fetch_array($data)) {
            
            $cid = $row['cid'];
            echo "<tr><td>" . $row['cid'] . "</td><td>" . $row['club_cell'] . "</td>";
            echo "<td>
                    <form action='' method='post' target=''>
                        <input type='hidden' name='delete_club' value='$cid'>
                        <button type='submit' name='delete' value='Delete'>Delete</button>
                    </form>
                </td>
                <td><form action='modifyclub.php' method='post'>
                <input type='hidden' name='cid' value='$cid'>
                <input type='hidden' name='clubname' value='{$row['club_cell']}'>
                <button type='submit'>Modify</button>
                </form></button></td>
            </tr>";
        }
        if (isset($_POST['delete'])) {
            $club_to_delete = $_POST['delete_club'];
            $delete_club = mysqli_query($con, "DELETE FROM `club` WHERE `cid`='$club_to_delete';");
            
            if ($delete_club) {
                $del = mysqli_query($con, "DELETE FROM `booking` WHERE `clubordep`='$club_to_delete';");
                
                if ($del) {
                    echo "Record with club id $club_to_delete deleted successfully.";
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

</body>
</html>