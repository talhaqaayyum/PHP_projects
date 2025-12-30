<?php

include "Requests/config.php";
include "Requests/encrypt_decrypt.php";
session_start();
$email = '';
$password = '';
if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
    $sql = "SELECT email, password FROM users WHERE user_id = '$user_id;'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $res = mysqli_fetch_assoc($result);
        $email = $res["email"];
        $password = encrypt_decrypt('decrypt', $res['password']);
    }
}
if (isset($_SESSION['user_id'])) {
    header("Location: users.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .page {
            background-color: beige;
        }
    </style>
</head>

<body class="page">

    <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
        <div class="col-md-4">

            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white text-center">
                    <h4>Sign In</h4>
                </div>

                <div class="card-body">
                    <form id="loginForm">

                        <div class="mb-3">
                            Email:
                            <input type="email" name="email" class="form-control" value="<?php echo ($email); ?>" required>
                        </div>

                        <div class="mb-3">
                            Password:
                            <input type="password" name="password" class="form-control" value="<?php echo ($password); ?>" required>
                        </div>
                        <div class="mb-3">
                            <input type="checkbox" name="remember" class="form-check-input" <?php echo $email ? 'checked' : ''; ?>> Remember me

                        </div>

                        <button type="submit" class="btn btn-danger w-100">Login</button>
                    </form>

                    <div class="text-center mt-3">
                        <p>Don't have an account?
                            <a href="sign_up.php">Register</a>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $("#loginForm").submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: "Requests/login_check.php",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function(result) {
                    if (result.status === 200) {
                        window.location.href = "users.php";
                    } else {
                        alert(result.message);
                    }
                },
                error: function() {
                    alert("Server error. Try again.");
                }
            });
        });
    </script>

</body>

</html>