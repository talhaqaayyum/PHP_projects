<?php
include("Requests/config.php");
include("includes/header.php");

$id = $_GET['id'];
$sql = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$id'");
$user = mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container">
        <h3>Edit User</h3>
        <form id="editForm">
            <input type="hidden" name="id" value="<?= $user['user_id'] ?>">

            <div class="mb-3">
                Name:<input type="text" name="name" value="<?= $user['name'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                Email:<input type="email" name="email" value="<?= $user['email'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                Phone:<input type="text" name="phone" value="<?= $user['phone'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                Address:<textarea name="address" class="form-control"><?= $user['address'] ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $("#editForm").submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "Requests/update_user.php",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function(result) {
                    if (result.status == 200) {
                        alert(result.message);
                        window.location.href = "users.php";
                    } else {
                        alert(result.message);
                    }
                }

            });
        });
    </script>

</body>

</html>