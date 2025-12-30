<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        .page {
            background-color: beige;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body class="page">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg">
                    <div class="card-header text-center bg-danger text-white">
                        <h4>User Registration</h4>
                    </div>

                    <div class="card-body">
                        <form id="userReg">
                            <div class="mb-3">
                                Full Name:<input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                Email:<input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                Password:<input type="password" name="password" id="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                Confirm Password:<input type="password" name="confirmpassword" id="confirmpassword" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                Phone Number:<input type="text" name="phone" id="phone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                Date of Birth: <input type="date" name="dob" id="dob" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" id="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" id="address" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger" required>Submit</button>
                            <div class="text-center mt-3">
                                <p>Already have an Account?
                                    <a href="sign_in.php">Login here</a>
                                </p>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#userReg").submit(function(e) {
                e.preventDefault();

                let formData = {
                    name: $("#name").val(),
                    email: $("#email").val(),
                    password: $("#password").val(),
                    confirmpassword: $("#confirmpassword").val(),
                    phone: $("#phone").val(),
                    dob: $("#dob").val(),
                    gender: $("#gender").val(),
                    address: $("#address").val()
                };

                if (formData.name === "") {
                    alert("Name is required");
                    return;
                }
                if (!/^[A-Za-z ]+$/.test(formData.name)) {
                    alert("Name must contain only letters");
                    return;
                }
                if (formData.email === "") {
                    alert("Email is required");
                    return;
                }
                if (formData.password.length < 6) {
                    alert("Password must be at least 6 characters");
                    return;
                }
                if (formData.confirmpassword === "") {
                    alert("Pssword is required.");
                    return;
                }
                if (formData.password !== formData.confirmpassword) {
                    alert("Password doesnt match");
                    return;
                }
                if (!/^[0-9]+$/.test(formData.phone)) {
                    alert("Phone must contain only digits");
                    return;
                }
                if (formData.gender === "") {
                    alert("Please select gender");
                    return;
                }

                $.ajax({
                    url: "Requests/save_user.php",
                    type:"POST",
                    data:formData,
                    dataType:"json",
                    success: function(result){

                        if(result['status'] != 200){

                            alert(result['message']);
                        }else{

                            alert(result['message']);

                        }
                    }

                })
            });
        });
    </script>

</body>

</html>