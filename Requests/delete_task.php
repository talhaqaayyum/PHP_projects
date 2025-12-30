<?php
include("config.php");

if(isset($_POST['id'])){
    $id = $_POST['id'];

    $sql = "DELETE FROM task WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo '200';
    } else {
        echo '500';
    }
}
?>
