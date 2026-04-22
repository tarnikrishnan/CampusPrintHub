<?php
require_once 'config.php';

if (!is_logged_in() || is_admin()) {
    exit("<div class='empty-box'><h5>Unauthorized access.</h5></div>");
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

$sql = "SELECT * FROM print_requests WHERE user_id = ?";
$params = [$_SESSION['user_id']];
$types = "i";

if ($search !== '') {
    $sql .= " AND document_title LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if ($status !== '') {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0):
?>
<div class="card glass-card p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>File</th>
                    <th>Print Type</th>
                    <th>Paper Size</th>
                    <th>Copies</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['document_title']); ?></td>
                        <td>
                            <a href="uploads/<?= htmlspecialchars($row['file_name']); ?>" target="_blank" class="text-decoration-none fw-semibold">
                                View File
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row['print_type']); ?></td>
                        <td><?= htmlspecialchars($row['paper_size']); ?></td>
                        <td><?= htmlspecialchars($row['copies']); ?></td>
                        <td>
                            <span class="status-badge <?= get_status_class($row['status']); ?>">
                                <?= htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($row['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="empty-box">
    <h5>No matching requests found.</h5>
</div>
<?php endif; ?>