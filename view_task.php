<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: sign_in.php");
    exit;
}
include "Requests/config.php";
include "Includes/header.php";

$task_id = $_GET['id'];

$sql = "SELECT task.*, users.name FROM task JOIN users ON task.user_id = users.user_id WHERE task.id = '$task_id'";

$result = mysqli_query($conn, $sql);

$task = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

<div class="container">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h4>Task Details</h4>
        </div>

        <div class="card-body">
            <p><b>User:</b> <?= $task['name'] ?></p>
            <p><b>Task:</b> <?= $task['task_name'] ?></p>
            <p><b>Subject:</b> <?= $task['task_subject'] ?></p>
            <p><b>Description:</b> <?= $task['task_desc'] ?></p>
            <p><b>Deadline:</b> <?= $task['task_deadline'] ?></p>
            <p><b>Created At:</b> <?= $task['created_at'] ?></p>
            <p><b>Status:</b> 
                <span id="status"><?= $task['task_status'] ?></span>
            </p>
            <?php if ($task['task_status'] === 'IN_PROGRESS') { ?>
                <button id="donebtn" class="btn btn-success" data-id="<?= $task['id'] ?>"> Mark as Done </button>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$("#donebtn").click(function(e){
    e.preventDefault();
    let taskId = $(this).data("id");
    $.ajax({
        url: "Requests/mark_done.php",
        type: "POST",
        data: {task_id: taskId},
        success: function(result){
            if(result === "200"){
                $("#status").text("DONE");
                $("#donebtn").remove();
                alert("Task is Done.");
            }else{
                alert("Failed to update.")
            }
        }
    })
})
</script>

</body>
</html>
<?php include("includes/footer.php") ?>