<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
        <style>
        .page {
            background-color: beige;
        }
    </style>
</head>

<body class="page">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-center mb-3">Forgot Password</h4>

                        <form id="forgotForm">
                            <div class="mb-3">
                                Username or Email <input type="text" id="forget" name="forget" class="form-control">
                            </div>

                            <button class="btn btn-danger w-10" type="submit"> Continue </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>