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
    <title>Update Student Data</title>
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
        <h1>Update Student Data</h1>
        <form method="POST">
            <?php 
                include 'connection.php';
                $grabId = $_GET['stid'];
                $getInfo = "SELECT * FROM `students` WHERE ID = '$grabId'";
                $exeGetInfo = mysqli_query($connection, $getInfo);
                $result = mysqli_fetch_array($exeGetInfo);
            ?>
            ID - <input type="text" value="<?= $result['ID'] ?>" name="stid" required disabled><br><br>
            Name - <input type="text" value="<?= $result['Name'] ?>" name="stname" required><br><br>
            Email - <input type="email" value="<?= $result['Email'] ?>" name="stemail" required><br><br>
            Phone - <input type="tel" value="<?= $result['Phone_No'] ?>" name="stphone" required><br><br>
            <button name="submit">UPDATE</button>
            <a href="viewdata.php">View All Students</a>
        </form>
    </div>
</body>
</html>

<?php 
    if (isset($_POST['submit'])) {
        $id = $_POST['stid'];
        $name = $_POST['stname'];
        $email = $_POST['stemail'];
        $phone = $_POST['stphone'];

        $updateQuery = "UPDATE `students` SET `Name`='$name',`Email`='$email',`Phone_No`='$phone' WHERE `id` = '$grabId'";

        $exeUpdateQuery = mysqli_query($connection, $updateQuery);

        if ($exeUpdateQuery) {
            ?>
                <script>alert("Data Update Successfull")</script>
                <script>location.replace('viewdata.php')</script>
            <?php
        }else{
            ?>
                <script>alert("Something went wrong")</script>
                <script>location.replace('viewdata.php')</script>
            <?php
        }
    }
?>