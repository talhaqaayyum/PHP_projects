<?php
session_start();
include("Requests/config.php");
include("includes/header.php");

$task_id = $_GET['id'];
$sql = "SELECT * FROM task WHERE id = '$task_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    die("Task not found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<div class="container">
    <h3 class="text-center mb-4">Edit Task</h3>
    <div class="card shadow">
        <div class="card-body">
            <form id="editTask">
                <input type="hidden" name="task_id" value="<?= $row['id'] ?>">

                <div class="mb-3">
                    <label>Task Name</label>
                    <input type="text" name="task_name" class="form-control"
                           value="<?= ($row['task_name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Task Description</label>
                    <textarea name="task_desc" class="form-control" required><?= ($row['task_desc']) ?></textarea>
                </div>
                <div>
                    <label>Task Subject</label>
                    <textarea name = "task_sub" class="form-control" required> <?= ($row['task_subject']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Deadline</label>
                    <input type="date" name="task_deadline" class="form-control"
                           value="<?= $row['task_deadline'] ?>" required>
                </div>
                <div>
        
                </div>

                <button type="submit" class="btn btn-danger w-100"> Update Task </button>
            </form>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$("#editTask").on("submit", function(e){
    e.preventDefault();
    $.ajax({
        url: "Requests/update_task.php",
        type: "POST",
        data: $(this).serialize(),
        success: function (res) {
            res = res.trim();
            if (res === "200") {
                alert("Task updated successfully");
                window.location.href = "tasks.php";
            } else {
                alert("Failed to update task");
            }
        }
    });
});
</script>

</body>
</html>
<?php include("includes/footer.php") ?>
