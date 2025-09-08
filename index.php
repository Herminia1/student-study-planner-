<?php
session_start();
include('head.php');
include('config.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {
        // Fetch user from database using PDO
        $sql = "SELECT user_id, name, password_hash FROM usertbl WHERE email = :email";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Regenerate session ID for security
                session_regenerate_id(true);
                // Set session variables for dashboard
                $_SESSION['is_logged_in'] = true;
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['name'] = $user['name'];

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Student study planner</title>
</head>

<body>
    <section class="content">
        <div class="d-flex align-items-center justify-content-center vh-100 bg-light">
            <div class="card p-4 shadow" style="width: 30rem;">
                <div class="card-body">
                    <h5 class="card-title text-center">Student Study Planner</h5>
                    <p class="card-text text-center">Login Now</p>
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    <form action="" method="post" autocomplete="on">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" required autocomplete="username"
                                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </div>
                        <p class="mt-3 text-center">
                            Don't have an account? <a href="register.php" class="text-decoration-none">Register here</a>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>

</html>