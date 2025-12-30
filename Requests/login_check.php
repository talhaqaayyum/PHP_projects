<?php
session_start();

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 400,
        'message' => 'Already logged in.'
    ]);
    exit;
}

include "config.php";
include "encrypt_decrypt.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        'status' => 400,
        'message' => 'Invalid request'
    ]);
    exit;
}
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$remember = isset($_POST['remember']) ? true : false;

if ($email === '' || $password === '') {
    echo json_encode([
        'status' => 400,
        'message' => 'Email and password are required'
    ]);
    exit;
}
$sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    echo json_encode([
        'status' => 401,
        'message' => 'User not found'
    ]);
    exit;
}

$row = mysqli_fetch_assoc($result);
$enPass = encrypt_decrypt('decrypt', $row['password']);

if ($password !== $enPass) {
    echo json_encode([
        'status' => 401,
        'message' => 'Invalid password'
    ]);
    exit;
}

$_SESSION['user_id']   = $row['user_id'];
$_SESSION['user_name'] = $row['name'];
$_SESSION['user_role'] = $row['user_role'];

if($remember){
    setcookie('user_id', $row['user_id'], time() + (86400*30),'/');
}
else{
    setcookie('user_id', time() - 3600);
}

echo json_encode([
    'status' => 200,
    'message' => 'Login successful'
]);
exit;