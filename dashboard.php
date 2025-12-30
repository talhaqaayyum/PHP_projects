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
?>

<?php
include("includes/header.php");
include("Requests/config.php");
$result = mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM users WHERE user_role = '1'");
$total = mysqli_fetch_assoc($result);
$users = $total['total_users'];
?>

<div class="text-center mb-5">
    <h2>Welcome back.!</h2>
    <p class="text-muted"> Here's a Overview of your system users</p>
</div>

<div class="row">
    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card shadow p-3">
            <div class="d-flex align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total users</h6>
                    <h3 class="fw-bold mb-0"><?php echo $users; ?></h3>
                </div>
            </div>
        </div>

    </div>

</div>

<?php
include("includes/footer.php");
?>