<?php 
    session_start();
    if(!isset($_SESSION['user'])){
        ?>
        <script>
            location.replace('sign_in.php');
        </script>
        <?php       
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <style>
        body {
            background-image: url('https://images.pexels.com/photos/12088034/pexels-photo-12088034.jpeg?_gl=1*1dfso89*_ga*MTc0OTQ4NjUxNS4xNzI3MTgzNjk1*_ga_8JE65Q40S6*czE3NjYyMzM0NDUkbzIyJGcxJHQxNzY2MjMzOTcwJGo2MCRsMCRoMA..');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
            border: 5px solid black;
            text-align: center;
            font-family: Arial, sans-serif;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: inline-block;
            width: 100px;
            font-weight: bold;
        }
        input {
            width: 300px;
            padding: 8px;
            font-size: 16px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            margin-top: 20px;
        }
        a {
            display: block;
            margin-top: 30px;
            font-size: 18px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Input Student Information</h1>

    <form method="post">
        <div class="form-group">
            <label>ID:</label>
            <input type="text" name="stid" required>
        </div>

        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="stname" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="stemail" required>
        </div>

        <div class="form-group">
            <label>Phone:</label>
            <input type="tel" name="stphone" required>
        </div>

        <button type="submit" name="submit">Add Information</button>
    </form>

    <a href="viewdata.php" target="_blank">View Data</a>
    <a href="logout.php" >Log Out</a>
</div>
</body>
</html>

<?php
include 'connection.php';

if (isset($_POST['submit'])) {
    $id    = $_POST['stid'];
    $name  = $_POST['stname'];
    $email = $_POST['stemail'];
    $phone = $_POST['stphone'];

    $insertQuery = "INSERT INTO `students` (`ID`, `Name`, `Email`, `Phone_No`) 
                    VALUES ('$id', '$name', '$email', '$phone')";
    $exeInsertQuery = mysqli_query($connection, $insertQuery);

    if ($exeInsertQuery) {
        echo "<script>alert('Student Added Successfully');</script>";
    } else {
        echo "<script>alert('Insertion Failed: ID may already exist');</script>";
    }
}
?>

