<?php
session_start();

if (isset($_SESSION["user_id"])) {
} 
elseif (isset($_COOKIE['user_id'])) {
    $_SESSION['user_id'] = $_COOKIE['user_id'];
} 
else {
    header("Location: sign_in.php");
    exit;
}

include("Requests/config.php");
include("includes/header.php");

$users = mysqli_query($conn, "SELECT user_id, name FROM users");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Task Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header bg-danger text-white text-center">
                        <h3>Create Task</h3>
                    </div>

                    <div class="card-body">
                        <form id="taskForm">

                            <div class="mb-3">
                                <label>Task Name</label>
                                <input type="text" name="task_name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Task Subject</label>
                                <input type="text" name="task_sub" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Task Description</label>
                                <textarea name="task_desc" class="form-control" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Deadline</label>
                                <input type="date" name="task_deadline" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Assign To User</label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">-- Select User --</option>
                                    <?php while ($u = mysqli_fetch_assoc($users)) { ?>
                                        <option value="<?= $u['user_id'] ?>">
                                            <?= $u['name'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger">Submit Task</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $("#taskForm").submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: "Requests/add_task.php",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    if (res == 200) {
                        alert("Task added successfully");
                        $("#taskForm")[0].reset();
                    } else {
                        alert("Failed to add task");
                    }
                }
            });
        });
    </script>

</body>

</html>