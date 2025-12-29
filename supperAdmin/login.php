<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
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
    Mes("insert_success");
    Mes("invalid" , "danger");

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
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card auth-card shadow-lg p-4 w-100" style="max-width: 420px;">

            <!-- Brand -->
            <div class="text-center mb-4">
                <h4 class="brand text-primary">Postify</h4>
                <p class="text-muted mb-0">Welcome back, writer ✍️</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="handleLogin.php">

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="john@example.com"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="••••••••"
                        required>
                </div>

                <button type="submit" name="submit" class="btn btn-dark btn-lg w-100">
                    Login
                </button>

            </form>

            <p class="text-center text-muted mt-4 mb-0">
                New here?
                <a href="register.php" class="text-decoration-none fw-semibold">
                    Create an account
                </a>
            </p>

        </div>
    </div>

</body>

</html>