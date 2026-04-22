<?php include 'header.php'; ?>

<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = clean_input($_POST['full_name']);
    $email = clean_input($_POST['email']);
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = clean_input($_POST['role']);

    if (empty($full_name) || empty($email) || empty($username) || empty($password) || empty($confirm_password) || empty($role)) {
        $message = "<div class='alert alert-danger'>Please fill in all fields.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='alert alert-danger'>Please enter a valid email address.</div>";
    } elseif ($password !== $confirm_password) {
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    } elseif (!in_array($role, ['admin', 'user'])) {
        $message = "<div class='alert alert-danger'>Invalid role selected.</div>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $emailResult = $checkEmail->get_result();

        $checkUsername = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $checkUsername->bind_param("s", $username);
        $checkUsername->execute();
        $usernameResult = $checkUsername->get_result();

        if ($emailResult->num_rows > 0) {
            $message = "<div class='alert alert-danger'>This email is already registered.</div>";
        } elseif ($usernameResult->num_rows > 0) {
            $message = "<div class='alert alert-danger'>This username is already taken.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $full_name, $email, $username, $hashed_password, $role);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Registration successful. You can login now.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Registration failed. Please try again.</div>";
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card form-card">
            <div class="card-header py-3">
                <h3 class="mb-0">Create Account</h3>
            </div>
            <div class="card-body p-4">
                <?= $message; ?>

                <form method="POST" onsubmit="return validateRegisterForm()">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" class="form-control" name="full_name" id="full_name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" name="email" id="email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" name="username" id="username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-select" name="role" id="role">
                            <option value="">-- Select Role --</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" class="form-control" name="password" id="password">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" class="form-control" name="confirm_password" id="confirm_password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-turquoise w-100 rounded-pill py-2">Register</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    Already have an account?
                    <a href="login.php" class="fw-semibold text-decoration-none">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function validateRegisterForm() {
    let fullName = document.getElementById('full_name').value.trim();
    let email = document.getElementById('email').value.trim();
    let username = document.getElementById('username').value.trim();
    let role = document.getElementById('role').value;
    let password = document.getElementById('password').value.trim();
    let confirmPassword = document.getElementById('confirm_password').value.trim();

    if (fullName === "" || email === "" || username === "" || role === "" || password === "" || confirmPassword === "") {
        alert("Please complete all fields.");
        return false;
    }

    if (password !== confirmPassword) {
        alert("Passwords do not match.");
        return false;
    }

    return true;
}
</script>

<?php include 'footer.php'; ?>