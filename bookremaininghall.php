<html>
<head>
      <style>
        body{
            font-family: Arial, sans-serif;
            background-color: rgb(255, 255, 255);
            font-size: 20px;
            text-align: center;
        }
        .login-container {
            margin-top: 10px;
            width: 300px;
            /* margin: 150px auto; */
            background-color: rgba(110, 110, 110, 0.589);
            padding: 20px; 
            border-radius:5px;
        }
        table{
            padding-top:10%;
            text-transform: uppercase;
            text-align: left;
            font-size: large;
            font-style: italic;
            font-weight: bold;
            border:solid 0px white;
        }
        td{
            width: 30%;
            /* margin: 150px auto; */
            background-color: white;
            text-transform: uppercase;
           
        }
        #back{
   display: inline;
   color: rgb(0, 0, 0);
   text-decoration:underline;
   font-size: 20px;
   font-weight: 900;
   font-family: monospace;
   padding-left:15px;
   text-align: left;
}
        </style>
</head>
<a href="index.php" id="back">back</a>
<body>

<?php
session_start();
$con=mysqli_connect("localhost","root","","hbs");
$sql = "SELECT * from halls where hallid > 'h3';";
    $data = mysqli_query($con, $sql);
    if (mysqli_num_rows($data) > 0) {
        echo "<table cellspacing='35px'><tr>"; 
        while ($row = mysqli_fetch_array($data)) {
            $_SESSION['hallid'] = $row['hallid'];
            // echo "<div class='login-container'>";
            echo "<td>". $row['hallid'] . "<br><br>" . $row['hallname'] . "<br><br>" . $row['capacity'] . "<br><br>" . $row['ac/non_ac'] . "<br><br>";
            echo "<form action='booking1.php' method='post'></form><br>";
            include 'calendar4.php';
            echo "</td>";
            echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
            // echo "</div>";<button type='submit' name='login'>book now</button></form></td>";
            
        }
        echo "</tr></table>";
    }
    else
    {
        echo "No other halls are available right now. If any, it will be displayed in this page.";
    }
?>
</body>
</html>