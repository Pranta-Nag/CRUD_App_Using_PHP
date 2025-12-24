<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }
        .login-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="login-box">
        <h3 class="text-center mb-4">Sign In</h3>

        <form method="post" action="">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-primary">
                    Sign In
                </button>
            </div>
        </form>

        <p class="text-center mt-3">
            Don’t have an account? <a href="sign_up.php">Sign Up</a>
        </p>
    </div>
</div>
</body>
</html>

<?php 
    include 'connection.php';

    if (isset($_POST['login'])) {
        $name = $_POST['name'];
        $password = $_POST['password'];

        $checkUser = "SELECT * FROM `signup` WHERE Name = '$name'";
        $exeCheckUser = mysqli_query($connection, $checkUser);

        if (mysqli_num_rows($exeCheckUser) == 1) {
            $res = mysqli_fetch_assoc($exeCheckUser);
            $dbPass = $res['Password'];
            $verifyPass = password_verify($password, $dbPass);

            if ($verifyPass) { 
                 $_SESSION['user'] = $res['Name'];
                echo "<script>alert('Login Successful!');
                    location.replace('index.php');
                </script>";
                die();
            }
        }else{
            echo "<script>alert('Invalid Username or Password')</script>";
            die();
        }
    }
?>
