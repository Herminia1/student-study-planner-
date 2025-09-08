<?php
session_start();
include('head.php');
include('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $reg_no = trim($_POST['reg_no']);
    $dob = trim($_POST['dob']);
    $gender = trim($_POST['gender']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($name) || empty($email) || empty($reg_no) || empty($dob) || empty($gender) || empty($password) || empty($confirm_password)) {
        $error_message = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // Check if email already exists
        $sql = "SELECT user_id FROM usertbl WHERE email = :email";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            $error_message = "Email already registered.";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $sql = "INSERT INTO usertbl (name, email, reg_no, dob, gender, profile_img, password_hash) VALUES (:name, :email, :reg_no, :dob, :gender, :profile_img, :password_hash)";
            $stmt = $dbh->prepare($sql);
            $default_profile_img = 'default.png';
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':reg_no', $reg_no, PDO::PARAM_INT);
            $stmt->bindParam(':dob', $dob, PDO::PARAM_STR);
            $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
            $stmt->bindParam(':profile_img', $default_profile_img, PDO::PARAM_STR);
            $stmt->bindParam(':password_hash', $password_hash, PDO::PARAM_STR);

            if ($stmt->execute()) {
                $success_message = "Registration successful. <a href='index.php'>Login here</a>.";
            } else {
                $error_message = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Student Study Planner</title>
</head>
<body>
    <section class="content">
        <div class="d-flex align-items-center justify-content-center vh-100 bg-light">
            <div class="card p-4 shadow" style="width: 32rem;">
                <div class="card-body">
                    <h5 class="card-title text-center">Register</h5>
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo $error_message; ?>
                        </div>
                    <?php elseif (isset($success_message)): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="reg_no" class="form-label">Registration Number</label>
                            <input type="number" class="form-control" id="reg_no" name="reg_no" required>
                        </div>
                        <div class="mb-3">
                            <label for="dob" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="">Select</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary w-100">Register</button>
                        </div>
                        <p class="mt-3 text-center">
                            Already have an account? <a href="index.php" class="text-decoration-none">Login</a>.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
