<?php include 'header.php'; ?>

<?php
if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

$total_requests = 0;
$pending_requests = 0;
$ready_requests = 0;
$completed_requests = 0;

if (is_admin()) {
    $total_requests = $conn->query("SELECT COUNT(*) AS total FROM print_requests")->fetch_assoc()['total'];
    $pending_requests = $conn->query("SELECT COUNT(*) AS total FROM print_requests WHERE status='Pending'")->fetch_assoc()['total'];
    $ready_requests = $conn->query("SELECT COUNT(*) AS total FROM print_requests WHERE status='Ready to Collect'")->fetch_assoc()['total'];
    $completed_requests = $conn->query("SELECT COUNT(*) AS total FROM print_requests WHERE status='Completed'")->fetch_assoc()['total'];
} else {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM print_requests WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $total_requests = $stmt->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM print_requests WHERE user_id=? AND status='Pending'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $pending_requests = $stmt->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM print_requests WHERE user_id=? AND status='Ready to Collect'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $ready_requests = $stmt->get_result()->fetch_assoc()['total'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM print_requests WHERE user_id=? AND status='Completed'");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $completed_requests = $stmt->get_result()->fetch_assoc()['total'];
}
?>

<h2 class="page-title mb-4">Welcome, <?= htmlspecialchars($_SESSION['full_name']); ?>!</h2>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="mini-card box-one">
            <h5><?= is_admin() ? "All Requests" : "My Requests"; ?></h5>
            <h2 class="fw-bold"><?= $total_requests; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mini-card box-two">
            <h5>Pending</h5>
            <h2 class="fw-bold"><?= $pending_requests; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mini-card box-three">
            <h5>Ready to Collect</h5>
            <h2 class="fw-bold"><?= $ready_requests; ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="mini-card box-four">
            <h5>Completed</h5>
            <h2 class="fw-bold"><?= $completed_requests; ?></h2>
        </div>
    </div>
</div>

<div class="card glass-card p-4">
    <h4 class="fw-bold mb-3">Quick Actions</h4>

    <?php if (is_admin()): ?>
        <a href="manage_requests.php" class="btn btn-turquoise rounded-pill px-4">Manage Print Requests</a>
    <?php else: ?>
        <a href="submit_request.php" class="btn btn-turquoise rounded-pill px-4 me-2">Submit New Request</a>
        <a href="my_requests.php" class="btn btn-ocean rounded-pill px-4">View My Requests</a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>