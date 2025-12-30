<?php include("includes/header.php"); ?>
<?php include("Requests/config.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow">
                    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Add New User</h4>
                    </div>

                    <div class="card-body">
                        <form id="addForm">

                            <div class="mb-3">
                                Full Name <input type="text" name="name" id="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                Email<input type="email" name="email" id="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                Password <input type="password" name="password" id="password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                Confirm Password<input type="password" name="confirmpassword" id="confirmpassword" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                Phone Number <input type="text" name="phone" id="phone" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                Date of Birth <input type="date" name="dob" id="dob" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" id="gender" class="form-select" required>
                                    <option value="">Select</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                Address <textarea name="address" id="address" class="form-control" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Save User</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $("#addForm").submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();
            $.ajax({
                url: "Requests/save_user.php",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function(result) {
                    if (result.status != 200) {
                        alert("email already exits.")
                    } else {
                        alert("Successfully added.!"),
                            $("#addForm")[0].reset();
                    }
                }
            });
        });
    </script>
    <?php include("includes/footer.php"); ?>
</body>

</html>