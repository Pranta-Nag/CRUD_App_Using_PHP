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
    <title>All Student Information</title>

    <style>
        body {
            background-image: url('https://images.pexels.com/photos/12088034/pexels-photo-12088034.jpeg?_gl=1*1dfso89*_ga*MTc0OTQ4NjUxNS4xNzI3MTgzNjk1*_ga_8JE65Q40S6*czE3NjYyMzM0NDUkbzIyJGcxJHQxNzY2MjMzOTcwJGo2MCRsMCRoMA..');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .container {
            max-width: 700px;
            margin: 50px auto;
            padding: 40px;
            border: 5px solid black;
            text-align: center;
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 2px solid black;
        }
        button {
            padding: 5px 10px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Student Information</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>

        <tbody>
            <?php
            include 'connection.php';

            $grabAllData = "SELECT * FROM students";
            $exeAllData = mysqli_query($connection, $grabAllData);

            while ($result = mysqli_fetch_assoc($exeAllData)) {
            ?>
                <tr>
                    <td><?php echo $result['ID']; ?></td>
                    <td><?php echo $result['Name']; ?></td>
                    <td><?php echo $result['Email']; ?></td>
                    <td><?php echo $result['Phone_No']; ?></td>
                    <td>
                        <a href="update.php?stid=<?php echo $result['ID']; ?>">
                            <button>UPDATE</button>
                        </a>
                    </td>
                    <td>
                        <a href="delete.php?stid=<?php echo $result['ID']; ?>" 
                           onclick="return confirm('Are you sure?')">
                            <button>DELETE</button>
                        </a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
        
    </table>
    <br>
    <a href="index.php" target="_blank">Back To Home</a>
</div>

</body>
</html>
