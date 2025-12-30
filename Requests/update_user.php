<?php
include "config.php";

if ($_POST) {
    $id      = $_POST['id'];
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $address = $_POST['address'];

    $mail = "SELECT user_id FROM users 
             WHERE email = '$email' AND user_id != '$id'";
    $result = mysqli_query($conn, $mail);

    if (mysqli_num_rows($result) > 0) {
        echo json_encode([
            'status' => 800,
            'message' => 'Email already exists'
        ]);
        exit;
    }
        $sql = "UPDATE users SET name='$name', email='$email', phone='$phone', address='$address' WHERE user_id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'status' => 200,
            'message' => 'Updated successfully'
        ]);
    } else {
        echo json_encode([
            'status' => 500,
            'message' => 'failed to update.'
        ]);
    }
}
