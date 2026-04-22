<?php include 'header.php'; ?>

<div class="hero-section text-center mb-5">
    <h1 class="fw-bold display-5">Printing Service for Campus Students</h1>

    <div class="my-3">
       <img src="images/campusprinthub_logo.png" alt="Campus Print Hub Logo" class="home-logo" style="width:350px;">
    </div>

    <p class="subtitle-text mb-3">Campus Service Hub (Student Skills & Services Platform)</p>
    <p class="mx-auto" style="max-width: 820px;">
        Need to print your assignment, notes, report, or images? Submit your file online, choose your printing preferences,
        and wait for the admin to process your request. Once your document is ready, you can collect it easily from campus.
    </p>
    <div class="mt-4">
        <?php if (!is_logged_in()): ?>
            <a href="register.php" class="btn btn-warning btn-lg rounded-pill px-4 me-2">Get Started</a>
            <a href="login.php" class="btn btn-light btn-lg rounded-pill px-4">Login</a>
        <?php else: ?>
            <?php if (is_admin()): ?>
                <a href="manage_requests.php" class="btn btn-warning btn-lg rounded-pill px-4 me-2">Manage Requests</a>
            <?php else: ?>
                <a href="submit_request.php" class="btn btn-warning btn-lg rounded-pill px-4 me-2">Submit Request</a>
                <a href="my_requests.php" class="btn btn-light btn-lg rounded-pill px-4">Track My Request</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="info-card p-4 h-100 text-center">
            <div class="info-icon">1</div>
            <h4 class="fw-bold">Submit Your File</h4>
            <p class="mb-0">
                Upload your document or image, choose print type, paper size, number of copies, and add any remarks.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-card p-4 h-100 text-center">
            <div class="info-icon">2</div>
            <h4 class="fw-bold">Wait for Processing</h4>
            <p class="mb-0">
                Your request will be reviewed by the admin. The status will be updated from Pending to Ready to Collect or Rejected.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-card p-4 h-100 text-center">
            <div class="info-icon">3</div>
            <h4 class="fw-bold">Collect Your Print</h4>
            <p class="mb-0">
                Once the status shows Ready to Collect, you can come and collect your printed document from the campus service counter.
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>