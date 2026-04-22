<?php include 'header.php'; ?>

<?php
if (!is_logged_in() || is_admin()) {
    redirect('login.php');
}

$stmt = $conn->prepare("SELECT * FROM print_requests WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2 class="page-title mb-4">My Print Requests</h2>

<div class="card glass-card p-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-md-8">
            <input type="text" id="searchRequest" class="form-control" placeholder="Search by document title...">
        </div>
        <div class="col-md-4">
            <select id="statusFilter" class="form-select">
                <option value="">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Ready to Collect">Ready to Collect</option>
                <option value="Rejected">Rejected</option>
            </select>
        </div>
    </div>
</div>

<div id="requestResults">
    <?php if ($result->num_rows > 0): ?>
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
            <h5>No print requests found.</h5>
        </div>
    <?php endif; ?>
</div>

<script>
function loadFilteredRequests() {
    let search = document.getElementById('searchRequest').value;
    let status = document.getElementById('statusFilter').value;

    fetch("search_ajax.php?search=" + encodeURIComponent(search) + "&status=" + encodeURIComponent(status))
        .then(response => response.text())
        .then(data => {
            document.getElementById('requestResults').innerHTML = data;
        });
}

document.getElementById('searchRequest').addEventListener('keyup', loadFilteredRequests);
document.getElementById('statusFilter').addEventListener('change', loadFilteredRequests);
</script>

<?php include 'footer.php'; ?>