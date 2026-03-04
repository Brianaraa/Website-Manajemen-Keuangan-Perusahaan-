<?php
include 'php/koneksi.php';

session_start();
$error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Italianno&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/mukastyle.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 login-section d-flex flex-column justify-content-center">
                <h1>Rivera</h1>
                <h1 style="margin-bottom: 50px;">Finance Department</h1>
                <div class="login-box">
                    <h2 class="text-center my-3">Welcome Riveria!</h2>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?> </div>
                    <?php endif; ?>
                    <form action="php/login.php" method="POST">
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-person-fill"></i> Username</label>
                            <input type="text" class="form-control" placeholder="Username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label"><i class="bi bi-asterisk"></i> Password</label>
                            <input type="password" class="form-control" placeholder="Password" name="password" required>
                        </div>
                        <center>
                            <button type="submit" name="login" class="btn btn-primary" value="LOGIN">Login</button>
                            <button type="reset" name="reset" class="btn btn-secondary ms-2">Reset</button>
                        </center>
                    </form>
                </div>
            </div>

            <div class="col-md-4 foto-section">
            </div>
        </div>
    </div>
</body>

</html>