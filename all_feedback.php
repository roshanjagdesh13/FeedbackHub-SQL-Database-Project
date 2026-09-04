<?php
require_once '../includes/db.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('../index.php');
}

$user = getCurrentUser();

// Build query based on filters
$where_clauses = [];
$search = isset($_GET['search']) ? sanitize($conn, $_GET['search']) : '';
$category_filter = isset($_GET['category']) ? sanitize($conn, $_GET['category']) : '';
$status_filter = isset($_GET['status']) ? sanitize($conn, $_GET['status']) : '';
$rating_filter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;

if ($search) {
    $where_clauses[] = "(f.subject LIKE '%$search%' OR u.name LIKE '%$search%')";
}
if ($category_filter) {
    $where_clauses[] = "c.name = '$category_filter'";
}
if ($status_filter) {
    $where_clauses[] = "f.status = '$status_filter'";
}
if ($rating_filter) {
    $where_clauses[] = "f.rating = $rating_filter";
}

$where_sql = count($where_clauses) > 0 ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

$query = "SELECT f.feedback_id, f.subject, f.rating, f.status, f.created_at,
          u.name as user_name, c.name as category_name
          FROM feedback f
          JOIN users u ON f.user_id = u.user_id
          JOIN categories c ON f.category_id = c.category_id
          $where_sql
          ORDER BY f.feedback_id DESC";

$result = mysqli_query($conn, $query);
$total_count = mysqli_num_rows($result);

// Get all categories for filter
$categories = mysqli_query($conn, "SELECT DISTINCT name FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Feedback - FeedbackHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/main.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .filter-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filter-bar select, .filter-bar input {
            padding: 8px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="icon"><i class="fas fa-comments"></i></div>
        <h2>FeedbackHub</h2>
        <small>Admin Panel</small>
    </div>
    <div class="nav-section">
        <div class="nav-section-label">Main</div>
        <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="all_feedback.php" class="nav-link active"><i class="fas fa-list"></i> All Feedback</a>
        <a href="#" class="nav-link"><i class="fas fa-users"></i> Users</a>
        <a href="#" class="nav-link"><i class="fas fa-tags"></i> Categories</a>
    </div>
    <div class="nav-section">
        <div class="nav-section-label">Reports</div>
        <a href="#" class="nav-link"><i class="fas fa-chart-bar"></i> Reports</a>
    </div>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="../includes/logout.php" class="nav-link mt-2"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h5><i class="fas fa-list me-2 text-primary"></i>All Feedback</h5>
        <span class="text-muted" style="font-size:0.85rem;">Total: <strong><?= $total_count ?></strong></span>
    </div>
    <div class="page-body">
        <!-- Filters -->
        <form method="GET" class="filter-bar">
            <input type="search" name="search" placeholder="Search feedback..." style="flex: 1; min-width: 200px;" value="<?= htmlspecialchars($search) ?>">
            <select name="category">
                <option value="">All Categories</option>
                <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?= htmlspecialchars($cat['name']) ?>" <?= $category_filter === $cat['name'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <select name="status">
                <option value="">All Status</option>
                <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="in_progress" <?= $status_filter === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="resolved" <?= $status_filter === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                <option value="rejected" <?= $status_filter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
            <select name="rating">
                <option value="">All Ratings</option>
                <option value="5" <?= $rating_filter === 5 ? 'selected' : '' ?>>5 Stars</option>
                <option value="4" <?= $rating_filter === 4 ? 'selected' : '' ?>>4 Stars</option>
                <option value="3" <?= $rating_filter === 3 ? 'selected' : '' ?>>3 Stars</option>
                <option value="2" <?= $rating_filter === 2 ? 'selected' : '' ?>>2 Stars</option>
                <option value="1" <?= $rating_filter === 1 ? 'selected' : '' ?>>1 Star</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="all_feedback.php" class="btn btn-outline-secondary btn-sm">Clear</a>
        </form>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Category</th>
                                <th>Subject</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($total_count > 0): ?>
                            <?php while ($f = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $f['feedback_id'] ?></td>
                                <td><?= htmlspecialchars($f['user_name']) ?></td>
                                <td><span class="badge bg-light text-dark"><?= htmlspecialchars($f['category_name']) ?></span></td>
                                <td><?= htmlspecialchars(substr($f['subject'], 0, 40)) ?><?= strlen($f['subject']) > 40 ? '...' : '' ?></td>
                                <td class="stars"><?= str_repeat('★', $f['rating']) ?><?= str_repeat('☆', 5 - $f['rating']) ?></td>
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
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox" style="font-size: 3rem; color: #e5e7eb; margin-bottom: 1rem; display: block;"></i>
                                    <p class="text-muted">No feedback found matching your criteria.</p>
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
