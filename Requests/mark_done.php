<?php
include("config.php");
if(!isset($_POST['task_id'])){
    echo'400';
    exit;
}
$task_id = $_POST["task_id"];

$sql = "UPDATE task SET task_status = 'DONE' WHERE id = '$task_id'";

if(mysqli_query($conn, $sql)){
    echo "200";
}
else{
    echo "500";
}


?>