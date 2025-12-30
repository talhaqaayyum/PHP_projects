<?php
if (!isset($_SESSION['user_id'], $_SESSION['user_role'])) {
    header("Location: sign_in.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Dashboard</title>
    <style>
        body {
            background: linear-gradient(#f5f7fa, #c3cfe2);
            /* background: beige; */
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(#ff416c, #ff4b2b);
        }

        .card {
            border-radius: 17px;
        }
    </style>
</head>

<body>
    <!-- nav -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">My Dashboard</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="tasks.php" style="font-weight: 60;">Tasks Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <?php if ($user_role == '0'): ?>
                            <a class="nav-link active" href="users.php" style="font-weight: 60;">Users</a>
                        <?php endif; ?>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="Requests/logout.php" style="font-weight: 60;">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- body -->
    <div class="container mt-5">