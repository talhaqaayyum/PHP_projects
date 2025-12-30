<?php
include("config.php");

if(isset($_POST['user_id'])){
    $id = $_POST['user_id'];   
    $sql = "DELETE FROM users WHERE user_id = '$id'";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo "200";
    }else{
        echo "500";
    }
}
?>
