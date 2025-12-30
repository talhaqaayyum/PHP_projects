<?php
include "config.php";
include "encrypt_decrypt.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        empty($_POST['name']) || empty($_POST['email']) || empty($_POST['phone']) || empty($_POST['confirmpassword']) || empty($_POST['dob']) || empty($_POST['gender']) || empty($_POST['address']) || empty($_POST['password'])
    ) {
        echo json_encode([
            'status' => '400',
            'message' => 'All field required.'
        ]);
        exit;
    }

    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $phone    = $_POST["phone"];
    $dob      = $_POST["dob"];
    $gender   = $_POST["gender"];
    $address  = $_POST["address"];
    $confrimpassword = $_POST["confirmpassword"];
    $password = encrypt_decrypt('encrypt', $_POST['password']);
    // $password = $_POST["password"];
    if ($_POST['password'] !== $_POST['confirmpassword']) {
        echo json_encode([
            'status' => '400',
            'message' => 'Password doesnt match.'
        ]);
        exit;
    }

    $mail = "SELECT * FROM users WHERE email = '$email'";
    $res = mysqli_query($conn, $mail);
    if (mysqli_num_rows($res) > 0) {
        // die("Email already exists..!");
        echo json_encode([
            'status' => 800,
            'message' => 'Email Already Exist'
        ]);
        exit;
    } else {


        $sql = "INSERT INTO users (name, email, phone, dob, gender, address, password) VALUES ('$name','$email','$phone','$dob','$gender','$address','$password')";

        if (mysqli_query($conn, $sql)) {
            echo json_encode([
                "status" => 200,
                "message" => "sign up Successfully.!"
            ]);
        } else {
            echo json_encode([
                "status" => 500,
                "message" => "ERROR.!"
            ]);
        }
    }
}
