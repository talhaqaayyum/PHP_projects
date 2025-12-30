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
    $sql = mysqli_query($conn, " SELECT task.id, task.task_name, task.task_subject, task.task_status, task.task_desc, task.task_deadline, task.created_at, users.name AS assigned_user FROM task
            JOIN users ON task.user_id = users.user_id ORDER BY task.id DESC");
} else {
    $query = "SELECT task.id, task.task_name, task.task_subject, task.task_status, task.task_desc, task.task_deadline, task.created_at, users.name AS assigned_user FROM task
            JOIN users ON task.user_id = users.user_id WHERE task.user_id = '$user_id' ORDER BY task.id DESC";
    $sql = mysqli_query($conn, $query);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <title>Task Scheduler</title>
</head>

<body>

    <div class="card shadow mt-5">
        <div class="card-header bg-danger d-flex justify-content-between align-items-center">
            <h3 class="text-white mb-0">Tasks</h3>
            <?php if ($user_role == 0): ?>
                <a href="index.php" class="btn btn-light btn-sm fw-bold">Add Task</a>
            <?php endif; ?>
        </div>

        <div class="card-body">
            <table id="tasksTable" class="table table-bordered text-center">
                <thead class="table-danger">
                    <tr>
                        <th>ID</th>
                        <th>Task Name</th>
                        <th>Task Subject</th>
                        <th>Description</th>
                        <th>Deadline</th>
                        <th>Assigned To</th>
                        <td><b>Task Status</b></td>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($sql)) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['task_name'] ?></td>
                            <td><?= $row['task_subject'] ?></td>
                            <td><?= $row['task_desc'] ?></td>
                            <td><?= $row['task_deadline'] ?></td>
                            <td><?= $row['assigned_user'] ?></td>
                            <td><?= $row['task_status'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <?php if ($user_role == 0): ?>
                                    <a href="edit_task.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <button class="btn btn-sm btn-danger deleteBtn" data-id="<?= $row['id'] ?>">Delete</button>
                                <?php endif; ?> 
                                <a href="view_task.php?id=<?= $row['id'] ?>" class="btn btn-secondary">View</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tasksTable').DataTable({
                pageLength: 5,
                responsive: true
            });
            $(document).on("click", ".deleteBtn", function() {
                if (!confirm("Are you sure to delete this task?")) return;

                let taskId = $(this).data("id");
                $.ajax({
                    url: "Requests/delete_task.php",
                    type: "POST",
                    data: {
                        id: taskId
                    },
                    success: function(result) {
                        if (result === "200") {
                            alert("Task deleted.");
                            location.reload();
                        } else {
                            alert("Failed to delete task.");
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>

<?php
include("includes/footer.php");
?>