<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $_SESSION['selectedhallid'] = isset($_POST['selectedhallid']) ? $_POST['selectedhallid'] : '';
    $_SESSION['selectedhall'] = isset($_POST['selectedhall']) ? $_POST['selectedhall'] : '';
    $_SESSION['selectedDate'] = isset($_POST['selectedDate']) ? $_POST['selectedDate'] : '';
}

$con = mysqli_connect("localhost", "root", "", "hbs");

if ($con === false) {
    die("Connection error!");
}

if (isset($_POST['login'])) {
    $id = $_POST['userID'];
    $pswd = $_POST['Password'];

    $sql = "SELECT * FROM `user` WHERE usermail=? AND password=?";
    $stmt = mysqli_stmt_init($con);

    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $id, $pswd);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $_SESSION['uid'] = $row['usermail'];
            echo "<script>alert('Login successfully')</script>";
            header("location: booking.php");
            exit();
        } else {
            echo '<script>alert("Incorrect user ID or password!")</script>';
        }
    } else {
        echo '<script>alert("Database error!")</script>';
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($con);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .login-container {
            width: 300px;
            margin: 150px auto;
            background-color: rgba(201, 201, 201, 0.459);
            padding: 35px;
            border-radius:5px;
        }
        .login-container h2 {
            text-align: center;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 90%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .input-group button {
            width: 45%;
            padding: 10px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            align-self:  center;
        }
        .input-group button:hover {
            background-color: #0056b3;
        }
        a{
            text-decoration: none;
            color: black;
            font-size: 15px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>User Login</h2><br>
    <form action="userlogin.php" method="post">
        <div class="input-group">
            <label>User ID:</label>
            <input type="text" id="userID" name="userID" placeholder="userID" required>
        </div>
        <div class="input-group">
            <label>Password:</label>
            <input type="password" id="password" name="Password" placeholder="password" required>
        </div>
        <div class="input-group">
            <button type="submit" name="login">Login</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="userpassword.php">forgot password?</a>
        </div>

        <input type="hidden" name="selectedhallid" value="<?php echo isset($_SESSION['selectedhallid']) ? $_SESSION['selectedhallid'] : ''; ?>">
        <input type="hidden" name="selectedhall" value="<?php echo isset($_SESSION['selectedhall']) ? $_SESSION['selectedhall'] : ''; ?>">
        <input type="hidden" name="selectedDate" value="<?php echo isset($_SESSION['selectedDate']) ? $_SESSION['selectedDate'] : ''; ?>">
    </form>
</div>
</body>
</html>
