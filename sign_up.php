<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f3f5;
        }
        .signup-box {
            max-width: 450px;
            margin: 70px auto;
            padding: 30px;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="signup-box">
        <h3 class="text-center mb-4">Create Account</h3>

        <form method="post" action="">

             <div class="mb-3">
                <label class="form-label">ID</label>
                <input type="id" name="id" class="form-control" placeholder="Enter ID" required>
            </div>
        
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="submit" class="btn btn-success">
                    Sign Up
                </button>
            </div>
        </form>

        <p class="text-center mt-3">
            Already have an account? <a href="sign_in.php">Sign In</a>
        </p>
    </div>
</div>
</body>
</html>

<?php 
include 'connection.php';

if(isset($_POST['submit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $searchUserName = "SELECT * FROM `students` WHERE Name = '$name'";
    $searchUserEmail = "SELECT * FROM `students` WHERE Email = '$email'";

    $exeSearchUserName = mysqli_query($connection, $searchUserName);
    $exeSearchUserEmail = mysqli_query($connection, $searchUserEmail);

    if(mysqli_num_rows($exeSearchUserName) > 0){
        echo "<script>alert('Email already taken. Try with another one!')</script>";
        die();
    }
    else{
        if(mysqli_num_rows($exeSearchUserEmail) > 0){
            echo "<script>alert('Email already taken. Try with another one!')</script>";
            die();
        }
        else {
            $encripted_pass = password_hash($password, PASSWORD_BCRYPT);

            $userInsert = "INSERT INTO `signup`(`ID`, `Name`, `Email`, `Password`) VALUES ('$id','$name','$email','$encripted_pass')";
            $exeUserInsert = mysqli_query($connection, $userInsert);

            if ($exeUserInsert) {
                    echo "<script>alert('User Created Successfully!')</script>";
                    die();
                }
        }
    }
}
?>