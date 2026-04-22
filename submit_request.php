<?php include 'header.php'; ?>

<?php
if (!is_logged_in() || is_admin()) {
    redirect('login.php');
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $document_title = clean_input($_POST['document_title']);
    $print_type = clean_input($_POST['print_type']);
    $paper_size = clean_input($_POST['paper_size']);
    $copies = (int) $_POST['copies'];
    $remarks = clean_input($_POST['remarks']);

    $file_name = $_FILES['file_name']['name'];
    $tmp_name = $_FILES['file_name']['tmp_name'];
    $file_size = $_FILES['file_name']['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

    if (empty($document_title) || empty($print_type) || empty($paper_size) || $copies <= 0 || empty($file_name)) {
        $message = "<div class='alert alert-danger'>Please complete all required fields.</div>";
    } elseif (!in_array($file_ext, $allowed)) {
        $message = "<div class='alert alert-danger'>Only PDF, DOC, DOCX, JPG, JPEG, and PNG files are allowed.</div>";
    } elseif ($file_size > 5 * 1024 * 1024) {
        $message = "<div class='alert alert-danger'>File size must be below 5MB.</div>";
    } else {
        $new_file_name = time() . "_" . preg_replace("/[^A-Za-z0-9._-]/", "_", basename($file_name));

        if (move_uploaded_file($tmp_name, "uploads/" . $new_file_name)) {
            $stmt = $conn->prepare("INSERT INTO print_requests (user_id, document_title, file_name, print_type, paper_size, copies, remarks, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param("issssis", $_SESSION['user_id'], $document_title, $new_file_name, $print_type, $paper_size, $copies, $remarks);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Print request submitted successfully.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Failed to save print request.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Failed to upload file.</div>";
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card form-card">
            <div class="card-header py-3">
                <h3 class="mb-0">Submit Print Request</h3>
            </div>
            <div class="card-body p-4">
                <?= $message; ?>

                <form method="POST" enctype="multipart/form-data" onsubmit="return validateRequestForm()">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Document Title</label>
                        <input type="text" class="form-control" name="document_title" id="document_title">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Print Type</label>
                            <select class="form-select" name="print_type" id="print_type">
                                <option value="">-- Select Print Type --</option>
                                <option value="Black & White">Black & White</option>
                                <option value="Colour">Colour</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Paper Size</label>
                            <select class="form-select" name="paper_size" id="paper_size">
                                <option value="">-- Select Paper Size --</option>
                                <option value="A4">A4</option>
                                <option value="A3">A3</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Number of Copies</label>
                        <input type="number" class="form-control" name="copies" id="copies" min="1">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload File</label>
                        <input type="file" class="form-control" name="file_name" id="file_name" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="text-muted">Allowed: PDF, DOC, DOCX, JPG, JPEG, PNG. Max 5MB.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Remarks</label>
                        <textarea class="form-control" name="remarks" id="remarks" rows="4" placeholder="Example: double-sided, front page in colour, etc."></textarea>
                    </div>

                    <button type="submit" class="btn btn-turquoise rounded-pill px-4">Submit Request</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function validateRequestForm() {
    let title = document.getElementById('document_title').value.trim();
    let printType = document.getElementById('print_type').value;
    let paperSize = document.getElementById('paper_size').value;
    let copies = document.getElementById('copies').value.trim();
    let file = document.getElementById('file_name').value.trim();

    if (title === "" || printType === "" || paperSize === "" || copies === "" || parseInt(copies) <= 0 || file === "") {
        alert("Please complete all required fields.");
        return false;
    }

    return true;
}
</script>

<?php include 'footer.php'; ?>