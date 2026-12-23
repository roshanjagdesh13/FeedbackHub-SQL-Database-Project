<?php
require_once __DIR__ . '/../includes/db.php';

if (!isLoggedIn()) {
    redirect('../index.php');
}

$user = getCurrentUser();
$feedbackList = isAdmin() ? '../admin/all_feedback.php' : 'my_feedback.php';
$feedback_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get feedback details
$query = "SELECT f.*, u.name as user_name, u.email as user_email, c.name as category_name
          FROM feedback f
          JOIN users u ON f.user_id = u.user_id
          JOIN categories c ON f.category_id = c.category_id
          WHERE f.feedback_id = $feedback_id";

// If regular user, ensure they can only see their own feedback
if (!isAdmin()) {
    $query .= " AND f.user_id = {$user['user_id']}";
}

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    redirect($feedbackList);
}

$feedback = mysqli_fetch_assoc($result);

// Get responses
$responses_query = "SELECT r.*, u.name as admin_name
                    FROM responses r
                    JOIN users u ON r.admin_id = u.user_id
                    WHERE r.feedback_id = $feedback_id
                    ORDER BY r.created_at ASC";
$responses = mysqli_query($conn, $responses_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback - FeedbackHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/main.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="icon"><i class="fas fa-comments"></i></div>
        <h2>FeedbackHub</h2>
        <small>User Portal</small>
    </div>
    <div class="nav-section">
        <div class="nav-section-label">Menu</div>
        <?php if (isAdmin()): ?>
            <a href="../admin/all_feedback.php" class="nav-link active"><i class="fas fa-list"></i> All Feedback</a>
        <?php else: ?>
            <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="submit_feedback.php" class="nav-link"><i class="fas fa-plus-circle"></i> Submit Feedback</a>
            <a href="my_feedback.php" class="nav-link active"><i class="fas fa-list"></i> My Feedback</a>
        <?php endif; ?>
    </div>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="user-role">User</div>
            </div>
        </div>
        <form method="POST" action="../includes/logout.php"><?= csrfField() ?><button type="submit" class="nav-link mt-2" style="background:none;border:0;cursor:pointer"><i class="fas fa-sign-out-alt"></i> Logout</button></form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h5><i class="fas fa-eye me-2 text-primary"></i>Feedback Details</h5>
        <a href="<?= $feedbackList ?>" class="btn btn-outline-primary btn-sm" style="border-radius:8px;"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
    <div class="page-body">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header p-3">
                        <h6 class="mb-0">Feedback Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted">Subject</label>
                            <h5><?= htmlspecialchars($feedback['subject']) ?></h5>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Message</label>
                            <p style="white-space: pre-wrap;"><?= htmlspecialchars($feedback['message']) ?></p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-muted">Category</label>
                                <div><span class="badge bg-light text-dark"><?= htmlspecialchars($feedback['category_name']) ?></span></div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-muted">Rating</label>
                                <div class="stars"><?= str_repeat('★', $feedback['rating']) ?><?= str_repeat('☆', 5 - $feedback['rating']) ?></div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-muted">Status</label>
                                <div><span class="badge-status badge-<?= $feedback['status'] ?>"><?= ucfirst(str_replace('_', ' ', $feedback['status'])) ?></span></div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="form-label text-muted">Submitted On</label>
                                <div><?= date('F d, Y', strtotime($feedback['created_at'])) ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (mysqli_num_rows($responses) > 0): ?>
                <div class="card">
                    <div class="card-header p-3">
                        <h6 class="mb-0"><i class="fas fa-reply me-2"></i>Admin Responses</h6>
                    </div>
                    <div class="card-body">
                        <?php while ($response = mysqli_fetch_assoc($responses)): ?>
                        <div class="mb-3 pb-3" style="border-bottom: 1px solid #e5e7eb;">
                            <div class="d-flex justify-content-between mb-2">
                                <strong><?= htmlspecialchars($response['admin_name']) ?></strong>
                                <small class="text-muted"><?= date('M d, Y', strtotime($response['created_at'])) ?></small>
                            </div>
                            <p style="white-space: pre-wrap;"><?= htmlspecialchars($response['response_text']) ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="card">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-comment-slash" style="font-size: 3rem; color: #e5e7eb; margin-bottom: 1rem; display: block;"></i>
                        <p class="text-muted">No admin response yet. We'll get back to you soon!</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
