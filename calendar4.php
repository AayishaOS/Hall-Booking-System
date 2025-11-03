<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 30%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .future-booked {
        color: black;
        background-color: pink; 
        cursor: pointer;
        }
        .past-date {
        color: #888; 
        background-color: #f5f5f5; 
        cursor: not-allowed; 
        }
        .past-date {
        color: #888; 
        background-color: #f5f5f5; 
        cursor: not-allowed; 
    }
    #cbutton{
            display:inline-block;
            color:black;
            background-color:pink;
            border:none;
            cursor:pointer;
            font-family: Arial, sans-serif;
        }
        button{
            display:inline-block;
            border:none;
            cursor:pointer;
            font-family: Arial, sans-serif;
        }
        .tooltip {
            position: relative;
            display: inline-block;
            /* border-bottom: 1px dotted black; */
        }
        .tooltiptext {
            visibility: hidden;
            width: 300px;
            background-color: rgb(221, 221, 221);
            color: #000000;
            text-align: center;
            border:solid 1px #979797;
            border-radius: 6px;
            padding: 7px 3px;
            position: absolute;
            z-index: 1;
        }

        .tooltip:hover .tooltiptext {
            visibility: visible;
        }
    </style>
</head>
<body>

<?php
// session_start();
$con=mysqli_connect("localhost","root","","hbs");
$Hallid=$_SESSION['hallid'];
$department=array();
$stime=array();
$etime=array();
$bookedDates=array();
$hallname;$club=array();

$sql2="SELECT * FROM `halls` WHERE hallid = '$Hallid' ;";
$data2=mysqli_query($con,$sql2);
if(mysqli_num_rows($data2)>0){
    while ($row = mysqli_fetch_array($data2)) {
    $hallid=$row['hallid'];
    $hallname=$row['hallname'];
    }
}

$sql1 = "SELECT booking.*, user.department 
         FROM booking 
         INNER JOIN user ON booking.userid = user.usermail 
         WHERE booking.hallid = '$Hallid';";
$data1 = mysqli_query($con, $sql1);
if (mysqli_num_rows($data1) > 0) {
    while ($row = mysqli_fetch_array($data1)) {
        $club[]=$row['clubordep'];
        $department[] = $row['department'];
        $userid = $row['userid'];
        $time[] = $row['time'];
        $bookedDates[] = $row['bookingdate'];
    }
}


$selectedYear = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$selectedMonth = isset($_GET['month']) ? intval($_GET['month']) : date('n');
?>

<form method="get">
    <label for="year">Year:</label>
    <select name="year" id="year">
        <?php
        for ($year = date('Y') - 0; $year <= date('Y') + 28; $year++) {
            echo '<option value="' . $year . '" ' . ($year == $selectedYear ? 'selected' : '') . '>' . $year . '</option>';
        }
        ?>
    </select>

    <label for="month">Month:</label>
    <select name="month" id="month">
        <?php
        for ($month = 1; $month <= 12; $month++) {
            echo '<option value="' . $month . '" ' . ($month == $selectedMonth ? 'selected' : '') . '>' . date('F', mktime(0, 0, 0, $month, 1, 2000)) . '</option>';
        }
        ?>
    </select>

    <input type="submit" value="Go">
</form>

<table>
    <thead>
        <tr>
            <th>Sun</th>
            <th>Mon</th>
            <th>Tue</th>
            <th>Wed</th>
            <th>Thu</th>
            <th>Fri</th>
            <th>Sat</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $selectedMonth, $selectedYear);
        $firstDayOfMonth = date('w', mktime(0, 0, 0, $selectedMonth, 1, $selectedYear));

        $dayCounter = 1;


        for ($i = 0; $i < 6; $i++) {
            echo '<tr>';
            for ($j = 0; $j < 7; $j++) {
                if (($i === 0 && $j < $firstDayOfMonth) || $dayCounter > $daysInMonth) {
                    echo '<td></td>';
                } else {
                    $currentDate = sprintf('%04d-%02d-%02d', $selectedYear, $selectedMonth, $dayCounter);
                    $isBooked = in_array($currentDate, $bookedDates);
                    $isPastDate = strtotime($currentDate) < strtotime(date('Y-m-d'));
                    $isFutureBooking = $isBooked && strtotime($currentDate) >= strtotime(date('Y-m-d'));
        
                    echo '<td class="' . ($isFutureBooking ? 'future-booked' : ($isPastDate ? 'past-date' : '')) . '">';
                    if (!$isFutureBooking && !$isPastDate) {
                        echo '<form action="userlogin.php" method="post">';
                        echo '<input type="hidden" name="selectedhallid" value="' . $hallid . '">';
                        echo '<input type="hidden" name="selectedhall" value="' . $hallname . '">';
                        echo '<input type="hidden" name="selectedDate" value="' . $currentDate . '">';
                        echo '<button type="submit" name="submit">' . $dayCounter . '</button>';
                        echo '</form>';
                    } else {
                        if ($isFutureBooking) {
                            $currentdateindex = array_search($currentDate, $bookedDates);
                            echo "<div class='tooltip'>";
                            echo "<span class='tooltiptext'>";
                            for ($k = 0; $k < count($bookedDates); $k++) {
                                if ($bookedDates[$k] == $currentDate) {
                                    if($club[$k]==1){
                                        echo "Booked by <br>";
                                        echo "Department: {$department[$k]} <br>";
                                        echo "Time slots: {$time[$k]} <br><br>";
                                    }
                                    else{
                                        $sql4="SELECT club_cell FROM `club` WHERE cid = '$club[$k]' ;";
                                        $data4=mysqli_query($con,$sql4);
                                        if(mysqli_num_rows($data4)>0){
                                        while ($row = mysqli_fetch_array($data4)) {
                                        $clubname=$row['club_cell'];

                                        echo "Booked by <br>";
                                        echo "Club: $clubname <br>";
                                        echo "Time slots: {$time[$k]} <br><br>";
                                        }
                                    }
                                    }
                                }
                            }
                            echo "</span>";
                            echo '<form action="userlogin.php" method="post" >';
                            echo '<input type="hidden" name="selectedhallid" value="' . $hallid . '">';
                            echo '<input type="hidden" name="selectedhall" value="' . $hallname . '">';
                            echo '<input type="hidden" name="selectedDate" value="' . $currentDate . '">';
                            echo '<button type="submit" name="submit" id="cbutton">' . $dayCounter . '</button>';
                            echo '</form>';
                            echo "</div>";
                        } else {
                            echo $dayCounter;
                        }
                    
                }
                    echo '</td>';
                    $dayCounter++;
                }
            }
            echo '</tr>';
        }

?>
</tbody>
</table>
</body>
</html>