<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa, #eef1f5);
        }

        .auth-card {
            border: none;
            border-radius: 16px;
        }

        .brand {
            font-weight: 700;
            letter-spacing: .5px;
        }
    </style>
</head>

<body>
    <?php
    require_once "../inc/connect.php";
    require_once "../inc/message.php";
    Mes("unauth", "danger");
    ?>
    <div class="my-3">
        <?php
        if (isset($_SESSION["errors"])):
            $errors = $_SESSION["errors"];
            foreach ($errors as $error):
        ?>
                <div
                    class="alert alert-danger "
                    role="alert">
                    <strong>Error : </strong> <?php echo $error ?>
                </div>
        <?php
            endforeach;
        endif;
        ?>
        <?php unset($_SESSION["errors"]) ?>
    </div>
    <div class="container my-3 d-flex justify-content-center align-items-center">
        <div class="card auth-card shadow-lg p-4 w-100" style="max-width: 560px;">

            <!-- Brand -->
            <div class="text-center mb-4">
                <h4 class="brand text-primary">Postify</h4>
                <p class="text-muted mb-0">Create your account to start writing</p>
            </div>

            <!-- Register Form -->
            <form method="POST" action="handleRegister.php">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control form-control-lg"
                        placeholder="John Doe"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="john@example.com"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="••••••••"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Phone</label>
                    <input
                        type="tel"
                        name="phone"
                        class="form-control form-control-lg"
                        placeholder="+20 100 000 0000"
                        required>
                </div>

                <button type="submit" name="submit" class="btn btn-primary btn-lg w-100">
                    Create Account
                </button>

            </form>

            <p class="text-center text-muted mt-4 mb-0">
                Already have an account?
                <a href="login.php" class="text-decoration-none fw-semibold">Login</a>
            </p>

        </div>
    </div>

</body>

</html>