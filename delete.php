<?php
include 'connection.php';

    $id = $_GET['stid'];

    $deleteQuery = "DELETE FROM students WHERE ID = '$id'";
    $exeDeleteQuery = mysqli_query($connection, $deleteQuery);

    if ($exeDeleteQuery) {
        ?>
            <script>alert("Data Deletion Successfull")</script>
            <script>location.replace('viewdata.php')</script>
        <?php
    } else {
        ?>
            <script>alert("Something went wrong")</script>
            <script>location.replace('showdata.php')</script>
        <?php
    
}
?>
