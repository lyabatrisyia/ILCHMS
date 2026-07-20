<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . "/config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($full_name === "" || $email === "" || $password === "") {
        $error = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must contain at least 6 characters.";
    } else {
        $checkSql = "SELECT user_id FROM users WHERE email = ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);

        if (!$checkStmt) {
            die("Prepare failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($checkStmt, "s", $email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $error = "An account with this email already exists.";
        } else {
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $role = "User";

            $insertSql = "
                INSERT INTO users
                (
                    full_name,
                    email,
                    password_hash,
                    role
                )
                VALUES (?, ?, ?, ?)
            ";

            $insertStmt = mysqli_prepare($conn, $insertSql);

            if (!$insertStmt) {
                die("Prepare failed: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $insertStmt,
                "ssss",
                $full_name,
                $email,
                $password_hash,
                $role
            );

            if (mysqli_stmt_execute($insertStmt)) {
                mysqli_stmt_close($insertStmt);
                mysqli_stmt_close($checkStmt);

                header("Location: login.php?registered=1");
                exit;
            }

            $error = "Registration failed: " . mysqli_stmt_error(
                $insertStmt
            );

            mysqli_stmt_close($insertStmt);
        }

        mysqli_stmt_close($checkStmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Register | WarisanPusaka</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <h2 class="mb-2">Create Account</h2>

                    <p class="text-muted mb-4">
                        Register to explore and contribute cultural knowledge.
                    </p>

                    <?php if ($error !== ""): ?>

                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label
                                for="full_name"
                                class="form-label"
                            >
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["full_name"] ?? ""
                                    );
                                ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label
                                for="email"
                                class="form-label"
                            >
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="<?php
                                    echo htmlspecialchars(
                                        $_POST["email"] ?? ""
                                    );
                                ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label
                                for="password"
                                class="form-label"
                            >
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                minlength="6"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >
                            Register
                        </button>

                    </form>

                    <p class="text-center mt-3 mb-0">
                        Already have an account?

                        <a href="login.php">
                            Log in
                        </a>
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>