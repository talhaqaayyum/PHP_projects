<?php
include("config.php");

$task_id  = $_POST['task_id'];
$name     = $_POST['task_name'];
$desc     = $_POST['task_desc'];
$subject = $_POST['task_subject'];
$deadline = $_POST['task_deadline'];

$sql = "UPDATE task 
        SET task_name='$name',
            task_desc='$desc',
            task_subject = '$subject'
            task_deadline='$deadline'
        WHERE id='$task_id'";

if (mysqli_query($conn, $sql)) {
    echo "200";
} else {
    echo "500";
}
