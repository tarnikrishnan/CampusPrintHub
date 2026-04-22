<?php include 'header.php'; ?>

<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = clean_input($_POST['username']);
    $password = $_POST['password'];
    $role = clean_input($_POST['role']);

    if (empty($username) || empty($password) || empty($role)) {
        $message = "<div class='alert alert-danger'>Please enter username, password, and role.</div>";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, username, password, role FROM users WHERE username = ? AND role = ?");
        $stmt->bind_param("ss", $username, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                redirect('dashboard.php');
            } else {
                $message = "<div class='alert alert-danger'>Incorrect password.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Username or role not found.</div>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card form-card">
            <div class="card-header py-3">
                <h3 class="mb-0">Login to Campus Print Hub</h3>
            </div>
            <div class="card-body p-4">
                <?= $message; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select class="form-select" name="role" required>
                            <option value="">-- Select Role --</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-ocean w-100 rounded-pill py-2">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>