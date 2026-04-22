<?php include 'header.php'; ?>

<?php
if (!is_logged_in() || !is_admin()) {
    redirect('login.php');
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['request_id'], $_POST['status'])) {
    $request_id = (int) $_POST['request_id'];
    $status = clean_input($_POST['status']);

    $allowed_statuses = ['Pending', 'Ready to Collect', 'Rejected'];

    if (in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE print_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $request_id);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Request status updated successfully.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Failed to update request status.</div>";
        }
    }
}

$sql = "SELECT print_requests.*, users.full_name, users.email
        FROM print_requests
        INNER JOIN users ON print_requests.user_id = users.id
        ORDER BY print_requests.id DESC";
$result = $conn->query($sql);
?>

<h2 class="page-title mb-4">Manage Print Requests</h2>

<?= $message; ?>

<?php if ($result->num_rows > 0): ?>
    <div class="card glass-card p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Document Title</th>
                        <th>File</th>
                        <th>Print Type</th>
                        <th>Paper Size</th>
                        <th>Copies</th>
                        <th>Remarks</th>
                        <th>Status</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['full_name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['document_title']); ?></td>
                            <td>
                                <a href="uploads/<?= htmlspecialchars($row['file_name']); ?>" target="_blank" class="text-decoration-none fw-semibold">
                                    View File
                                </a>
                            </td>
                            <td><?= htmlspecialchars($row['print_type']); ?></td>
                            <td><?= htmlspecialchars($row['paper_size']); ?></td>
                            <td><?= htmlspecialchars($row['copies']); ?></td>
                            <td><?= htmlspecialchars($row['remarks']); ?></td>
                            <td>
                                <span class="status-badge <?= get_status_class($row['status']); ?>">
                                    <?= htmlspecialchars($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="request_id" value="<?= $row['id']; ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Ready to Collect" <?= $row['status'] === 'Ready to Collect' ? 'selected' : ''; ?>>Ready to Collect</option>
                                        <option value="Rejected" <?= $row['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                    <button type="submit" class="btn btn-turquoise btn-sm rounded-pill">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="empty-box">
        <h5>No requests available.</h5>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>