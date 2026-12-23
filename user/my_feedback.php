<?php
require_once __DIR__ . '/../includes/db.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../index.php');
}
if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

$user = getCurrentUser();
$user_id = $user['user_id'];

// Get all user's feedback
$query = "SELECT f.feedback_id, f.subject, f.rating, f.status, f.created_at,
          c.name as category_name
          FROM feedback f
          JOIN categories c ON f.category_id = c.category_id
          WHERE f.user_id = $user_id
          ORDER BY f.feedback_id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Feedback - FeedbackHub</title>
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
        <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="submit_feedback.php" class="nav-link"><i class="fas fa-plus-circle"></i> Submit Feedback</a>
        <a href="my_feedback.php" class="nav-link active"><i class="fas fa-list"></i> My Feedback</a>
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
        <h5><i class="fas fa-list me-2 text-primary"></i>My Feedback</h5>
        <a href="submit_feedback.php" class="btn btn-primary btn-sm" style="border-radius:8px;"><i class="fas fa-plus me-1"></i>New Feedback</a>
    </div>
    <div class="page-body">
        <div class="card">
            <div class="card-header p-3">
                <h6 class="mb-0">All Your Feedback Submissions</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Category</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($f = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $f['feedback_id'] ?></td>
                                <td><?= htmlspecialchars($f['subject']) ?></td>
                                <td><span class="badge bg-light text-dark"><?= htmlspecialchars($f['category_name']) ?></span></td>
                                <td class="stars"><?= str_repeat('★', $f['rating']) ?></td>
                                <td><span class="badge-status badge-<?= $f['status'] ?>"><?= ucfirst(str_replace('_', ' ', $f['status'])) ?></span></td>
                                <td><?= date('d M Y', strtotime($f['created_at'])) ?></td>
                                <td>
                                    <a href="view_feedback.php?id=<?= $f['feedback_id'] ?>" class="btn btn-sm btn-outline-primary" style="border-radius:6px;font-size:0.72rem;">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-comment-dots" style="font-size: 3rem; color: #e5e7eb; margin-bottom: 1rem; display: block;"></i>
                                    <p class="text-muted">No feedback submitted yet. <a href="submit_feedback.php">Submit your first feedback!</a></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
