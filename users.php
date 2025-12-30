<?php
session_start();
include("Requests/config.php");
include("includes/header.php");
if (!isset($_SESSION['user_id'], $_SESSION['user_role'])) {
    header("Location: sign_in.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
if ($user_role == 0) {
    $sql = mysqli_query($conn, "SELECT user_id, name, email, phone, dob, gender, address, created_at FROM users WHERE user_role = '1'");
}
if(!$user_role == 0){
    die("Dont Have Access.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Users List</title>
</head>

<body>

    <div class="card shadow">
        <div class="card-header bg-danger d-flex justify-content-between align-items-center">
            <h3 class="text-white mb-0">Registered Users</h3>

            <a href="add_user.php" class="btn btn-light btn-sm fw-bold"> Add User </a>
        </div>



        <div class="card-body">
            <table id="data" class="table table-bordered text-center">
                <thead class="table-danger">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($sql)) {
                        echo "<tr>
                            <td>{$row['user_id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['dob']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['created_at']}</td>
                            <td>
                                <a href='edit_user.php?id={$row['user_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                <button class='btn btn-sm btn-danger deletebtn' data-id='{$row['user_id']}'>Delete </button>
                            </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#data').DataTable({
                pageLength: 5,
                responsive: true
            });
        });

        $(document).on("click", ".deletebtn", function() {
            let user = $(this).data("id");
            $.ajax({
                url: "Requests/delete_user.php",
                type: "POST",
                data: {
                    user_id: user
                },
                success: function(result) {
                    result = result.trim();
                    if (!confirm("Are you sure to delete this?")) return;
                    if (result === "200") {
                        alert("User deleted.");
                        location.reload();
                    } else {
                        alert("Failed to delete.");
                    }
                }
            });
        });
    </script>



    <?php
    include("includes/footer.php");
    ?>