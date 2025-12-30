<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['task_name'];
    $desc = $_POST['task_desc'];
    $subject = $_POST['task_sub'];
    $deadline = $_POST['task_deadline'];
    $user_id = $_POST['user_id'];

    $sql = "INSERT INTO task (task_name, task_desc, task_subject, task_deadline, user_id) 
            VALUES ('$name', '$desc', '$subject', '$deadline', '$user_id')";

    if (mysqli_query($conn, $sql)) {
        echo 200;
    } else {
        echo 500;
    }
}
